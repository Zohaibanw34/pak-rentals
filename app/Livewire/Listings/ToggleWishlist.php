<?php

namespace App\Livewire\Listings;

use App\Models\Listing;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ToggleWishlist extends Component
{
    public Listing $listing;

    public bool $saved = false;

    public function mount(Listing $listing): void
    {
        $this->listing = $listing;
        $this->saved = Auth::check() && Auth::user()->hasSaved($listing->id);
    }

    public function toggle(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'));

            return;
        }

        $user = Auth::user();

        if ($this->saved) {
            $user->savedListings()->detach($this->listing->id);
            $this->saved = false;
        } else {
            $user->savedListings()->syncWithoutDetaching([$this->listing->id]);
            $this->saved = true;
        }
    }

    public function render()
    {
        return view('livewire.listings.toggle-wishlist');
    }
}
