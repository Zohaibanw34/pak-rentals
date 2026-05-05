<div>
    @if($reviews->isEmpty())
        {{-- Empty state --}}
        <div class="text-center py-20 px-4">
            <div class="text-6xl mb-5 opacity-20">⭐</div>
            <p class="text-white/40 text-sm font-medium mb-6">No reviews yet. Be the first to rent and share your experience!</p>
            <a href="{{ route('browse') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold no-underline transition-all"
               style="background:rgba(0,240,255,.1);border:1px solid rgba(0,240,255,.25);color:var(--c1)">
                Browse listings →
            </a>
        </div>
    @else
        @php
            $row1 = $reviews->take(ceil($reviews->count() / 2));
            $row2 = $reviews->skip(ceil($reviews->count() / 2));
            // Pad rows so marquee has enough cards to fill the screen
            while ($row1->count() < 6) { $row1 = $row1->concat($row1); }
            while ($row2->count() < 6) { $row2 = $row2->concat($row2); }
        @endphp

        <div class="pr-reviews-marquee-wrap" style="display:flex;flex-direction:column;gap:1.5rem;">

            {{-- Row 1 — forward --}}
            <div style="overflow:hidden;">
                <div class="pr-reviews-track" style="padding:0.25rem 0;">
                    @foreach($row1->concat($row1) as $review)
                    <div class="pr-review-card">
                        <div class="pr-review-quote">"</div>

                        <div class="pr-review-stars">
                            @for($s = 1; $s <= 5; $s++)
                            <span class="{{ $s <= $review->rating ? 'on' : 'off' }}">★</span>
                            @endfor
                        </div>

                        <p class="pr-review-text">{{ $review->comment }}</p>

                        <div class="pr-review-footer">
                            <div class="pr-review-avatar">
                                {{ strtoupper(substr($review->reviewer->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="pr-review-name">{{ $review->reviewer->name ?? 'Anonymous' }}</div>
                                @if($review->listing)
                                <a href="{{ route('listings.show', $review->listing) }}" class="pr-review-listing">
                                    {{ Str::limit($review->listing->title, 34) }}
                                </a>
                                @endif
                            </div>
                            <div class="pr-review-date">{{ $review->created_at->format('M Y') }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Row 2 — reverse --}}
            <div style="overflow:hidden;">
                <div class="pr-reviews-track pr-reviews-track-rev" style="padding:0.25rem 0;">
                    @foreach($row2->concat($row2) as $review)
                    <div class="pr-review-card">
                        <div class="pr-review-quote">"</div>

                        <div class="pr-review-stars">
                            @for($s = 1; $s <= 5; $s++)
                            <span class="{{ $s <= $review->rating ? 'on' : 'off' }}">★</span>
                            @endfor
                        </div>

                        <p class="pr-review-text">{{ $review->comment }}</p>

                        <div class="pr-review-footer">
                            <div class="pr-review-avatar" style="background:linear-gradient(135deg,var(--c3),var(--c2));">
                                {{ strtoupper(substr($review->reviewer->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="pr-review-name">{{ $review->reviewer->name ?? 'Anonymous' }}</div>
                                @if($review->listing)
                                <a href="{{ route('listings.show', $review->listing) }}" class="pr-review-listing">
                                    {{ Str::limit($review->listing->title, 34) }}
                                </a>
                                @endif
                            </div>
                            <div class="pr-review-date">{{ $review->created_at->format('M Y') }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    @endif
</div>