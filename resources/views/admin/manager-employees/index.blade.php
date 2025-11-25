@extends('layouts.dashboard')

@section('title', 'Assign Employees to Managers')
@section('page-title', 'Assign Employees to Managers')

@section('content')
<div class="space-y-6">
    <!-- Assignment Form -->
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Assign Employees to Manager</h3>
        
        <form method="POST" action="{{ route('admin.manager-employees.assign') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="manager_id" :value="__('Select Manager')" />
                    <select id="manager_id" name="manager_id" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                        <option value="">Choose a Manager</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}">{{ $manager->name }} ({{ $manager->email }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('manager_id')" class="mt-2" />
                </div>
                
                <div>
                    <x-input-label for="employee_ids" :value="__('Select Employees')" />
                    <select id="employee_ids" name="employee_ids[]" multiple class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ $employee->manager_id ? 'disabled' : '' }} data-manager="{{ $employee->manager_id ? $employee->manager->name : '' }}">
                                {{ $employee->name }} ({{ $employee->email }})
                                @if($employee->manager_id)
                                    - Already assigned to {{ $employee->manager->name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs" style="color: #000000;">Search karke multiple employees select karein (Dropdown open rahega)</p>
                    <x-input-error :messages="$errors->get('employee_ids')" class="mt-2" />
                </div>
            </div>
            
            <div class="mt-6">
                <x-primary-button>Assign Employees</x-primary-button>
            </div>
        </form>
    </div>
    
    <!-- Current Assignments -->
    <div class="rounded-lg shadow" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <div class="px-6 py-4 border-b" style="border-color: #6bc94f;">
            <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Current Assignments</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead style="background-color: rgba(107, 201, 79, 0.1);">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Manager</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Assigned Employees</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #000000;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($managers as $manager)
                        @php
                            $assigned = $manager->assignedEmployees;
                            $assignedCount = $assigned->count();
                        @endphp
                        <tr class="hover:opacity-80" style="background-color: #ffffff;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="color: #000000;">
                                {{ $manager->name }}
                                <div class="text-xs" style="color: #666;">{{ $manager->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm" style="color: #000000;">
                                @if($assignedCount > 0)
                                <div class="space-y-2">
                                    @foreach($assigned as $employee)
                                        <div class="flex items-center justify-between">
                                            <span>{{ $employee->name }} <span class="text-xs" style="color: #666;">({{ $employee->email }})</span></span>
                                            <form action="{{ route('admin.manager-employees.unassign', $employee->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" onclick="return confirm('Unassign {{ $employee->name }}?')" class="text-xs hover:opacity-80 px-2 py-1 rounded" style="background-color: #ef4444; color: #ffffff;">Unassign</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                                @else
                                <span class="text-xs" style="color: #999;">No employees assigned</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full" style="background-color: {{ $assignedCount > 0 ? '#6bc94f' : '#999' }}; color: #ffffff;">
                                    {{ $assignedCount }} employee{{ $assignedCount != 1 ? 's' : '' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-sm" style="color: #000000;">No managers found</td>
                    </tr>
                    @endforelse
                    
                    @if($employees->whereNull('manager_id')->count() > 0)
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-sm" style="color: #000000;">
                            <strong>Unassigned Employees ({{ $employees->whereNull('manager_id')->count() }}):</strong>
                            @foreach($employees->whereNull('manager_id') as $employee)
                                <span class="inline-block mr-2 mt-1 px-2 py-1 rounded text-xs" style="background-color: rgba(107, 201, 79, 0.1); color: #000000;">
                                    {{ $employee->name }}
                                </span>
                            @endforeach
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2 for Manager dropdown
    $('#manager_id').select2({
        placeholder: 'Search and select a manager...',
        allowClear: true,
        width: '100%',
        theme: 'default'
    });
    
    // Initialize Select2 for Employee dropdown (multiple selection)
    $('#employee_ids').select2({
        placeholder: 'Search and select employees...',
        allowClear: true,
        width: '100%',
        theme: 'default',
        closeOnSelect: false,  // Dropdown open rahega after selection
        minimumResultsForSearch: 0  // Always show search box
    });
    
    // Dropdown ko manually close karne ke liye click outside
    $(document).on('select2:select', '#employee_ids', function (e) {
        // Dropdown automatically open rahega
        var $dropdown = $(this).next('.select2-container');
        setTimeout(function() {
            $dropdown.find('.select2-search__field').focus();
        }, 10);
    });
    
    // Style Select2 to match your theme
    $('.select2-container--default .select2-selection--single, .select2-container--default .select2-selection--multiple').css({
        'border-color': '#6bc94f',
        'border-radius': '0.375rem',
        'min-height': '38px'
    });
    
    $('.select2-container--default .select2-selection--multiple').css({
        'min-height': '120px'
    });
    
    $('.select2-container--default .select2-results__option--highlighted').css({
        'background-color': '#6bc94f',
        'color': '#ffffff'
    });
    
    // Selected option ko highlight karega
    $('.select2-container--default .select2-results__option[aria-selected="true"]').css({
        'background-color': 'rgba(107, 201, 79, 0.2)'
    });
    
    // Custom styling for Select2 dropdown
    $('.select2-container--default .select2-dropdown').css({
        'border-color': '#6bc94f'
    });
});
</script>
@endpush
@endsection

