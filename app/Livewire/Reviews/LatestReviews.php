<?php

namespace App\Livewire\Reviews;

use App\Models\Review;
use Livewire\Component;

class LatestReviews extends Component
{
    public int $perPage = 8;

    // Listen for new reviews submitted anywhere on the page
    protected $listeners = ['review-submitted' => '$refresh'];

    public function render()
    {
        $reviews = Review::query()
            ->with(['reviewer', 'listing'])
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->latest()
            ->limit($this->perPage)
            ->get();

        return view('livewire.reviews.latest-reviews', compact('reviews'));
    }
}
