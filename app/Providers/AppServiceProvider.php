<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Services\DashboardService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.partials.sidebar', function ($view) {
            $view->with('recentAnnouncements', Announcement::where('published_at', '>=', now()->subDays(7))->count());
        });

        View::composer('layouts.partials.topbar', function ($view) {
            $notifications = app(NotificationService::class);

            $view->with([
                'academicYear' => app(DashboardService::class)->academicYear(),
                'recentNotifications' => $notifications->recent(),
                'unreadNotifications' => $notifications->unreadCount(),
            ]);
        });
    }
}