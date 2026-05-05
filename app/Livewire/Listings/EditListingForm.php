<?php

namespace App\Livewire\Listings;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditListingForm extends Component
{
    use WithFileUploads;

    public Listing $listing;

    public int $step = 1;

    public ?int $categoryId = null;

    public ?int $subCategoryId = null;

    public string $title = '';

    public string $description = '';

    public string $locationCity = '';

    public string $locationTehsil = '';

    public ?float $pricePerDay = null;

    public ?float $pricePerWeek = null;

    public ?float $pricePerMonth = null;

    public ?float $securityDeposit = null;

    public ?int $bedrooms = null;

    public ?string $vehicleModel = null;

    public ?string $wearSize = null;

    /** Existing stored image paths (kept unless removed) */
    public array $existingImages = [];

    /** Newly uploaded files */
    public $newImages = [];

    /** Indexes of existing images the user wants to remove */
    public array $removedIndexes = [];

    public bool $confirmingDelete = false;

    public function mount(Listing $listing): void
    {
        Gate::authorize('update', $listing);

        $this->listing = $listing;

        // Pre-fill all fields from the listing
        $this->categoryId = $listing->category_id;
        $this->subCategoryId = $listing->sub_category_id;
        $this->title = $listing->title;
        $this->description = $listing->description;
        $this->locationCity = $listing->location_city;
        $this->locationTehsil = $listing->location_tehsil ?? '';
        $this->pricePerDay = $listing->price_per_day;
        $this->pricePerWeek = $listing->price_per_week;
        $this->pricePerMonth = $listing->price_per_month;
        $this->securityDeposit = $listing->security_deposit;
        $this->existingImages = $listing->images ?? [];

        // Pre-fill meta fields
        $meta = $listing->meta ?? [];
        $this->bedrooms = isset($meta['bedrooms']) ? (int) $meta['bedrooms'] : null;
        $this->vehicleModel = $meta['vehicle_model'] ?? null;
        $this->wearSize = $meta['wear_size'] ?? null;
    }

    public function updatedCategoryId(): void
    {
        $this->subCategoryId = null;
        $this->bedrooms = null;
        $this->vehicleModel = null;
        $this->wearSize = null;
    }

    public function removeExistingImage(int $index): void
    {
        $this->removedIndexes[] = $index;
    }

    public function restoreExistingImage(int $index): void
    {
        $this->removedIndexes = array_values(array_filter(
            $this->removedIndexes,
            fn ($i) => $i !== $index
        ));
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));
        $this->step = min(3, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function save(): void
    {
        Gate::authorize('update', $this->listing);

        $this->validate(
            $this->rulesForStep(1) +
            $this->rulesForStep(2) +
            $this->rulesForStep(3)
        );

        // Build final image array: keep non-removed existing + store new uploads
        $kept = array_values(array_filter(
            $this->existingImages,
            fn ($path, $i) => ! in_array($i, $this->removedIndexes, true),
            ARRAY_FILTER_USE_BOTH
        ));

        $uploaded = [];
        foreach ($this->newImages as $image) {
            $uploaded[] = $image->store('listings', 'public');
        }

        $finalImages = array_merge($kept, $uploaded);

        // Re-submit for review if previously rejected; keep approved status
        $newStatus = $this->listing->status === 'rejected' ? 'pending' : $this->listing->status;

        $this->listing->update([
            'category_id' => $this->categoryId,
            'sub_category_id' => $this->subCategoryId,
            'title' => $this->title,
            'description' => $this->description,
            'price_per_day' => $this->pricePerDay,
            'price_per_week' => $this->pricePerWeek,
            'price_per_month' => $this->pricePerMonth,
            'security_deposit' => $this->securityDeposit,
            'location_city' => $this->locationCity,
            'location_tehsil' => $this->locationTehsil ?: null,
            'meta' => $this->buildMeta(),
            'images' => $finalImages,
            'status' => $newStatus,
        ]);

        session()->flash('success', 'Listing updated successfully.');
        $this->redirect(route('dashboard'));
    }

    public function deleteListing(): void
    {
        Gate::authorize('delete', $this->listing);

        $this->listing->delete();

        session()->flash('success', 'Listing deleted.');
        $this->redirect(route('dashboard'));
    }

    // ── Shared helpers (identical logic to CreateListingWizard) ──────────────

    private function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'categoryId' => ['required', 'integer', Rule::exists('categories', 'id')],
                'subCategoryId' => ['nullable', 'integer', Rule::exists('sub_categories', 'id')],
            ],
            2 => [
                'title' => ['required', 'string', 'max:180'],
                'description' => ['required', 'string', 'min:20'],
                'locationCity' => ['required', 'string', 'max:120'],
                'locationTehsil' => ['nullable', 'string', 'max:120'],
                'newImages' => ['nullable', 'array', 'max:5'],
                'newImages.*' => ['image', 'max:5120'],
                ...$this->dynamicStepTwoRules(),
            ],
            default => [
                'pricePerDay' => ['required', 'numeric', 'min:1'],
                'pricePerWeek' => ['nullable', 'numeric', 'min:1'],
                'pricePerMonth' => ['nullable', 'numeric', 'min:1'],
                'securityDeposit' => ['nullable', 'numeric', 'min:0'],
            ],
        };
    }

    private function dynamicStepTwoRules(): array
    {
        $slug = Category::query()->whereKey($this->categoryId)->value('slug');

        return match ($slug) {
            'properties' => ['bedrooms' => ['required', 'integer', 'min:1', 'max:50']],
            'vehicles' => ['vehicleModel' => ['required', 'string', 'max:120']],
            'shadi-wear' => ['wearSize' => ['required', 'string', 'max:30']],
            default => [],
        };
    }

    private function buildMeta(): array
    {
        $slug = Category::query()->whereKey($this->categoryId)->value('slug');

        return array_filter([
            'category_slug' => $slug,
            'bedrooms' => $this->bedrooms,
            'vehicle_model' => $this->vehicleModel,
            'wear_size' => $this->wearSize,
        ], fn ($v) => $v !== null && $v !== '');
    }

    public function render()
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $subCategories = SubCategory::query()
            ->where('is_active', true)
            ->when($this->categoryId, fn ($q) => $q->where('category_id', $this->categoryId))
            ->orderBy('name')
            ->get();

        return view('livewire.listings.edit-listing-form', compact('categories', 'subCategories'));
    }
}
