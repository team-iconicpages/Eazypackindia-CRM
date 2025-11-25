@extends('layouts.dashboard')

@section('title', 'Categories Management')
@section('page-title', 'Categories Management')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">All Categories</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage product categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
            + Add New Category
        </a>
    </div>

    <div class="rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Parent Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Sort Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($categories as $category)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                            {{ $category->name }}
                            @if($category->children->count() > 0)
                                <span class="text-xs ml-2" style="color: #666;">({{ $category->children->count() }} subcategories)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $category->slug }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">
                            @if($category->parent)
                                {{ $category->parent->name }}
                            @else
                                <span class="text-xs" style="color: #999;">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $category->sort_order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $category->is_active ? '#6bc94f' : '#999' }}; color: #ffffff;">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="hover:opacity-80" style="color: #6bc94f;">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')" class="hover:opacity-80" style="color: #ef4444;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm" style="color: #000000;">No categories found. <a href="{{ route('admin.categories.create') }}" style="color: #6bc94f;">Create your first category</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
