<x-app-layout>
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">

        <div class="mb-10 pr-fade-up">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-[14px] text-[var(--color-text-secondary)] hover:text-white transition-colors mb-4 no-underline group">
                <span class="group-hover:-translate-x-1 transition-transform">←</span> Back to Dashboard
            </a>
            <h1 class="text-3xl font-bold text-white">
                Manage <span class="pr-gradient-text">Availability</span>
            </h1>
            <p class="text-[var(--color-text-secondary)] mt-1 font-medium">{{ $listing->title }}</p>
        </div>

        @if (session('success'))
        <div class="pr-glass border-[var(--color-accent-cyan)] border-l-4 px-5 py-4 rounded-xl mb-8 flex items-center gap-3 pr-fade-up">
            <div class="w-8 h-8 rounded-full bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] flex items-center justify-center">✓</div>
            <div class="font-medium text-white">{{ session('success') }}</div>
        </div>
        @endif

        <!-- Set Availability Form -->
        <div class="pr-glass rounded-3xl p-8 mb-8 pr-fade-up border border-black/10 dark:border-white/10">
            <h2 class="text-[18px] font-bold text-white mb-6 flex items-center gap-2">
                <span class="text-[var(--color-accent-cyan)]">📅</span> Set Date Range
            </h2>
            <form method="POST" action="{{ route('listings.availability.update', $listing) }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                @csrf
                <div>
                    <label class="pr-label">Start Date</label>
                    <input type="date" name="start_date" class="pr-input" required>
                </div>
                <div>
                    <label class="pr-label">End Date</label>
                    <input type="date" name="end_date" class="pr-input" required>
                </div>
                <div>
                    <label class="pr-label">Availability</label>
                    <select name="is_available" class="pr-input bg-[var(--color-bg-base)]" required>
                        <option value="0">🔴 Block</option>
                        <option value="1" selected>🟢 Available</option>
                    </select>
                </div>
                <div>
                    <label class="pr-label">Note (Optional)</label>
                    <input type="text" name="note" class="pr-input" placeholder="e.g. Maintenance">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="pr-btn pr-btn-primary w-full">Apply</button>
                </div>
            </form>
        </div>

        <!-- Availability Entries -->
        <div class="pr-glass rounded-3xl p-8 pr-fade-up pr-delay-1 border border-black/10 dark:border-white/10">
            <h2 class="text-[18px] font-bold text-white mb-6 flex items-center gap-2">
                <span class="text-[var(--color-accent-purple)]">📋</span> Recent Entries
            </h2>
            <div class="space-y-3">
                @forelse ($availabilityRows as $row)
                <div class="flex items-center justify-between p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:bg-black/10 dark:bg-white/10 transition-all">
                    <div>
                        <p class="font-bold text-white">{{ $row->date->format('D, d M Y') }}</p>
                        <p class="text-[12px] text-[var(--color-text-muted)] mt-0.5">{{ $row->note ?: 'No note' }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border
                        {{ $row->is_available
                            ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30'
                            : 'bg-red-500/20 text-red-400 border-red-500/30' }}">
                        {{ $row->is_available ? '✓ Available' : '✗ Blocked' }}
                    </span>
                </div>
                @empty
                <div class="text-center py-10">
                    <div class="text-4xl mb-3 opacity-30">📅</div>
                    <p class="text-[var(--color-text-muted)] font-medium">No availability rules set yet.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
