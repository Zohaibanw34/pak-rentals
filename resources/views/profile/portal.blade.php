<x-app-layout>
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="pr-glass rounded-3xl p-8 mb-8 pr-fade-up">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <div class="text-sm uppercase tracking-[0.25em] text-[var(--color-accent-cyan)] mb-2">Profile Hub</div>
                    <h1 class="text-4xl font-bold text-white">{{ $user->name }}</h1>
                    <p class="text-[var(--color-text-secondary)] mt-2">{{ $user->email }} @if($user->phone) • {{ $user->phone }} @endif</p>
                    <div class="flex flex-wrap gap-3 mt-4">
                        <span class="px-3 py-1 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-sm text-white">{{ $user->getRoleNames()->first() ?? 'user' }}</span>
                        <span class="px-3 py-1 rounded-full {{ $user->verified_at ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border-amber-500/30' }} border text-sm">
                            {{ $user->verified_at ? 'CNIC Verified' : 'CNIC Pending' }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('settings.edit-profile') }}" class="pr-btn pr-btn-primary no-underline">Edit Profile</a>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="pr-glass rounded-2xl p-5"><div class="text-sm text-[var(--color-text-muted)]">Listings</div><div class="text-3xl font-bold text-white">{{ $user->listings_count }}</div></div>
            <div class="pr-glass rounded-2xl p-5"><div class="text-sm text-[var(--color-text-muted)]">Bookings</div><div class="text-3xl font-bold text-white">{{ $user->bookings_as_renter_count }}</div></div>
            <div class="pr-glass rounded-2xl p-5"><div class="text-sm text-[var(--color-text-muted)]">Saved</div><div class="text-3xl font-bold text-white">{{ $stats['saved'] }}</div></div>
            <div class="pr-glass rounded-2xl p-5"><div class="text-sm text-[var(--color-text-muted)]">Unread</div><div class="text-3xl font-bold text-white">{{ $stats['unread_messages'] }}</div></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach([
                [route('saved.index'), 'Saved Listings', 'Your wishlist and favorites'],
                [route('settings.edit-profile'), 'Edit Profile', 'Name, phone, city, and CNIC'],
                [route('settings.payment-methods'), 'Payment Methods', 'Bank, IBAN, JazzCash, EasyPaisa'],
                [route('settings.language'), 'Language', 'Switch your preferred language'],
                [route('settings.privacy-security'), 'Privacy & Security', 'Passwords, 2FA, device sessions'],
                [route('settings.cnic-verification'), 'CNIC Verification', 'Submit and track ID status'],
            ] as [$href, $title, $desc])
                <a href="{{ $href }}" class="pr-glass rounded-3xl p-6 no-underline hover:-translate-y-1 transition-all duration-300 border border-black/10 dark:border-white/10">
                    <h2 class="text-xl font-bold text-white mb-2">{{ $title }}</h2>
                    <p class="text-[var(--color-text-secondary)]">{{ $desc }}</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
