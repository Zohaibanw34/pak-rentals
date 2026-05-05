<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo"></x-slot>

        <div class="text-center mb-6">
            <div style="font-size:2.5rem;margin-bottom:0.75rem">🔐</div>
            <h1 style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:1.4rem;color:var(--color-text-primary);margin-bottom:0.35rem">
                Confirm Password
            </h1>
            <p style="font-size:0.82rem;color:var(--color-text-muted);line-height:1.55">
                This is a secure area of the application. Please confirm your password before continuing.
            </p>
        </div>

        @if ($errors->any())
        <div class="pr-alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <p style="font-size:0.8rem">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <div>
                <label class="pr-label" for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" autofocus class="pr-input">
            </div>

            <button type="submit" class="pr-btn pr-btn-primary" style="width:100%;padding:0.75rem;font-size:0.95rem;margin-top:1.5rem">
                Confirm
            </button>
        </form>
    </x-authentication-card>
</x-guest-layout>
