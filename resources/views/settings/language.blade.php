<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="pr-glass rounded-3xl p-8">
            <h1 class="text-3xl font-bold text-white mb-2">Language <span class="pr-gradient-text">Preference</span></h1>
            <p class="text-[var(--color-text-secondary)] mb-8">This keeps a quick preference for the current browser session.</p>
            <form method="POST" action="{{ route('settings.language.update') }}" class="space-y-5">
                @csrf
                @method('PUT')
                @php($currentLanguage = session('pak_rentals.language', 'English'))
                <label class="flex items-center justify-between pr-glass rounded-2xl p-5 border border-black/10 dark:border-white/10">
                    <span class="text-white font-medium">English</span>
                    <input type="radio" name="language" value="English" {{ $currentLanguage === 'English' ? 'checked' : '' }}>
                </label>
                <label class="flex items-center justify-between pr-glass rounded-2xl p-5 border border-black/10 dark:border-white/10">
                    <span class="text-white font-medium">Urdu</span>
                    <input type="radio" name="language" value="Urdu" {{ $currentLanguage === 'Urdu' ? 'checked' : '' }}>
                </label>
                <button type="submit" class="pr-btn pr-btn-primary">Save Language</button>
            </form>
        </div>
    </div>
</x-app-layout>
