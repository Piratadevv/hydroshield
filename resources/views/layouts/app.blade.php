<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HydroShield — @yield('title', 'Dashboard')</title>
    <meta name="description" content="HydroShield — Système intelligent de gestion et surveillance des réseaux hydrauliques">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        mono: ['"DM Mono"', 'monospace'],
                        sans: ['"IBM Plex Sans"', 'sans-serif'],
                    },
                    borderRadius: {
                        'sharp': '2px',
                    }
                }
            }
        }
    </script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    {{-- Theme manager (runs before Alpine to avoid flash) --}}
    <script>
        (function() {
            const saved = localStorage.getItem('hs-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>

    <style>
        /* ══════════════════════════════════════════
           DARK THEME (default)
           ══════════════════════════════════════════ */
        :root, [data-theme="dark"] {
            --bg-base: #0A0D12;
            --bg-surface: #111520;
            --bg-elevated: #181D2A;
            --border: #1E2535;
            --border-accent: #2A3550;
            --text-primary: #E8EDF5;
            --text-secondary: #7A8AA0;
            --text-muted: #3D4F66;
            --accent-cyan: #00C2FF;
            --accent-teal: #00E5C0;
            --accent-amber: #FFB020;
            --accent-red: #FF4444;
            --accent-glow: rgba(0,194,255,0.12);
            --chart-grid: #1E2535;
            --chart-tick: #3D4F66;
            --header-bg: rgba(10,13,18,0.85);
            --overlay-bg: rgba(10,13,18,0.7);
            --row-alt: rgba(255,255,255,0.02);
            --row-hover: rgba(0,194,255,0.04);
            --nav-hover-bg: rgba(255,255,255,0.03);
            --nav-active-bg: rgba(0,194,255,0.06);
        }

        /* ══════════════════════════════════════════
           LIGHT THEME
           ══════════════════════════════════════════ */
        [data-theme="light"] {
            --bg-base: #F2F4F8;
            --bg-surface: #FFFFFF;
            --bg-elevated: #ECF0F5;
            --border: #DCE1EA;
            --border-accent: #C5CDD9;
            --text-primary: #14191F;
            --text-secondary: #556274;
            --text-muted: #9AA5B4;
            --accent-cyan: #0088CC;
            --accent-teal: #00A88A;
            --accent-amber: #CC8800;
            --accent-red: #CC3333;
            --accent-glow: rgba(0,136,204,0.08);
            --chart-grid: #E4E9F0;
            --chart-tick: #9AA5B4;
            --header-bg: rgba(242,244,248,0.88);
            --overlay-bg: rgba(20,25,31,0.4);
            --row-alt: rgba(0,0,0,0.02);
            --row-hover: rgba(0,136,204,0.05);
            --nav-hover-bg: rgba(0,0,0,0.04);
            --nav-active-bg: rgba(0,136,204,0.08);
        }

        /* ── Transition for theme switch ── */
        html {
            transition: background-color 300ms ease-out, color 300ms ease-out;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--border-accent); border-radius: 2px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            transition: width 200ms ease-out, background 300ms ease-out;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 50;
            display: flex;
            flex-direction: column;
        }
        .sidebar.collapsed { width: 72px; }
        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .user-info { opacity: 0; width: 0; overflow: hidden; }
        .nav-label, .logo-text, .user-info {
            transition: opacity 200ms ease-out, width 200ms ease-out;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            margin: 2px 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-left: 2px solid transparent;
            transition: all 150ms ease-out;
            border-radius: 0;
        }
        .nav-item:hover {
            color: var(--text-primary);
            background: var(--nav-hover-bg);
        }
        .nav-item.active {
            color: var(--accent-cyan);
            border-left-color: var(--accent-cyan);
            background: var(--nav-active-bg);
        }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

        /* ── Card Entrance Animation ── */
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-enter {
            animation: cardEnter 400ms ease-out both;
        }

        /* ── Alert slide-in ── */
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .slide-in-left {
            animation: slideInLeft 300ms ease-out both;
        }

        /* ── Pulse for live dot ── */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .pulse-dot { animation: pulse-dot 1.5s ease-in-out infinite; }

        /* ── Opacity pulse loader ── */
        @keyframes opacityPulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 1; }
        }
        .opacity-pulse { animation: opacityPulse 1.5s ease-in-out infinite; }

        /* ── Fade out for resolved alerts ── */
        @keyframes fadeOutRight {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(30px); }
        }
        .fade-out-right { animation: fadeOutRight 300ms ease-out forwards; }

        /* ── Toast ── */
        @keyframes toastIn {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .toast-enter { animation: toastIn 300ms ease-out forwards; }

        /* ── Custom range slider ── */
        input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 4px;
            background: var(--border-accent);
            border-radius: 2px;
            outline: none;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            background: var(--accent-cyan);
            border-radius: 2px;
            cursor: pointer;
            border: none;
        }
        input[type="range"]::-moz-range-thumb {
            width: 16px;
            height: 16px;
            background: var(--accent-cyan);
            border-radius: 2px;
            cursor: pointer;
            border: none;
        }

        /* ── Content offset ── */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
            transition: margin-left 200ms ease-out;
        }
        .main-content.sidebar-collapsed { margin-left: 72px; }

        /* ── Theme toggle button ── */
        .theme-toggle {
            position: relative;
            width: 40px;
            height: 22px;
            border-radius: 2px;
            background: var(--border-accent);
            border: 1px solid var(--border);
            cursor: pointer;
            transition: background 200ms ease-out;
        }
        .theme-toggle .toggle-knob {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 16px;
            height: 16px;
            border-radius: 2px;
            background: var(--accent-cyan);
            transition: transform 200ms ease-out;
        }

        /* ── Mobile ── */
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); width: 240px !important; }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body x-data="{ sidebarCollapsed: false, mobileOpen: false }">

    {{-- Mobile overlay --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition-opacity duration-200 ease-out"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-150 ease-out"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false"
         class="fixed inset-0 z-40 lg:hidden"
         style="background: var(--overlay-bg); display: none;"></div>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar"
           :class="{ 'collapsed': sidebarCollapsed, 'mobile-open': mobileOpen }">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-5" style="border-bottom: 1px solid var(--border);">
            <div class="w-9 h-9 flex items-center justify-center flex-shrink-0" style="border: 1px solid var(--accent-cyan); border-radius: 2px;">
                <svg class="w-5 h-5" fill="none" stroke="var(--accent-cyan)" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div class="logo-text">
                <p class="font-mono text-xs font-medium tracking-widest uppercase" style="color: var(--text-primary);">HYDROSHIELD</p>
                <p class="font-mono text-xs" style="color: var(--text-muted);">v2.4.1</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 py-4">
            @php
                $navItems = [
                    ['url' => '/', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
                    ['url' => '/capteurs', 'label' => 'Capteurs', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>'],
                    ['url' => '/alertes', 'label' => 'Alertes', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>', 'badge' => 3],
                    ['url' => '/rapports', 'label' => 'Rapports', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
                    ['url' => '/roi', 'label' => 'Simulateur ROI', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php
                    $isActive = $item['url'] === '/'
                        ? request()->path() === '/'
                        : request()->is(ltrim($item['url'], '/') . '*');
                @endphp
                <a href="{{ $item['url'] }}"
                   class="nav-item {{ $isActive ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                    <span class="nav-label">{{ $item['label'] }}</span>
                    @if(isset($item['badge']))
                        <span class="nav-label ml-auto font-mono text-xs px-1.5 py-0.5"
                              style="background: rgba(255,68,68,0.12); color: var(--accent-red); border: 1px solid rgba(255,68,68,0.3); border-radius: 2px;">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Sidebar footer --}}
        <div class="px-5 py-4" style="border-top: 1px solid var(--border);">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 flex items-center justify-center flex-shrink-0" style="background: rgba(0,194,255,0.1); border: 1px solid rgba(0,194,255,0.2); border-radius: 2px;">
                    <span class="font-mono text-xs font-medium" style="color: var(--accent-cyan);">A</span>
                </div>
                <div class="user-info">
                    <p class="text-xs font-medium" style="color: var(--text-primary);">Admin</p>
                    <p class="font-mono text-xs" style="color: var(--text-muted);">admin@hydroshield.ma</p>
                </div>
                <button class="user-info ml-auto p-1.5 hover:opacity-80 transition-opacity" style="color: var(--text-muted);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <div class="main-content" :class="{ 'sidebar-collapsed': sidebarCollapsed }">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex items-center justify-between px-8 py-4"
                style="background: var(--header-bg); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border);">

            {{-- Left: mobile toggle + collapse + breadcrumb --}}
            <div class="flex items-center gap-4">
                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-1.5" style="color: var(--text-secondary);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Collapse toggle (desktop) --}}
                <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:block p-1.5 hover:opacity-80 transition-opacity" style="color: var(--text-muted);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h8m-8 6h16"/>
                    </svg>
                </button>

                <div>
                    <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--text-muted);">
                        @yield('breadcrumb', 'HYDROSHIELD / DASHBOARD')
                    </p>
                    <h1 class="text-base font-sans font-semibold mt-0.5" style="color: var(--text-primary);">
                        @yield('page-title', 'Tableau de bord')
                    </h1>
                </div>
            </div>

            {{-- Right: theme toggle + status + notification --}}
            <div class="flex items-center gap-4">

                {{-- Theme Toggle --}}
                <button @click="$store.theme.toggle()" class="theme-toggle" title="Basculer le thème">
                    <div class="toggle-knob flex items-center justify-center"
                         :style="$store.theme.value === 'light' ? 'transform: translateX(18px)' : ''">
                        {{-- Sun icon (shown in dark mode) --}}
                        <svg x-show="$store.theme.value === 'dark'" class="w-3 h-3" fill="none" stroke="#0A0D12" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        {{-- Moon icon (shown in light mode) --}}
                        <svg x-show="$store.theme.value === 'light'" class="w-3 h-3" fill="none" stroke="#0A0D12" viewBox="0 0 24 24" stroke-width="2" style="display:none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </div>
                </button>

                {{-- Live status --}}
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 font-mono text-xs"
                     style="border: 1px solid rgba(0,229,192,0.2); color: var(--accent-teal); border-radius: 2px;">
                    <span class="w-1.5 h-1.5 rounded-full pulse-dot" style="background: var(--accent-teal);"></span>
                    EN DIRECT
                </div>

                {{-- Notification bell --}}
                <button class="relative p-1.5 hover:opacity-80 transition-opacity" style="color: var(--text-secondary);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 rounded-full" style="background: var(--accent-red);"></span>
                </button>
            </div>
        </header>

        {{-- Page content --}}
        <main class="px-8 py-6">
            @yield('content')
        </main>
    </div>

    {{-- Theme Manager Alpine Component --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                value: localStorage.getItem('hs-theme') || 'dark',
                toggle() {
                    this.value = this.value === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', this.value);
                    localStorage.setItem('hs-theme', this.value);
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: this.value }));
                }
            });
        });

        // Global helper: read current CSS variable value
        window.hsColor = function(varName) {
            return getComputedStyle(document.documentElement).getPropertyValue(varName).trim();
        };

        // Set Chart.js defaults (called on load and theme change)
        window.applyChartDefaults = function() {
            Chart.defaults.backgroundColor = 'transparent';
            Chart.defaults.font.family = 'DM Mono';
            Chart.defaults.font.size = 11;
            Chart.defaults.color = hsColor('--chart-tick');
            Chart.defaults.plugins.legend.display = false;
            Chart.defaults.plugins.tooltip.backgroundColor = hsColor('--bg-elevated');
            Chart.defaults.plugins.tooltip.titleColor = hsColor('--text-primary');
            Chart.defaults.plugins.tooltip.bodyColor = hsColor('--text-primary');
            Chart.defaults.plugins.tooltip.borderColor = hsColor('--border-accent');
            Chart.defaults.plugins.tooltip.borderWidth = 1;
            Chart.defaults.plugins.tooltip.cornerRadius = 2;
            Chart.defaults.plugins.tooltip.padding = 10;
            Chart.defaults.plugins.tooltip.displayColors = false;
        };
    </script>

</body>
</html>
