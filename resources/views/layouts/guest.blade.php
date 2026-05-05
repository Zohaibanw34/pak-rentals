<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pak Rentals') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-[var(--color-bg-base)] text-[var(--color-text-primary)] selection:bg-cyan-500/30 overflow-x-hidden transition-colors duration-300">

    <!-- Custom Cursor -->
    <div id="custom-cursor"></div>
    <div id="custom-cursor-ring"></div>

    <!-- Scroll Progress -->
    <div id="scroll-progress" style="width:0%"></div>

    <!-- Aurora + Orbs -->
    <div class="pr-aurora-bg"></div>
    <div class="purple-orb fixed top-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-900/10 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="cyan-orb fixed bottom-[10%] right-[-5%] w-[400px] h-[400px] bg-cyan-900/10 blur-[100px] rounded-full pointer-events-none"></div>

    {{ $slot }}

    @livewireScripts

    <script>
    // Custom Cursor
    const cursor = document.getElementById('custom-cursor');
    const ring   = document.getElementById('custom-cursor-ring');
    if (cursor && ring) {
        let ringX = 0, ringY = 0, curX = 0, curY = 0;
        document.addEventListener('mousemove', e => {
            curX = e.clientX; curY = e.clientY;
            cursor.style.left = curX + 'px';
            cursor.style.top  = curY + 'px';
        });
        (function animateRing() {
            ringX += (curX - ringX) * 0.12;
            ringY += (curY - ringY) * 0.12;
            ring.style.left = ringX + 'px';
            ring.style.top  = ringY + 'px';
            requestAnimationFrame(animateRing);
        })();
        const interactives = 'a, button, input, select, textarea, label';
        document.querySelectorAll(interactives).forEach(el => {
            el.addEventListener('mouseenter', () => { cursor.classList.add('hovering'); ring.classList.add('hovering'); });
            el.addEventListener('mouseleave', () => { cursor.classList.remove('hovering'); ring.classList.remove('hovering'); });
        });
    }

    // Scroll Progress
    window.addEventListener('scroll', () => {
        const pct = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        const el = document.getElementById('scroll-progress');
        if (el) el.style.width = pct + '%';
    });
    </script>
</body>
</html>
