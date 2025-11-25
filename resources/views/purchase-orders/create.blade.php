@extends('layouts.dashboard')

@section('title', 'Create Purchase Order')
@section('page-title', 'Create Purchase Order')

@section('content')
<div class="space-y-6">
    @if(session('error'))
    <div class="rounded-lg shadow p-4" style="background-color: #fee; border: 1px solid #fcc;">
        <p style="color: #c00;">{{ session('error') }}</p>
    </div>
    @endif

    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Purchase Order Details</h3>
        
        <form method="POST" action="{{ route('purchase-orders.store') }}" id="poForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <x-input-label for="customer_id" :value="__('Customer Name')" />
                        <a href="{{ route('customers.create') }}" target="_blank" class="text-xs font-medium hover:opacity-80 flex items-center gap-1" style="color: #6bc94f;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Create New Customer
                        </a>
                    </div>
                    <select id="customer_id" name="customer_id" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} ({{ $customer->email }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="expected_delivery_date" :value="__('Expected Delivery Date')" />
                    <x-text-input id="expected_delivery_date" class="block mt-1 w-full" type="date" name="expected_delivery_date" :value="old('expected_delivery_date')" required />
                    <x-input-error :messages="$errors->get('expected_delivery_date')" class="mt-2" />
                </div>
            </div>

            <!-- Products Table -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold font-amaranth" style="color: #000000;">Products</h3>
                    <button type="button" id="addProduct" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="background-color: #6bc94f; color: #ffffff;">Add Product</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full" style="border: 1px solid #6bc94f;">
                        <thead>
                            <tr style="background-color: rgba(107, 201, 79, 0.1);">
                                <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Product Name</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Quantity</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Unit Price</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Total</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold font-amaranth" style="color: #000000; border-bottom: 1px solid #6bc94f;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            <!-- Products will be added here dynamically -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-sm font-semibold font-amaranth" style="color: #000000; border-top: 2px solid #6bc94f;">Grand Total:</td>
                                <td class="px-4 py-3 text-left text-sm font-semibold font-amaranth" id="grandTotal" style="color: #000000; border-top: 2px solid #6bc94f;">₹0.00</td>
                                <td class="px-4 py-3" style="border-top: 2px solid #6bc94f;"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <x-primary-button>Submit</x-primary-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Refresh customer dropdown when window regains focus (after creating customer in new tab)
window.addEventListener('focus', function() {
    // Check if we should refresh customer list
    const shouldRefresh = sessionStorage.getItem('refreshCustomerList');
    if (shouldRefresh === 'true') {
        location.reload();
        sessionStorage.removeItem('refreshCustomerList');
    }
});

// Set flag when clicking create customer link
document.addEventListener('DOMContentLoaded', function() {
    const createCustomerLink = document.querySelector('a[href*="customers.create"]');
    if (createCustomerLink) {
        createCustomerLink.addEventListener('click', function() {
            sessionStorage.setItem('refreshCustomerList', 'true');
        });
    }
});

// Products data from server
const productsData = @json($productsData);

let productIndex = 0;

function getProductById(id) {
    return productsData.find(p => p.id == id);
}

document.getElementById('addProduct').addEventListener('click', function() {
    const tbody = document.getElementById('productsTableBody');
    const row = document.createElement('tr');
    row.className = 'product-row';
    const currentIndex = productIndex;
    row.innerHTML = `
        <td class="px-4 py-3" style="border-bottom: 1px solid #6bc94f;">
            <select name="products[${currentIndex}][product_id]" class="product-select w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" data-index="${currentIndex}">
                <option value="">Search and select product...</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}" data-sku="{{ $product->sku }}" data-price="{{ $product->sale_price ?? $product->regular_price }}" data-name="{{ $product->name }}">
                    {{ $product->name }} - ₹{{ number_format($product->sale_price ?? $product->regular_price, 2) }}
                </option>
                @endforeach
            </select>
            <input type="hidden" name="products[${currentIndex}][product_name]" class="product-name-input" />
            <input type="hidden" name="products[${currentIndex}][product_sku]" class="product-sku-input" />
        </td>
        <td class="px-4 py-3" style="border-bottom: 1px solid #6bc94f;">
            <input type="number" name="products[${currentIndex}][quantity]" min="1" value="1" class="quantity-input w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required placeholder="Enter quantity" />
        </td>
        <td class="px-4 py-3" style="border-bottom: 1px solid #6bc94f;">
            <input type="number" name="products[${currentIndex}][unit_price]" step="0.01" min="0" class="price-input w-full rounded-md shadow-sm focus:outline-none px-3 py-2" style="border-color: #6bc94f; color: #000000; background-color: #f3f4f6;" readonly required placeholder="Price will appear here" />
        </td>
        <td class="px-4 py-3 total-cell" style="border-bottom: 1px solid #6bc94f; color: #000000;">₹0.00</td>
        <td class="px-4 py-3" style="border-bottom: 1px solid #6bc94f;">
            <button type="button" class="remove-product px-2 py-1 rounded text-sm hover:opacity-80" style="background-color: #dc2626; color: #ffffff;">Remove</button>
        </td>
    `;
    tbody.appendChild(row);
    
    // Initialize Select2 for product dropdown
    const productSelect = row.querySelector('.product-select');
    $(productSelect).select2({
        placeholder: 'Search and select product...',
        allowClear: true,
        width: '100%',
        theme: 'default',
        minimumResultsForSearch: 0
    });
    
    // Style Select2
    $(productSelect).next('.select2-container').find('.select2-selection').css({
        'border-color': '#6bc94f',
        'border-radius': '0.375rem',
        'min-height': '38px'
    });
    
    // Handle product selection
    $(productSelect).on('select2:select', function(e) {
        const selectedOption = $(this).find('option:selected');
        const productId = selectedOption.val();
        const productSku = selectedOption.data('sku');
        const productPrice = parseFloat(selectedOption.data('price')) || 0;
        const productName = selectedOption.data('name');
        
        const row = $(this).closest('tr');
        const quantityInput = row.find('.quantity-input');
        const priceInput = row.find('.price-input');
        const totalCell = row.find('.total-cell');
        
        // Fill all fields immediately
        row.find('.product-sku-input').val(productSku);
        row.find('.product-name-input').val(productName);
        priceInput.val(productPrice.toFixed(2)).css('background-color', '#f3f4f6');
        
        // Set default quantity to 1 if empty
        if (!quantityInput.val() || quantityInput.val() == '0' || quantityInput.val() == '') {
            quantityInput.val(1);
        }
        
        // Calculate row total immediately
        const quantity = parseFloat(quantityInput.val()) || 0;
        const price = parseFloat(priceInput.val()) || 0;
        const total = quantity * price;
        const totalText = '₹' + total.toFixed(2);
        
        // Update total cell using both jQuery and vanilla JS for compatibility
        totalCell.text(totalText);
        const totalCellDom = row[0] ? row[0].querySelector('.total-cell') : null;
        if (totalCellDom) {
            totalCellDom.textContent = totalText;
        }
        
        // Update grand total immediately
        calculateGrandTotal();
        
        // Focus on quantity field for user to enter quantity
        setTimeout(function() {
            quantityInput.focus();
        }, 100);
    });
    
    // Handle product deselection (clear fields)
    $(productSelect).on('select2:clear', function(e) {
        const row = $(this).closest('tr');
        row.find('.product-sku-input').val('');
        row.find('.product-name-input').val('');
        row.find('.price-input').val('').css('background-color', '#ffffff');
        row.find('.quantity-input').val('');
        row.find('.total-cell').text('₹0.00');
        calculateGrandTotal();
    });
    
    // Add event listeners for calculation
    const quantityInput = row.querySelector('.quantity-input');
    const priceInput = row.querySelector('.price-input');
    const totalCell = row.querySelector('.total-cell');
    
    function calculateRowTotal() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;
        totalCell.textContent = '₹' + total.toFixed(2);
        calculateGrandTotal();
    }
    
    // Only quantity can be changed, price is fixed from inventory
    quantityInput.addEventListener('input', calculateRowTotal);
    
    // Disable price input editing (it's fixed from inventory)
    priceInput.addEventListener('keydown', function(e) {
        e.preventDefault();
        return false;
    });
    
    priceInput.addEventListener('paste', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Remove button
    row.querySelector('.remove-product').addEventListener('click', function() {
        // Destroy Select2 before removing
        $(row).find('.product-select').select2('destroy');
        row.remove();
        calculateGrandTotal();
    });
    
    productIndex++;
});

function calculateGrandTotal() {
    const rows = document.querySelectorAll('.product-row');
    let grandTotal = 0;
    rows.forEach(row => {
        const totalCell = row.querySelector('.total-cell');
        if (totalCell) {
            const totalText = totalCell.textContent || totalCell.innerText || '₹0.00';
            const total = parseFloat(totalText.replace('₹', '').replace(',', '')) || 0;
            grandTotal += total;
        }
    });
    const grandTotalElement = document.getElementById('grandTotal');
    if (grandTotalElement) {
        grandTotalElement.textContent = '₹' + grandTotal.toFixed(2);
    }
}

// Add first product row on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('addProduct').click();
});
</script>
@endpush
@endsection

