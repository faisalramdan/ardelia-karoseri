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

    // Testing
    Route::view('/larkon-test', 'larkon-test');

});

require __DIR__ . '/auth.php';