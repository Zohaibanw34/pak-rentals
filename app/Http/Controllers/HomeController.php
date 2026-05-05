<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FeaturedListing;
use App\Models\Listing;
use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        if (! Schema::hasTable('categories') || ! Schema::hasTable('listings')) {
            return view('home', [
                'categories' => collect(),
                'featuredListings' => collect(),
                'stats' => [
                    'listings' => 0,
                    'renters' => 0,
                    'cities' => 0,
                    'reviews' => 0,
                ],
                'recentReviews' => collect(),
            ]);
        }

        // Featured listings
        $featuredIds = FeaturedListing::query()
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->pluck('listing_id');

        if ($featuredIds->isNotEmpty()) {
            $featuredListings = Listing::query()
                ->with(['category', 'host'])
                ->where('status', 'approved')
                ->whereIn('id', $featuredIds)
                ->limit(6)
                ->get();
        } else {
            $featuredListings = Listing::query()
                ->with(['category', 'host'])
                ->where('status', 'approved')
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(6)
                ->get();
        }

        // Real stats
        $stats = [
            'listings' => Listing::where('status', 'approved')->count(),
            'renters' => User::count(),
            'cities' => Listing::where('status', 'approved')->distinct('location_city')->count('location_city'),
            'reviews' => Review::count(),
        ];

        return view('home', [
            'categories' => Category::query()->where('is_active', true)->get(),
            'featuredListings' => $featuredListings,
            'stats' => $stats,
        ]);
    }
}
