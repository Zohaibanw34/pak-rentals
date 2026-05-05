<div class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.3)] overflow-hidden pr-fade-up pr-delay-4">
    {{-- Section Header --}}
    <div class="px-6 md:px-8 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center gap-4">
        <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-500/25 flex items-center justify-center text-lg shadow-[0_0_12px_rgba(245,158,11,0.15)]">🛡️</div>
        <div>
            <h3 class="text-[16px] font-bold text-white">Two-Factor Authentication</h3>
            <p class="text-[12px] text-[var(--color-text-muted)] font-medium">Add an extra layer of security to your account</p>
        </div>
        <div class="ml-auto">
            @if ($this->enabled)
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 shadow-[0_0_10px_rgba(16,185,129,0.2)]">✓ Enabled</span>
            @else
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/10 dark:bg-white/10 text-[var(--color-text-muted)] border border-black/10 dark:border-white/10">Disabled</span>
            @endif
        </div>
    </div>

    <div class="px-6 md:px-8 py-8">

        <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed mb-6 max-w-xl">
            @if ($this->enabled)
                @if ($showingConfirmation)
                    Finish enabling two-factor authentication by scanning the QR code below.
                @else
                    2FA is active. Your account is protected with an authenticator app.
                @endif
            @else
                When enabled, you'll be prompted for a secure token from your authenticator app on each login.
            @endif
        </p>

        @if ($this->enabled)
            @if ($showingQrCode)
                <div class="mb-6">
                    <p class="text-[13px] font-semibold text-white mb-4">
                        @if ($showingConfirmation)
                            Scan this QR code with your authenticator app, then enter the OTP below to confirm.
                        @else
                            Scan this QR code with your authenticator app.
                        @endif
                    </p>
                    <div class="inline-block p-3 bg-white rounded-2xl shadow-[0_0_20px_rgba(0,242,254,0.2)]">
                        {!! $this->user->twoFactorQrCodeSvg() !!}
                    </div>
                    <p class="text-[12px] text-[var(--color-text-muted)] mt-3 font-mono">
                        Setup Key: <span class="text-white font-semibold">{{ decrypt($this->user->two_factor_secret) }}</span>
                    </p>
                </div>

                @if ($showingConfirmation)
                    <div class="mb-6 max-w-xs">
                        <label class="pr-label">OTP Code</label>
                        <input id="code" type="text" inputmode="numeric" wire:model="code"
                               wire:keydown.enter="confirmTwoFactorAuthentication"
                               class="pr-input h-12 tracking-widest text-center text-lg font-bold"
                               autofocus autocomplete="one-time-code" placeholder="000000">
                        @error('code') <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p> @enderror
                    </div>
                @endif
            @endif

            @if ($showingRecoveryCodes)
                <div class="mb-6">
                    <p class="text-[13px] font-semibold text-amber-400 mb-3 flex items-center gap-2">
                        ⚠️ Store these recovery codes in a secure password manager.
                    </p>
                    <div class="pr-glass rounded-2xl p-5 border border-black/10 dark:border-white/10 font-mono text-[13px] text-[var(--color-text-secondary)] grid grid-cols-2 gap-2">
                        @foreach (json_decode(decrypt($this->user->two_factor_recovery_codes), true) as $code)
                            <div class="bg-black/5 dark:bg-white/5 px-3 py-1.5 rounded-lg text-white tracking-wider">{{ $code }}</div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

        <div class="flex flex-wrap gap-3 pt-4 border-t border-black/10 dark:border-white/10">
            @if (! $this->enabled)
                <x-confirms-password wire:then="enableTwoFactorAuthentication">
                    <button type="button" wire:loading.attr="disabled"
                            class="pr-btn pr-btn-primary px-8 disabled:opacity-50">
                        Enable 2FA
                    </button>
                </x-confirms-password>
            @else
                @if ($showingRecoveryCodes)
                    <x-confirms-password wire:then="regenerateRecoveryCodes">
                        <button type="button" class="pr-btn pr-btn-outline px-6">
                            🔄 Regenerate Codes
                        </button>
                    </x-confirms-password>
                @elseif ($showingConfirmation)
                    <x-confirms-password wire:then="confirmTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled"
                                class="pr-btn pr-btn-primary px-8 disabled:opacity-50">
                            Confirm & Activate
                        </button>
                    </x-confirms-password>
                @else
                    <x-confirms-password wire:then="showRecoveryCodes">
                        <button type="button" class="pr-btn pr-btn-outline px-6">
                            🔑 Show Recovery Codes
                        </button>
                    </x-confirms-password>
                @endif

                @if ($showingConfirmation)
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled"
                                class="pr-btn pr-btn-outline px-6 border-white/20 text-[var(--color-text-secondary)] hover:text-white disabled:opacity-50">
                            Cancel
                        </button>
                    </x-confirms-password>
                @else
                    <x-confirms-password wire:then="disableTwoFactorAuthentication">
                        <button type="button" wire:loading.attr="disabled"
                                class="pr-btn px-6 bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 transition-all disabled:opacity-50">
                            Disable 2FA
                        </button>
                    </x-confirms-password>
                @endif
            @endif
        </div>
    </div>
</div>
