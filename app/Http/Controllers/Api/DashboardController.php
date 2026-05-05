<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Report;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $myListings = Listing::with(['category', 'host'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        $myBookings = Booking::with('listing')
            ->where('renter_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        $hostRequests = Booking::with(['listing', 'renter'])
            ->where('host_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->latest()
            ->limit(8)
            ->get();

        $unreadMessagesCount = Message::where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'my_listings' => $myListings,
            'my_bookings' => $myBookings,
            'host_requests' => $hostRequests,
            'unread_count' => $unreadMessagesCount,
            'pending_payments_count' => Booking::where('renter_id', $user->id)
                ->where('status', 'approved')
                ->where('payment_status', 'pending')
                ->count(),
            'open_reports_count' => Report::where('reporter_id', $user->id)
                ->whereIn('status', ['open', 'under_review'])
                ->count(),
        ]);
    }
}
