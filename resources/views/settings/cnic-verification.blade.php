<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="pr-glass rounded-3xl p-8">
            <h1 class="text-3xl font-bold text-white mb-2">CNIC <span class="pr-gradient-text">Verification</span></h1>
            <p class="text-[var(--color-text-secondary)] mb-6">Submit or update your CNIC so admins can verify your identity.</p>

            <div class="mb-6 px-4 py-3 rounded-2xl border {{ auth()->user()->verified_at ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400' : 'border-amber-500/30 bg-amber-500/10 text-amber-400' }}">
                {{ auth()->user()->verified_at ? 'Your CNIC is verified.' : 'Your CNIC is not verified yet.' }}
            </div>

            <form method="POST" action="{{ route('settings.cnic-verification.update') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="pr-label">CNIC Number</label>
                    <input name="cnic" value="{{ old('cnic', auth()->user()->cnic) }}" class="pr-input w-full" required>
                </div>
                <button type="submit" class="pr-btn pr-btn-primary">Save CNIC</button>
            </form>
        </div>
    </div>
</x-app-layout>
