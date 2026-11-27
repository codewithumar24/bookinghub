{{-- Shared <head>: theme, fonts, and CDN libraries (Tailwind, Alpine, AOS, GSAP, Echo). --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="light dark">

<title>@yield('title', 'BookingHub — booking that just works')</title>
<meta name="description" content="@yield('meta_description', 'BookingHub lets any local business publish a booking page, take payments, cut no-shows, and manage appointments — all in one place.')">

{{-- Open Graph --}}
<meta property="og:title" content="@yield('title', 'BookingHub')">
<meta property="og:description" content="@yield('meta_description', 'Booking that just works.')">
<meta property="og:type" content="website">

{{-- Fonts: Clash Display (display) via Fontshare + Inter (body) --}}
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>
<link href="https://api.fontshare.com/v2/css?f[]=clash-display@500,600,700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

{{-- Set the theme BEFORE Tailwind loads so there's no flash of the wrong mode --}}
<script>
  (function () {
    const stored = localStorage.getItem('bh-theme');
    const dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (dark) document.documentElement.classList.add('dark');
  })();
</script>

{{-- Tailwind Play CDN + inline theme (per build spec: Tailwind via CDN) --}}
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        colors: {
          ink:   { DEFAULT: '#14121c', soft: '#403b52', faint: '#6b6580' },
          paper: { DEFAULT: '#f6f4ef', raised: '#fffefb', sunk: '#eeebe3' },
          iris:  { DEFAULT: '#5b3df5', deep: '#3a1fb0', soft: '#8b74ff', wash: '#e9e6f5' },
          pulse: { DEFAULT: '#ff6b4a', deep: '#e2452a' },
          night: { DEFAULT: '#100e1a', raised: '#1b1830', line: '#2b2743' },
        },
        fontFamily: {
          display: ['"Clash Display"', 'system-ui', 'sans-serif'],
          sans: ['Inter', 'system-ui', 'sans-serif'],
          mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
        },
        borderRadius: { xl2: '1.25rem' },
        boxShadow: {
          ticket: '0 1px 0 0 rgba(20,18,28,0.9)',
          lift: '0 18px 40px -24px rgba(20,18,28,0.35)',
          glow: '0 0 0 4px rgba(91,61,245,0.12)',
        },
        keyframes: {
          'slot-in': { '0%': { opacity: 0, transform: 'translateY(8px) scale(.96)' }, '100%': { opacity: 1, transform: 'none' } },
          'pulse-ring': { '0%': { boxShadow: '0 0 0 0 rgba(91,61,245,.45)' }, '100%': { boxShadow: '0 0 0 14px rgba(91,61,245,0)' } },
          float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-6px)' } },
        },
        animation: {
          'slot-in': 'slot-in .45s cubic-bezier(.2,.9,.3,1) both',
          'pulse-ring': 'pulse-ring 1.8s ease-out infinite',
          float: 'float 6s ease-in-out infinite',
        },
      },
    },
  };
</script>

{{-- Base styles + the "ticket" signature motif --}}
<style>
  html { scroll-behavior: smooth; }
  body { font-family: Inter, system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
  .font-display { letter-spacing: -0.02em; }
  h1, h2, h3, .display { font-family: "Clash Display", system-ui, sans-serif; letter-spacing: -0.02em; }
  .tabnum { font-variant-numeric: tabular-nums; }

  /* Ticket motif — perforated notch on the side of a card */
  .ticket-notch { position: relative; }
  .ticket-notch::before, .ticket-notch::after {
    content: ""; position: absolute; width: 22px; height: 22px; border-radius: 9999px;
    background: var(--notch, #f6f4ef); top: 50%; transform: translateY(-50%);
  }
  .ticket-notch::before { left: -11px; }
  .ticket-notch::after { right: -11px; }
  .dark .ticket-notch { --notch: #100e1a; }

  /* subtle paper grain */
  .grain { background-image: radial-gradient(rgba(20,18,28,0.035) 1px, transparent 1px); background-size: 4px 4px; }

  /* focus visibility for a11y */
  a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
    outline: 2px solid #5b3df5; outline-offset: 2px;
  }
  @media (prefers-reduced-motion: reduce) {
    * { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
    [data-aos] { opacity: 1 !important; transform: none !important; }
  }
  [x-cloak] { display: none !important; }
</style>

{{-- AOS (scroll reveals) --}}
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script defer src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

{{-- GSAP (hero timeline, counters, confetti) --}}
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

{{-- Alpine (dropdowns, modals, calendar, live UI) — loaded last, deferred --}}
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

{{-- Laravel Echo + Pusher-protocol client for Reverb (real-time chat + notifications) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/8.4.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
  window.addEventListener('DOMContentLoaded', function () {
    if (window.Echo || !window.Pusher) return;
    try {
      window.Echo = new Echo({
        broadcaster: 'reverb',
        key: '{{ env('REVERB_APP_KEY', 'local-reverb-key') }}',
        wsHost: '{{ env('REVERB_HOST', 'localhost') }}',
        wsPort: {{ env('REVERB_PORT', 8080) }},
        wssPort: {{ env('REVERB_PORT', 8080) }},
        forceTLS: {{ env('REVERB_SCHEME', 'http') === 'https' ? 'true' : 'false' }},
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } },
      });
    } catch (e) { console.warn('Echo init skipped:', e.message); }
  });

  // Global scroll-reveal + dark-mode helpers
  window.addEventListener('load', () => window.AOS && AOS.init({ duration: 600, once: true, easing: 'ease-out-cubic', offset: 40 }));
  function toggleTheme() {
    const dark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('bh-theme', dark ? 'dark' : 'light');
  }
</script>
@stack('head')
