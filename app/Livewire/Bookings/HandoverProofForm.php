<?php

namespace App\Livewire\Bookings;

use App\Models\Booking;
use App\Models\HandoverProof;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class HandoverProofForm extends Component
{
    use WithFileUploads;

    public Booking $booking;

    public string $type;     // 'pickup' or 'return'

    public string $roleSide; // 'host' or 'renter' — which panel this instance renders

    public $photos = [];

    public string $note = '';

    public bool $submitted = false;

    public function mount(Booking $booking, string $type, string $roleSide = 'host'): void
    {
        $this->booking = $booking;
        $this->type = $type;
        $this->roleSide = $roleSide;

        // Check if current user already submitted
        $this->submitted = HandoverProof::where('booking_id', $booking->id)
            ->where('uploaded_by', Auth::id())
            ->where('type', $type)
            ->exists();
    }

    public function submit(): void
    {
        $this->validate([
            'photos' => ['required', 'array', 'min:1', 'max:5'],
            'photos.*' => ['image', 'max:5120'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $isHost = $this->booking->host_id === $user->id;
        $isRenter = $this->booking->renter_id === $user->id;

        abort_unless($isHost || $isRenter, 403);

        // For return proof, booking must be active
        if ($this->type === 'return') {
            abort_unless($this->booking->status === 'active', 422);
        }

        // For pickup proof, booking must be active (paid)
        if ($this->type === 'pickup') {
            abort_unless($this->booking->status === 'active', 422);
        }

        $paths = [];
        foreach ($this->photos as $photo) {
            $paths[] = $photo->store('handover-proofs', 'public');
        }

        HandoverProof::create([
            'booking_id' => $this->booking->id,
            'uploaded_by' => $user->id,
            'type' => $this->type,
            'role' => $isHost ? 'host' : 'renter',
            'photos' => $paths,
            'note' => $this->note ?: null,
        ]);

        $this->submitted = true;
        $this->photos = [];
        $this->note = '';

        $this->dispatch('proof-submitted');
        session()->flash('success', ucfirst($this->type).' proof uploaded successfully.');
    }

    public function render()
    {
        $existingProofs = HandoverProof::where('booking_id', $this->booking->id)
            ->where('type', $this->type)
            ->with('uploader')
            ->get();

        // For the mirror layout: each panel shows its own role's proof
        $panelProof = $existingProofs->firstWhere('role', $this->roleSide);
        $myProof = $existingProofs->firstWhere('uploaded_by', Auth::id());
        $otherProof = $existingProofs->firstWhere('uploaded_by', '!=', Auth::id());

        // Can the current user submit for this panel's role?
        $user = Auth::user();
        $isHost = $user && $this->booking->host_id === $user->id;
        $isRenter = $user && $this->booking->renter_id === $user->id;
        $canSubmitHere = ($this->roleSide === 'host' && $isHost)
                      || ($this->roleSide === 'renter' && $isRenter);

        return view('livewire.bookings.handover-proof-form',
            compact('existingProofs', 'myProof', 'otherProof', 'panelProof', 'canSubmitHere'));
    }
}
