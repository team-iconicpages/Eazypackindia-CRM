<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\EmployeeDashboardController;
use Illuminate\Support\Facades\Route;

// Redirect root based on authentication status
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        $role = $user->role;
        
        // Check if manager is pending approval
        if ($role === 'manager' && $user->status === 'pending') {
            return redirect()->route('waiting-approval');
        }
        
        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manager' => redirect()->route('manager.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
});

// Default dashboard (fallback)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Waiting for approval page (for pending managers)
    Route::get('/waiting-approval', function () {
        if (auth()->check() && auth()->user()->role === 'manager' && auth()->user()->status === 'pending') {
            return view('auth.waiting-approval');
        }
        return redirect()->route('login');
    })->name('waiting-approval');
});

// Reports Routes (accessible to all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management Routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    
    // Manager-Employee Assignment Routes
    Route::get('/manager-employees', [\App\Http\Controllers\Admin\ManagerEmployeeController::class, 'index'])->name('manager-employees.index');
    Route::post('/manager-employees/assign', [\App\Http\Controllers\Admin\ManagerEmployeeController::class, 'assign'])->name('manager-employees.assign');
    Route::post('/manager-employees/{employee}/unassign', [\App\Http\Controllers\Admin\ManagerEmployeeController::class, 'unassign'])->name('manager-employees.unassign');
    
    // Product Management Routes
    // Define export/import routes BEFORE resource route to avoid conflicts
    Route::get('/products/export', [\App\Http\Controllers\Admin\ProductController::class, 'export'])->name('products.export');
    Route::get('/products/import', [\App\Http\Controllers\Admin\ProductController::class, 'importForm'])->name('products.import');
    Route::post('/products/import', [\App\Http\Controllers\Admin\ProductController::class, 'import'])->name('products.import.store');
    Route::get('/products/template/download', [\App\Http\Controllers\Admin\ProductController::class, 'downloadTemplate'])->name('products.template.download');
    Route::delete('/products/bulk-delete', [\App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('attributes', \App\Http\Controllers\Admin\AttributeController::class);
    
    // Product Deletion Approval Routes
    Route::get('/product-deletions', [\App\Http\Controllers\Admin\ProductDeletionController::class, 'index'])->name('product-deletions.index');
    Route::post('/product-deletions/{id}/approve', [\App\Http\Controllers\Admin\ProductDeletionController::class, 'approve'])->name('product-deletions.approve');
    Route::post('/product-deletions/{id}/reject', [\App\Http\Controllers\Admin\ProductDeletionController::class, 'reject'])->name('product-deletions.reject');
    
    // Customer Management Routes
    Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customers.show');
    
    // Manager Approval Routes
    Route::get('/managers/approval', [\App\Http\Controllers\Admin\ManagerApprovalController::class, 'index'])->name('managers.approval');
    Route::post('/managers/{manager}/approve', [\App\Http\Controllers\Admin\ManagerApprovalController::class, 'approve'])->name('managers.approve');
    Route::post('/managers/{manager}/reject', [\App\Http\Controllers\Admin\ManagerApprovalController::class, 'reject'])->name('managers.reject');
    
    // Activity Logs Routes
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// Manager Routes
Route::middleware(['auth', 'manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/employee/{employee}/details', [ManagerDashboardController::class, 'getEmployeeDetails'])->name('employee.details');
    
    // Product Management Routes
    Route::get('/products/import', [\App\Http\Controllers\Manager\ProductController::class, 'importForm'])->name('products.import');
    Route::post('/products/import', [\App\Http\Controllers\Manager\ProductController::class, 'import'])->name('products.import.store');
    Route::delete('/products/bulk-delete', [\App\Http\Controllers\Manager\ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    Route::resource('products', \App\Http\Controllers\Manager\ProductController::class);
});

// Employee Routes
Route::middleware(['auth', 'employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
});

// Customer Routes (Only for Employees)
Route::middleware(['auth', 'employee'])->group(function () {
    Route::get('/customers', [\App\Http\Controllers\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [\App\Http\Controllers\CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [\App\Http\Controllers\CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [\App\Http\Controllers\CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [\App\Http\Controllers\CustomerController::class, 'edit'])->name('customers.edit');
    Route::patch('/customers/{customer}', [\App\Http\Controllers\CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [\App\Http\Controllers\CustomerController::class, 'destroy'])->name('customers.destroy');
});

// Purchase Order Routes (Only for Managers and Employees)
Route::middleware(['auth'])->group(function () {
    Route::get('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('/purchase-orders/create', [\App\Http\Controllers\PurchaseOrderController::class, 'create'])->name('purchase-orders.create');
    Route::post('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('/purchase-orders/{purchaseOrder}', [\App\Http\Controllers\PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
});

// Notification Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/all', [\App\Http\Controllers\NotificationController::class, 'viewAll'])->name('notifications.view-all');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Breeze authentication routes
require __DIR__.'/auth.php';
