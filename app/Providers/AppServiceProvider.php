<?php

namespace App\Providers;

use App\Http\Controllers\BarangayController;
use App\Models\ResidentRequest;
use App\Models\User;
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
        View::composer('layouts.app', function ($view): void {
            $view->with('webUpdateVersion', BarangayController::webUpdateVersion());
            $view->with('pendingResidentCount', User::where('role', 'resident')->where('is_approved', false)->count());
            $view->with('residentArchiveNotificationCount', ResidentRequest::whereNotNull('resident_archived_at')->whereNull('resident_archive_seen_at')->count());
        });
    }

}
