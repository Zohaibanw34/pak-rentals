<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        <div class="pr-glass rounded-3xl p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white">Edit <span class="pr-gradient-text">Profile</span></h1>
                <p class="text-[var(--color-text-secondary)] mt-2">Keep your web profile aligned with the Flutter app.</p>
            </div>
            <form method="POST" action="{{ route('settings.edit-profile.update') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="pr-label">Full Name</label>
                    <input name="name" value="{{ old('name', auth()->user()->name) }}" class="pr-input w-full" required>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="pr-label">Phone</label>
                        <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="pr-input w-full">
                    </div>
                    <div>
                        <label class="pr-label">City</label>
                        <input name="city" value="{{ old('city', auth()->user()->city) }}" class="pr-input w-full">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="pr-label">Tehsil</label>
                        <input name="tehsil" value="{{ old('tehsil', auth()->user()->tehsil) }}" class="pr-input w-full">
                    </div>
                    <div>
                        <label class="pr-label">CNIC</label>
                        <input name="cnic" value="{{ old('cnic', auth()->user()->cnic) }}" class="pr-input w-full">
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="pr-btn pr-btn-primary">Save Changes</button>
                    <a href="{{ route('profile.portal') }}" class="pr-btn pr-btn-outline no-underline">Back</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
