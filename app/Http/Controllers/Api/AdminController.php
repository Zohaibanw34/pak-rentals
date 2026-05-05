<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Listing;
use App\Models\Payment;
use App\Models\Report;
use App\Models\User;
use App\Services\RevenueStatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function stats(RevenueStatsService $revenueStats)
    {
        $revenue = $revenueStats->getStats();

        $now = now();
        $startOfThisMonth = $now->copy()->startOfMonth();

        $topCategories = DB::table('listings')
            ->join('categories', 'categories.id', '=', 'listings.category_id')
            ->selectRaw('categories.name as name, count(listings.id) as listings_count')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('listings_count')
            ->limit(5)
            ->get();

        return response()->json([
            'total_users'         => User::count(),
            'total_listings'      => Listing::count(),
            'total_bookings'      => Booking::count(),
            'total_revenue'       => $revenue['paid_revenue'],
            'paid_revenue'        => $revenue['paid_revenue'],
            'revenue_this_month'  => $revenue['revenue_this_month'],
            'revenue_last_month'  => $revenue['revenue_last_month'],
            'revenue_growth'      => $revenue['revenue_growth'],
            'pending_listings'    => Listing::where('status', 'pending')->count(),
            'verified_users'      => User::whereNotNull('verified_at')->count(),
            'new_users_this_month' => User::where('created_at', '>=', $startOfThisMonth)->count(),
            'top_categories'      => $topCategories,
        ]);
    }

    public function getUsers()
    {
        return response()->json(
            User::with('roles')
                ->withCount(['bookingsAsRenter', 'listings'])
                ->latest()
                ->paginate(20)
        );
    }

    public function toggleVerify($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'verified_at' => $user->verified_at ? null : now(),
        ]);

        return response()->json([
            'message'    => 'User verification toggled.',
            'verified_at' => $user->verified_at,
        ]);
    }

    public function setRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:user,moderator,admin']);

        $user = User::findOrFail($id);

        // Prevent self-demotion via API as well
        abort_if(
            (int) $user->id === (int) auth()->id() && $request->role !== 'admin',
            403,
            'Cannot change your own role.'
        );

        $user->syncRoles([$request->role]);

        return response()->json(['message' => 'User role updated.']);
    }

    public function toggleSuspend($id)
    {
        $user = User::findOrFail($id);

        abort_if((int) $user->id === (int) auth()->id(), 403, 'Cannot suspend yourself.');

        $isSuspended = ! is_null($user->suspended_at);

        $user->forceFill([
            'suspended_at' => $isSuspended ? null : now(),
        ])->save();

        return response()->json([
            'message'      => $isSuspended ? 'User unsuspended.' : 'User suspended.',
            'suspended_at' => $user->suspended_at,
        ]);
    }

    public function getListings()
    {
        return response()->json(
            Listing::with(['host', 'category', 'subCategory'])
                ->latest()
                ->paginate(20)
        );
    }

    public function approveListing($id)
    {
        $listing = Listing::findOrFail($id);
        $listing->update(['status' => 'approved']);

        return response()->json(['message' => 'Listing approved.']);
    }

    public function rejectListing(Request $request, $id)
    {
        $listing = Listing::findOrFail($id);
        $listing->update([
            'status' => 'rejected',
            'meta'   => array_merge($listing->meta ?? [], ['rejection_reason' => $request->reason]),
        ]);

        return response()->json(['message' => 'Listing rejected.']);
    }

    public function getBookings()
    {
        return response()->json(
            Booking::with(['listing', 'renter', 'host'])->paginate(20)
        );
    }

    public function cancelBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status'         => 'cancelled',
            'payment_status' => $booking->payment_status === 'paid' ? 'refunded' : 'failed',
        ]);

        return response()->json(['message' => 'Booking cancelled.']);
    }

    public function refundBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status'         => 'cancelled',
            'payment_status' => 'refunded',
        ]);

        Payment::query()->updateOrCreate(
            [
                'booking_id' => $booking->id,
                'status'     => 'refunded',
            ],
            [
                'amount'         => $booking->total_amount,
                'gateway'        => 'admin',
                'transaction_id' => 'REFUND-'.$booking->id,
                'payload'        => ['source' => 'admin_api'],
                'paid_at'        => now(),
            ]
        );

        return response()->json(['message' => 'Booking refunded.']);
    }

    public function getReports()
    {
        return response()->json(
            Report::with(['reporter', 'booking', 'listing'])->paginate(20)
        );
    }

    public function updateReportStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status'     => 'required|in:under_review,resolved,rejected',
            'admin_note' => 'nullable|string|max:1000',
            'note'       => 'nullable|string|max:1000',
        ]);

        $report = Report::findOrFail($id);
        $report->update([
            'status'     => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? $validated['note'] ?? null,
        ]);

        return response()->json([
            'data'    => $report,
            'message' => 'Report status updated.',
        ]);
    }

    public function getPayouts()
    {
        return response()->json(
            Payment::with(['booking.listing', 'booking.host'])
                ->latest()
                ->paginate(20)
        );
    }
}
