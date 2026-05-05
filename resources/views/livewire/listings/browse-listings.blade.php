<div>

    {{-- ===== FILTERS ===== --}}
    <div class="rounded-3xl p-6 md:p-8 mb-10 border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]"
         style="background:rgba(6,13,31,0.85);backdrop-filter:blur(20px);">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 lg:gap-6">

            {{-- Search --}}
            <div class="sm:col-span-2 lg:col-span-2">
                <label class="block text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2">Search</label>
                <div class="relative">
                    <input wire:model.live.debounce.400ms="q"
                           type="text"
                           placeholder="Search title or description..."
                           class="w-full h-12 pl-11 pr-4 rounded-xl border border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 text-white text-[14px] font-medium placeholder:text-gray-600 outline-none focus:border-cyan-500/50 focus:bg-white/8 transition-all duration-300">
                    <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            {{-- Category --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label class="block text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2">Category</label>
                <select wire:model.live="categoryId"
                        class="w-full h-12 px-4 rounded-xl border border-black/10 dark:border-white/10 bg-[#060d1f] text-gray-300 text-[14px] font-semibold outline-none focus:border-cyan-500/50 transition-all duration-300 appearance-none cursor-pointer">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- City --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label class="block text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2">City</label>
                <input wire:model.live.debounce.400ms="city"
                       type="text"
                       placeholder="e.g. Bahawalpur"
                       class="w-full h-12 px-4 rounded-xl border border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 text-white text-[14px] font-medium placeholder:text-gray-600 outline-none focus:border-cyan-500/50 focus:bg-white/8 transition-all duration-300">
            </div>

            {{-- Price Range --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label class="block text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2">Price / Day (Rs)</label>
                <div class="flex gap-2 h-12">
                    <input wire:model.live="minPrice"
                           type="number"
                           placeholder="Min"
                           class="w-1/2 h-full px-3 rounded-xl border border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 text-white text-[13px] font-medium placeholder:text-gray-600 outline-none focus:border-cyan-500/50 transition-all duration-300">
                    <input wire:model.live="maxPrice"
                           type="number"
                           placeholder="Max"
                           class="w-1/2 h-full px-3 rounded-xl border border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 text-white text-[13px] font-medium placeholder:text-gray-600 outline-none focus:border-cyan-500/50 transition-all duration-300">
                </div>
            </div>

            {{-- Sort --}}
            <div class="sm:col-span-1 lg:col-span-1">
                <label class="block text-[11px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-2">Sort By</label>
                <select wire:model.live="sortBy"
                        class="w-full h-12 px-4 rounded-xl border border-black/10 dark:border-white/10 bg-[#060d1f] text-gray-300 text-[14px] font-semibold outline-none focus:border-cyan-500/50 transition-all duration-300 appearance-none cursor-pointer">
                    <option value="newest">Newest First</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="relevance">Most Relevant</option>
                </select>
            </div>
        </div>

        {{-- Loading indicator --}}
        <div wire:loading
             class="flex items-center gap-3 mt-5 text-cyan-400 font-semibold text-[13px] animate-pulse">
            <svg class="w-4 h-4 animate-spin flex-shrink-0" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Filtering through the matrix...
        </div>
    </div>

    {{-- ===== RESULTS BAR ===== --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <p class="text-[14px] text-gray-400 font-medium">
            Found <span class="text-white font-bold">{{ $listings->total() }}</span> results
            @if($sortBy !== 'newest')
                <span class="ml-2 text-cyan-400 text-[12px] font-semibold">
                    &mdash; sorted by {{ ['price_asc' => 'price low to high', 'price_desc' => 'price high to low', 'relevance' => 'relevance'][$sortBy] ?? '' }}
                </span>
            @endif
        </p>
        @auth
        <a href="{{ route('listings.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-black font-bold text-[13px] rounded-xl transition-all duration-300 hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] no-underline">
            ✨ List Your Item
        </a>
        @endauth
    </div>

    {{-- ===== LISTING GRID ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8"
         wire:loading.class="opacity-50 pointer-events-none"
         wire:loading.class.remove="opacity-100">

        @forelse ($listings as $i => $listing)
        @php
            $catIcons = [
                'properties'  => '🏠',
                'vehicles'    => '🚗',
                'shadi-wear'  => '👗',
                'electronics' => '💻',
                'tools'       => '🔧',
            ];
            $icon = $catIcons[$listing->category?->slug ?? ''] ?? '📦';
            $rc   = $listing->reviews_count ?? $listing->reviews()->count();
            $avg  = $listing->reviews_avg_rating ?? null;
        @endphp

        {{-- CARD --}}
        <div class="group relative flex flex-col h-full min-h-[26rem] cursor-pointer"
             style="animation: pr-fadeUp 0.5s ease both; animation-delay: {{ min($i * 60, 480) }}ms;">

            {{-- Glow border on hover --}}
            <div class="absolute -inset-px bg-gradient-to-r from-cyan-500 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-30 blur-sm transition-all duration-500 pointer-events-none"></div>

            <div class="relative flex h-full w-full flex-col rounded-2xl overflow-hidden border border-black/10 dark:border-white/10 shadow-2xl transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_30px_60px_rgba(0,0,0,0.7)]"
                 style="background:rgba(6,13,31,0.98);">

                {{-- IMAGE --}}
                <a href="{{ route('listings.show', $listing) }}" class="block no-underline flex-shrink-0">
                    <div class="relative h-48 overflow-hidden"
                         style="background:linear-gradient(135deg,#0f1f3d,#1a2d50);">

                        @if(isset($listing->images) && count($listing->images) > 0)
                            <img src="{{ Storage::disk('public')->url($listing->images[0]) }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                 alt="{{ $listing->title }}"
                                 loading="lazy">
                            <div class="absolute inset-0"
                                 style="background:linear-gradient(to top,rgba(6,13,31,0.9) 0%,rgba(6,13,31,0.2) 50%,transparent 100%);"></div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl opacity-30
                                        transition-transform duration-700 group-hover:scale-110">
                                {{ $icon }}
                            </div>
                        @endif

                        {{-- Price badge --}}
                        <div class="absolute top-3 right-3 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full border border-black/10 dark:border-white/10">
                            <span class="text-xs font-bold text-cyan-400">
                                Rs {{ number_format($listing->price_per_day) }}<span class="text-gray-500 font-normal">/day</span>
                            </span>
                        </div>

                        {{-- Verified badge --}}
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full border border-emerald-500/30"
                                  style="box-shadow:0 0 10px rgba(16,185,129,0.25);">
                                ✓ Verified
                            </span>
                        </div>

                        {{-- City --}}
                        <div class="absolute bottom-3 left-4 flex items-center gap-1.5 text-xs font-semibold text-white/80 z-10">
                            <svg class="w-3.5 h-3.5 text-purple-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            {{ $listing->location_city }}
                        </div>

                        {{-- Shine sweep --}}
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none overflow-hidden rounded-none">
                            <div class="absolute top-0 -left-full h-full w-1/2 -skew-x-12
                                        bg-gradient-to-r from-transparent via-white/10 to-transparent
                                        group-hover:translate-x-[300%] transition-transform duration-700 ease-out"></div>
                        </div>
                    </div>
                </a>

                {{-- Wishlist --}}
                <div class="absolute top-[calc(12rem-2.25rem+0.75rem)] right-3 z-20">
                    <livewire:listings.toggle-wishlist :listing="$listing" :key="'wish-browse-'.$listing->id" />
                </div>

                {{-- BODY --}}
                <a href="{{ route('listings.show', $listing) }}" class="flex flex-1 flex-col p-5 no-underline">

                    {{-- Title --}}
                    <h3 class="text-[15px] font-bold text-white group-hover:text-cyan-300 transition-colors duration-300 leading-snug line-clamp-2 mb-2 min-h-[2.6rem]">
                        {{ $listing->title }}
                    </h3>

                    {{-- Rating + Category --}}
                    <div class="flex items-center gap-2 text-sm text-gray-500 mb-auto min-h-[1.5rem]">
                        @if($avg)
                            <span class="flex items-center gap-1 text-amber-400 font-semibold flex-shrink-0">
                                &#9733; {{ number_format($avg, 1) }}
                                <span class="text-gray-600 font-normal text-xs">({{ $rc }})</span>
                            </span>
                            <span class="text-white/20 flex-shrink-0">&middot;</span>
                        @endif
                        <span class="text-gray-500 text-xs truncate
                                     bg-black/5 dark:bg-white/5 border border-white/8 px-2 py-0.5 rounded-full">
                            {{ $listing->category?->name ?? 'General' }}
                        </span>
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between border-t border-white/8 pt-4 mt-4">
                        {{-- Host avatar --}}
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold text-white flex-shrink-0 border-2 border-black/10 dark:border-white/10"
                                 style="background:linear-gradient(135deg,#00f0ff,#7c3aed);">
                                {{ strtoupper(substr($listing->host->name ?? 'H', 0, 1)) }}
                            </div>
                            <span class="text-xs text-gray-500 truncate">{{ $listing->host->name ?? 'Host' }}</span>
                        </div>

                        {{-- CTA --}}
                        <span class="flex-shrink-0 px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wide border border-black/10 dark:border-white/10 text-cyan-400 bg-cyan-500/10 group-hover:bg-cyan-500 group-hover:text-black group-hover:border-cyan-500 transition-all duration-300">
                            View →
                        </span>
                    </div>
                </a>

            </div>
        </div>

        @empty
        {{-- EMPTY STATE --}}
        <div class="col-span-full text-center py-24 px-4">
            <div class="text-6xl mb-6 opacity-25" style="animation:pr-float 3s ease-in-out infinite;">🔍</div>
            <h3 class="text-2xl font-bold text-white mb-3">No listings found</h3>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto text-sm leading-relaxed">
                No results match your current filters. Try adjusting your search or clearing some filters.
            </p>

            {{-- Active filter chips --}}
            <div class="flex flex-wrap gap-3 justify-center mb-8">
                @if($q !== '')
                <button wire:click="$set('q', '')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-gray-400 hover:text-white hover:border-white/25 text-xs font-semibold transition-all duration-300">
                    ✕ Clear search "{{ \Illuminate\Support\Str::limit($q, 20) }}"
                </button>
                @endif
                @if($categoryId)
                <button wire:click="$set('categoryId', null)"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-gray-400 hover:text-white hover:border-white/25 text-xs font-semibold transition-all duration-300">
                    ✕ Remove category filter
                </button>
                @endif
                @if($city !== '')
                <button wire:click="$set('city', '')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-gray-400 hover:text-white hover:border-white/25 text-xs font-semibold transition-all duration-300">
                    ✕ Remove city "{{ $city }}"
                </button>
                @endif
                @if($minPrice || $maxPrice)
                <button wire:click="$set('minPrice', null); $set('maxPrice', null)"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-gray-400 hover:text-white hover:border-white/25 text-xs font-semibold transition-all duration-300">
                    ✕ Clear price range
                </button>
                @endif
                @if($q !== '' || $categoryId || $city !== '' || $minPrice || $maxPrice)
                <button wire:click="$set('q', ''); $set('categoryId', null); $set('city', ''); $set('minPrice', null); $set('maxPrice', null)"
                        class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 text-black text-xs font-bold transition-all duration-300 hover:shadow-[0_0_20px_rgba(6,182,212,0.4)]">
                    Reset all filters
                </button>
                @endif
            </div>

            @auth
            <a href="{{ route('listings.create') }}"
               class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-black font-bold text-[14px] rounded-xl transition-all duration-300 hover:shadow-[0_0_30px_rgba(6,182,212,0.5)] no-underline">
                ✨ Be the first to list here!
            </a>
            @endauth
        </div>
        @endforelse
    </div>

    {{-- ===== PAGINATION ===== --}}
    @if ($listings->hasPages())
    <div class="mt-16 flex justify-center">
        <div class="rounded-2xl p-2 border border-black/10 dark:border-white/10"
             style="background:rgba(6,13,31,0.85);backdrop-filter:blur(20px);">
            {{ $listings->links() }}
        </div>
    </div>
    @endif

    {{-- ===== LOCAL STYLES ===== --}}
    <style>
        @keyframes pr-fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pr-float {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }

        /* Pagination theming */
        nav[aria-label="Pagination"] span,
        nav[aria-label="Pagination"] a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.25rem;
            height: 2.25rem;
            padding: 0 .6rem;
            border-radius: .5rem;
            font-size: .8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s;
            color: rgba(255,255,255,.4);
            background: transparent;
            border: 1px solid transparent;
        }
        nav[aria-label="Pagination"] a:hover {
            background: rgba(0,240,255,.08);
            border-color: rgba(0,240,255,.25);
            color: #00f0ff;
        }
        nav[aria-label="Pagination"] span[aria-current="page"] {
            background: linear-gradient(135deg, #00f0ff, #0077ff);
            color: #000;
            font-weight: 800;
            border-color: transparent;
        }
        nav[aria-label="Pagination"] span.cursor-default {
            opacity: .25;
            pointer-events: none;
        }

        /* Focus styles for inputs */
        .focus\:bg-white\/8:focus { background: rgba(255,255,255,.08); }

        /* Responsive tweaks */
        @media (max-width: 640px) {
            .min-h-\[26rem\] { min-height: auto; }
        }
    </style>
</div>
