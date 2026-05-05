<?php

namespace App\Livewire\Reviews;

use App\Models\Booking;
use App\Models\Listing;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SubmitReviewForm extends Component
{
    public Listing $listing;

    public int $rating = 0;

    public string $comment = '';

    // The eligible completed booking for the current user on this listing
    public ?Booking $eligibleBooking = null;

    // Whether the user already submitted a review
    public bool $alreadyReviewed = false;

    public bool $submitted = false;

    public function mount(Listing $listing): void
    {
        $this->listing = $listing;

        if (! Auth::check()) {
            return;
        }

        $userId = Auth::id();

        // Find a completed, paid booking by this user for this listing
        $this->eligibleBooking = Booking::query()
            ->where('listing_id', $listing->id)
            ->where('renter_id', $userId)
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->first();

        if ($this->eligibleBooking) {
            $this->alreadyReviewed = Review::query()
                ->where('booking_id', $this->eligibleBooking->id)
                ->where('reviewer_id', $userId)
                ->exists();
        }
    }

    public function setRating(int $rating): void
    {
        $this->rating = $rating;
    }

    public function submit(): void
    {
        $this->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $this->eligibleBooking || $this->alreadyReviewed) {
            return;
        }

        Review::query()->create([
            'booking_id' => $this->eligibleBooking->id,
            'reviewer_id' => Auth::id(),
            'listing_id' => $this->listing->id,
            'rating' => $this->rating,
            'comment' => trim($this->comment) ?: null,
        ]);

        $this->alreadyReviewed = true;
        $this->submitted = true;

        $this->dispatch('review-submitted');
    }

    public function render()
    {
        return view('livewire.reviews.submit-review-form');
    }
}
