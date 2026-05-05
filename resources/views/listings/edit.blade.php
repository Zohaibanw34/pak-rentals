<x-app-layout>
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">
        <div class="mb-8 pr-fade-up">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 text-[14px] text-[var(--color-text-secondary)] hover:text-white transition-colors mb-4 no-underline group">
                <span class="group-hover:-translate-x-1 transition-transform">←</span> Back to Dashboard
            </a>
            <h1 class="text-3xl md:text-4xl font-bold text-white">
                Edit <span class="pr-gradient-text">Listing</span>
            </h1>
            <p class="text-[var(--color-text-secondary)] mt-1 font-medium text-[14px]">
                {{ $listing->title }}
            </p>
        </div>

        <livewire:listings.edit-listing-form :listing="$listing" />
    </div>
</x-app-layout>
