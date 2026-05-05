<x-app-layout>
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10 h-[calc(100vh-80px)] min-h-[600px] flex flex-col">
        
        <div class="mb-8 pr-fade-up flex-shrink-0">
            <h2 class="text-3xl font-bold text-white mb-1 flex items-center gap-3">
                <span class="text-[var(--color-accent-blue)] drop-shadow-[0_0_10px_rgba(59,130,246,0.5)]">✉️</span> Messages
            </h2>
            <p class="text-[var(--color-text-secondary)] font-medium text-[14px]">Your private conversations with hosts and renters</p>
        </div>

        <div class="flex-1 pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)] pr-fade-up pr-delay-1 flex flex-col mb-4">
            <livewire:inbox.chat-box
                :partner="request('partner')"
                :listing="request('listing')"
            />
        </div>
    </div>
</x-app-layout>
