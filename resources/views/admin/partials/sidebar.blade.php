@php
    $pendingListingsCount = \App\Models\Listing::where('status', 'pending')->count();
    $openReportsCount = \App\Models\Report::whereIn('status', ['open', 'under_review'])->count();
@endphp

<div x-data="{ open: false }" class="relative z-40">
    <!-- Mobile Toggle Button -->
    <div class="md:hidden fixed bottom-6 right-6 z-50">
        <button @click="open = !open" 
                class="p-4 bg-[var(--color-accent-cyan)] text-[var(--color-bg-base)] rounded-full shadow-[0_0_20px_rgba(0,242,254,0.4)] flex items-center justify-center transition-transform duration-300 active:scale-95"
                :class="open ? 'rotate-90' : ''">
            <svg x-show="!open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7"/></svg>
            <svg x-show="open" style="display:none" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Sidebar Container -->
    <div :class="open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
         class="fixed md:sticky top-0 md:top-6 left-0 h-full md:h-[calc(100vh-120px)] w-[280px] md:w-[240px] pr-glass border-r md:border border-[var(--color-border-glass)] flex-shrink-0 py-6 flex flex-col md:rounded-3xl transition-transform duration-300 ease-in-out z-40 bg-[var(--color-bg-base)] md:bg-transparent overflow-y-auto">
        
        <div class="px-6 border-b border-black/10 dark:border-white/10 pb-6 mb-6">
            <a href="{{ route('home') }}" class="text-[18px] font-bold tracking-wide flex items-center gap-3 pr-gradient-text no-underline">
                <span class="text-2xl drop-shadow-[0_0_10px_rgba(0,242,254,0.5)]">🔮</span> Admin Panel
            </a>
        </div>
        
        <div class="px-4 space-y-2 flex-grow">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border border-[var(--color-accent-cyan)]/30 shadow-[0_0_15px_rgba(0,242,254,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <span class="text-lg">📊</span> Analytics
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.users') ? 'bg-[var(--color-accent-purple)]/20 text-[var(--color-accent-purple)] border border-[var(--color-accent-purple)]/30 shadow-[0_0_15px_rgba(161,140,209,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <span class="text-lg">👥</span> Users
            </a>
            <a href="{{ route('admin.listings') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.listings') ? 'bg-[var(--color-accent-pink)]/20 text-[var(--color-accent-pink)] border border-[var(--color-accent-pink)]/30 shadow-[0_0_15px_rgba(251,194,235,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <div class="flex items-center gap-3"><span class="text-lg">📋</span> Listings</div>
                @if($pendingListingsCount > 0)
                <span class="bg-[var(--color-accent-pink)] text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-[0_0_10px_rgba(251,194,235,0.5)]">{{ $pendingListingsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.bookings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.bookings') ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 shadow-[0_0_15px_rgba(16,185,129,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <span class="text-lg">📅</span> Bookings
            </a>
            <a href="{{ route('admin.payouts') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.payouts') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 shadow-[0_0_15px_rgba(245,158,11,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <span class="text-lg">💸</span> Payouts
            </a>
            <a href="{{ route('admin.reports') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-[14px] font-medium transition-colors no-underline {{ request()->routeIs('admin.reports') ? 'bg-red-500/20 text-red-400 border border-red-500/30 shadow-[0_0_15px_rgba(239,68,68,0.1)]' : 'text-[var(--color-text-primary)]/70 hover:bg-black/5 dark:hover:bg-white/5 hover:text-[var(--color-text-primary)]' }}">
                <div class="flex items-center gap-3"><span class="text-lg">🚩</span> Reports</div>
                @if($openReportsCount > 0)
                <span class="bg-red-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-[0_0_10px_rgba(239,68,68,0.5)]">{{ $openReportsCount }}</span>
                @endif
            </a>
        </div>

        <div class="px-6 pt-6 border-t border-black/10 dark:border-white/10 mt-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-[13px] font-medium text-[var(--color-text-muted)] hover:text-[var(--color-text-primary)] transition-colors no-underline">
                ← Exit to User View
            </a>
        </div>
    </div>

    <!-- Backdrop -->
    <div x-show="open" 
         style="display:none"
         @click="open = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="md:hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-30">
    </div>
</div>
