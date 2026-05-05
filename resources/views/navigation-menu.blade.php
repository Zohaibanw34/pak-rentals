@auth
    @php
        $unreadMessagesCount = auth()->user()->unreadMessagesCount();
        $notifCount = \App\Models\Booking::query()
            ->where(function ($q) {
                $q->where(function ($i) {
                    $i->where('renter_id', auth()->id())
                        ->where('status', 'approved')
                        ->where('payment_status', 'pending');
                })->orWhere(function ($i) {
                    $i->where('host_id', auth()->id())
                        ->where('status', 'pending');
                });
            })
            ->count();
    @endphp
@endauth

<nav class="pr-nav" x-data="{ mobileOpen: false, bannerVisible: !sessionStorage.getItem('pr_banner_closed') }"
     x-init="window.addEventListener('scroll', () => { $el.classList.toggle('scrolled', window.scrollY > 30) })">

    {{-- ── ANNOUNCEMENT BANNER ── --}}
    <div x-show="bannerVisible"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 max-h-[40px]"
         x-transition:leave-end="opacity-0 max-h-0"
         class="pr-nav-banner">
        <span class="pr-nav-banner-badge">New</span>
        <span>Handover proof system is live — protect every rental with photo evidence.</span>
        <a href="{{ route('browse') }}" class="pr-nav-banner-link">
            Browse listings <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
        <button @click="bannerVisible=false; sessionStorage.setItem('pr_banner_closed','1')"
                class="pr-nav-banner-close" aria-label="Dismiss">
            <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- ── MAIN BAR ── --}}
    <div class="pr-nav-inner">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-6">
            <div class="flex items-center justify-between h-[64px]">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="pr-nav-logo flex-shrink-0">
                    <div class="pr-nav-logo-icon">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <div class="pr-nav-logo-wordmark">
                        <span class="pr-nav-logo-top">PAK RENTALS</span>
                        <span class="pr-nav-logo-sub">Pakistan's #1 Rental Platform</span>
                    </div>
                </a>

                {{-- DESKTOP LINKS --}}
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="pr-nav-link pr-nav-link-pill {{ request()->routeIs('home') ? 'active' : '' }}">
                        <span class="pr-nav-link-icon">🏠</span> Home
                    </a>
                    <a href="{{ route('browse') }}" class="pr-nav-link pr-nav-link-pill {{ request()->routeIs('browse') ? 'active' : '' }}">
                        <span class="pr-nav-link-icon">🔍</span> Browse
                    </a>
                    <a href="{{ route('showcase') }}" class="pr-nav-link pr-nav-link-pill {{ request()->routeIs('showcase') ? 'active' : '' }}">
                        <span class="pr-nav-link-icon">✨</span> Showcase
                    </a>
                    @auth
                    <a href="{{ route('dashboard') }}" class="pr-nav-link pr-nav-link-pill {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="pr-nav-link-icon">📊</span> Dashboard
                    </a>
                    @endauth

                    {{-- MORE DROPDOWN --}}
                    <div x-data="{ open: false, t: null }" class="relative"
                         @mouseenter="clearTimeout(t); open = true"
                         @mouseleave="t = setTimeout(() => open = false, 250)">
                        <button class="pr-nav-link pr-nav-link-pill" :class="open ? 'active' : ''">
                            <span class="pr-nav-link-icon">⚡</span>
                            More
                            <svg class="w-3 h-3 ml-0.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open"
                             @mouseenter="clearTimeout(t)"
                             @mouseleave="t = setTimeout(() => open = false, 250)"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="pr-nav-more-panel"
                             style="display:none">

                            {{-- Rainbow top bar --}}
                            <div class="h-[3px] w-full bg-gradient-to-r from-[#00f2fe] via-[#7c3aed] to-[#ff2d78]"></div>

                            <div class="grid grid-cols-3 divide-x divide-white/[0.06]">
                                {{-- Discover --}}
                                <div class="p-6">
                                    <p class="pr-nav-more-col-label" style="color:#00f2fe">Discover</p>
                                    <div class="space-y-0.5">
                                        <a href="{{ route('home') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🏠</span>
                                            <div><div class="pr-nav-more-item-title">Home</div><div class="pr-nav-more-item-sub">Back to landing page</div></div>
                                        </a>
                                        <a href="{{ route('browse') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🔍</span>
                                            <div><div class="pr-nav-more-item-title">Browse All</div><div class="pr-nav-more-item-sub">Search every listing</div></div>
                                        </a>
                                        <a href="{{ route('showcase') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">✨</span>
                                            <div><div class="pr-nav-more-item-title">Showcase</div><div class="pr-nav-more-item-sub">Premium featured items</div></div>
                                        </a>
                                    </div>
                                </div>

                                {{-- Manage --}}
                                <div class="p-6">
                                    <p class="pr-nav-more-col-label" style="color:#a855f7">Manage</p>
                                    <div class="space-y-0.5">
                                        @auth
                                        <a href="{{ route('listings.create') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">➕</span>
                                            <div><div class="pr-nav-more-item-title">List an Item</div><div class="pr-nav-more-item-sub">Start earning today</div></div>
                                        </a>
                                        <a href="{{ route('saved.index') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">❤️</span>
                                            <div><div class="pr-nav-more-item-title">Saved Items</div><div class="pr-nav-more-item-sub">Your wishlist</div></div>
                                        </a>
                                        <a href="{{ route('inbox.index') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">✉️</span>
                                            <div><div class="pr-nav-more-item-title">Inbox</div><div class="pr-nav-more-item-sub">Messages with hosts</div></div>
                                        </a>
                                        @else
                                        <a href="{{ route('register') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🚀</span>
                                            <div><div class="pr-nav-more-item-title">Get Started</div><div class="pr-nav-more-item-sub">Create a free account</div></div>
                                        </a>
                                        <a href="{{ route('login') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🔑</span>
                                            <div><div class="pr-nav-more-item-title">Sign In</div><div class="pr-nav-more-item-sub">Access your account</div></div>
                                        </a>
                                        @endauth
                                    </div>
                                </div>

                                {{-- Info --}}
                                <div class="p-6">
                                    <p class="pr-nav-more-col-label" style="color:#10b981">Info</p>
                                    <div class="space-y-0.5">
                                        <a href="{{ route('terms.show') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">📄</span>
                                            <div><div class="pr-nav-more-item-title">Terms</div><div class="pr-nav-more-item-sub">Terms of service</div></div>
                                        </a>
                                        <a href="{{ route('policy.show') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🔒</span>
                                            <div><div class="pr-nav-more-item-title">Privacy</div><div class="pr-nav-more-item-sub">How we use your data</div></div>
                                        </a>
                                        <a href="{{ route('reports.create') }}" class="pr-nav-more-item">
                                            <span class="pr-nav-more-icon">🆘</span>
                                            <div><div class="pr-nav-more-item-title">Support</div><div class="pr-nav-more-item-sub">Help & contact us</div></div>
                                        </a>
                                    </div>
                                    @auth
                                    @if(auth()->user()->hasAnyRole(['admin', 'moderator']))
                                    <div class="mt-4 pt-4 border-t border-white/[0.06]">
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20 hover:bg-emerald-500/20 transition-all no-underline">
                                            <span>🛡️</span>
                                            <span class="text-[13px] font-bold text-emerald-400">Admin Panel</span>
                                        </a>
                                    </div>
                                    @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT SIDE --}}
                <div class="hidden lg:flex items-center gap-2">

                    {{-- Quick search --}}
                    <form action="{{ route('browse') }}" method="GET" class="pr-nav-search mr-1">
                        <svg class="pr-nav-search-icon w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="q" placeholder="Quick search…" autocomplete="off">
                        <span class="pr-nav-search-kbd">⌘K</span>
                    </form>

                    {{-- Theme toggle --}}
                    <button x-data="{ dark: document.documentElement.classList.contains('dark') }"
                            @click="dark=!dark; localStorage.theme=dark?'dark':'light'; document.documentElement.classList.toggle('dark',dark)"
                            class="pr-nav-icon-btn" title="Toggle theme" type="button">
                        <svg x-show="!dark" style="display:none" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="dark" style="display:none" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    @auth
                        {{-- Messages --}}
                        <a href="{{ route('inbox.index') }}" class="pr-nav-icon-btn" title="Messages">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            @if($unreadMessagesCount > 0)
                                <span class="pr-nav-counter" style="background:#00c8ff;color:#04111d;border-color:#040d18">{{ $unreadMessagesCount > 9 ? '9+' : $unreadMessagesCount }}</span>
                            @endif
                        </a>

                        {{-- Notifications --}}
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open=!open" @click.outside="open=false" class="pr-nav-icon-btn" title="Notifications" type="button">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                @if($notifCount > 0)
                                    <span class="pr-nav-counter" style="background:#f59e0b;color:#04111d;border-color:#040d18">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                                @endif
                            </button>
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="pr-nav-dropdown pr-nav-dropdown-wide z-50" style="display:none">
                                <div class="pr-nav-dropdown-head">
                                    <div>
                                        <p class="pr-nav-dropdown-kicker">Activity</p>
                                        <p class="text-sm font-bold text-white">Notifications</p>
                                    </div>
                                    <span class="pr-nav-counter-inline">{{ $notifCount }}</span>
                                </div>
                                <div class="p-2 space-y-1">
                                    <a href="{{ route('notifications.index') }}" class="pr-nav-dd-item">
                                        <div class="pr-nav-dd-icon">🔔</div>
                                        <div class="min-w-0">
                                            <div class="text-sm font-semibold text-white">Activity feed</div>
                                            <div class="text-[11px] text-white/40">Payments, approvals, requests</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('inbox.index') }}" class="pr-nav-dd-item">
                                        <div class="pr-nav-dd-icon">💬</div>
                                        <div class="min-w-0">
                                            <div class="text-sm font-semibold text-white">Messages</div>
                                            <div class="text-[11px] text-white/40">{{ $unreadMessagesCount }} unread in inbox</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- User menu --}}
                        <div x-data="{ open: false }" class="relative ml-1">
                            <button @click="open=!open" @click.outside="open=false"
                                    class="pr-nav-user-btn" type="button">
                                @if(Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                    <img class="w-7 h-7 rounded-full object-cover ring-2 ring-white/10" src="{{ Auth::user()->profile_photo_url }}" alt="">
                                @else
                                    <div class="pr-nav-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                @endif
                                <div class="hidden xl:block text-left">
                                    <div class="text-[12px] font-bold text-white leading-none truncate max-w-[90px]">{{ Auth::user()->name }}</div>
                                    <div class="text-[10px] text-white/35 mt-0.5">{{ Auth::user()->getRoleNames()->first() ?? 'user' }}</div>
                                </div>
                                <svg class="w-3 h-3 text-white/30 transition-transform duration-200 flex-shrink-0" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="pr-nav-dropdown z-50" style="display:none">
                                <div class="px-4 py-3 border-b border-white/[0.07]">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-[rgba(0,200,255,0.4)] font-mono">Signed in as</p>
                                    <p class="text-sm font-bold text-white truncate mt-0.5">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="p-2">
                                    <a href="{{ route('profile.portal') }}" class="pr-nav-dd-item"><div class="pr-nav-dd-icon">👤</div>My Profile</a>
                                    <a href="{{ route('dashboard') }}" class="pr-nav-dd-item"><div class="pr-nav-dd-icon">📊</div>Dashboard</a>
                                    <a href="{{ route('listings.create') }}" class="pr-nav-dd-item"><div class="pr-nav-dd-icon">➕</div>List an Item</a>
                                    <a href="{{ route('inbox.index') }}" class="pr-nav-dd-item"><div class="pr-nav-dd-icon">💬</div>Messages</a>
                                    <a href="{{ route('settings.edit-profile') }}" class="pr-nav-dd-item"><div class="pr-nav-dd-icon">⚙️</div>Settings</a>
                                    @if(auth()->user()->hasAnyRole(['admin', 'moderator']))
                                        <a href="{{ route('admin.dashboard') }}" class="pr-nav-dd-item" style="color:rgba(0,200,255,0.85)">
                                            <div class="pr-nav-dd-icon" style="background:rgba(0,200,255,0.1)">🛡️</div>Admin Panel
                                        </a>
                                    @endif
                                </div>
                                <div class="p-2 border-t border-white/[0.07]">
                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf
                                        <button @click.prevent="$root.submit()" class="pr-nav-dd-item w-full" style="color:rgba(239,68,68,0.75)">
                                            <div class="pr-nav-dd-icon" style="background:rgba(239,68,68,0.08)">🚪</div>Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- List CTA --}}
                        <a href="{{ route('listings.create') }}" class="pr-nav-cta ml-1">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="position:relative;z-index:2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span style="position:relative;z-index:2">List Item</span>
                        </a>

                    @else
                        <a href="{{ route('login') }}" class="pr-nav-ghost-btn">Sign In</a>
                        <a href="{{ route('register') }}" class="pr-nav-cta">
                            <span style="position:relative;z-index:2">Get Started →</span>
                        </a>
                    @endauth
                </div>

                {{-- MOBILE HAMBURGER --}}
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden pr-nav-icon-btn" type="button" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" style="display:none" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ── MOBILE DRAWER ── --}}
    <div x-show="mobileOpen" style="display:none"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-3"
         class="pr-mobile-menu lg:hidden">
        <div class="max-w-[1280px] mx-auto px-4 py-4 space-y-1">

            {{-- Core links --}}
            <a href="{{ route('home') }}" class="pr-mobile-link {{ request()->routeIs('home') ? 'active' : '' }}">🏠 Home</a>
            <a href="{{ route('browse') }}" class="pr-mobile-link {{ request()->routeIs('browse') ? 'active' : '' }}">🔍 Browse</a>
            <a href="{{ route('showcase') }}" class="pr-mobile-link {{ request()->routeIs('showcase') ? 'active' : '' }}">✨ Showcase</a>

            @auth
            <a href="{{ route('dashboard') }}" class="pr-mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('inbox.index') }}" class="pr-mobile-link">
                ✉️ Messages
                @if($unreadMessagesCount > 0)
                    <span class="ml-auto text-[10px] font-black px-2 py-0.5 rounded-full" style="background:#00c8ff;color:#04111d">{{ $unreadMessagesCount }}</span>
                @endif
            </a>
            <a href="{{ route('saved.index') }}" class="pr-mobile-link">❤️ Saved Items</a>
            <a href="{{ route('notifications.index') }}" class="pr-mobile-link">
                🔔 Notifications
                @if($notifCount > 0)
                    <span class="ml-auto text-[10px] font-black px-2 py-0.5 rounded-full" style="background:#f59e0b;color:#04111d">{{ $notifCount }}</span>
                @endif
            </a>
            <a href="{{ route('settings.edit-profile') }}" class="pr-mobile-link">⚙️ Settings</a>

            @if(auth()->user()->hasAnyRole(['admin', 'moderator']))
                <a href="{{ route('admin.dashboard') }}" class="pr-mobile-link" style="color:rgba(0,200,255,0.8)">🛡️ Admin Panel</a>
            @endif

            <div class="pt-3 mt-2 space-y-2 border-t border-white/[0.07]">
                <a href="{{ route('listings.create') }}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl font-black text-sm uppercase tracking-wide no-underline text-white"
                   style="background:linear-gradient(135deg,#00c8ff,#7c3aed);box-shadow:0 4px 20px rgba(0,200,255,0.3)">
                    + List Your Item
                </a>
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
                    <button @click.prevent="$root.submit()" class="w-full text-left px-4 py-3 text-sm font-bold rounded-xl transition-colors flex items-center gap-2" style="color:rgba(239,68,68,0.7)">
                        🚪 Sign Out
                    </button>
                </form>
            </div>

            @else
            <div class="grid grid-cols-2 gap-3 pt-4 mt-2 border-t border-white/[0.07]">
                <a href="{{ route('login') }}" class="text-center py-3 text-sm font-bold rounded-xl no-underline border border-white/10 text-white/70 hover:text-white hover:border-white/20 transition-all">Sign In</a>
                <a href="{{ route('register') }}" class="flex items-center justify-center py-3 rounded-xl font-black text-sm uppercase no-underline text-white"
                   style="background:linear-gradient(135deg,#00c8ff,#0055cc);box-shadow:0 4px 16px rgba(0,120,200,0.4)">Get Started</a>
            </div>
            @endauth

            {{-- Theme toggle --}}
            <button x-data="{ dark: document.documentElement.classList.contains('dark') }"
                    @click="dark=!dark; localStorage.theme=dark?'dark':'light'; document.documentElement.classList.toggle('dark',dark)"
                    class="pr-mobile-link flex items-center justify-between w-full text-left mt-1">
                <span x-show="!dark" style="display:none">☀️ Light Mode</span>
                <span x-show="dark" style="display:none">🌙 Dark Mode</span>
                <span class="text-[10px] text-white/25 uppercase tracking-widest font-bold">Toggle</span>
            </button>
        </div>
    </div>
    {{-- ── QUICK SEARCH KEYBOARD SHORTCUT ── --}}
    <script>
    document.addEventListener('keydown', function(e) {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            const input = document.querySelector('.pr-nav-search input');
            if (input) { input.focus(); input.select(); }
        }
        if (e.key === 'Escape') {
            const input = document.querySelector('.pr-nav-search input');
            if (input && document.activeElement === input) input.blur();
        }
    });
    </script>
</nav>
