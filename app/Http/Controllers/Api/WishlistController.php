<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * GET /api/wishlist
     */
    public function index(Request $request)
    {
        $listings = $request->user()->savedListings()->with(['category', 'host'])->get();

        return response()->json(['data' => $listings]);
    }

    /**
     * POST /api/wishlist/:id
     */
    public function toggle(Request $request, $id)
    {
        $user = $request->user();
        $listing = Listing::findOrFail($id);

        if ($user->savedListings()->where('listing_id', $listing->id)->exists()) {
            $user->savedListings()->detach($listing->id);
            $saved = false;
        } else {
            $user->savedListings()->attach($listing->id);
            $saved = true;
        }

        return response()->json(['saved' => $saved]);
    }
}
