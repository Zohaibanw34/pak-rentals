<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo"></x-slot>

        <div class="text-center mb-6">
            <div style="font-size:2.5rem;margin-bottom:0.75rem">🔒</div>
            <h1 style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:1.4rem;color:var(--color-text-primary);margin-bottom:0.35rem">
                Two-Factor Authentication
            </h1>
        </div>

        @if ($errors->any())
        <div class="pr-alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <p style="font-size:0.8rem">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <div x-data="{ recovery: false }">
            <div class="mb-6 text-[0.82rem] text-[var(--color-text-muted)] leading-relaxed" x-show="! recovery">
                {{ __('Please confirm access to your account by entering the authentication code provided by your authenticator application.') }}
            </div>

            <div class="mb-6 text-[0.82rem] text-[var(--color-text-muted)] leading-relaxed" x-cloak x-show="recovery">
                {{ __('Please confirm access to your account by entering one of your emergency recovery codes.') }}
            </div>

            <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-4">
                @csrf

                <div x-show="! recovery">
                    <label class="pr-label" for="code">Authentication Code</label>
                    <input id="code" type="text" inputmode="numeric" name="code" autofocus x-ref="code" autocomplete="one-time-code" class="pr-input">
                </div>

                <div x-cloak x-show="recovery">
                    <label class="pr-label" for="recovery_code">Recovery Code</label>
                    <input id="recovery_code" type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code" class="pr-input">
                </div>

                <div class="flex flex-col items-center gap-4 mt-6">
                    <button type="submit" class="pr-btn pr-btn-primary w-full" style="padding:0.75rem;font-size:0.95rem">
                        {{ __('Log in') }}
                    </button>

                    <button type="button" class="text-[0.83rem] font-semibold text-[var(--color-text-muted)] hover:text-[var(--color-text-primary)] transition-colors"
                                    x-show="! recovery"
                                    x-on:click="
                                        recovery = true;
                                        $nextTick(() => { $refs.recovery_code.focus() })
                                    ">
                        {{ __('Use a recovery code instead') }}
                    </button>

                    <button type="button" class="text-[0.83rem] font-semibold text-[var(--color-text-muted)] hover:text-[var(--color-text-primary)] transition-colors"
                                    x-cloak
                                    x-show="recovery"
                                    x-on:click="
                                        recovery = false;
                                        $nextTick(() => { $refs.code.focus() })
                                    ">
                        {{ __('Use an authentication code instead') }}
                    </button>
                </div>
            </form>
        </div>
    </x-authentication-card>
</x-guest-layout>
