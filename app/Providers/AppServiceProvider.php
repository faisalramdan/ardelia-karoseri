<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\User;
use App\Models\Supplier;
use App\Observers\ActivityLogObserver;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Criteria;
use App\Models\Unit;
use App\Models\WebsiteSetting;
use App\Models\Pic;
use App\Models\Project;
use App\Models\LoginLog;
use App\View\Composers\MenuComposer;
use App\Models\JobOrder;
use App\Models\JobOrderDocument;
use App\Models\PermintaanPembelian;
use App\Models\PermintaanPembelianDetail;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Menu Composer
        View::composer(
            'layouts.partials.sidebar',
            MenuComposer::class
        );

        /*
        |--------------------------------------------------------------------------
        | LOGIN BERHASIL
        |--------------------------------------------------------------------------
        */
        Event::listen(Login::class, function (Login $event) {

            $log = LoginLog::create([
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
                'login_at' => now(),
            ]);

            // Simpan ID log ke session untuk keperluan logout
            request()->session()->put('login_log_id', $log->id);

        });

        /*
        |--------------------------------------------------------------------------
        | LOGIN GAGAL
        |--------------------------------------------------------------------------
        */
        Event::listen(Failed::class, function (Failed $event) {

            LoginLog::create([
                'user_id' => $event->user?->getAuthIdentifier(),
                'email' => $event->credentials['email'] ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
                'login_at' => now(),
            ]);

        });

        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */
        Event::listen(Logout::class, function (Logout $event) {

            $logId = request()->session()->get('login_log_id');

            if ($logId) {

                LoginLog::where('id', $logId)
                    ->where('user_id', $event->user->getAuthIdentifier())
                    ->where('status', 'success')
                    ->update([
                        'logout_at' => now(),
                    ]);

                request()->session()->forget('login_log_id');
            }

        });

        View::composer('layouts.partials.sidebar', function ($view) {
            $view->with(
                'websiteSetting',
                WebsiteSetting::first()
            );
        });

        //Activity Log Observer
        ActivityLog::observe(ActivityLogObserver::class);
        Item::observe(ActivityLogObserver::class);
        User::observe(ActivityLogObserver::class);
        Role::observe(ActivityLogObserver::class);
        Permission::observe(ActivityLogObserver::class);
        Criteria::observe(ActivityLogObserver::class);
        Unit::observe(ActivityLogObserver::class);
        WebsiteSetting::observe(ActivityLogObserver::class);
        Customer::observe(ActivityLogObserver::class);
        Supplier::observe(ActivityLogObserver::class);
        Pic::observe(ActivityLogObserver::class);
        // Activity Log Job Order
        JobOrder::observe(ActivityLogObserver::class);
        JobOrderDocument::observe(ActivityLogObserver::class);
        PermintaanPembelian::observe(ActivityLogObserver::class);
        PermintaanPembelianDetail::observe(ActivityLogObserver::class);
        PurchaseOrder::observe(ActivityLogObserver::class);
        PurchaseOrderDetail::observe(ActivityLogObserver::class);
    }
}
