<?php

namespace App\Providers;

use App\Models\Pengajuan;
use App\Policies\PengajuanPolicy;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        Gate::policy(Pengajuan::class, PengajuanPolicy::class);

        View::composer(['layouts.sidebar', 'layouts.desa'], function ($view) {
            $user = Auth::user();
            $notifications = collect();
            $unreadNotificationCount = 0;

            if ($user && Schema::hasTable('user_notifications')) {
                $notifications = UserNotification::query()
                    ->where('user_id', $user->id)
                    ->latest()
                    ->limit(6)
                    ->get();

                $unreadNotificationCount = UserNotification::query()
                    ->where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->count();
            }

            $view->with(compact('notifications', 'unreadNotificationCount'));
        });
    }
}
