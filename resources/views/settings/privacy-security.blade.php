<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="pr-glass rounded-3xl p-8 mb-6">
            <h1 class="text-3xl font-bold text-white mb-2">Privacy & <span class="pr-gradient-text">Security</span></h1>
            <p class="text-[var(--color-text-secondary)]">Your account already has Laravel Fortify and Jetstream security tools enabled.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <a href="{{ route('profile.portal') }}" class="pr-glass rounded-3xl p-6 no-underline border border-black/10 dark:border-white/10">
                <h2 class="text-xl font-bold text-white mb-2">Account Security</h2>
                <p class="text-[var(--color-text-secondary)]">Update password, enable two-factor authentication, and review active sessions.</p>
            </a>
            <div class="pr-glass rounded-3xl p-6 border border-black/10 dark:border-white/10">
                <h2 class="text-xl font-bold text-white mb-2">Account Status</h2>
                <p class="text-[var(--color-text-secondary)]">Email verified: {{ auth()->user()->email_verified_at ? 'Yes' : 'No' }}</p>
                <p class="text-[var(--color-text-secondary)] mt-2">Suspended: {{ auth()->user()->suspended_at ? 'Yes' : 'No' }}</p>
                <p class="text-[var(--color-text-secondary)] mt-2">CNIC verified: {{ auth()->user()->verified_at ? 'Yes' : 'No' }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
