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
})->middleware(['auth', 'verified', 'permission:dashboard.view'])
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
    Route::middleware(['permission:customers.view'])->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->middleware('permission:customers.create')
            ->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])
            ->middleware('permission:customers.create')
            ->name('customers.store');

        Route::get('/customers/{customer}', [CustomerController::class, 'show'])
            ->middleware('permission:customers.detail')
            ->name('customers.show');

        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
            ->middleware('permission:customers.edit')
            ->name('customers.edit');

        Route::put('/customers/{customer}', [CustomerController::class, 'update'])
            ->middleware('permission:customers.edit')
            ->name('customers.update');

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
            ->middleware('permission:customers.delete')
            ->name('customers.destroy');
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


    // Testing
    Route::view('/larkon-test', 'larkon-test');

});

require __DIR__ . '/auth.php';