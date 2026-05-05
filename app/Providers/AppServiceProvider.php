<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Listing;
use App\Models\Report;
use App\Policies\BookingPolicy;
use App\Policies\ListingPolicy;
use App\Policies\ReportPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Listing::class, ListingPolicy::class);
        Gate::policy(Booking::class, BookingPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
    }
}
