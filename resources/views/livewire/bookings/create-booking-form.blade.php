<div>
    <div class="space-y-6">
        <div>
            <label class="pr-label text-white">Start Date</label>
            <input wire:model.live="startDate" type="date" class="pr-input py-3">
            @error('startDate') <p class="text-[12px] text-red-400 font-medium mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="pr-label text-white">End Date</label>
            <input wire:model.live="endDate" type="date" class="pr-input py-3">
            @error('endDate') <p class="text-[12px] text-red-400 font-medium mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-[var(--color-border-glow)]">
            <h4 class="text-[13px] font-bold text-white uppercase tracking-wider mb-4">Price Breakdown</h4>
            
            <div class="space-y-3">
                <div class="flex justify-between items-center text-[14px]">
                    <span class="text-[var(--color-text-secondary)]">Rs {{ number_format($listing->price_per_day) }} x {{ $this->nights }} nights</span>
                    <span class="text-white font-medium">Rs {{ number_format($this->listingAmount) }}</span>
                </div>
                
                <div class="flex justify-between items-center text-[14px]">
                    <span class="text-[var(--color-text-secondary)] flex items-center gap-1">Platform Fee <span class="text-[10px] bg-black/10 dark:bg-white/10 px-1.5 rounded">{{ $this->commissionPercent }}%</span></span>
                    <span class="text-white font-medium">Rs {{ number_format($this->commissionAmount) }}</span>
                </div>
            </div>
            
            <div class="flex justify-between items-center mt-5 pt-4 border-t border-black/10 dark:border-white/10">
                <span class="text-[16px] font-bold text-white">Total</span>
                <span class="text-[20px] font-black pr-gradient-text">Rs {{ number_format($this->totalAmount) }}</span>
            </div>
        </div>

        <button wire:click="submit" type="button" class="pr-btn pr-btn-primary w-full py-4 text-[16px] shadow-[0_10px_30px_rgba(0,114,255,0.4)] hover:shadow-[0_15px_40px_rgba(0,114,255,0.6)]">
            Confirm Booking Request
        </button>
    </div>
</div>
