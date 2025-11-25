<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductDeletionRequest;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductDeletionController extends Controller
{
    public function index()
    {
        $pendingRequests = ProductDeletionRequest::with(['product', 'requestedBy'])
            ->where('status', 'pending')
            ->latest()
            ->get();
        
        $allRequests = ProductDeletionRequest::with(['product', 'requestedBy', 'reviewedBy'])
            ->latest()
            ->paginate(15);
        
        return view('admin.product-deletions.index', compact('pendingRequests', 'allRequests'));
    }

    public function approve($id)
    {
        $request = ProductDeletionRequest::with('product')->findOrFail($id);
        
        if ($request->status !== 'pending') {
            return redirect()->route('admin.product-deletions.index')
                ->with('error', 'This request has already been processed.');
        }

        $product = $request->product;
        
        // Delete product images
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->gallery_images) {
            foreach ($product->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Delete variations and their images
        foreach ($product->variations as $variation) {
            if ($variation->image) {
                Storage::disk('public')->delete($variation->image);
            }
            $variation->delete();
        }

        // Delete the product
        $product->delete();

        // Update request status
        $request->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Notify the manager who requested
        Notification::create([
            'user_id' => $request->requested_by,
            'type' => 'product_deletion_approved',
            'title' => 'Product Deletion Approved',
            'message' => 'Your request to delete product "' . $product->name . '" has been approved and the product has been deleted.',
            'is_read' => false,
        ]);

        return redirect()->route('admin.product-deletions.index')
            ->with('success', 'Product deletion request approved and product deleted successfully.');
    }

    public function reject(Request $request, $id)
    {
        $deletionRequest = ProductDeletionRequest::with('product')->findOrFail($id);
        
        if ($deletionRequest->status !== 'pending') {
            return redirect()->route('admin.product-deletions.index')
                ->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        // Update request status
        $deletionRequest->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        // Notify the manager who requested
        Notification::create([
            'user_id' => $deletionRequest->requested_by,
            'type' => 'product_deletion_rejected',
            'title' => 'Product Deletion Rejected',
            'message' => 'Your request to delete product "' . $deletionRequest->product->name . '" has been rejected.' . ($validated['admin_notes'] ? ' Reason: ' . $validated['admin_notes'] : ''),
            'is_read' => false,
        ]);

        return redirect()->route('admin.product-deletions.index')
            ->with('success', 'Product deletion request rejected.');
    }
}
