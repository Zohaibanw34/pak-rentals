<?php

namespace App\Livewire\Listings;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateListingWizard extends Component
{
    use WithFileUploads;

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

    public array $meta = [];

    public $images = [];

    public function updatedCategoryId(): void
    {
        $this->subCategoryId = null;
        $this->bedrooms = null;
        $this->vehicleModel = null;
        $this->wearSize = null;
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

    public function submit(): void
    {
        $this->validate(
            $this->rulesForStep(1) +
            $this->rulesForStep(2) +
            $this->rulesForStep(3) + [
                'images'   => ['nullable', 'array', 'max:5'],
                'images.*' => ['image', 'max:5120'],
            ]
        );

        $imagePaths = [];
        foreach ($this->images as $image) {
            $imagePaths[] = $image->store('listings', 'public');
        }

        Listing::query()->create([
            'user_id' => Auth::id(),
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
            'status' => 'pending',
            'meta' => $this->buildMeta(),
            'images' => $imagePaths,
        ]);

        session()->flash('success', 'Listing submitted for review.');
        $this->redirect(route('dashboard'));
    }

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
                // Images validated only on final submit, not on nextStep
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
        ], fn ($value) => $value !== null && $value !== '');
    }

    public function render()
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $subCategories = SubCategory::query()
            ->where('is_active', true)
            ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
            ->orderBy('name')
            ->get();

        return view('livewire.listings.create-listing-wizard', compact('categories', 'subCategories'));
    }
}
