@extends('layouts.dashboard')

@section('title', 'Import Products')
@section('page-title', 'Import Products')

@section('content')
<div class="space-y-6">
    <div class="rounded-lg shadow p-6" style="background-color: #ffffff; border: 1px solid #6bc94f;">
        <h3 class="text-lg font-semibold font-amaranth mb-4" style="color: #000000;">Import Products from CSV</h3>
        
        <div class="mb-6 p-4 rounded-lg" style="background-color: rgba(107, 201, 79, 0.1);">
            <h4 class="font-semibold mb-2" style="color: #000000;">Instructions:</h4>
            <ul class="list-disc list-inside space-y-1 text-sm" style="color: #000000;">
                <li>Supports WooCommerce CSV export format</li>
                <li>CSV file should be UTF-8 encoded</li>
                <li>First row should contain headers</li>
                <li>Required columns: Name, Type, SKU, Description, Regular price</li>
                <li>Optional columns: Sale price, Categories, Images, Attributes</li>
                <li>Product Type: "simple", "variable", or "variation" (variations are skipped)</li>
                <li>If SKU exists, product will be updated; otherwise, new product will be created</li>
                <li>Categories will be created automatically if they don't exist</li>
                <li>Images will be downloaded from URLs if provided</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('admin.products.import.store') }}" enctype="multipart/form-data" id="importForm">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <x-input-label for="file" :value="__('CSV File')" />
                    <input type="file" id="file" name="file" accept=".csv,.txt" class="block mt-1 w-full rounded-md shadow-sm focus:outline-none" style="border-color: #6bc94f; color: #000000; background-color: #ffffff;" required>
                    <p class="mt-1 text-xs" style="color: #666;">Maximum file size: 10MB. Accepted formats: CSV, TXT</p>
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">Cancel</a>
                <a href="{{ route('admin.products.template.download') }}" class="px-4 py-2 rounded-md text-sm font-medium hover:opacity-80" style="border: 1px solid #6bc94f; color: #000000;">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download Template
                </a>
                <button type="submit" id="importBtn" class="px-4 py-2 rounded-md text-sm font-medium text-white hover:opacity-90 transition-all" style="background-color: #6bc94f;">
                    <span id="importText">Import Products</span>
                    <svg id="importSpinner" class="hidden w-4 h-4 inline ml-2 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>

        @if(session('errors') && count(session('errors')) > 0)
        <div class="mt-6 p-4 rounded-lg" style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444;">
            <h4 class="font-semibold mb-2" style="color: #ef4444;">Import Errors:</h4>
            <ul class="list-disc list-inside space-y-1 text-sm" style="color: #000000;">
                @foreach(session('errors') as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>

<!-- Import Loading Overlay -->
<div id="importLoadingOverlay" class="loading-overlay">
    <div class="loading-content">
        <svg class="animate-spin h-12 w-12 mx-auto mb-4" style="color: #6bc94f;" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <h3 class="text-lg font-semibold mb-2" style="color: #000000;">Importing Products</h3>
        <p class="text-sm mb-4" style="color: #666;">Please wait while we process your CSV file...</p>
        <div class="progress-bar-container">
            <div id="importProgressBar" class="progress-bar"></div>
        </div>
        <p id="importStatus" class="text-xs mt-2" style="color: #666;">Uploading file...</p>
    </div>
</div>
@endsection

@push('styles')
<style>
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    
    .loading-overlay.active {
        display: flex;
    }
    
    .loading-content {
        background: white;
        padding: 2rem;
        border-radius: 0.5rem;
        text-align: center;
        min-width: 300px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .progress-bar-container {
        width: 100%;
        height: 8px;
        background-color: rgba(107, 201, 79, 0.2);
        border-radius: 4px;
        overflow: hidden;
        margin-top: 1rem;
    }
    
    .progress-bar {
        height: 100%;
        background: linear-gradient(135deg, #6bc94f 0%, #5ab83d 100%);
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 4px;
    }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('importForm').addEventListener('submit', function(e) {
    const importBtn = document.getElementById('importBtn');
    const importText = document.getElementById('importText');
    const importSpinner = document.getElementById('importSpinner');
    const loadingOverlay = document.getElementById('importLoadingOverlay');
    const progressBar = document.getElementById('importProgressBar');
    const importStatus = document.getElementById('importStatus');
    
    // Show loading state
    importBtn.disabled = true;
    importSpinner.classList.remove('hidden');
    importText.textContent = 'Importing...';
    loadingOverlay.classList.add('active');
    
    // Simulate progress during upload
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += 5;
        if (progress <= 80) {
            progressBar.style.width = progress + '%';
            if (progress < 30) {
                importStatus.textContent = 'Uploading file...';
            } else if (progress < 60) {
                importStatus.textContent = 'Processing CSV data...';
            } else {
                importStatus.textContent = 'Importing products...';
            }
        }
    }, 300);
    
    // Continue with form submission
    // Progress will continue until page reloads
    setTimeout(() => {
        if (progress < 100) {
            progressBar.style.width = '90%';
            importStatus.textContent = 'Finalizing import...';
        }
    }, 5000);
});
</script>
@endpush

