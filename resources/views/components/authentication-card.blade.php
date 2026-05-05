<div class="min-h-screen flex flex-col items-center justify-center relative" style="padding:2rem 1rem">
    <!-- Background -->
    <div class="pr-mesh-bg" aria-hidden="true"></div>
    <div class="pr-grid-lines" aria-hidden="true"></div>

    <!-- Orbs -->
    <div class="pr-orb pr-orb-blue" style="width:400px;height:400px;top:-100px;left:-100px;opacity:0.4;filter:blur(80px);position:fixed"></div>
    <div class="pr-orb pr-orb-violet" style="width:350px;height:350px;bottom:-80px;right:-80px;opacity:0.35;filter:blur(80px);position:fixed"></div>

    <!-- Logo -->
    <div class="relative z-10 mb-8 text-center pr-fade-up">
        <a href="{{ route('home') }}" style="text-decoration:none;display:inline-flex;flex-direction:column;align-items:center;gap:0.5rem">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl pr-pulse-glow"
                 style="background:linear-gradient(135deg,#2563eb,#7c3aed)">🏠</div>
            <span style="font-family:'Space Grotesk',sans-serif;font-size:1.3rem;font-weight:700;background:linear-gradient(135deg,#63b3ff,#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
                Pak Rentals
            </span>
        </a>
    </div>

    <!-- Card -->
    <div class="relative z-10 w-full pr-glass pr-fade-up pr-delay-1" style="max-width:420px;padding:2.25rem">
        {{ $slot }}
    </div>
</div>
