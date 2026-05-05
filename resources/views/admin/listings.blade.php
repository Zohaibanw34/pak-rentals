<x-app-layout>
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row h-full gap-6">
            
            @include('admin.partials.sidebar')

            <!-- Admin Main -->
            <div class="flex-1">
                
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1 flex items-center gap-3">
                            <span class="text-[var(--color-accent-pink)] drop-shadow-[0_0_10px_rgba(251,194,235,0.5)]">📋</span> Listing Moderation
                        </h2>
                        <div class="text-[14px] text-[var(--color-text-secondary)] font-medium">Review and approve new listings.</div>
                    </div>
                </div>

                @if (session('success'))
                <div class="pr-glass border-[var(--color-accent-cyan)] border-l-4 px-5 py-4 rounded-xl mb-8 flex items-center gap-3 pr-fade-up">
                    <div class="w-8 h-8 rounded-full bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] flex items-center justify-center">✓</div>
                    <div class="font-medium text-white">{{ session('success') }}</div>
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Pending Listings -->
                    <div class="lg:col-span-2 space-y-6 pr-fade-up pr-delay-1">
                        <h3 class="text-[18px] font-bold text-white flex items-center gap-2 mb-4">
                            Pending Approval 
                            <span class="bg-[var(--color-accent-pink)]/20 text-[var(--color-accent-pink)] text-[12px] px-2 py-0.5 rounded-full">{{ $pendingListings->total() }}</span>
                        </h3>
                        
                        @forelse ($pendingListings as $listing)
                            <div class="pr-glass rounded-2xl p-6 border border-black/10 dark:border-white/10 hover:border-white/20 transition-all flex flex-col md:flex-row gap-6 group">
                                <!-- Image Preview -->
                                <div class="w-full md:w-48 h-32 rounded-xl overflow-hidden bg-black/50 relative border border-white/5 flex-shrink-0">
                                    @if(isset($listing->images) && count($listing->images) > 0)
                                        <img src="{{ Storage::disk('public')->url($listing->images[0]) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-4xl opacity-50">📦</div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="text-[16px] font-bold text-white mb-1 group-hover:text-[var(--color-accent-pink)] transition-colors">{{ $listing->title }}</h4>
                                        <div class="flex flex-wrap items-center gap-2 text-[12px] text-[var(--color-text-secondary)] mb-3">
                                            <span class="bg-black/10 dark:bg-white/10 px-2 py-0.5 rounded text-white">{{ $listing->category?->name }}</span>
                                            <span>·</span>
                                            <span class="text-white">Host: {{ $listing->host?->name }}</span>
                                            <span>·</span>
                                            <span class="text-[var(--color-accent-cyan)]">📍 {{ $listing->location_city }}</span>
                                        </div>
                                        <p class="text-[13px] text-[var(--color-text-secondary)] line-clamp-2 leading-relaxed">
                                            {{ $listing->description }}
                                        </p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-black/10 dark:border-white/10">
                                        <div class="text-[16px] font-bold text-white">Rs {{ number_format($listing->price_per_day) }}<span class="text-[12px] text-[var(--color-text-muted)] font-normal">/day</span></div>
                                        
                                        <div class="flex gap-2">
                                            <a href="{{ route('listings.show', $listing) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-black/5 dark:bg-white/5 text-white/70 hover:bg-black/10 dark:bg-white/10 hover:text-white transition-all text-[11px] font-bold uppercase tracking-wide border border-black/10 dark:border-white/10">View</a>
                                            <form method="POST" action="{{ route('admin.listings.reject', $listing) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 transition-all text-[11px] font-bold uppercase tracking-wide">Reject</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                                                @csrf
                                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border border-[var(--color-accent-cyan)]/30 hover:bg-[var(--color-accent-cyan)]/30 shadow-[0_0_15px_rgba(0,242,254,0.1)] transition-all text-[11px] font-bold uppercase tracking-wide">Approve</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="pr-glass rounded-2xl p-10 text-center">
                                <div class="text-5xl mb-4 opacity-50">✨</div>
                                <p class="text-[var(--color-text-secondary)] font-medium">All caught up! No pending listings.</p>
                            </div>
                        @endforelse

                        <div class="mt-6">
                            {{ $pendingListings->links() }}
                        </div>
                    </div>

                    <!-- Right: Recently Moderated -->
                    <div class="pr-fade-up pr-delay-2">
                        <div class="pr-glass rounded-3xl p-6 border border-black/10 dark:border-white/10 sticky top-24">
                            <h3 class="text-[16px] font-bold text-white mb-6">Recently Moderated</h3>
                            
                            <div class="space-y-4">
                                @forelse ($recentModeratedListings as $listing)
                                    <div class="p-3 rounded-xl bg-black/5 dark:bg-white/5 border border-white/5">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <p class="text-[13px] font-bold text-white truncate flex-1">{{ $listing->title }}</p>
                                            @if($listing->status === 'approved')
                                                <span class="w-2 h-2 rounded-full bg-[var(--color-accent-cyan)] shadow-[0_0_5px_rgba(0,242,254,0.8)] mt-1.5 flex-shrink-0"></span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_5px_rgba(239,68,68,0.8)] mt-1.5 flex-shrink-0"></span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-secondary)] flex justify-between">
                                            <span>{{ $listing->host?->name }}</span>
                                            <span class="{{ $listing->status === 'approved' ? 'text-[var(--color-accent-cyan)]' : 'text-red-400' }} font-semibold uppercase tracking-wide">{{ $listing->status }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[13px] text-[var(--color-text-muted)] text-center py-4">No recent history.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
