<div>
    @if($booking->status === 'completed')
        {{-- Already completed — show static badge --}}
        <div class="flex items-center gap-2 text-emerald-400 text-sm font-bold">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Handover Completed
        </div>
    @else
        <button
            wire:click="finalize"
            wire:loading.attr="disabled"
            @click="$dispatch('handover-finalized-pending')"
            {{ !$allProofsSubmitted ? 'disabled' : '' }}
            class="relative px-10 py-3 font-black rounded-xl transition-all text-sm uppercase tracking-wider
                   {{ $allProofsSubmitted
                       ? 'bg-gradient-to-r from-cyan-600 to-purple-600 hover:from-cyan-500 hover:to-purple-500 text-white shadow-lg shadow-cyan-500/20 cursor-pointer'
                       : 'bg-black/5 dark:bg-white/5 text-gray-600 border border-black/10 dark:border-white/10 cursor-not-allowed' }}">

            <span wire:loading.remove wire:target="finalize">
                @if(!$allProofsSubmitted)
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        All 4 Proofs Required
                    </span>
                @else
                    FINALIZE HANDOVER
                @endif
            </span>
            <span wire:loading wire:target="finalize" class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Finalizing…
            </span>
        </button>
    @endif
</div>
