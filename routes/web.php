<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\WebsiteSettingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PicController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\PermintaanPembelianController;
use App\Http\Controllers\PurchaseOrderController;

// Redirect halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'permission:dashboard.view'])
    ->name('dashboard');


// route groups
Route::middleware('auth')->group(function () {

    // Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');


    // Role Management
    Route::resource('roles', RoleController::class)
        ->middlewareFor('index', 'permission:roles.view')
        ->middlewareFor('create', 'permission:roles.create')
        ->middlewareFor('store', 'permission:roles.create')
        ->middlewareFor('show', 'permission:roles.detail')
        ->middlewareFor('edit', 'permission:roles.edit')
        ->middlewareFor('update', 'permission:roles.edit')
        ->middlewareFor('destroy', 'permission:roles.delete');


    // User Management
    Route::resource('users', UserController::class)
        ->middlewareFor('index', 'permission:users.view')
        ->middlewareFor('create', 'permission:users.create')
        ->middlewareFor('store', 'permission:users.create')
        ->middlewareFor('show', 'permission:users.detail')
        ->middlewareFor('edit', 'permission:users.edit')
        ->middlewareFor('update', 'permission:users.edit')
        ->middlewareFor('destroy', 'permission:users.delete');

    // Items / Barang
    Route::get('/items/export/excel', [ItemController::class, 'exportExcel'])
        ->middleware('permission:items.view')
        ->name('items.export.excel');

    Route::get('/items/export/pdf', [ItemController::class, 'exportPdf'])
        ->middleware('permission:items.view')
        ->name('items.export.pdf');

    // Generate Kode Barang Otomatis
    Route::get('/items/generate-sku', [ItemController::class, 'generateSku'])
        ->middleware('permission:items.create')
        ->name('items.generate-sku');

    // Resource Master Barang
    Route::resource('items', ItemController::class)
        ->middlewareFor('index', 'permission:items.view')
        ->middlewareFor('create', 'permission:items.create')
        ->middlewareFor('store', 'permission:items.create')
        ->middlewareFor('show', 'permission:items.detail')
        ->middlewareFor('edit', 'permission:items.edit')
        ->middlewareFor('update', 'permission:items.edit')
        ->middlewareFor('destroy', 'permission:items.delete');

    // Login Logs
    Route::get('/login-logs', [LoginLogController::class, 'index'])
        ->middleware('permission:login-logs.view')
        ->name('login-logs.index');

    Route::get('/login-logs/{loginLog}', [LoginLogController::class, 'show'])
        ->middleware('permission:login-logs.detail')
        ->name('login-logs.show');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('permission:activity-logs.view')
        ->name('activity-logs.index');

    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
        ->middleware('permission:activity-logs.detail')
        ->name('activity-logs.show');

    // Criteria Management
    Route::resource('criterias', CriteriaController::class);
    // Unit Management
    Route::resource('units', UnitController::class);

    // Website Setting
    Route::get('/website-settings', [WebsiteSettingController::class, 'index'])
        ->middleware('permission:website-settings.view')
        ->name('website-settings.index');

    Route::put('/website-settings', [WebsiteSettingController::class, 'update'])
        ->middleware('permission:website-settings.edit')
        ->name('website-settings.update');

    // Master Customer

    // ==========================================

    Route::prefix('customers')
        ->name('customers.')
        ->middleware('permission:customers.view')
        ->group(function () {

            // INDEX
            Route::get('/', [CustomerController::class, 'index'])
                ->name('index');

            // CREATE
            Route::get('/create', [CustomerController::class, 'create'])
                ->middleware('permission:customers.create')
                ->name('create');

            // STORE
            Route::post('/', [CustomerController::class, 'store'])
                ->middleware('permission:customers.create')
                ->name('store');

            // DETAIL
            Route::get('/{customer}', [CustomerController::class, 'show'])
                ->middleware('permission:customers.detail')
                ->name('show');

            // EDIT
            Route::get('/{customer}/edit', [CustomerController::class, 'edit'])
                ->middleware('permission:customers.edit')
                ->name('edit');

            // UPDATE
            Route::put('/{customer}', [CustomerController::class, 'update'])
                ->middleware('permission:customers.edit')
                ->name('update');

            // NONAKTIFKAN CUSTOMER
            Route::delete('/{customer}', [CustomerController::class, 'destroy'])
                ->middleware('permission:customers.delete')
                ->name('destroy');

            // AKTIFKAN KEMBALI CUSTOMER
            Route::patch('/{customer}/activate', [CustomerController::class, 'activate'])
                ->middleware('permission:customers.edit')
                ->name('activate');

        });



    Route::resource('suppliers', SupplierController::class)
        ->middlewareFor('index', 'permission:suppliers.view')
        ->middlewareFor(['create', 'store'], 'permission:suppliers.create')
        ->middlewareFor('show', 'permission:suppliers.detail')
        ->middlewareFor(['edit', 'update'], 'permission:suppliers.edit')
        ->middlewareFor('destroy', 'permission:suppliers.delete');

    // Master PIC
    Route::prefix('pics')->name('pics.')->group(function () {

        Route::get('/', [PicController::class, 'index'])
            ->middleware('permission:pics.view')
            ->name('index');

        Route::get('/create', [PicController::class, 'create'])
            ->middleware('permission:pics.create')
            ->name('create');

        Route::post('/', [PicController::class, 'store'])
            ->middleware('permission:pics.create')
            ->name('store');

        Route::get('/{pic}', [PicController::class, 'show'])
            ->middleware('permission:pics.detail')
            ->name('show');

        Route::get('/{pic}/edit', [PicController::class, 'edit'])
            ->middleware('permission:pics.edit')
            ->name('edit');

        Route::put('/{pic}', [PicController::class, 'update'])
            ->middleware('permission:pics.edit')
            ->name('update');

        Route::delete('/{pic}', [PicController::class, 'destroy'])
            ->middleware('permission:pics.delete')
            ->name('destroy');

        Route::patch('/{pic}/activate', [PicController::class, 'activate'])
            ->middleware('permission:pics.edit')
            ->name('activate');
    });

    // Master Project
    Route::prefix('projects')->name('projects.')->group(function () {

        // Daftar Project
        Route::get('/', [ProjectController::class, 'index'])
            ->middleware('permission:projects.view')
            ->name('index');

        // Tambah Project
        Route::get('/create', [ProjectController::class, 'create'])
            ->middleware('permission:projects.create')
            ->name('create');

        Route::post('/', [ProjectController::class, 'store'])
            ->middleware('permission:projects.create')
            ->name('store');

        // Detail Project
        Route::get('/{project}', [ProjectController::class, 'show'])
            ->middleware('permission:projects.detail')
            ->name('show');

        // Edit Project
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])
            ->middleware('permission:projects.edit')
            ->name('edit');

        Route::put('/{project}', [ProjectController::class, 'update'])
            ->middleware('permission:projects.edit')
            ->name('update');

        // Nonaktifkan Project
        Route::delete('/{project}', [ProjectController::class, 'destroy'])
            ->middleware('permission:projects.delete')
            ->name('destroy');

        // Aktifkan kembali Project
        Route::patch('/{project}/activate', [ProjectController::class, 'activate'])
            ->middleware('permission:projects.edit')
            ->name('activate');

    });


    // ==========================================
// JOB ORDER
// ==========================================

    Route::prefix('job-orders')
        ->name('job-orders.')
        ->controller(JobOrderController::class)
        ->group(function () {

            // ==========================================
            // INDEX JOB ORDER
            // ==========================================
    
            Route::get('/', 'index')
                ->middleware('permission:job-orders.view')
                ->name('index');

            // ==========================================
            // CREATE JOB ORDER
            // ==========================================
    
            Route::get('/create', 'create')
                ->middleware('permission:job-orders.create')
                ->name('create');

            // ==========================================
            // STORE JOB ORDER
            // ==========================================
    
            Route::post('/', 'store')
                ->middleware('permission:job-orders.create')
                ->name('store');

            // ==========================================
            // DETAIL JOB ORDER
            // ==========================================
    
            Route::get('/{jobOrder}', 'show')
                ->middleware('permission:job-orders.detail')
                ->whereNumber('jobOrder')
                ->name('show');

            // ==========================================
            // EDIT JOB ORDER
            // ==========================================
    
            Route::get('/{jobOrder}/edit', 'edit')
                ->middleware('permission:job-orders.edit')
                ->whereNumber('jobOrder')
                ->name('edit');

            // ==========================================
            // UPDATE JOB ORDER
            // ==========================================
    
            Route::match(
                ['put', 'patch'],
                '/{jobOrder}',
                'update'
            )
                ->middleware('permission:job-orders.edit')
                ->whereNumber('jobOrder')
                ->name('update');

            // ==========================================
            // COMPLETE JOB ORDER
            // ==========================================
    
            Route::patch('/{jobOrder}/complete', 'complete')
                ->middleware('permission:job-orders.complete')
                ->whereNumber('jobOrder')
                ->name('complete');

            // ==========================================
            // CANCEL JOB ORDER
            // ==========================================
    
            Route::patch('/{jobOrder}/cancel', 'cancel')
                ->middleware('permission:job-orders.cancel')
                ->whereNumber('jobOrder')
                ->name('cancel');

            // ==========================================
            // UPLOAD DOKUMEN
            // ==========================================
    
            Route::post(
                '/{jobOrder}/documents',
                'uploadDocuments'
            )
                ->middleware('permission:job-orders.edit')
                ->whereNumber('jobOrder')
                ->name('documents.store');

            // ==========================================
            // DOWNLOAD DOKUMEN
            // ==========================================
    
            Route::get(
                '/{jobOrder}/documents/{document}/download',
                'downloadDocument'
            )
                ->middleware('permission:job-orders.detail')
                ->whereNumber(['jobOrder', 'document'])
                ->name('documents.download');

            // ==========================================
            // DELETE DOKUMEN
            // ==========================================
    
            Route::delete(
                '/{jobOrder}/documents/{document}',
                'deleteDocument'
            )
                ->middleware('permission:job-orders.edit')
                ->whereNumber(['jobOrder', 'document'])
                ->name('documents.destroy');

            // ==========================================
            // PRINT JOB ORDER
            // ==========================================
    
            Route::get('/{jobOrder}/print', 'print')
                ->middleware('permission:job-orders.print')
                ->whereNumber('jobOrder')
                ->name('print');

        });
    // Permintaan Pembelian
    Route::prefix('permintaan-pembelian')
        ->name('permintaan-pembelian.')
        ->controller(PermintaanPembelianController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index')->middleware('permission:permintaan-pembelian.view');
            Route::get('/create', 'create')->name('create')->middleware('permission:permintaan-pembelian.create');
            Route::post('/', 'store')->name('store')->middleware('permission:permintaan-pembelian.create');
            Route::get('/{pp}', 'show')->name('show')->middleware('permission:permintaan-pembelian.detail');
            Route::get('/{pp}/edit', 'edit')->name('edit')->middleware('permission:permintaan-pembelian.edit');
            Route::put('/{pp}', 'update')->name('update')->middleware('permission:permintaan-pembelian.edit');
            Route::post('/{pp}/proses', 'proses')->name('proses')->middleware('permission:permintaan-pembelian.approval');
            Route::post('{pp}/batal', [PermintaanPembelianController::class, 'batal'])
                ->middleware('can:permintaan-pembelian.edit')
                ->name('batal');
            Route::get('/{pp}/print', 'print')->name('print')->middleware('permission:permintaan-pembelian.print');

        });

    // Purchase Order
    Route::prefix('purchase-orders')
        ->name('purchase-orders.')
        ->controller(\App\Http\Controllers\PurchaseOrderController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->middleware('permission:purchase-orders.view')
                ->name('index');

            Route::get('/create', 'create')
                ->middleware('permission:purchase-orders.create')
                ->name('create');

            Route::post('/', 'store')
                ->middleware('permission:purchase-orders.create')
                ->name('store');

            Route::get('/{purchaseOrder}', 'show')
                ->middleware('permission:purchase-orders.detail')
                ->whereNumber('purchaseOrder')
                ->name('show');

            Route::get('/{purchaseOrder}/edit', 'edit')
                ->middleware('permission:purchase-orders.edit')
                ->whereNumber('purchaseOrder')
                ->name('edit');

            Route::put('/{purchaseOrder}', 'update')
                ->middleware('permission:purchase-orders.edit')
                ->whereNumber('purchaseOrder')
                ->name('update');

            Route::post('/{purchaseOrder}/proses', 'proses')
                ->middleware('permission:purchase-orders.approval')
                ->whereNumber('purchaseOrder')
                ->name('proses');

            Route::get('/{purchaseOrder}/print', 'print')
                ->middleware('permission:purchase-orders.print')
                ->whereNumber('purchaseOrder')
                ->name('print');

            Route::post('/{purchaseOrder}/proses', [PurchaseOrderController::class, 'proses'])
                ->whereNumber('purchaseOrder')
                ->name('proses');
        });



    // Testing
    Route::view('/larkon-test', 'larkon-test');

});

require __DIR__ . '/auth.php';