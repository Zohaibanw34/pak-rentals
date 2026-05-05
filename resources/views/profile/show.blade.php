<x-app-layout>
    <div class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">

        {{-- Page Header --}}
        <div class="mb-10 pr-fade-up">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-1">
                My <span class="pr-gradient-text">Profile</span>
            </h1>
            <p class="text-[var(--color-text-secondary)] font-medium text-[14px]">Manage your account settings and security</p>
        </div>

        {{-- Avatar + Name Hero --}}
        <div class="pr-glass rounded-3xl p-6 md:p-8 mb-8 flex flex-col sm:flex-row items-center gap-6 border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.4)] pr-fade-up pr-delay-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[var(--color-accent-purple)]/10 blur-[80px] -z-0 translate-x-1/3 -translate-y-1/3 rounded-full pointer-events-none"></div>
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-purple)] p-0.5 shadow-[0_0_25px_rgba(0,242,254,0.4)] shrink-0 relative z-10">
                <div class="w-full h-full rounded-full bg-[var(--color-bg-base)] flex items-center justify-center text-3xl font-black text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
            <div class="relative z-10 text-center sm:text-left">
                <h2 class="text-2xl font-bold text-white mb-1">{{ auth()->user()->name }}</h2>
                <p class="text-[var(--color-text-secondary)] text-[14px] font-medium">{{ auth()->user()->email }}</p>
                @if(auth()->user()->city)
                <p class="text-[var(--color-accent-cyan)] text-[13px] font-semibold mt-1 flex items-center justify-center sm:justify-start gap-1">
                    <span>📍</span> {{ auth()->user()->city }}{{ auth()->user()->tehsil ? ', '.auth()->user()->tehsil : '' }}
                </p>
                @endif
            </div>
            @if(auth()->user()->hasAnyRole(['admin','moderator']))
            <div class="sm:ml-auto relative z-10">
                <span class="px-4 py-2 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border border-[var(--color-accent-cyan)]/30 shadow-[0_0_15px_rgba(0,242,254,0.2)]">
                    ⚡ {{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'user') }}
                </span>
            </div>
            @endif
        </div>

        <div class="space-y-6">

            {{-- ===== PROFILE INFORMATION ===== --}}
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
            @livewire('profile.update-profile-information-form')
            @endif

            {{-- ===== UPDATE PASSWORD ===== --}}
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
            @livewire('profile.update-password-form')
            @endif

            {{-- ===== TWO FACTOR AUTH ===== --}}
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
            @livewire('profile.two-factor-authentication-form')
            @endif

            {{-- ===== BROWSER SESSIONS ===== --}}
            @livewire('profile.logout-other-browser-sessions-form')

            {{-- ===== DELETE ACCOUNT ===== --}}
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
            @livewire('profile.delete-user-form')
            @endif

        </div>
    </div>
</x-app-layout>
