<div class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.3)] overflow-hidden pr-fade-up pr-delay-3">
    {{-- Section Header --}}
    <div class="px-6 md:px-8 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center gap-4">
        <div class="w-9 h-9 rounded-xl bg-[var(--color-accent-purple)]/15 border border-[var(--color-accent-purple)]/25 flex items-center justify-center text-lg shadow-[0_0_12px_rgba(161,140,209,0.15)]">🔒</div>
        <div>
            <h3 class="text-[16px] font-bold text-white">Update Password</h3>
            <p class="text-[12px] text-[var(--color-text-muted)] font-medium">Use a long, random password to keep your account secure</p>
        </div>
    </div>

    <div class="px-6 md:px-8 py-8">
        <form wire:submit="updatePassword" class="space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="pr-label">Current Password</label>
                    <input id="current_password" type="password" wire:model="state.current_password"
                           class="pr-input h-12" autocomplete="current-password"
                           placeholder="••••••••">
                    @error('current_password', 'updatePassword')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="pr-label">New Password</label>
                    <input id="password" type="password" wire:model="state.password"
                           class="pr-input h-12" autocomplete="new-password"
                           placeholder="••••••••">
                    @error('password', 'updatePassword')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="pr-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" wire:model="state.password_confirmation"
                           class="pr-input h-12" autocomplete="new-password"
                           placeholder="••••••••">
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-black/10 dark:border-white/10">
                <div wire:loading wire:target="updatePassword"
                     class="text-[13px] text-[var(--color-accent-purple)] font-semibold flex items-center gap-2 animate-pulse">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Updating...
                </div>
                <div x-data="{ saved: false }"
                     x-on:saved.window="saved = true; setTimeout(() => saved = false, 3000)"
                     x-show="saved"
                     class="text-[13px] text-emerald-400 font-semibold flex items-center gap-1.5">
                    ✓ Password updated
                </div>
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="pr-btn pr-btn-primary px-8 disabled:opacity-50">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</div>
