<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-start">
            <a href="{{ route('browse') }}" class="inline-flex items-center gap-2 text-[14px] text-[var(--color-text-secondary)] hover:text-white transition-colors mb-4 no-underline group pr-fade-up">
                <span class="group-hover:-translate-x-1 transition-transform">←</span> Back to Browse
            </a>
        </div>
    </x-slot>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6 relative z-10">
        
        <!-- Image Gallery (Neon/Dark Mode) -->
        <div class="h-[300px] md:h-[450px] relative grid grid-cols-1 md:grid-cols-3 gap-4 mb-10 pr-fade-up">
            @php
                $catIcons = ['properties'=>'🏠','vehicles'=>'🏎️','shadi-wear'=>'👗','electronics'=>'💻','tools'=>'🔧'];
                $icon = $catIcons[$listing->category?->slug ?? ''] ?? '📦';
            @endphp
            
            <div class="md:col-span-2 rounded-3xl overflow-hidden relative group pr-glass border-none shadow-[0_10px_30px_rgba(0,0,0,0.5)]">
                @if(isset($listing->images) && count($listing->images) > 0)
                    <img src="{{ Storage::disk('public')->url($listing->images[0]) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                @else
                    <div class="w-full h-full bg-gradient-to-br from-[var(--color-bg-surface)] to-[#0f1f3d] flex items-center justify-center text-8xl text-white/20 group-hover:scale-110 transition-transform duration-700">
                        {{ $icon }}
                    </div>
                @endif
                <div class="absolute bottom-4 left-6 text-white font-bold tracking-wider text-sm uppercase bg-black/50 backdrop-blur-md px-3 py-1.5 rounded-full border border-black/10 dark:border-white/10">
                    Main Photo
                </div>
            </div>
            
            <div class="hidden md:grid grid-rows-2 gap-4">
                <div class="rounded-3xl overflow-hidden relative group pr-glass border-none shadow-[0_10px_30px_rgba(0,0,0,0.5)]">
                    @if(isset($listing->images) && count($listing->images) > 1)
                        <img src="{{ Storage::disk('public')->url($listing->images[1]) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#0f1f3d] to-[var(--color-bg-surface)] flex items-center justify-center text-6xl text-white/20">
                            🪟
                        </div>
                    @endif
                </div>
                <div class="rounded-3xl overflow-hidden relative group pr-glass border-none shadow-[0_10px_30px_rgba(0,0,0,0.5)] cursor-pointer">
                    @if(isset($listing->images) && count($listing->images) > 2)
                        <img src="{{ Storage::disk('public')->url($listing->images[2]) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#0f1f3d] to-[var(--color-bg-surface)] flex items-center justify-center text-6xl text-white/20">
                            🛋️
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center text-white text-[15px] font-bold tracking-wide group-hover:bg-black/40 transition-colors">
                        + Show all photos
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-12">
            <!-- LEFT: Detail Body -->
            <div class="lg:col-span-2 space-y-10 pr-fade-up pr-delay-1">
                
                <!-- Title & Meta -->
                <div>
                    <h1 class="text-3xl md:text-5xl font-bold text-white leading-tight mb-4 drop-shadow-lg">{{ $listing->title }}</h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-[14px] text-[var(--color-text-secondary)] font-medium">
                        <span class="flex items-center gap-1.5"><span class="text-[var(--color-accent-cyan)]">📍</span> {{ $listing->location_city }}{{ $listing->location_tehsil ? ', '.$listing->location_tehsil : '' }}</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                        <span class="bg-black/10 dark:bg-white/10 px-3 py-1 rounded-full text-white">{{ $listing->category?->name ?? 'Item' }}</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-white/20"></span>
                        @php
                            $reviewCount = $listing->reviews->count();
                            $avgRating = $reviewCount > 0 ? round($listing->reviews->avg('rating'), 1) : null;
                        @endphp
                        @if ($avgRating)
                            <span class="flex items-center gap-1.5 text-amber-400">★ {{ $avgRating }} <span class="text-[var(--color-text-muted)]">({{ $reviewCount }} {{ Str::plural('review', $reviewCount) }})</span></span>
                        @else
                            <span class="flex items-center gap-1.5 text-[var(--color-text-muted)]">★ No reviews yet</span>
                        @endif
                    </div>
                    
                    <div class="flex flex-wrap gap-3 mt-8">
                        @if(!empty($listing->meta['bedrooms']))
                        <div class="pr-glass px-4 py-3 rounded-2xl flex items-center gap-3 text-[14px] font-semibold text-white">
                            <span class="text-xl">🛏️</span> {{ $listing->meta['bedrooms'] }} Bedrooms
                        </div>
                        @endif
                        @if(!empty($listing->meta['vehicle_model']))
                        <div class="pr-glass px-4 py-3 rounded-2xl flex items-center gap-3 text-[14px] font-semibold text-white">
                            <span class="text-xl">🏎️</span> Model {{ $listing->meta['vehicle_model'] }}
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Host Row -->
                <div class="pr-glass p-5 rounded-3xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border-[var(--color-border-glow)] hover:shadow-[0_0_20px_rgba(0,242,254,0.1)] transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[var(--color-accent-purple)] to-[var(--color-accent-pink)] p-0.5 shadow-[0_0_15px_rgba(161,140,209,0.5)]">
                            <div class="w-full h-full bg-[var(--color-bg-base)] rounded-full flex items-center justify-center text-white text-[18px] font-bold">
                                {{ strtoupper(substr($listing->host->name ?? 'H', 0, 1)) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[16px] font-bold text-white mb-1">Hosted by {{ $listing->host->name ?? 'Unknown' }}</div>
                            <div class="text-[12px] text-[var(--color-accent-cyan)] font-medium flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full bg-[var(--color-accent-cyan)]/20 flex items-center justify-center border border-[var(--color-accent-cyan)]">✓</span> 
                                Identity Verified
                            </div>
                        </div>
                    </div>
                    @auth
                        @if(auth()->id() !== $listing->user_id)
                        <a href="{{ route('inbox.index', ['partner' => $listing->user_id, 'listing' => $listing->id]) }}" class="pr-btn pr-btn-outline px-6 py-2 no-underline text-sm font-semibold w-full md:w-auto">
                            Message Host
                        </a>
                        @endif
                    @endauth
                </div>
                
                <!-- Description -->
                <div>
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <span class="text-[var(--color-accent-cyan)]">✨</span> About this Listing
                    </h3>
                    <div class="pr-glass p-6 rounded-3xl">
                        <p class="text-[15px] text-[var(--color-text-secondary)] leading-relaxed whitespace-pre-line font-light">
                            {{ $listing->description ?: 'No description provided.' }}
                        </p>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div id="reviews">
                    @php
                        $reviews = $listing->reviews->sortByDesc('created_at');
                        $reviewCount = $reviews->count();
                        $avgRating = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : null;
                        $ratingBreakdown = $reviewCount > 0
                            ? collect([5,4,3,2,1])->mapWithKeys(fn($s) => [$s => $reviews->where('rating', $s)->count()])
                            : collect();
                    @endphp

                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <span class="text-amber-400 drop-shadow-[0_0_8px_rgba(251,191,36,0.5)]">★</span>
                        Reviews
                        @if($reviewCount > 0)
                            <span class="text-[var(--color-text-muted)] text-[15px] font-normal">({{ $reviewCount }})</span>
                        @endif
                    </h3>

                    @if ($reviewCount > 0)
                        {{-- Rating Summary --}}
                        <div class="pr-glass p-6 rounded-3xl mb-8 flex flex-col sm:flex-row items-center gap-8">
                            {{-- Big average --}}
                            <div class="text-center shrink-0">
                                <div class="text-6xl font-black text-white mb-1 drop-shadow-[0_0_15px_rgba(251,191,36,0.4)]">{{ $avgRating }}</div>
                                <div class="flex items-center justify-center gap-0.5 mb-1">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <span class="text-xl {{ $s <= round($avgRating) ? 'text-amber-400' : 'text-white/20' }}">★</span>
                                    @endfor
                                </div>
                                <div class="text-[12px] text-[var(--color-text-muted)] font-medium">{{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</div>
                            </div>

                            {{-- Bar breakdown --}}
                            <div class="flex-1 w-full space-y-2">
                                @foreach ([5,4,3,2,1] as $star)
                                @php $count = $ratingBreakdown[$star] ?? 0; $pct = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0; @endphp
                                <div class="flex items-center gap-3 text-[13px]">
                                    <span class="text-amber-400 font-bold w-4 shrink-0">{{ $star }}</span>
                                    <span class="text-amber-400 text-[11px]">★</span>
                                    <div class="flex-1 h-2 bg-black/10 dark:bg-white/10 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-amber-400 to-amber-300 rounded-full transition-all duration-700 shadow-[0_0_6px_rgba(251,191,36,0.5)]"
                                             style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-[var(--color-text-muted)] w-6 text-right shrink-0">{{ $count }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Individual Reviews --}}
                        <div class="space-y-5">
                            @foreach ($reviews->take(10) as $review)
                            <div class="pr-glass p-6 rounded-3xl border border-white/5 hover:border-black/10 dark:border-white/10 transition-all">
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-accent-purple)] to-[var(--color-accent-pink)] flex items-center justify-center text-[13px] font-bold text-white shrink-0 shadow-[0_0_10px_rgba(161,140,209,0.4)]">
                                            {{ strtoupper(substr($review->reviewer?->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-[15px] font-bold text-white">{{ $review->reviewer?->name ?? 'Anonymous' }}</div>
                                            <div class="text-[11px] text-[var(--color-text-muted)] font-medium">{{ $review->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-0.5 shrink-0">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <span class="text-[16px] {{ $s <= $review->rating ? 'text-amber-400 drop-shadow-[0_0_4px_rgba(251,191,36,0.6)]' : 'text-white/15' }}">★</span>
                                        @endfor
                                    </div>
                                </div>
                                @if ($review->comment)
                                <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed font-light">
                                    "{{ $review->comment }}"
                                </p>
                                @else
                                <p class="text-[13px] text-[var(--color-text-muted)] italic">No written comment.</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="pr-glass p-10 rounded-3xl text-center border border-white/5">
                            <div class="text-5xl mb-4 opacity-30">⭐</div>
                            <p class="text-[15px] text-[var(--color-text-muted)] font-medium">No reviews yet. Be the first to review!</p>
                        </div>
                    @endif
                </div>

                {{-- Submit Review Form (only for eligible renters) --}}
                @auth
                    @if(auth()->id() !== $listing->user_id)
                        <livewire:reviews.submit-review-form :listing="$listing" />
                    @endif
                @endauth
            </div>

            <!-- RIGHT: Booking Form -->
            <div class="pr-fade-up pr-delay-2">
                <div class="pr-glass rounded-3xl p-6 sticky top-24 border-[var(--color-accent-purple)] border-t-2 shadow-[0_10px_40px_rgba(161,140,209,0.15)] relative overflow-hidden">
                    <!-- Ambient Glow behind booking form -->
                    <div class="absolute top-0 right-0 w-32 h-32 bg-[var(--color-accent-purple)]/20 blur-[50px] -z-10"></div>
                    
                    <div class="mb-8">
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold pr-gradient-text">Rs {{ number_format($listing->price_per_day) }}</span>
                            <span class="text-[14px] font-medium text-[var(--color-text-secondary)]">/ day</span>
                        </div>
                        @if($listing->price_per_week)
                        <div class="text-[13px] text-[var(--color-text-muted)] mt-1 font-medium">
                            Weekly discount available (Rs {{ number_format($listing->price_per_week) }})
                        </div>
                        @endif
                    </div>
                    
                    @auth
                        @if(auth()->id() === $listing->user_id)
                            <div class="bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 p-5 rounded-2xl text-center backdrop-blur-md">
                                <p class="text-[14px] text-white font-medium mb-4">This is your listing.</p>
                                <a href="{{ route('listings.availability', $listing) }}" class="pr-btn pr-btn-primary w-full no-underline">Manage Availability</a>
                            </div>
                        @else
                            <livewire:bookings.create-booking-form :listing="$listing" />
                        @endif
                    @else
                        <div class="bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 p-5 rounded-2xl text-center backdrop-blur-md">
                            <p class="text-[14px] text-white font-medium mb-5">Sign in to book this listing.</p>
                            <a href="{{ route('login') }}" class="pr-btn pr-btn-primary w-full block no-underline mb-3">Log In</a>
                            <a href="{{ route('register') }}" class="text-[13px] text-[var(--color-text-secondary)] hover:text-white transition-colors font-medium">Create an account</a>
                        </div>
                    @endauth
                </div>
            </div>
            
        </div>
    </div>

    {{-- ===== MORE FROM THIS CATEGORY ===== --}}
    @if($relatedListings->isNotEmpty())
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pb-20 relative z-10">

        {{-- Divider --}}
        <div class="flex items-center gap-6 mb-10">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
            <h2 class="text-2xl font-bold text-white whitespace-nowrap flex items-center gap-3">
                <span class="text-[var(--color-accent-cyan)] drop-shadow-[0_0_8px_rgba(0,242,254,0.5)]">
                    {{ $catIcons[$listing->category?->slug ?? ''] ?? '📦' }}
                </span>
                More in <span class="pr-gradient-text ml-2">{{ $listing->category?->name ?? 'this category' }}</span>
            </h2>
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedListings as $i => $related)
            @php
                $relIcon = $catIcons[$related->category?->slug ?? ''] ?? '📦';
                $relReviewCount = $related->reviews()->count();
                $relAvg = $relReviewCount > 0 ? round($related->reviews()->avg('rating'), 1) : null;
            @endphp
            <div class="pr-glass-card group relative pr-fade-up" style="animation-delay: {{ $i * 0.1 }}s">

                {{-- Image --}}
                <a href="{{ route('listings.show', $related) }}" class="block no-underline">
                    <div class="h-48 relative overflow-hidden bg-gradient-to-br from-[#0f1f3d] to-[#1a2d50]">
                        @if(isset($related->images) && count($related->images) > 0)
                            <img src="{{ Storage::disk('public')->url($related->images[0]) }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#030712] via-transparent to-transparent opacity-70"></div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl opacity-40 group-hover:scale-110 transition-transform duration-700">
                                {{ $relIcon }}
                            </div>
                        @endif
                        <div class="absolute bottom-3 left-4 flex items-center gap-1.5 text-xs font-semibold text-white/80 z-10">
                            <span class="text-[var(--color-accent-cyan)]">📍</span> {{ $related->location_city }}
                        </div>
                    </div>
                </a>

                {{-- Wishlist --}}
                <div class="absolute top-3 right-3 z-20">
                    <livewire:listings.toggle-wishlist :listing="$related" :key="'wish-related-'.$related->id" />
                </div>

                {{-- Body --}}
                <a href="{{ route('listings.show', $related) }}" class="block no-underline p-4">
                    <h3 class="text-[15px] font-semibold text-white mb-2 line-clamp-2 group-hover:text-[var(--color-accent-cyan)] transition-colors leading-snug">
                        {{ $related->title }}
                    </h3>

                    <div class="flex items-center justify-between pt-3 border-t border-black/10 dark:border-white/10">
                        <div>
                            @if($relAvg)
                            <div class="text-[11px] text-amber-400 font-semibold mb-0.5 flex items-center gap-1">
                                ★ {{ $relAvg }}
                                <span class="text-white/30">({{ $relReviewCount }})</span>
                            </div>
                            @endif
                            <div class="text-[16px] font-bold text-white">
                                Rs {{ number_format($related->price_per_day) }}<span class="text-[11px] text-[var(--color-text-muted)] font-normal">/day</span>
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-full pr-glass flex items-center justify-center text-[var(--color-accent-cyan)] group-hover:bg-[var(--color-accent-cyan)] group-hover:text-[var(--color-bg-base)] transition-colors duration-300 text-sm">
                            →
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('browse', ['category' => $listing->category?->slug]) }}"
               class="pr-btn pr-btn-outline no-underline px-8">
                View all {{ $listing->category?->name }} listings <span class="ml-2">→</span>
            </a>
        </div>
    </div>
    @endif

</x-app-layout>
