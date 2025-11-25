<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::with('values')->latest()->paginate(15);
        return view('admin.attributes.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.attributes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,select,color,image',
            'is_required' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'values' => 'nullable|array',
            'values.*' => 'string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_required'] = $request->has('is_required') ? true : false;
        $values = $validated['values'] ?? [];
        unset($validated['values']);

        $attribute = Attribute::create($validated);

        // Create attribute values
        foreach ($values as $value) {
            if (!empty(trim($value))) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value' => trim($value),
                    'slug' => Str::slug(trim($value)),
                ]);
            }
        }

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute created successfully.');
    }

    public function edit(Attribute $attribute)
    {
        $attribute->load('values');
        return view('admin.attributes.edit', compact('attribute'));
    }

    public function update(Request $request, Attribute $attribute)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,select,color,image',
            'is_required' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'values' => 'nullable|array',
            'values.*' => 'string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_required'] = $request->has('is_required') ? true : false;
        $values = $validated['values'] ?? [];
        unset($validated['values']);

        $attribute->update($validated);

        // Update attribute values
        $attribute->values()->delete();
        foreach ($values as $value) {
            if (!empty(trim($value))) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value' => trim($value),
                    'slug' => Str::slug(trim($value)),
                ]);
            }
        }

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Attribute $attribute)
    {
        $attribute->delete();
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute deleted successfully.');
    }
}
