<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
// Language Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Inventory Management
    Route::prefix('inventory')->name('inventory.')->group(function () {
        // Public for Auth Users (View Only)
        Route::get('/', [InventoryController::class, 'index'])->name('index');

        // Admin Only (Manage Definitions)
        Route::middleware(['role:superadmin,admin'])->group(function () {
            Route::get('/create', [InventoryController::class, 'create'])->name('create');
            Route::post('/', [InventoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [InventoryController::class, 'edit'])->name('edit');
            Route::put('/{id}', [InventoryController::class, 'update'])->name('update');
            Route::delete('/{id}', [InventoryController::class, 'destroy'])->name('destroy');
        });

        // Show must be last to avoid catching 'create' as an ID
        Route::get('/{id}', [InventoryController::class, 'show'])->name('show');

        // Document Routes
        Route::post('/{id}/documents', [\App\Http\Controllers\DocumentController::class, 'store'])->name('documents.store');
        Route::delete('/documents/{id}', [\App\Http\Controllers\DocumentController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/{id}/download', [\App\Http\Controllers\DocumentController::class, 'download'])->name('documents.download');
    });

    // Blood Bank Routes
    Route::prefix('blood')->name('blood.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BloodBankController::class, 'index'])->name('index');
        
        Route::get('/donors', [\App\Http\Controllers\BloodBankController::class, 'donors'])->name('donors');
        Route::post('/donors', [\App\Http\Controllers\BloodBankController::class, 'storeDonor'])->name('donors.store');
        Route::put('/donors/{id}', [\App\Http\Controllers\BloodBankController::class, 'updateDonor'])->name('donors.update');
        Route::delete('/donors/{id}', [\App\Http\Controllers\BloodBankController::class, 'destroyDonor'])->name('donors.destroy');

        Route::get('/inventory', [\App\Http\Controllers\BloodBankController::class, 'inventory'])->name('inventory');
        Route::post('/inventory', [\App\Http\Controllers\BloodBankController::class, 'storeBag'])->name('inventory.store');
        Route::put('/inventory/{id}/status', [\App\Http\Controllers\BloodBankController::class, 'updateBagStatus'])->name('inventory.status');
    });

    // Department Routes
    Route::resource('departments', \App\Http\Controllers\DepartmentController::class)->except(['create', 'edit', 'show']);

    // Return Management Routes
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ReturnController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ReturnController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\ReturnController::class, 'store'])->name('store');
        
        // Admin Actions
        Route::middleware(['role:admin,superadmin'])->group(function () {
            Route::post('/{id}/approve', [\App\Http\Controllers\ReturnController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [\App\Http\Controllers\ReturnController::class, 'reject'])->name('reject');
        });
    });

    // Crisis Management Routes
    Route::prefix('crisis')->name('crisis.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CrisisController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\CrisisController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\CrisisController::class, 'store'])->name('store');
        
        Route::post('/{id}/resolve', [\App\Http\Controllers\CrisisController::class, 'resolve'])
            ->name('resolve')
            ->middleware('role:admin,superadmin');
    });

    // Timeline Route
    Route::get('/timeline', [\App\Http\Controllers\TimelineController::class, 'index'])->name('timeline.index');
    Route::get('/timeline/feed', [\App\Http\Controllers\TimelineController::class, 'feed'])->name('timeline.feed');

    // CMS Routes
    Route::prefix('cms')->name('cms.')->group(function () {
        Route::get('/', [\App\Http\Controllers\CmsPageController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\CmsPageController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\CmsPageController::class, 'store'])->name('store');
        Route::get('/{page}/edit', [\App\Http\Controllers\CmsPageController::class, 'edit'])->name('edit');
        Route::put('/{page}', [\App\Http\Controllers\CmsPageController::class, 'update'])->name('update');
        Route::delete('/{page}', [\App\Http\Controllers\CmsPageController::class, 'destroy'])->name('destroy');
    });
    // Public CMS Route (should be last to avoid conflicts)
    Route::get('/p/{slug}', [\App\Http\Controllers\CmsPageController::class, 'show'])->name('cms.show_public');

    // Message Routes
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [\App\Http\Controllers\MessageController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\MessageController::class, 'show'])->name('show');
        Route::post('/', [\App\Http\Controllers\MessageController::class, 'store'])->name('store');
        Route::get('/poll/{id}', [\App\Http\Controllers\MessageController::class, 'getNewMessages'])->name('poll');
    });

    // Notice Board Routes
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NoticeController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\NoticeController::class, 'store'])->name('store');
        Route::put('/{notice}', [\App\Http\Controllers\NoticeController::class, 'update'])->name('update');
        Route::delete('/{notice}', [\App\Http\Controllers\NoticeController::class, 'destroy'])->name('destroy');
        Route::post('/{notice}/toggle', [\App\Http\Controllers\NoticeController::class, 'toggleStatus'])->name('toggle');
    });

    // Supplier Rating Routes
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SupplierRatingController::class, 'list'])->name('index');
        Route::get('/{id}/ratings', [\App\Http\Controllers\SupplierRatingController::class, 'index'])->name('ratings');
        Route::post('/{id}/rate', [\App\Http\Controllers\SupplierRatingController::class, 'store'])->name('rate');
    });

    // Support & Settings Routes
    Route::get('/help', [\App\Http\Controllers\SupportController::class, 'help'])->name('support.help');
    
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/maintenance', [\App\Http\Controllers\SettingsController::class, 'toggleMaintenance'])
            ->name('settings.maintenance.toggle');
    });

    // Procurement Routes
    Route::prefix('procurement')->name('procurement.')->group(function () {
        // Staff Requisitions
        Route::get('/requisitions', [\App\Http\Controllers\ProcurementController::class, 'requisitions'])->name('requisitions.index');
        Route::get('/requisitions/create', [\App\Http\Controllers\ProcurementController::class, 'createRequisition'])->name('requisitions.create');
        Route::post('/requisitions', [\App\Http\Controllers\ProcurementController::class, 'storeRequisition'])->name('requisitions.store');
        
        // Admin Requisition Management
        Route::middleware(['role:admin,superadmin'])->group(function () {
            Route::get('/requisitions/manage', [\App\Http\Controllers\ProcurementController::class, 'manageRequisitions'])->name('requisitions.manage');
            Route::post('/requisitions/{id}/status', [\App\Http\Controllers\ProcurementController::class, 'updateRequisitionStatus'])->name('requisitions.update');
            
            // Purchase Orders
            Route::get('/orders', [\App\Http\Controllers\ProcurementController::class, 'indexOrders'])->name('orders.index');
            Route::get('/orders/create', [\App\Http\Controllers\ProcurementController::class, 'createOrder'])->name('orders.create');
            Route::post('/orders', [\App\Http\Controllers\ProcurementController::class, 'storeOrder'])->name('orders.store');
            Route::post('/orders/{id}/status', [\App\Http\Controllers\ProcurementController::class, 'updateOrderStatus'])->name('orders.status');
        });
    });
    
    // Stock Control (Add/Consume/Transfer)
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/add', [StockController::class, 'showAddForm'])->name('add.form');
        Route::post('/add', [StockController::class, 'add'])->name('add');
        Route::get('/consume', [StockController::class, 'showConsumeForm'])->name('consume.form');
        Route::post('/consume', [StockController::class, 'consume'])->name('consume');
        Route::get('/transfer', [StockController::class, 'showTransferForm'])->name('transfer.form');
        Route::post('/transfer', [StockController::class, 'transfer'])->name('transfer');
        Route::get('/transfers', [StockController::class, 'transfers'])->name('transfers');
        
        // Admin Approval Routes
        Route::middleware(['role:superadmin,admin'])->group(function () {
            Route::post('/transfer/{id}/approve', [StockController::class, 'approve'])->name('transfer.approve');
            Route::post('/transfer/{id}/reject', [StockController::class, 'reject'])->name('transfer.reject');
        });
    });
    
    // Alerts (Shortage & Expiry)
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
        Route::get('/shortage', [AlertController::class, 'shortage'])->name('shortage');
        Route::get('/expiry', [AlertController::class, 'expiry'])->name('expiry');
        
        // Settings -> Admin Only
        Route::post('/settings', [AlertController::class, 'updateSettings'])
            ->name('settings.update')
            ->middleware('role:superadmin,admin');
    });
    
    // User Management (Admin & SuperAdmin only)
    Route::middleware(['role:superadmin,admin'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });
    
    // Export Center - Admin Only
    Route::middleware(['role:superadmin,admin'])->prefix('export')->name('export.')->group(function () {
        Route::get('/', [ExportController::class, 'index'])->name('index');
        Route::post('/pdf', [ExportController::class, 'exportPDF'])->name('pdf');
        Route::post('/excel', [ExportController::class, 'exportExcel'])->name('excel');
        Route::post('/csv', [ExportController::class, 'exportCSV'])->name('csv');
    });
});
