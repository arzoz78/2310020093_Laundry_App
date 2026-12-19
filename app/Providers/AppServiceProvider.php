<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // Policy/Gate sesuai modul
        \Illuminate\Support\Facades\Gate::define('orders.view', fn ($user) => $user->is_active);
        \Illuminate\Support\Facades\Gate::define('orders.create', fn ($user) => $user->is_active);
        \Illuminate\Support\Facades\Gate::define('orders.cancel', fn ($user) => in_array($user->role?->name, ['owner', 'admin_cabang', 'kasir']));
        \Illuminate\Support\Facades\Gate::define('payments.create', fn ($user) => in_array($user->role?->name, ['owner', 'admin_cabang', 'kasir', 'keuangan']));
        \Illuminate\Support\Facades\Gate::define('reports.export', fn ($user) => in_array($user->role?->name, ['owner', 'admin_cabang', 'keuangan']));
        \Illuminate\Support\Facades\Gate::define('users.manage', fn ($user) => $user->isOwner() || $user->role?->name === 'admin_cabang');
    }
}
