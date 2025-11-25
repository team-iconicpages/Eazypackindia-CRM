@extends('layouts.dashboard')

@section('title', 'Attributes Management')
@section('page-title', 'Attributes Management')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">All Attributes</h3>
            <p class="text-sm mt-1" style="color: #666;">Manage product attributes</p>
        </div>
        <a href="{{ route('admin.attributes.create') }}" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
            + Add New Attribute
        </a>
    </div>

    <div class="rounded-lg shadow overflow-hidden" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Values</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Required</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Sort Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($attributes as $attribute)
                    <tr class="hover:opacity-80" style="background-color: #ffffff;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">{{ $attribute->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #6bc94f; color: #ffffff;">
                                {{ ucfirst($attribute->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm" style="color: #000000;">
                            @if($attribute->values->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($attribute->values->take(3) as $value)
                                        <span class="px-2 py-1 text-xs rounded" style="background-color: rgba(107, 201, 79, 0.1); color: #000000;">{{ $value->value }}</span>
                                    @endforeach
                                    @if($attribute->values->count() > 3)
                                        <span class="text-xs" style="color: #666;">+{{ $attribute->values->count() - 3 }} more</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs" style="color: #999;">No values</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: {{ $attribute->is_required ? '#ef4444' : '#999' }}; color: #ffffff;">
                                {{ $attribute->is_required ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="color: #000000;">{{ $attribute->sort_order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.attributes.edit', $attribute) }}" class="hover:opacity-80" style="color: #6bc94f;">Edit</a>
                            <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this attribute?')" class="hover:opacity-80" style="color: #ef4444;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm" style="color: #000000;">No attributes found. <a href="{{ route('admin.attributes.create') }}" style="color: #6bc94f;">Create your first attribute</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t" style="border-color: #6bc94f;">
            {{ $attributes->links() }}
        </div>
    </div>
</div>
@endsection
