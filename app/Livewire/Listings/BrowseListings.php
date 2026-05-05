<?php

namespace App\Livewire\Listings;

use App\Models\Category;
use App\Models\Listing;
use Livewire\Component;
use Livewire\WithPagination;

class BrowseListings extends Component
{
    use WithPagination;

    public ?int $categoryId = null;

    public string $city = '';

    public ?float $minPrice = null;

    public ?float $maxPrice = null;

    public string $q = '';

    public string $sortBy = 'newest';

    /** Valid sort options — used for validation */
    const SORT_OPTIONS = ['newest', 'price_asc', 'price_desc', 'relevance'];

    public function mount(): void
    {
        if (request()->has('category')) {
            $category = Category::where('slug', request('category'))->first();
            if ($category) {
                $this->categoryId = $category->id;
            }
        }

        if (request()->has('q')) {
            $this->q = request('q');
        }
    }

    public function updating(string $name): void
    {
        if (in_array($name, ['categoryId', 'city', 'minPrice', 'maxPrice', 'q', 'sortBy'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        // Sanitise sortBy so it can never be an arbitrary column
        $sortBy = in_array($this->sortBy, self::SORT_OPTIONS, true) ? $this->sortBy : 'newest';

        $query = Listing::query()
            ->with(['category', 'host'])
            ->where('status', 'approved')
            ->when($this->categoryId, fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->city !== '', fn ($q) => $q->where('location_city', 'like', '%'.$this->city.'%'))
            ->when($this->q !== '', fn ($q) => $q->where(function ($nested) {
                $nested->where('title', 'like', '%'.$this->q.'%')
                    ->orWhere('description', 'like', '%'.$this->q.'%');
            }))
            ->when($this->minPrice, fn ($q) => $q->where('price_per_day', '>=', $this->minPrice))
            ->when($this->maxPrice, fn ($q) => $q->where('price_per_day', '<=', $this->maxPrice));

        // Apply sort
        match ($sortBy) {
            'price_asc' => $query->orderBy('price_per_day', 'asc'),
            'price_desc' => $query->orderBy('price_per_day', 'desc'),
            'relevance' => $query->when(
                $this->q !== '',
                // Rough relevance: title match ranks higher than description match
                fn ($q) => $q->orderByRaw(
                    'CASE WHEN title LIKE ? THEN 0 ELSE 1 END, created_at DESC',
                    ['%'.$this->q.'%']
                ),
                fn ($q) => $q->latest()
            ),
            default => $query->latest(), // newest
        };

        $listings = $query->paginate(12);

        return view('livewire.listings.browse-listings', compact('listings', 'categories'));
    }
}
