<div>
    @if ($submitted)
        {{-- Success State --}}
        <div class="pr-glass rounded-3xl p-8 border border-emerald-500/30 shadow-[0_0_30px_rgba(16,185,129,0.1)] text-center"
             x-data x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'center' })">
            <div class="w-16 h-16 rounded-full bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-3xl mx-auto mb-4 shadow-[0_0_20px_rgba(16,185,129,0.3)]">
                ✅
            </div>
            <h4 class="text-[18px] font-bold text-white mb-2">Review Submitted!</h4>
            <p class="text-[14px] text-[var(--color-text-secondary)]">Thank you for sharing your experience.</p>
        </div>

    @elseif ($alreadyReviewed)
        {{-- Already reviewed --}}
        <div class="pr-glass rounded-3xl p-6 border border-amber-500/20 flex items-center gap-4">
            <span class="text-2xl">⭐</span>
            <p class="text-[14px] text-[var(--color-text-secondary)] font-medium">You've already reviewed this listing.</p>
        </div>

    @elseif ($eligibleBooking)
        {{-- Review Form --}}
        <div class="pr-glass rounded-3xl p-8 border border-[var(--color-border-glow)] shadow-[0_10px_40px_rgba(0,0,0,0.4)]">
            <h3 class="text-[18px] font-bold text-white mb-1 flex items-center gap-2">
                <span class="text-amber-400 drop-shadow-[0_0_8px_rgba(251,191,36,0.6)]">⭐</span>
                Leave a Review
            </h3>
            <p class="text-[13px] text-[var(--color-text-muted)] mb-8 font-medium">
                You rented this from {{ $eligibleBooking->start_date->format('d M') }} to {{ $eligibleBooking->end_date->format('d M Y') }}
            </p>

            {{-- Star Rating --}}
            <div class="mb-8">
                <label class="pr-label text-white block mb-3">Your Rating</label>
                <div class="flex items-center gap-2" x-data="{ hovered: 0 }">
                    @for ($i = 1; $i <= 5; $i++)
                    <button
                        type="button"
                        wire:click="setRating({{ $i }})"
                        x-on:mouseenter="hovered = {{ $i }}"
                        x-on:mouseleave="hovered = 0"
                        class="text-4xl transition-all duration-150 focus:outline-none hover:scale-125"
                        :class="{
                            'drop-shadow-[0_0_8px_rgba(251,191,36,0.8)]': hovered >= {{ $i }} || (hovered === 0 && {{ $rating }} >= {{ $i }}),
                            'opacity-30': hovered > 0 ? hovered < {{ $i }} : {{ $rating }} < {{ $i }}
                        }"
                    >★</button>
                    @endfor
                    @if ($rating > 0)
                    <span class="ml-3 text-[13px] font-bold text-amber-400">
                        {{ ['', 'Poor', 'Fair', 'Good', 'Great', 'Excellent'][$rating] }}
                    </span>
                    @endif
                </div>
                @error('rating')
                    <p class="text-[12px] text-red-400 font-medium mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Comment --}}
            <div class="mb-8">
                <label class="pr-label text-white block mb-2">
                    Comment <span class="text-[var(--color-text-muted)] font-normal text-[11px] ml-1">(optional)</span>
                </label>
                <textarea
                    wire:model="comment"
                    rows="4"
                    placeholder="Share your experience — was it as described? Would you recommend it?"
                    class="pr-input py-4 resize-none text-[14px] leading-relaxed"
                    maxlength="1000"
                ></textarea>
                <div class="flex justify-end mt-1">
                    <span class="text-[11px] text-[var(--color-text-muted)]">{{ strlen($comment) }}/1000</span>
                </div>
                @error('comment')
                    <p class="text-[12px] text-red-400 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                wire:click="submit"
                wire:loading.attr="disabled"
                type="button"
                class="pr-btn pr-btn-primary w-full py-4 text-[15px] shadow-[0_10px_30px_rgba(0,114,255,0.3)] disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <span wire:loading.remove>Submit Review ✨</span>
                <span wire:loading class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Submitting...
                </span>
            </button>
        </div>
    @endif
</div>
