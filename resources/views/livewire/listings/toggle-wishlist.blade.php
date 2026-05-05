<button
    wire:click.stop="toggle"
    wire:loading.attr="disabled"
    type="button"
    title="{{ $saved ? 'Remove from wishlist' : 'Save to wishlist' }}"
    class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 focus:outline-none disabled:opacity-60
           {{ $saved
               ? 'bg-pink-500/30 border border-pink-500/50 text-pink-400 shadow-[0_0_12px_rgba(236,72,153,0.4)] hover:bg-pink-500/20'
               : 'pr-glass text-white/50 hover:text-pink-400 hover:bg-pink-500/20 hover:border-pink-500/30 hover:shadow-[0_0_10px_rgba(236,72,153,0.3)]' }}"
    x-data
    x-on:click.stop>
    <svg class="w-4 h-4 transition-transform duration-200 {{ $saved ? 'scale-110' : '' }}"
         viewBox="0 0 24 24"
         fill="{{ $saved ? 'currentColor' : 'none' }}"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>
</button>
