<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Pak Rentals') }} &mdash; Rent Anything in Pakistan</title>
    <meta name="description" content="Pakistan's premier peer-to-peer rental marketplace. Rent homes, vehicles, shadi wear & more in Bahawalpur and across Pakistan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-[var(--color-bg-base)] text-[var(--color-text-primary)] selection:bg-cyan-500/30 overflow-x-hidden transition-colors duration-300">

    <div id="page-loader">
        <div class="loader-logo">PAK RENTALS</div>
        <div class="loader-bar"><div class="loader-bar-fill"></div></div>
    </div>

    <div id="custom-cursor"></div>
    <div id="custom-cursor-ring"></div>
    <div id="scroll-progress" style="width:0%"></div>
    <canvas id="particle-canvas"></canvas>
    <div class="pr-aurora-bg"></div>
    <div class="purple-orb fixed top-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-900/10 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="cyan-orb fixed bottom-[10%] right-[-5%] w-[400px] h-[400px] bg-cyan-900/10 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="relative z-10 min-h-screen flex flex-col">
        @livewire('navigation-menu')

        @if (isset($header))
            <header class="pr-navbar">
                <div class="max-w-[1400px] mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="flex-grow relative z-10">
            {{ $slot }}
        </main>
    </div>

    {{--
        FIX 1: Use addslashes() around session/error strings to prevent JS injection
        when messages contain quotes or special characters.
    --}}
    <div x-data="{
        notifications: [],
        add(message, type = 'success') {
            const id = Date.now();
            this.notifications.push({ id, message, type });
            setTimeout(() => {
                this.notifications = this.notifications.filter(n => n.id !== id);
            }, 5000);
        }
    }"
    x-init="
        @if(session('success')) add('{{ addslashes(session('success')) }}', 'success'); @endif
        @if(session('error')) add('{{ addslashes(session('error')) }}', 'error'); @endif
        @if($errors->any()) add('{{ addslashes($errors->first()) }}', 'error'); @endif
    "
    @toast-notify.window="add($event.detail.message, $event.detail.type)"
    class="pr-toast">
        <template x-for="n in notifications" :key="n.id">
            <div :class="{
                'pr-toast-item pr-toast-success': n.type === 'success',
                'pr-toast-item pr-toast-error': n.type === 'error',
                'pr-toast-item pr-toast-info': n.type === 'info'
            }"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-8"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform translate-x-8">
                <span x-show="n.type === 'success'" class="text-emerald-400">&#x2728;</span>
                <span x-show="n.type === 'error'" class="text-red-400">&#x26A0;&#xFE0F;</span>
                <span x-show="n.type === 'info'" class="text-blue-400">&#x2139;&#xFE0F;</span>
                <span class="text-[14px] font-medium text-white" x-text="n.message"></span>
                <button @click="notifications = notifications.filter(notif => notif.id !== n.id)" class="ml-4 text-white/40 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </template>
    </div>

    @stack('modals')
    @livewireScripts
    @stack('scripts')

    <script>
    // ─── Page Loader ─────────────────────────────────────────────────────────────
    // FIX 2: Removed { once: true } from both listeners so whichever fires last
    // (DOMContentLoaded vs load) will still call hidePageLoader. Added a flag to
    // prevent double execution.
    let loaderHidden = false;

    function hidePageLoader() {
        if (loaderHidden) return;
        loaderHidden = true;
        const loader = document.getElementById('page-loader');
        if (loader) loader.classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(hidePageLoader, 600);
    });

    window.addEventListener('load', () => {
        setTimeout(hidePageLoader, 300);
    });

    // Absolute fallback in case neither event fires in time
    setTimeout(hidePageLoader, 2500);

    // ─── Custom Cursor ────────────────────────────────────────────────────────────
    const cursor = document.getElementById('custom-cursor');
    const ring   = document.getElementById('custom-cursor-ring');

    if (cursor && ring) {
        let ringX = 0, ringY = 0, curX = 0, curY = 0;
        let cursorEnabled = false;

        function enableCustomCursor() {
            if (cursorEnabled || !window.matchMedia('(pointer: fine)').matches) return;
            cursorEnabled = true;
            document.documentElement.classList.add('custom-cursor-active');
        }

        document.addEventListener('mousemove', e => {
            enableCustomCursor();
            curX = e.clientX;
            curY = e.clientY;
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

        // FIX 3: Extracted cursor binding into a reusable function so it can be
        // called on both initial load AND after Livewire navigations.
        const INTERACTIVES = 'a, button, [role="button"], input, select, textarea, label, .pr-glass-card';

        function bindCursorHovers() {
            document.querySelectorAll(INTERACTIVES).forEach(el => {
                // Remove old listeners first to avoid duplicates after re-bind
                el.removeEventListener('mouseenter', onCursorEnter);
                el.removeEventListener('mouseleave', onCursorLeave);
                el.addEventListener('mouseenter', onCursorEnter);
                el.addEventListener('mouseleave', onCursorLeave);
            });
        }

        function onCursorEnter() {
            cursor.classList.add('hovering');
            ring.classList.add('hovering');
        }

        function onCursorLeave() {
            cursor.classList.remove('hovering');
            ring.classList.remove('hovering');
        }

        bindCursorHovers();

        document.addEventListener('livewire:navigated', bindCursorHovers);
    }

    // ─── Scroll Progress Bar ─────────────────────────────────────────────────────
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const total    = document.documentElement.scrollHeight - window.innerHeight;
        const pct      = total > 0 ? (scrolled / total) * 100 : 0;
        document.getElementById('scroll-progress').style.width = pct + '%';
    }, { passive: true });

    // ─── Particle Canvas ─────────────────────────────────────────────────────────
    (function () {
        const canvas = document.getElementById('particle-canvas');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        let W = canvas.width  = window.innerWidth;
        let H = canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            W = canvas.width  = window.innerWidth;
            H = canvas.height = window.innerHeight;
        }, { passive: true });

        const COLORS    = ['#00f2fe', '#7000ff', '#a855f7', '#06b6d4'];
        const particles = Array.from({ length: 60 }, () => ({
            x: Math.random() * W,
            y: Math.random() * H,
            r: Math.random() * 1.5 + 0.5,
            dx: (Math.random() - 0.5) * 0.4,
            dy: (Math.random() - 0.5) * 0.4,
            color: COLORS[Math.floor(Math.random() * COLORS.length)],
            alpha: Math.random() * 0.5 + 0.1,
        }));

        function draw() {
            ctx.clearRect(0, 0, W, H);
            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle   = p.color;
                ctx.globalAlpha = p.alpha;
                ctx.fill();
                p.x += p.dx;
                p.y += p.dy;
                if (p.x < 0 || p.x > W) p.dx *= -1;
                if (p.y < 0 || p.y > H) p.dy *= -1;
            });
            ctx.globalAlpha = 1;
            requestAnimationFrame(draw);
        }

        draw();
    })();

    // ─── Scroll Reveal ────────────────────────────────────────────────────────────
    // FIX 4: Fixed the reveal logic. Elements start hidden via CSS class
    // .reveal-section (opacity 0, translateY 40px) and gain .revealed when
    // they enter the viewport — matching the CSS below.
    function initRevealObserver() {
        const revealObserver = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('revealed');
                    revealObserver.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal-section').forEach(el => revealObserver.observe(el));
    }

    initRevealObserver();

    // Re-bind reveal observer after Livewire page navigation
    document.addEventListener('livewire:navigated', initRevealObserver);
    </script>
</body>
</html>
