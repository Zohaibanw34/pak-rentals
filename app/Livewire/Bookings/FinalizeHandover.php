<?php

namespace App\Livewire\Bookings;

use App\Models\Booking;
use App\Models\HandoverProof;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FinalizeHandover extends Component
{
    public Booking $booking;

    public bool $allProofsSubmitted = false;

    public function mount(Booking $booking): void
    {
        $this->booking = $booking;
        $this->checkProofs();
    }

    public function checkProofs(): void
    {
        $proofs = HandoverProof::where('booking_id', $this->booking->id)->get();

        $hasPickupHost = $proofs->where('type', 'pickup')->where('role', 'host')->isNotEmpty();
        $hasPickupRenter = $proofs->where('type', 'pickup')->where('role', 'renter')->isNotEmpty();
        $hasReturnHost = $proofs->where('type', 'return')->where('role', 'host')->isNotEmpty();
        $hasReturnRenter = $proofs->where('type', 'return')->where('role', 'renter')->isNotEmpty();

        $this->allProofsSubmitted = $hasPickupHost && $hasPickupRenter && $hasReturnHost && $hasReturnRenter;
    }

    public function finalize(): void
    {
        $user = Auth::user();

        abort_unless(
            $user && ($this->booking->host_id === $user->id || $this->booking->renter_id === $user->id),
            403
        );

        $this->checkProofs();

        abort_unless($this->allProofsSubmitted, 422, 'All four proofs must be submitted before finalizing.');

        // Mark booking as completed
        $this->booking->update(['status' => 'completed']);

        $this->dispatch('handover-finalized');
    }

    public function render()
    {
        $this->checkProofs();

        return view('livewire.bookings.finalize-handover');
    }
}
