<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Notification;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    use LogsActivity;
    private function checkAuthorization()
    {
        if (!in_array(auth()->user()->role, ['manager', 'employee'])) {
            abort(403, 'Unauthorized access. Only Managers and Employees can access Purchase Orders.');
        }
    }

    public function index(Request $request)
    {
        $this->checkAuthorization();
        $user = auth()->user();
        
        // Base query
        $query = PurchaseOrder::with(['customer', 'items', 'createdBy']);
        
        // Managers can see POs from their assigned employees, Employees can only see their own POs
        if ($user->role === 'manager') {
            $employeeIds = User::where('manager_id', $user->id)
                ->where('role', 'employee')
                ->pluck('id')
                ->toArray();
            $employeeIds[] = $user->id; // Include manager's own POs
            
            $query->whereIn('created_by', $employeeIds);
        } else {
            // Employees can only see their own POs
            $query->where('created_by', $user->id);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('po_number', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', '%' . $search . '%')
                                    ->orWhere('customer_code', 'like', '%' . $search . '%')
                                    ->orWhere('email', 'like', '%' . $search . '%')
                                    ->orWhere('phone', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('createdBy', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $purchaseOrders = $query->latest()->paginate(10)->withQueryString();
        
        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $this->checkAuthorization();
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        
        // Prepare products data for JavaScript
        $productsData = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => $product->sale_price ?? $product->regular_price,
                'regular_price' => $product->regular_price,
                'sale_price' => $product->sale_price,
            ];
        });
        
        return view('purchase-orders.create', compact('customers', 'products', 'productsData'));
    }

    public function store(Request $request)
    {
        $this->checkAuthorization();
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'expected_delivery_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'nullable|exists:products,id',
            'products.*.product_name' => 'required|string|max:255',
            'products.*.product_sku' => 'nullable|string|max:255',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Auto-generate unique PO number
        $poNumber = $this->generateUniquePONumber();

        DB::beginTransaction();
        try {
            // Calculate total amount using inventory prices
            $totalAmount = 0;
            foreach ($validated['products'] as $product) {
                $unitPrice = $product['unit_price'];
                
                // If product_id is provided, use price from inventory
                if (!empty($product['product_id'])) {
                    $productData = Product::find($product['product_id']);
                    if ($productData) {
                        $unitPrice = $productData->sale_price ?? $productData->regular_price;
                    }
                }
                
                $totalAmount += $product['quantity'] * $unitPrice;
            }

            // Create Purchase Order
            $purchaseOrder = PurchaseOrder::create([
                'customer_id' => $validated['customer_id'],
                'po_number' => $poNumber,
                'expected_delivery_date' => $validated['expected_delivery_date'],
                'total_amount' => $totalAmount,
                'created_by' => auth()->id(),
            ]);

            // Create Purchase Order Items
            foreach ($validated['products'] as $product) {
                // If product_id is provided, fetch product details
                $productData = null;
                $unitPrice = $product['unit_price'];
                
                if (!empty($product['product_id'])) {
                    $productData = Product::find($product['product_id']);
                    
                    // Use price from inventory (sale_price if available, otherwise regular_price)
                    if ($productData) {
                        $inventoryPrice = $productData->sale_price ?? $productData->regular_price;
                        // Ensure the submitted price matches inventory price (fixed from admin)
                        $unitPrice = $inventoryPrice;
                    }
                }
                
                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $product['product_id'] ?? null,
                    'product_name' => $productData ? $productData->name : $product['product_name'],
                    'product_sku' => $productData ? $productData->sku : ($product['product_sku'] ?? null),
                    'quantity' => $product['quantity'],
                    'unit_price' => $unitPrice, // Fixed from inventory
                    'total_price' => $product['quantity'] * $unitPrice,
                ]);
            }

            // Create notification for manager if created by employee
            $currentUser = auth()->user();
            if ($currentUser->role === 'employee' && $currentUser->manager_id) {
                Notification::create([
                    'user_id' => $currentUser->manager_id,
                    'type' => 'purchase_order',
                    'title' => 'New Purchase Order Created',
                    'message' => $currentUser->name . ' has created a new Purchase Order: ' . $purchaseOrder->po_number,
                    'purchase_order_id' => $purchaseOrder->id,
                    'is_read' => false,
                ]);
            }

            // Log activity
            $this->logActivity(
                'purchase_order_created',
                $currentUser->name . ' created Purchase Order: ' . $purchaseOrder->po_number . ' for customer: ' . $purchaseOrder->customer->name,
                $purchaseOrder,
                ['po_number' => $purchaseOrder->po_number, 'total_amount' => $purchaseOrder->total_amount, 'items_count' => count($request->products)]
            );

            DB::commit();
            return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create Purchase Order: ' . $e->getMessage());
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $this->checkAuthorization();
        $user = auth()->user();
        
        // Check if user has permission to view this PO
        $canView = false;
        
        // Admin can view all POs
        if ($user->role === 'admin') {
            $canView = true;
        }
        // Creator can view their own PO
        elseif ($purchaseOrder->created_by === $user->id) {
            $canView = true;
        }
        // Manager can view POs created by their assigned employees
        elseif ($user->role === 'manager') {
            $employeeIds = User::where('manager_id', $user->id)
                ->where('role', 'employee')
                ->pluck('id')
                ->toArray();
            
            if (in_array($purchaseOrder->created_by, $employeeIds)) {
                $canView = true;
            }
        }
        
        if (!$canView) {
            abort(403, 'Unauthorized access.');
        }

        $purchaseOrder->load(['customer', 'items.product', 'createdBy']);
        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    /**
     * Generate a unique PO number
     * Format: PO-YYYYMMDD-XXXX (e.g., PO-20241124-0001)
     */
    private function generateUniquePONumber()
    {
        $datePrefix = date('Ymd'); // YYYYMMDD format
        $prefix = 'PO-' . $datePrefix . '-';
        
        // Get the last PO number for today
        $lastPO = PurchaseOrder::where('po_number', 'like', $prefix . '%')
            ->orderBy('po_number', 'desc')
            ->first();
        
        if ($lastPO) {
            // Extract the sequence number from the last PO
            $lastSequence = (int) substr($lastPO->po_number, -4);
            $nextSequence = $lastSequence + 1;
        } else {
            // First PO of the day
            $nextSequence = 1;
        }
        
        // Format with leading zeros (4 digits)
        $poNumber = $prefix . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        
        // Double-check uniqueness (in case of race condition)
        while (PurchaseOrder::where('po_number', $poNumber)->exists()) {
            $nextSequence++;
            $poNumber = $prefix . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
        }
        
        return $poNumber;
    }
}
