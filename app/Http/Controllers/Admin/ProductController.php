<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variations', 'deletionRequest'])
            ->whereDoesntHave('deletionRequest', function($q) {
                $q->where('status', 'pending');
            });
        
        // Apply filters
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }
        
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }
        
        $products = $query->latest()->paginate(15)->withQueryString();
        
        // Get all deletion requests for status display
        $deletionRequests = \App\Models\ProductDeletionRequest::with('product')
            ->get()
            ->keyBy('product_id');
        
        // Get categories for filter
        $categories = \App\Models\Category::where('is_active', true)->get();
        
        return view('admin.products.index', compact('products', 'deletionRequests', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $attributes = Attribute::with('values')->get();
        return view('admin.products.create', compact('categories', 'attributes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'product_type' => 'required|in:simple,variable',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'manage_stock' => 'nullable|boolean',
            'stock_status' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'weight' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'attributes' => 'nullable|array',
            'attributes.*' => 'exists:attributes,id',
            'variations' => 'nullable|array',
        ]);

        // Handle checkbox values
        $validated['manage_stock'] = $request->has('manage_stock') ? true : false;
        $validated['stock_status'] = $request->has('stock_status') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $validated['slug'] = Str::slug($validated['name']);
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        $product = Product::create($validated);

        // Attach attributes if provided
        if ($request->has('attributes')) {
            $product->attributes()->sync($request->attributes);
        }

        // Handle variations for variable products
        if ($validated['product_type'] === 'variable' && $request->has('variations')) {
            foreach ($request->variations as $variation) {
                $variationData = [
                    'product_id' => $product->id,
                    'sku' => $variation['sku'] ?? $product->sku . '-' . Str::random(4),
                    'name' => $variation['name'] ?? null,
                    'regular_price' => $variation['regular_price'] ?? $product->regular_price,
                    'sale_price' => $variation['sale_price'] ?? null,
                    'stock_quantity' => $variation['stock_quantity'] ?? 0,
                    'manage_stock' => $variation['manage_stock'] ?? true,
                    'stock_status' => $variation['stock_status'] ?? true,
                    'attribute_values' => $variation['attribute_values'] ?? [],
                    'is_active' => $variation['is_active'] ?? true,
                ];

                if (isset($variation['image']) && $variation['image']) {
                    $variationData['image'] = $variation['image']->store('products/variations', 'public');
                }

                ProductVariation::create($variationData);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'attributes.values', 'variations']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['attributes', 'variations']);
        $categories = Category::where('is_active', true)->get();
        $attributes = Attribute::with('values')->get();
        return view('admin.products.edit', compact('product', 'categories', 'attributes'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'product_type' => 'required|in:simple,variable',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'manage_stock' => 'boolean',
            'stock_status' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'weight' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'attributes' => 'nullable|array',
            'attributes.*' => 'exists:attributes,id',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images
            if ($product->gallery_images) {
                foreach ($product->gallery_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('products/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        $product->update($validated);

        // Sync attributes
        if ($request->has('attributes')) {
            $product->attributes()->sync($request->attributes);
        } else {
            $product->attributes()->detach();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete images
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

        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|string',
        ]);

        $productIds = explode(',', $request->product_ids);
        $productIds = array_filter($productIds); // Remove empty values

        if (empty($productIds)) {
            return redirect()->route('admin.products.index')->with('error', 'No products selected for deletion.');
        }

        $deletedCount = 0;
        foreach ($productIds as $productId) {
            $product = Product::find($productId);
            if ($product) {
                // Delete images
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

                $product->delete();
                $deletedCount++;
            }
        }

        return redirect()->route('admin.products.index')->with('success', "{$deletedCount} product(s) deleted successfully.");
    }

    public function export()
    {
        $products = Product::with(['category', 'attributes'])->get();
        
        $filename = 'products_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Product Code',
                'Name',
                'Slug',
                'Description',
                'Short Description',
                'Category',
                'Product Type',
                'Regular Price',
                'Sale Price',
                'Stock Quantity',
                'Manage Stock',
                'Stock Status',
                'Is Active',
                'Weight',
                'Length',
                'Width',
                'Height',
                'Attributes',
            ]);

            // Data rows
            foreach ($products as $product) {
                $attributes = $product->attributes->pluck('name')->implode('; ');
                
                fputcsv($file, [
                    $product->sku,
                    $product->name,
                    $product->slug,
                    $product->description ?? '',
                    $product->short_description ?? '',
                    $product->category ? $product->category->name : '',
                    $product->product_type,
                    $product->regular_price,
                    $product->sale_price ?? '',
                    $product->stock_quantity,
                    $product->manage_stock ? 'Yes' : 'No',
                    $product->stock_status ? 'In Stock' : 'Out of Stock',
                    $product->is_active ? 'Yes' : 'No',
                    $product->weight ?? '',
                    $product->length ?? '',
                    $product->width ?? '',
                    $product->height ?? '',
                    $attributes,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function importForm()
    {
        return view('admin.products.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        
        // Skip BOM if present
        $firstLine = fgets($handle);
        if (substr($firstLine, 0, 3) === "\xEF\xBB\xBF") {
            rewind($handle);
            fseek($handle, 3);
        } else {
            rewind($handle);
        }

        // Read header row and create column mapping
        $header = fgetcsv($handle);
        $columnMap = [];
        foreach ($header as $index => $column) {
            $columnMap[trim($column)] = $index;
        }
        
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $parentProducts = []; // Store parent products for variations
        $variations = []; // Store variations to process after products

        // First pass: Read all rows
        $allRows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 5) {
                $skipped++;
                continue; // Skip invalid rows
            }
            $allRows[] = $row;
        }

        // Process products first
        foreach ($allRows as $rowIndex => $row) {
            try {
                // Get values from CSV using column mapping
                $type = isset($columnMap['Type']) ? trim($row[$columnMap['Type']] ?? '') : '';
                $sku = isset($columnMap['SKU']) ? trim($row[$columnMap['SKU']] ?? '') : '';
                $name = isset($columnMap['Name']) ? trim($row[$columnMap['Name']] ?? '') : '';
                $published = isset($columnMap['Published']) ? trim($row[$columnMap['Published']] ?? '1') : '1';
                $shortDescription = isset($columnMap['Short description']) ? trim($row[$columnMap['Short description']] ?? '') : '';
                $description = isset($columnMap['Description']) ? trim($row[$columnMap['Description']] ?? '') : '';
                $regularPrice = isset($columnMap['Regular price']) ? trim($row[$columnMap['Regular price']] ?? '0') : '0';
                $salePrice = isset($columnMap['Sale price']) ? trim($row[$columnMap['Sale price']] ?? '') : '';
                $categories = isset($columnMap['Categories']) ? trim($row[$columnMap['Categories']] ?? '') : '';
                $images = isset($columnMap['Images']) ? trim($row[$columnMap['Images']] ?? '') : '';
                $attribute1Name = isset($columnMap['Attribute 1 name']) ? trim($row[$columnMap['Attribute 1 name']] ?? '') : '';
                $attribute1Value = isset($columnMap['Attribute 1 value(s)']) ? trim($row[$columnMap['Attribute 1 value(s)']] ?? '') : '';
                $parentId = isset($columnMap['Parent']) ? trim($row[$columnMap['Parent']] ?? '') : '';

                // Store variations for later processing
                if (strtolower($type) === 'variation') {
                    $variations[] = [
                        'row' => $row,
                        'rowIndex' => $rowIndex,
                        'name' => $name,
                        'sku' => $sku,
                        'regularPrice' => $regularPrice,
                        'salePrice' => $salePrice,
                        'parentId' => $parentId,
                        'attribute1Name' => $attribute1Name,
                        'attribute1Value' => $attribute1Value,
                    ];
                    continue;
                }

                // Skip if name is empty
                if (empty($name)) {
                    $skipped++;
                    continue;
                }

                // Generate SKU if not provided
                if (empty($sku)) {
                    $sku = 'SKU-' . Str::upper(Str::random(8));
                }

                // Clean HTML from descriptions
                $description = strip_tags($description);
                $shortDescription = strip_tags($shortDescription);

                $data = [
                    'sku' => $sku,
                    'name' => $name,
                    'slug' => Str::slug($name) . '-' . time(),
                    'description' => $description,
                    'short_description' => $shortDescription,
                    'category_id' => null,
                    'product_type' => (strtolower($type) === 'variable') ? 'variable' : 'simple',
                    'regular_price' => !empty($regularPrice) ? (float) $regularPrice : 0,
                    'sale_price' => !empty($salePrice) ? (float) $salePrice : null,
                    'stock_quantity' => 0,
                    'manage_stock' => false,
                    'stock_status' => true,
                    'is_active' => ($published == '1') ? true : false,
                    'weight' => null,
                    'length' => null,
                    'width' => null,
                    'height' => null,
                ];

                // Find or create category
                if (!empty($categories)) {
                    $categoryNames = explode(',', $categories);
                    $categoryName = trim($categoryNames[0]); // Use first category
                    $category = Category::where('name', $categoryName)->first();
                    if (!$category) {
                        $category = Category::create([
                            'name' => $categoryName,
                            'slug' => Str::slug($categoryName),
                            'is_active' => true,
                        ]);
                    }
                    $data['category_id'] = $category->id;
                }

                // Handle image URL (first image from comma-separated list)
                if (!empty($images)) {
                    $imageUrls = explode(',', $images);
                    $firstImageUrl = trim($imageUrls[0]);
                    if (!empty($firstImageUrl)) {
                        // Download and store image
                        try {
                            $imageContent = @file_get_contents($firstImageUrl);
                            if ($imageContent !== false) {
                                $imageName = basename(parse_url($firstImageUrl, PHP_URL_PATH));
                                if (empty($imageName) || !pathinfo($imageName, PATHINFO_EXTENSION)) {
                                    $imageName = 'product-' . time() . '.jpg';
                                }
                                $imagePath = 'products/' . $imageName;
                                Storage::disk('public')->put($imagePath, $imageContent);
                                $data['image'] = $imagePath;
                            }
                        } catch (\Exception $e) {
                            // Continue without image if download fails
                        }
                    }
                }

                // Check if product exists by SKU
                $product = Product::where('sku', $data['sku'])->first();
                
                if ($product) {
                    // Update existing product
                    $product->update($data);
                } else {
                    // Create new product
                    $product = Product::create($data);
                    
                    // Handle attributes if provided
                    if (!empty($attribute1Name) && !empty($attribute1Value)) {
                        // Find or create attribute
                        $attribute = Attribute::where('name', $attribute1Name)->first();
                        if (!$attribute) {
                            $attribute = Attribute::create([
                                'name' => $attribute1Name,
                                'slug' => Str::slug($attribute1Name),
                            ]);
                        }
                        
                        // Sync attribute to product
                        $product->attributes()->syncWithoutDetaching([$attribute->id]);
                        
                        // Handle attribute values (comma-separated)
                        $values = explode(',', $attribute1Value);
                        foreach ($values as $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                // Find or create attribute value
                                $attrValue = AttributeValue::where('attribute_id', $attribute->id)
                                    ->where('value', $value)
                                    ->first();
                                if (!$attrValue) {
                                    $attrValue = AttributeValue::create([
                                        'attribute_id' => $attribute->id,
                                        'value' => $value,
                                    ]);
                                }
                            }
                        }
                    }
                }

                // Store parent product for variations (by ID or SKU)
                if (strtolower($type) === 'variable') {
                    $parentProducts[$sku] = $product;
                    // Also store by ID if available in CSV
                    if (isset($columnMap['ID']) && !empty($row[$columnMap['ID']])) {
                        $productId = trim($row[$columnMap['ID']]);
                        $parentProducts['id:' . $productId] = $product;
                    }
                }

                $imported++;
            } catch (\Exception $e) {
                $errors[] = 'Row ' . ($rowIndex + 1) . ': ' . $e->getMessage();
            }
        }

        // Second pass: Process variations
        $variationImported = 0;
        foreach ($variations as $variationData) {
            try {
                $parentProduct = null;
                
                // Find parent product by ID or SKU
                if (!empty($variationData['parentId'])) {
                    // Check if parent ID is in format "id:5555"
                    if (preg_match('/id:(\d+)/i', $variationData['parentId'], $matches)) {
                        $parentId = $matches[1];
                        $parentProduct = Product::find($parentId);
                        if (!$parentProduct && isset($parentProducts['id:' . $parentId])) {
                            $parentProduct = $parentProducts['id:' . $parentId];
                        }
                    }
                }
                
                // If still not found, try to find by name (extract parent name from variation name)
                if (!$parentProduct && !empty($variationData['name'])) {
                    // Variation name format: "Parent Name - Variation Name"
                    $variationNameParts = explode(' - ', $variationData['name'], 2);
                    if (count($variationNameParts) > 0) {
                        $parentName = trim($variationNameParts[0]);
                        $parentProduct = Product::where('name', $parentName)
                            ->where('product_type', 'variable')
                            ->first();
                    }
                }
                
                if (!$parentProduct) {
                    $skipped++;
                    continue;
                }
                
                // Parse price
                $regularPrice = !empty($variationData['regularPrice']) ? (float) $variationData['regularPrice'] : $parentProduct->regular_price;
                $salePrice = !empty($variationData['salePrice']) ? (float) $variationData['salePrice'] : null;
                
                // Generate variation SKU if not provided
                $variationSku = !empty($variationData['sku']) ? $variationData['sku'] : $parentProduct->sku . '-' . Str::random(4);
                
                // Check if variation already exists
                $existingVariation = ProductVariation::where('product_id', $parentProduct->id)
                    ->where('sku', $variationSku)
                    ->first();
                
                $variationDataArray = [
                    'product_id' => $parentProduct->id,
                    'sku' => $variationSku,
                    'name' => $variationData['name'],
                    'regular_price' => $regularPrice,
                    'sale_price' => $salePrice,
                    'stock_quantity' => 0,
                    'manage_stock' => false,
                    'stock_status' => true,
                    'is_active' => true,
                ];
                
                if ($existingVariation) {
                    $existingVariation->update($variationDataArray);
                } else {
                    ProductVariation::create($variationDataArray);
                }
                
                // Update parent product price if it's 0 or empty (use minimum variation price)
                if ($parentProduct->regular_price == 0 || empty($parentProduct->regular_price)) {
                    $minVariationPrice = ProductVariation::where('product_id', $parentProduct->id)
                        ->min('regular_price');
                    if ($minVariationPrice) {
                        $parentProduct->update(['regular_price' => $minVariationPrice]);
                    }
                }
                
                $variationImported++;
            } catch (\Exception $e) {
                $errors[] = 'Variation Row ' . ($variationData['rowIndex'] + 1) . ': ' . $e->getMessage();
            }
        }

        fclose($handle);

        $message = "Successfully imported {$imported} products";
        if ($variationImported > 0) {
            $message .= " and {$variationImported} variations";
        }
        $message .= ".";
        if ($skipped > 0) {
            $message .= " {$skipped} rows skipped (invalid data).";
        }
        if (!empty($errors)) {
            $message .= " " . count($errors) . " errors occurred.";
        }

        return redirect()->route('admin.products.index')
            ->with('success', $message)
            ->with('errors', $errors);
    }

    public function downloadTemplate()
    {
        $filename = 'products_import_template.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Product Code',
                'Name',
                'Slug',
                'Description',
                'Short Description',
                'Category',
                'Product Type',
                'Regular Price',
                'Sale Price',
                'Stock Quantity',
                'Manage Stock',
                'Stock Status',
                'Is Active',
                'Weight',
                'Length',
                'Width',
                'Height',
                'Attributes',
            ]);

            // Example row
            fputcsv($file, [
                'SKU-001',
                'Sample Product',
                'sample-product',
                'Product description here',
                'Short description',
                'Category Name',
                'simple',
                '100.00',
                '80.00',
                '50',
                'Yes',
                'In Stock',
                'Yes',
                '1.5',
                '10',
                '5',
                '3',
                'Color; Size',
            ]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
