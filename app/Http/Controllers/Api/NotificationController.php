<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Report;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'booking_requests' => Booking::with(['listing', 'renter'])
                ->where('host_id', $user->id)
                ->where('status', 'pending')
                ->latest()
                ->limit(20)
                ->get(),
            'payment_alerts' => Booking::with('listing')
                ->where('renter_id', $user->id)
                ->where('status', 'approved')
                ->where('payment_status', 'pending')
                ->latest()
                ->limit(20)
                ->get(),
            'unread_messages' => Message::with(['sender', 'listing'])
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->latest()
                ->limit(20)
                ->get(),
            'open_reports' => Report::with(['listing', 'booking'])
                ->where('reporter_id', $user->id)
                ->whereIn('status', ['open', 'under_review'])
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }
}
