<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'listing_id' => 'required|exists:listings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review = Review::create([
            'reviewer_id' => $request->user()->id,
            'booking_id' => $request->booking_id,
            'listing_id' => $request->listing_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'data' => $review,
            'message' => 'Review submitted successfully.',
        ]);
    }

    public function latest()
    {
        $reviews = Review::with(['reviewer', 'listing'])
            ->latest()
            ->limit(5)
            ->get();

        return response()->json(['data' => $reviews]);
    }
}
