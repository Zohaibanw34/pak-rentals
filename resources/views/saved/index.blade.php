<x-app-layout>
    <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="mb-10 pr-fade-up">
            <h1 class="text-4xl font-bold text-white">Saved <span class="pr-gradient-text">Listings</span></h1>
            <p class="text-[var(--color-text-secondary)] mt-2">Everything you bookmarked from the app is now available on web too.</p>
        </div>

        @if($savedListings->isEmpty())
            <div class="pr-glass rounded-3xl p-12 text-center">
                <div class="text-6xl mb-4 opacity-40">❤</div>
                <p class="text-[var(--color-text-secondary)] mb-5">No saved listings yet.</p>
                <a href="{{ route('browse') }}" class="pr-btn pr-btn-primary no-underline">Browse Listings</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($savedListings as $listing)
                    <a href="{{ route('listings.show', $listing) }}" class="pr-glass rounded-3xl overflow-hidden no-underline hover:-translate-y-1 transition-all duration-300 border border-black/10 dark:border-white/10">
                        <div class="h-52 bg-[rgba(12,18,40,0.9)] overflow-hidden">
                            @if(!empty($listing->images))
                                <img src="{{ Storage::disk('public')->url($listing->images[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-6xl">📦</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <span class="text-xs uppercase tracking-[0.2em] text-[var(--color-accent-cyan)]">{{ $listing->category?->name ?? 'Listing' }}</span>
                                <span class="text-xs text-[var(--color-text-muted)]">{{ $listing->location_city }}</span>
                            </div>
                            <h2 class="text-xl font-bold text-white mb-2">{{ $listing->title }}</h2>
                            <p class="text-[var(--color-text-secondary)] text-sm mb-4">Hosted by {{ $listing->host?->name ?? 'Unknown host' }}</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-white">Rs {{ number_format($listing->price_per_day) }}</div>
                                    <div class="text-xs text-[var(--color-text-muted)]">per day</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-amber-400 font-bold">{{ number_format((float) ($listing->reviews_avg_rating ?? 0), 1) }} ★</div>
                                    <div class="text-xs text-[var(--color-text-muted)]">{{ $listing->reviews_count }} reviews</div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
