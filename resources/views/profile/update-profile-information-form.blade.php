<div class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.3)] overflow-hidden pr-fade-up pr-delay-2">
    {{-- Section Header --}}
    <div class="px-6 md:px-8 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center gap-4">
        <div class="w-9 h-9 rounded-xl bg-[var(--color-accent-cyan)]/15 border border-[var(--color-accent-cyan)]/25 flex items-center justify-center text-lg shadow-[0_0_12px_rgba(0,242,254,0.15)]">👤</div>
        <div>
            <h3 class="text-[16px] font-bold text-white">Profile Information</h3>
            <p class="text-[12px] text-[var(--color-text-muted)] font-medium">Update your name, contact details and location</p>
        </div>
    </div>

    <div class="px-6 md:px-8 py-8">
        <form wire:submit="updateProfileInformation" class="space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Name --}}
                <div>
                    <label class="pr-label">Full Name</label>
                    <input id="name" type="text" wire:model="state.name"
                           class="pr-input h-12" required autocomplete="name"
                           placeholder="Your full name">
                    @error('name', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="pr-label">Email Address</label>
                    <input id="email" type="email" wire:model="state.email"
                           class="pr-input h-12" required autocomplete="username"
                           placeholder="you@example.com">
                    @error('email', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                        <p class="text-[12px] text-amber-400 font-medium mt-1.5 flex items-center gap-1.5">
                            ⚠️ Email unverified.
                            <button type="button" wire:click.prevent="sendEmailVerification"
                                    class="underline hover:text-white transition-colors">Resend link</button>
                        </p>
                        @if ($this->verificationLinkSent)
                            <p class="text-[12px] text-emerald-400 font-medium mt-1">✓ Verification link sent!</p>
                        @endif
                    @endif
                </div>

                {{-- Phone --}}
                <div>
                    <label class="pr-label">Phone Number</label>
                    <input id="phone" type="text" wire:model="state.phone"
                           class="pr-input h-12" autocomplete="tel"
                           placeholder="+92 300 0000000">
                    @error('phone', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CNIC --}}
                <div>
                    <label class="pr-label">CNIC <span class="text-[var(--color-text-muted)] font-normal normal-case text-[11px] ml-1">(optional)</span></label>
                    <input id="cnic" type="text" wire:model="state.cnic"
                           class="pr-input h-12"
                           placeholder="12345-1234567-1">
                    @error('cnic', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- City --}}
                <div>
                    <label class="pr-label">City</label>
                    <input id="city" type="text" wire:model="state.city"
                           class="pr-input h-12"
                           placeholder="e.g. Bahawalpur">
                    @error('city', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tehsil --}}
                <div>
                    <label class="pr-label">Tehsil <span class="text-[var(--color-text-muted)] font-normal normal-case text-[11px] ml-1">(optional)</span></label>
                    <input id="tehsil" type="text" wire:model="state.tehsil"
                           class="pr-input h-12"
                           placeholder="e.g. Hasilpur">
                    @error('tehsil', 'updateProfileInformation')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-black/10 dark:border-white/10">
                <div wire:loading wire:target="updateProfileInformation"
                     class="text-[13px] text-[var(--color-accent-cyan)] font-semibold flex items-center gap-2 animate-pulse">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Saving...
                </div>
                <div x-data="{ saved: false }"
                     x-on:saved.window="saved = true; setTimeout(() => saved = false, 3000)"
                     x-show="saved"
                     class="text-[13px] text-emerald-400 font-semibold flex items-center gap-1.5">
                    ✓ Saved successfully
                </div>
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="pr-btn pr-btn-primary px-8 disabled:opacity-50">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
