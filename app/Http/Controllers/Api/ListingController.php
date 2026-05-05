<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['category', 'subCategory', 'host'])
            ->where('status', 'approved');

        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category)->orWhere('id', $category);
            });
        }

        if ($request->filled('city')) {
            $query->where('location_city', 'like', '%'.$request->city.'%');
        }

        if ($request->filled('min_price')) {
            $query->where('price_per_day', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', $request->max_price);
        }

        switch ($request->get('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('price_per_day');
                break;
            case 'price_high':
                $query->orderByDesc('price_per_day');
                break;
            default:
                $query->latest();
        }

        return response()->json($query->paginate($request->integer('limit', 20)));
    }

    public function featured()
    {
        // Prefer date-based featured_listings table (paid feature periods)
        $listings = Listing::with(['category', 'host'])
            ->where('status', 'approved')
            ->currentlyFeatured()
            ->limit(10)
            ->get();

        // Fall back to the boolean flag if no active paid features exist
        if ($listings->isEmpty()) {
            $listings = Listing::with(['category', 'host'])
                ->where('status', 'approved')
                ->where('is_featured', true)
                ->limit(10)
                ->get();
        }

        return response()->json([
            'data' => $listings,
        ]);
    }

    public function show($id)
    {
        $listing = Listing::with(['category', 'subCategory', 'host', 'reviews.reviewer', 'availabilities'])
            ->where('status', 'approved')
            ->findOrFail($id);

        return response()->json([
            'data' => $listing,
        ]);
    }

    public function reviews($id, Request $request)
    {
        $listing = Listing::where('status', 'approved')->findOrFail($id);

        return response()->json(
            $listing->reviews()->with('reviewer')->latest()->paginate($request->integer('limit', 20))
        );
    }

    public function availability($id, Request $request)
    {
        $listing = Listing::where('status', 'approved')->findOrFail($id);

        return response()->json(
            $listing->availabilities()->orderBy('date')->paginate($request->integer('limit', 60))
        );
    }

    public function store(Request $request)
    {
        $minPrice = config('rentals.min_price_per_day', 1);

        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'category_id'      => 'required|exists:categories,id',
            'sub_category_id'  => 'nullable|exists:sub_categories,id',
            'price_per_day'    => "required|numeric|min:{$minPrice}",
            'price_per_week'   => "nullable|numeric|min:{$minPrice}",
            'price_per_month'  => "nullable|numeric|min:{$minPrice}",
            'security_deposit' => 'nullable|numeric|min:0',
            'location_city'    => 'required|string|max:255',
            'location_tehsil'  => 'nullable|string|max:255',
            'images'           => 'required|array',
            'images.*'         => 'image|max:5120',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
        }

        $listing = Listing::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price_per_day' => $request->price_per_day,
            'price_per_week' => $request->price_per_week,
            'price_per_month' => $request->price_per_month,
            'security_deposit' => $request->security_deposit,
            'location_city' => $request->location_city,
            'location_tehsil' => $request->location_tehsil,
            'images' => $imagePaths,
            'status' => 'pending',
        ]);

        return response()->json([
            'data' => $listing,
            'message' => 'Listing created successfully and pending approval.',
        ]);
    }

    public function myListings(Request $request)
    {
        return response()->json(
            Listing::where('user_id', $request->user()->id)
                ->latest()
                ->paginate($request->integer('limit', 20))
        );
    }

    public function update(Request $request, $id)
    {
        $listing = Listing::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'price_per_day' => 'sometimes|numeric',
            'price_per_week' => 'nullable|numeric',
            'price_per_month' => 'nullable|numeric',
            'security_deposit' => 'nullable|numeric',
            'location_city' => 'sometimes|string|max:255',
            'location_tehsil' => 'nullable|string|max:255',
            'location_area' => 'nullable|string|max:255',
            'status' => ['sometimes', Rule::in(['draft', 'inactive'])],
        ]);

        $listing->update($validated);

        return response()->json([
            'data' => $listing->fresh(['category', 'subCategory', 'host']),
            'message' => 'Listing updated successfully.',
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $listing = Listing::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        foreach (($listing->images ?? []) as $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        $listing->delete();

        return response()->json([
            'message' => 'Listing deleted successfully.',
        ]);
    }

    public function updateAvailability(Request $request, $id)
    {
        $listing = Listing::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $maxDays = config('rentals.max_availability_days', 365);

        $request->validate([
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'is_available' => 'required|boolean',
            'note'         => 'nullable|string|max:255',
        ]);

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);

        abort_if(
            $start->diffInDays($end) > $maxDays,
            422,
            "Date range cannot exceed {$maxDays} days."
        );

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            ListingAvailability::updateOrCreate(
                [
                    'listing_id' => $listing->id,
                    'date'       => $date->toDateString(),
                ],
                [
                    'is_available' => $request->boolean('is_available'),
                    'note'         => $request->note,
                ]
            );
        }

        return response()->json(['message' => 'Availability updated']);
    }
}
