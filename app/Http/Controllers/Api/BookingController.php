<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Listing;
use App\Models\Payment;
use App\Notifications\BookingApproved;
use App\Notifications\BookingRequestReceived;
use App\Notifications\PaymentConfirmed;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $listing = Listing::where('status', 'approved')->findOrFail($request->listing_id);
        abort_if((int) $listing->user_id === (int) $request->user()->id, 422, 'You cannot book your own listing.');

        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);
        abort_if($start->isPast() && ! $start->isToday(), 422, 'Start date must be today or later.');

        $hasBlockedDates = $listing->availabilities()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('is_available', false)
            ->exists();
        abort_if($hasBlockedDates, 422, 'Selected dates are not available.');

        // Wrap overlap check + insert in a transaction with a lock to prevent race conditions
        $booking = DB::transaction(function () use ($request, $listing, $start, $end) {
            $hasOverlap = Booking::query()
                ->where('listing_id', $listing->id)
                ->whereIn('status', ['pending', 'approved', 'active'])
                ->whereDate('start_date', '<=', $end->toDateString())
                ->whereDate('end_date', '>=', $start->toDateString())
                ->lockForUpdate()
                ->exists();

            abort_if($hasOverlap, 422, 'This listing already has a booking for those dates.');

            $days            = $start->diffInDays($end) + 1;
            $listingAmount   = round($days * (float) $listing->price_per_day, 2);
            $commissionRate  = config('rentals.commission_rate', 0.12);
            $commissionAmount = round($listingAmount * $commissionRate, 2);
            $total           = $listingAmount + $commissionAmount;

            return Booking::create([
                'listing_id'       => $listing->id,
                'renter_id'        => $request->user()->id,
                'host_id'          => $listing->user_id,
                'start_date'       => $request->start_date,
                'end_date'         => $request->end_date,
                'listing_amount'   => $listingAmount,
                'commission_amount' => $commissionAmount,
                'delivery_fee'     => 0,
                'total_amount'     => $total,
                'status'           => 'pending',
                'payment_status'   => 'pending',
            ]);
        });

        $booking->load(['listing', 'renter', 'host']);
        $booking->host?->notify(new BookingRequestReceived($booking));

        return response()->json([
            'data'    => $booking,
            'message' => 'Booking request sent to host.',
        ], 201);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'as_renter' => Booking::with('listing')
                ->where('renter_id', $user->id)
                ->latest()
                ->paginate(20),
            'as_host' => Booking::with('listing')
                ->where('host_id', $user->id)
                ->latest()
                ->paginate(20),
        ]);
    }

    public function show(Request $request, $id)
    {
        $booking = Booking::with(['listing', 'renter', 'host', 'handoverProofs'])->findOrFail($id);

        // Use the BookingPolicy consistently
        $this->authorize('view', $booking);

        return response()->json(['data' => $booking]);
    }

    public function approve(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('host_id', $request->user()->id)
            ->firstOrFail();
        abort_unless($booking->status === 'pending', 422, 'Booking is not pending.');

        $booking->update(['status' => 'approved']);
        $booking->load(['listing', 'renter', 'host']);
        $booking->renter?->notify(new BookingApproved($booking));

        return response()->json(['message' => 'Booking approved.']);
    }

    public function reject(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('host_id', $request->user()->id)
            ->firstOrFail();
        abort_unless(in_array($booking->status, ['pending', 'approved'], true), 422, 'Booking cannot be rejected.');

        $booking->update([
            'status'         => 'rejected',
            'payment_status' => 'failed',
        ]);

        return response()->json(['message' => 'Booking rejected.']);
    }

    public function pay(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('renter_id', $request->user()->id)
            ->firstOrFail();
        abort_unless(
            $booking->status === 'approved' && $booking->payment_status === 'pending',
            422,
            'Booking is not ready for payment.'
        );

        $request->validate([
            'gateway' => 'required|in:jazzcash,easypaisa,bank-transfer',
        ]);

        // NOTE: Payment gateway integration is pending.
        // Currently creates a payment record with status 'pending' awaiting manual/webhook confirmation.
        Payment::query()->create([
            'booking_id'     => $booking->id,
            'amount'         => $booking->total_amount,
            'gateway'        => $request->gateway,
            'transaction_id' => 'PENDING-'.strtoupper(str()->random(10)),
            'status'         => 'pending',
            'payload'        => ['mode' => 'awaiting-gateway'],
            'paid_at'        => null,
        ]);

        // Booking stays in 'approved' / payment_status 'pending' until gateway confirms
        return response()->json([
            'message' => 'Payment initiated. Your booking will be activated once payment is confirmed.',
        ]);
    }

    public function complete(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('host_id', $request->user()->id)
            ->firstOrFail();
        abort_unless(
            $booking->status === 'active' && $booking->payment_status === 'paid',
            422,
            'Booking cannot be completed yet.'
        );

        $booking->update(['status' => 'completed']);

        return response()->json(['message' => 'Booking marked as completed.']);
    }
}
