<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\HandoverProof;
use Illuminate\Http\Request;

class HandoverController extends Controller
{
    public function index(Request $request, $bookingId)
    {
        $booking = Booking::with('handoverProofs.uploader')->findOrFail($bookingId);
        abort_unless(
            in_array($request->user()->id, [$booking->renter_id, $booking->host_id], true) || $request->user()->hasAnyRole(['admin', 'moderator']),
            403
        );

        $pickup = [
            'host' => $booking->handoverProofs->first(fn ($proof) => $proof->type === 'pickup' && $proof->role === 'host'),
            'renter' => $booking->handoverProofs->first(fn ($proof) => $proof->type === 'pickup' && $proof->role === 'renter'),
        ];

        $return = [
            'host' => $booking->handoverProofs->first(fn ($proof) => $proof->type === 'return' && $proof->role === 'host'),
            'renter' => $booking->handoverProofs->first(fn ($proof) => $proof->type === 'return' && $proof->role === 'renter'),
        ];

        return response()->json([
            'data' => [
                'pickup' => $pickup,
                'return' => $return,
                'all_submitted' => HandoverProof::bothSubmitted($booking->id, 'pickup')
                    && HandoverProof::bothSubmitted($booking->id, 'return'),
            ],
        ]);
    }

    public function store(Request $request, $bookingId)
    {
        $request->validate([
            'type' => 'required|in:pickup,return',
            'photos' => 'required|array',
            'photos.*' => 'image|max:5120',
            'note' => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($bookingId);
        abort_unless(
            in_array($request->user()->id, [$booking->renter_id, $booking->host_id], true) || $request->user()->hasAnyRole(['admin', 'moderator']),
            403
        );
        abort_unless(in_array($booking->status, ['active', 'completed'], true), 422, 'Booking is not ready for handover proof.');

        $imagePaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $image) {
                $imagePaths[] = $image->store('handovers', 'public');
            }
        }

        $role = $booking->host_id === $request->user()->id ? 'host' : 'renter';

        HandoverProof::query()
            ->where('booking_id', $booking->id)
            ->where('type', $request->type)
            ->where('role', $role)
            ->delete();

        $proof = HandoverProof::create([
            'booking_id' => $booking->id,
            'uploaded_by' => $request->user()->id,
            'type' => $request->type,
            'role' => $role,
            'photos' => $imagePaths,
            'note' => $request->note,
        ]);

        return response()->json([
            'data' => $proof,
            'message' => ucfirst($request->type).' proof uploaded.',
        ]);
    }

    public function finalize(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        abort_unless(
            in_array($request->user()->id, [$booking->renter_id, $booking->host_id], true) || $request->user()->hasAnyRole(['admin', 'moderator']),
            403
        );
        abort_unless(
            HandoverProof::bothSubmitted($booking->id, 'pickup') && HandoverProof::bothSubmitted($booking->id, 'return'),
            422,
            'Both host and renter must submit pickup and return proofs first.'
        );

        if ($booking->status === 'active') {
            $booking->update(['status' => 'completed']);
        }

        return response()->json([
            'data' => $booking->fresh(['handoverProofs']),
            'message' => 'Handover finalized.',
        ]);
    }
}
