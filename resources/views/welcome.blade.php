<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Washie — Laundry Bersih Tanpa Ribet</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800;900&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --sky:      #7DA4FF;
            --sky-dark: #5A85F5;
            --sky-light:#EDF2FF;
            --sky-mid:  #B8CEFF;
            --navy:     #2C3E50;
            --navy-light:#3D5166;
            --brown:    #6F4E37;
            --brown-light:#F5EDE6;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #F8FAFF;
            color: var(--navy);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .logo-text, .stat-num {
            font-family: 'Baloo 2', sans-serif;
        }

        /* ── Animated hero bg ── */
        .hero-bg {
            background:
                radial-gradient(ellipse 70% 50% at 65% -10%, rgba(125,164,255,.13) 0%, transparent 70%),
                radial-gradient(ellipse 45% 40% at 90% 55%, rgba(111,78,55,.06) 0%, transparent 60%),
                #F8FAFF;
        }

        /* ── Glassmorphism navbar ── */
        .nav-glass {
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(125,164,255,.15);
        }

        /* ── Gradient text ── */
        .grad-text {
            background: linear-gradient(135deg, #7DA4FF 0%, #5A85F5 50%, #6F4E37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Hero card ── */
        .hero-card {
            background: linear-gradient(145deg, #7DA4FF 0%, #5A85F5 55%, #2C3E50 100%);
        }

        /* ── Stats ── */
        .stat-card {
            background: white;
            border: 1.5px solid var(--sky-light);
            border-radius: 20px;
        }

        /* ── Feature cards ── */
        .feat-card {
            background: white;
            border: 1.5px solid var(--sky-light);
            border-radius: 20px;
            transition: box-shadow .25s, transform .25s, border-color .25s;
        }
        .feat-card:hover {
            box-shadow: 0 8px 32px rgba(125,164,255,.18);
            transform: translateY(-3px);
            border-color: var(--sky-mid);
        }

        /* ── Pricing ── */
        .price-card {
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 24px;
            transition: box-shadow .2s, transform .2s;
        }
        .price-card:hover { box-shadow: 0 12px 40px rgba(125,164,255,.14); transform: translateY(-4px); }
        .price-featured {
            border: 2px solid var(--sky);
            box-shadow: 0 16px 48px rgba(125,164,255,.22);
        }

        /* ── Testimonial ── */
        .testi-card {
            background: white;
            border: 1.5px solid var(--sky-light);
            border-radius: 20px;
            transition: box-shadow .2s;
        }
        .testi-card:hover { box-shadow: 0 8px 28px rgba(125,164,255,.14); }

        /* ── CTA section ── */
        .cta-section {
            background: linear-gradient(135deg, #7DA4FF 0%, #5A85F5 50%, #2C3E50 100%);
        }

        /* ── Trust badge ── */
        .trust-badge {
            background: rgba(255,255,255,.18);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 14px;
        }

        /* ── Smooth scroll ── */
        html { scroll-behavior: smooth; }

        /* ── Float animation ── */
        @keyframes floatY {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }
        .float-anim { animation: floatY 5s ease-in-out infinite; }

        /* ── Fade-up ── */
        .fade-up {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .6s cubic-bezier(.16,1,.3,1), transform .6s cubic-bezier(.16,1,.3,1);
        }
        .fade-up.visible { opacity: 1; transform: translateY(0); }

        /* ── Mobile menu ── */
        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }

        /* ── Checklist ── */
        .check-list li { display: flex; align-items: flex-start; gap: 10px; }
        .check-list li::before {
            content: '';
            flex-shrink: 0;
            width: 18px; height: 18px;
            margin-top: 1px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%237DA4FF' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E") center/contain no-repeat;
        }

        /* ── Washie logo character ── */
        .washie-char { display: inline-block; }

        /* ── Dynamic color utilities ── */
        .avatar-bg-0 { background: #7DA4FF; }
        .avatar-bg-1 { background: #6F4E37; }
        .avatar-bg-2 { background: #10b981; }
        .avatar-bg-3 { background: #f59e0b; }
        .avatar-bg-4 { background: #5A85F5; }

        .stat-bubble-0 { background: #7DA4FF; }
        .stat-bubble-1 { background: #10b981; }
        .stat-bubble-2 { background: #f59e0b; }
        .stat-bubble-3 { background: #6F4E37; }
        .stat-icon-bg-0 { background: #7DA4FF15; }
        .stat-icon-bg-1 { background: #10b98115; }
        .stat-icon-bg-2 { background: #f59e0b15; }
        .stat-icon-bg-3 { background: #6F4E3715; }
        .stat-color-0 { color: #7DA4FF; }
        .stat-color-1 { color: #10b981; }
        .stat-color-2 { color: #f59e0b; }
        .stat-color-3 { color: #6F4E37; }

        .feat-bg-0 { background: var(--sky-light); }
        .feat-bg-1 { background: #ECFDF5; }
        .feat-bg-2 { background: var(--brown-light); }
        .feat-bg-3 { background: #FFFBEB; }
        .feat-bg-4 { background: #ECFDF5; }
        .feat-bg-5 { background: #FFF1F2; }

        .step-icon-0 { background: #EEF4FF; }
        .step-icon-1 { background: #EEF4FF; }
        .step-icon-2 { background: #ECFDF5; }
        .step-icon-3 { background: #F8F2EE; }
        .step-accent-0 { background: var(--sky); }
        .step-accent-1 { background: #5A85F5; }
        .step-accent-2 { background: #10b981; }
        .step-accent-3 { background: #6F4E37; }

        .testi-avatar-0 { background: #7DA4FF; }
        .testi-avatar-1 { background: #6F4E37; }
        .testi-avatar-2 { background: #5A85F5; }
    </style>
</head>

<body>

{{-- ═══════════════════════════════════════
     NAVBAR
════════════════════════════════════════ --}}
<nav class="nav-glass sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center gap-6">

           {{-- Logo --}}
            <a href="/" class="flex items-center flex-shrink-0">
                <img
                    src="{{ asset('storage/washi-name.png') }}"
                    alt="Washie Logo"
                    class="w-30 h-30 object-contain"
                >
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-7 text-sm font-bold" style="color: var(--navy); opacity: .7;">
                <a href="#fitur"   class="hover:opacity-100 transition-opacity" style="color:var(--navy)">Fitur</a>
                <a href="#cara"    class="hover:opacity-100 transition-opacity" style="color:var(--navy)">Cara Kerja</a>
                <a href="#layanan" class="hover:opacity-100 transition-opacity" style="color:var(--navy)">Layanan</a>
                <a href="#harga"   class="hover:opacity-100 transition-opacity" style="color:var(--navy)">Harga</a>
                <a href="#ulasan"  class="hover:opacity-100 transition-opacity" style="color:var(--navy)">Ulasan</a>
            </div>

            {{-- Auth + CTA --}}
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    <div class="hidden sm:flex items-center gap-3 text-sm font-bold">
                        @auth
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('customer.home') }}"
                               class="flex items-center gap-1.5 transition-colors"
                               style="color:var(--navy-light)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                                </svg>
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="font-bold transition-colors" style="color:var(--navy)">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="font-bold transition-colors" style="color:var(--navy)">Daftar</a>
                            @endif
                        @endauth
                    </div>
                @endif

                <a href="#pesan"
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold text-white rounded-2xl shadow-md transition-all"
                   style="background:var(--sky); box-shadow:0 4px 14px rgba(125,164,255,.4);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                    </svg>
                    Pesan Sekarang
                </a>

                {{-- Hamburger --}}
                <button id="nav-toggle"
                        class="md:hidden w-9 h-9 rounded-lg flex items-center justify-center transition-colors"
                        style="color:var(--navy)"
                        aria-label="Toggle menu">
                    <svg id="icon-menu" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                    <svg id="icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="md:hidden border-t bg-white/95 backdrop-blur-md" style="border-color: var(--sky-light);">
        <div class="px-4 py-4 space-y-1">
            @foreach([['#fitur','Fitur'],['#cara','Cara Kerja'],['#layanan','Layanan'],['#harga','Harga'],['#ulasan','Ulasan']] as [$href, $label])
                <a href="{{ $href }}"
                   class="block px-4 py-2.5 rounded-2xl text-sm font-bold transition-colors"
                   style="color:var(--navy)"
                   onclick="document.getElementById('mobile-menu').classList.remove('open')">
                    {{ $label }}
                </a>
            @endforeach
            @if (Route::has('login'))
                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('customer.home') }}"
                       class="block px-4 py-2.5 rounded-2xl text-sm font-bold"
                       style="color:var(--sky); background:var(--sky-light)">Dashboard</a>
                @else
                    <div class="flex gap-3 pt-2 border-t" style="border-color:var(--sky-light)">
                        <a href="{{ route('login') }}"
                           class="flex-1 text-center py-2.5 rounded-2xl text-sm font-bold border transition-colors"
                           style="border-color:#e2e8f0; color:var(--navy)">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="flex-1 text-center py-2.5 rounded-2xl text-sm font-extrabold text-white transition-colors"
                               style="background:var(--sky)">Daftar Gratis</a>
                        @endif
                    </div>
                @endauth
            @endif
        </div>
    </div>
</nav>


{{-- ═══════════════════════════════════════
     HERO SECTION — WASHIE FLOAT STYLE
═══════════════════════════════════════ --}}

<header class="relative overflow-hidden pt-20 pb-24 lg:pt-28 lg:pb-32 hero-bg">

    {{-- FLOATING BACKGROUND --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">

        {{-- big blur --}}
        <div class="absolute top-[-120px] left-[-120px]
                    w-[420px] h-[420px]
                    rounded-full blur-3xl"
             style="background:rgba(125,164,255,.18)">
        </div>

        {{-- right blur --}}
        <div class="absolute top-[10%] right-[-100px]
                    w-[340px] h-[340px]
                    rounded-full blur-3xl"
             style="background:rgba(125,164,255,.14)">
        </div>

        {{-- brown soft blur --}}
        <div class="absolute bottom-[-80px] left-[20%]
                    w-[220px] h-[220px]
                    rounded-full blur-3xl"
             style="background:rgba(111,78,55,.08)">
        </div>

        {{-- cute bubbles --}}
        <div class="absolute top-[18%] left-[60%] w-6 h-6 rounded-full bg-white/50"></div>
        <div class="absolute top-[40%] left-[72%] w-10 h-10 rounded-full bg-sky-200/40"></div>
        <div class="absolute bottom-[18%] left-[12%] w-7 h-7 rounded-full bg-white/40"></div>
        <div class="absolute top-[70%] right-[18%] w-5 h-5 rounded-full bg-sky-100/60"></div>

    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- LEFT CONTENT --}}
            <div class="text-center lg:text-left">

                {{-- BADGE --}}
                <div class="inline-flex items-center gap-3
                            px-5 py-2.5 rounded-full
                            bg-white border border-sky-100
                            shadow-lg mb-8">

                    <div class="relative">

                        <span class="absolute inset-0 rounded-full bg-emerald-400 animate-ping"></span>

                        <span class="relative block w-3 h-3 rounded-full bg-emerald-500"></span>

                    </div>

                    <span class="text-xs font-black tracking-wide"
                          style="color:var(--navy)">
                        Washie siap jemput cucian kamu!
                    </span>

                </div>

                {{-- TITLE --}}
                <h1 class="text-5xl sm:text-6xl lg:text-[68px]
                           leading-[1.02] font-black tracking-tight mb-7"
                    style="color:var(--navy)">

                    Biar Washie yang

                    <span class="relative inline-block grad-text">

                        urus cucianmu ✨

                        {{-- underline --}}
                        <svg class="absolute -bottom-3 left-0 w-full"
                             viewBox="0 0 300 20"
                             fill="none">

                            <path d="M5 10C60 18 120 2 180 10C220 15 260 14 295 8"
                                  stroke="#7DA4FF"
                                  stroke-width="10"
                                  stroke-linecap="round"
                                  opacity=".25"/>

                        </svg>

                    </span>

                </h1>

                {{-- DESCRIPTION --}}
                <p class="text-lg leading-relaxed max-w-xl mx-auto lg:mx-0 mb-10"
                   style="color:var(--navy); opacity:.68">

                    Cucian bersih, wangi, dan super rapi tanpa ribet.
                    Tinggal klik, kurir Washie langsung datang ke rumah 

                </p>

                {{-- CTA --}}
                <div class="flex flex-col sm:flex-row
                            justify-center lg:justify-start
                            gap-4 mb-14">

                    <a href="#pesan"
                       class="group inline-flex items-center justify-center gap-3
                              px-8 py-4 rounded-3xl
                              text-base font-black text-white
                              transition-all duration-300 hover:scale-105"
                       style="background:var(--sky);
                              box-shadow:0 14px 32px rgba(125,164,255,.4)">

                        <span>Mulai Laundry</span>
                    </a>

                    <a href="#cara"
                       class="inline-flex items-center justify-center gap-2
                              px-8 py-4 rounded-3xl
                              bg-white border-2
                              text-base font-black
                              transition-all duration-300 hover:-translate-y-1"
                       style="border-color:#dbeafe; color:var(--navy)">

                        Cara Kerja

                        <svg class="w-4 h-4"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 18l6-6-6-6"/>

                        </svg>

                    </a>

                </div>

                {{-- SOCIAL PROOF --}}
                <div class="flex flex-wrap items-center
                            justify-center lg:justify-start
                            gap-x-7 gap-y-4">

                    {{-- avatars --}}
                    <div class="flex -space-x-3">

                        @foreach(['#7DA4FF','#6F4E37','#10b981','#f59e0b','#5A85F5'] as $index => $c)

                        <div class="w-11 h-11 rounded-full
                                    border-4 border-white
                                    flex items-center justify-center
                                    text-white text-xs font-black shadow-lg avatar-bg-{{ $index }}">

                            {{ chr(rand(65,90)) }}

                        </div>

                        @endforeach

                    </div>

                    {{-- rating --}}
                    <div>

                        <div class="flex items-center gap-1 mb-1">

                            @for($i = 0; $i < 5; $i++)

                            <svg class="w-4 h-4 fill-amber-400 text-amber-400"
                                 viewBox="0 0 24 24">

                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14 2 9.27l6.91-1.01L12 2z"/>

                            </svg>

                            @endfor

                        </div>

                        <p class="text-sm font-semibold"
                           style="color:var(--navy);opacity:.68">

                            <span class="font-black"
                                  style="opacity:1">
                                4.9/5
                            </span>

                            dari 2.000+ pelanggan happy 

                        </p>

                    </div>

                </div>

            </div>

            {{-- RIGHT VISUAL FLOATING --}}
            <div class="relative h-[520px] hidden lg:block">

                {{-- mascot/logo --}}
                <div class="absolute left-1/2 top-1/2
                            -translate-x-1/2 -translate-y-1/2
                            z-20">

                    <div class="relative">

                        {{-- glow --}}
                        <div class="absolute inset-0 scale-125
                                    rounded-full blur-3xl"
                             style="background:rgba(125,164,255,.35)">
                        </div>

                        <img src="{{ asset('storage/washie-pala.png') }}"
                             alt="Washie"
                             class="relative h-44 object-contain drop-shadow-2xl">

                    </div>

                </div>

                {{-- floating item 1 --}}
                <div class="absolute left-0 top-12
                            bg-white rounded-[30px]
                            px-6 py-5
                            border border-sky-100
                            shadow-xl
                            rotate-[-6deg]">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                                    flex items-center justify-center text-2xl"
                             style="background:rgba(125,164,255,.12)">
                            🧺
                        </div>

                        <div>

                            <p class="text-xs font-black uppercase text-slate-400">
                                Pickup Cepat
                            </p>

                            <p class="text-lg font-black mt-1"
                               style="color:var(--navy)">
                                Kurir OTW 🚚
                            </p>

                        </div>

                    </div>

                </div>

                {{-- floating item 2 --}}
                <div class="absolute right-2 top-20
                            bg-white rounded-[30px]
                            px-6 py-5
                            border border-sky-100
                            shadow-xl
                            rotate-[8deg]">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                                    flex items-center justify-center text-2xl"
                             style="background:rgba(16,185,129,.12)">
                            ✨
                        </div>

                        <div>

                            <p class="text-xs font-black uppercase text-slate-400">
                                Cucian Wangi
                            </p>

                            <p class="text-lg font-black mt-1"
                               style="color:var(--navy)">
                                Fresh All Day
                            </p>

                        </div>

                    </div>

                </div>

                {{-- floating item 3 --}}
                <div class="absolute left-12 bottom-10
                            bg-white rounded-[30px]
                            px-6 py-5
                            border border-sky-100
                            shadow-xl
                            rotate-[5deg]">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                                    flex items-center justify-center text-2xl"
                             style="background:rgba(245,158,11,.12)">
                            ⭐
                        </div>

                        <div>

                            <p class="text-xs font-black uppercase text-slate-400">
                                Rating Customer
                            </p>

                            <p class="text-lg font-black mt-1"
                               style="color:var(--navy)">
                                4.9/5 Happy
                            </p>

                        </div>

                    </div>

                </div>

                {{-- floating item 4 --}}
                <div class="absolute right-0 bottom-0
                            bg-white rounded-[30px]
                            px-6 py-5
                            border border-sky-100
                            shadow-xl
                            rotate-[-8deg]">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-2xl
                                    flex items-center justify-center text-2xl"
                             style="background:rgba(111,78,55,.10)">
                            🫧
                        </div>

                        <div>

                            <p class="text-xs font-black uppercase text-slate-400">
                                Washie Care
                            </p>

                            <p class="text-lg font-black mt-1"
                               style="color:var(--navy)">
                                Bersih Maksimal
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>

<style>

@keyframes floatBubble{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-18px);
    }
}

</style>


{{-- ═══════════════════════════════════════
     STATS BAR
════════════════════════════════════════ --}}
<section class="relative overflow-hidden py-16">

    {{-- background bubbles --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute -top-16 left-[10%] w-44 h-44 rounded-full blur-3xl"
             style="background:rgba(125,164,255,.15)">
        </div>

        <div class="absolute bottom-0 right-[8%] w-52 h-52 rounded-full blur-3xl"
             style="background:rgba(125,164,255,.12)">
        </div>

        <div class="absolute top-[40%] left-[45%] w-6 h-6 rounded-full bg-sky-200/50"></div>
        <div class="absolute top-[20%] right-[30%] w-4 h-4 rounded-full bg-white/60"></div>
        <div class="absolute bottom-[25%] left-[25%] w-5 h-5 rounded-full bg-sky-100/70"></div>

    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- heading --}}
        <div class="text-center mb-12">

            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white shadow-md border border-sky-100 mb-5">

                <div class="w-8 h-8 rounded-full flex items-center justify-center"
                     style="background:rgba(125,164,255,.12)">

                    <svg class="w-4 h-4"
                         fill="none"
                         stroke="#7DA4FF"
                         stroke-width="2.5"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>

                </div>

                <span class="text-xs font-black tracking-wide uppercase"
                      style="color:var(--navy)">
                    Washie dipercaya ribuan pelanggan
                </span>

            </div>

            <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight"
                style="color:var(--navy)">

                Laundry jadi lebih
                <span class="grad-text">
                    gampang & premium
                </span>

            </h2>

        </div>

        {{-- stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">

            @foreach([
                [
                    '12.400+',
                    'Pelanggan Happy',
                    '#7DA4FF',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5V4H2v16h5m10 0v-6a3 3 0 00-6 0v6m6 0H11"/>'
                ],
                [
                    '98%',
                    'Tepat Waktu',
                    '#10b981',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                ],
                [
                    '4.9/5',
                    'Rating Washie',
                    '#f59e0b',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.036 6.261a1 1 0 00.95.69h6.584c.969 0 1.371 1.24.588 1.81l-5.327 3.87a1 1 0 00-.364 1.118l2.036 6.26c.3.922-.755 1.688-1.54 1.118l-5.327-3.87a1 1 0 00-1.176 0l-5.327 3.87c-.784.57-1.838-.196-1.539-1.118l2.036-6.26a1 1 0 00-.364-1.118L.98 11.688c-.783-.57-.38-1.81.588-1.81h6.584a1 1 0 00.95-.69l2.036-6.261z"/>'
                ],
                [
                    '5 Kota',
                    'Area Aktif',
                    '#6F4E37',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>'
                ]
            ] as $index => [$num, $label, $clr, $icon])

            <div class="group relative bg-white rounded-[30px] p-6 overflow-hidden
                        border border-sky-100 hover:-translate-y-1 transition-all duration-300"
                 style="box-shadow:0 12px 35px rgba(125,164,255,.12)">

                {{-- decorative bubble --}}
                <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full opacity-10 stat-bubble-{{ $index }}">
                </div>

                {{-- icon --}}
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 stat-icon-bg-{{ $index }}">

                    <svg class="w-7 h-7"
                         fill="none"
                         stroke="{{ $clr }}"
                         stroke-width="2"
                         viewBox="0 0 24 24">

                        {!! $icon !!}

                    </svg>

                </div>

                {{-- number --}}
                <h3 class="text-3xl sm:text-4xl font-black tracking-tight mb-2 stat-color-{{ $index }}">

                    {{ $num }}

                </h3>

                {{-- label --}}
                <p class="text-sm font-bold leading-relaxed"
                   style="color:var(--navy); opacity:.65">

                    {{ $label }}

                </p>

                {{-- hover effect --}}
                <div class="absolute inset-0 rounded-[30px] opacity-0
                            group-hover:opacity-100 transition-opacity duration-300"
                     style="box-shadow:inset 0 0 0 2px rgba(125,164,255,.08)">
                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>


{{-- ═══════════════════════════════════════
     FEATURES SECTION
════════════════════════════════════════ --}}
@php
$features = [

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'bg' => 'var(--sky-light)',
        'ic' => 'var(--sky)',
        'title' => 'Proses Super Cepat',
        'desc' => 'Pilihan paket ekspres menjamin pakaian kamu bersih, rapi, dan wangi hanya dalam hitungan jam.'
    ],

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'bg' => '#ECFDF5',
        'ic' => '#10b981',
        'title' => 'Higienis & Terpisah',
        'desc' => '1 pelanggan = 1 mesin cuci. Pakaian kamu dijamin tidak pernah tertukar atau dicampur.'
    ],

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'bg' => 'var(--brown-light)',
        'ic' => 'var(--brown)',
        'title' => 'Gratis Antar Jemput',
        'desc' => 'Kurir Washie siap menjemput cucian kotor dan mengantarkan kembali tepat waktu ke depan pintu kamu.'
    ],

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
        'bg' => '#FFFBEB',
        'ic' => '#f59e0b',
        'title' => 'Pantau Status Real-time',
        'desc' => 'Tracking cucian dari antrean hingga siap diambil langsung dari smartphone kapan saja.'
    ],

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
        'bg' => '#FFF1F2',
        'ic' => '#f43f5e',
        'title' => 'Parfum & Pewangi Pilihan',
        'desc' => 'Pilih aroma favorit kamu — fresh cotton, lavender, atau baby soft.'
    ],

    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>',
        'bg' => '#ECFDF5',
        'ic' => '#0d9488',
        'title' => 'Bayar Fleksibel',
        'desc' => 'Transfer, QRIS, dompet digital, atau tunai — semua diterima dengan mudah dan aman.'
    ],

];
@endphp

<section id="fitur"
         class="relative overflow-hidden py-24"
         style="background:linear-gradient(180deg,#F8FBFF 0%,#FFFFFF 100%)">

    {{-- background bubbles --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">

        <div class="absolute top-[-100px] left-[-80px] w-[280px] h-[280px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.12)">
        </div>

        <div class="absolute bottom-[-120px] right-[-80px] w-[320px] h-[320px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.10)">
        </div>

        <div class="absolute top-[20%] left-[10%] w-5 h-5 rounded-full bg-sky-200/40"></div>
        <div class="absolute top-[35%] right-[15%] w-7 h-7 rounded-full bg-white/70"></div>
        <div class="absolute bottom-[18%] left-[40%] w-4 h-4 rounded-full bg-sky-100/70"></div>

    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- heading --}}
        <div class="text-center max-w-3xl mx-auto mb-16">

            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full
                        bg-white border border-sky-100 shadow-md mb-6">

                <div class="w-8 h-8 rounded-full flex items-center justify-center"
                     style="background:rgba(125,164,255,.12)">

                    <svg class="w-4 h-4"
                         fill="none"
                         stroke="#7DA4FF"
                         stroke-width="2.5"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>

                    </svg>

                </div>

                <span class="text-xs font-black tracking-widest uppercase"
                      style="color:var(--navy)">

                    Kenapa Washie?

                </span>

            </div>

            <h2 class="text-4xl sm:text-5xl font-black tracking-tight leading-[1.08]"
                style="color:var(--navy)">

                Cara modern buat
                <span class="grad-text">
                    urusan laundry
                </span>

            </h2>

            <p class="mt-5 text-base sm:text-lg leading-relaxed"
               style="color:var(--navy);opacity:.65">

                Washie mengubah rutinitas mencuci jadi lebih praktis,
                higienis, dan nyaman tanpa perlu keluar rumah.

            </p>

        </div>

        {{-- features --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($features as $index => $feat)

            <div class="group relative bg-white rounded-[34px] p-8 overflow-hidden
                        border border-sky-100 transition-all duration-300
                        hover:-translate-y-1"
                 style="box-shadow:0 18px 45px rgba(125,164,255,.10)">

                {{-- decorative bubble --}}
                <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full opacity-40 feat-bg-{{ $index }}">
                </div>

                {{-- icon --}}
                <div class="relative w-14 h-14 rounded-2xl flex items-center justify-center mb-6 feat-bg-{{ $index }}">

                    <svg class="w-6 h-6"
                         fill="none"
                         stroke="{{ $feat['ic'] }}"
                         stroke-width="2"
                         viewBox="0 0 24 24">

                        {!! $feat['icon'] !!}

                    </svg>

                </div>

                {{-- title --}}
                <h3 class="text-xl font-black mb-3"
                    style="color:var(--navy)">

                    {{ $feat['title'] }}

                </h3>

                {{-- desc --}}
                <p class="text-sm leading-relaxed"
                   style="color:var(--navy);opacity:.65">

                    {{ $feat['desc'] }}

                </p>

                {{-- hover glow --}}
                <div class="absolute inset-0 rounded-[34px] opacity-0
                            group-hover:opacity-100 transition-opacity duration-300"
                     style="box-shadow:inset 0 0 0 2px rgba(125,164,255,.08)">
                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

{{-- ═══════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════ --}}
<section id="cara"
         class="relative py-24 overflow-hidden bg-white border-y"
         style="border-color:var(--sky-light)">

    {{-- background blur --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute top-0 left-[-120px] w-[280px] h-[280px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.12)">
        </div>

        <div class="absolute bottom-0 right-[-100px] w-[240px] h-[240px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.08)">
        </div>

    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- heading --}}
        <div class="text-center max-w-2xl mx-auto mb-20">

            <span class="inline-flex items-center gap-2
                         px-5 py-2 rounded-full
                         text-xs font-black tracking-[.18em]
                         uppercase border"
                  style="color:var(--sky);
                         background:#F3F7FF;
                         border-color:#DCE8FF">

                <span class="w-2 h-2 rounded-full"
                      style="background:var(--sky)">
                </span>

                Cara Kerja

            </span>

            <h2 class="mt-6 text-4xl sm:text-5xl font-black tracking-tight leading-tight"
                style="color:var(--navy)">

                Laundry jadi lebih simple
                <span style="color:var(--sky)">
                    bareng Washie
                </span>

            </h2>

            <p class="mt-5 text-base leading-relaxed"
               style="color:var(--navy); opacity:.6">

                Dari order sampai cucian kembali ke rumah,
                semuanya dibuat cepat, praktis, dan nyaman.

            </p>

        </div>

        {{-- steps --}}
        <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

            @php
            $steps = [
                [
                    'num'=>'01',
                    'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
                    'title'=>'Pesan Online',
                    'desc'=>'Pilih layanan dan jadwal jemput langsung dari website atau WhatsApp.',
                    'color'=>'var(--sky)',
                    'bg'=>'#EEF4FF'
                ],
                [
                    'num'=>'02',
                    'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>',
                    'title'=>'Kurir Jemput',
                    'desc'=>'Kurir Washie datang ke lokasi kamu dengan cepat dan tepat waktu.',
                    'color'=>'#5A85F5',
                    'bg'=>'#EEF4FF'
                ],
                [
                    'num'=>'03',
                    'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>',
                    'title'=>'Dicuci Premium',
                    'desc'=>'Pakaian dicuci higienis, disetrika rapi, dan dikemas wangi.',
                    'color'=>'#10b981',
                    'bg'=>'#ECFDF5'
                ],
                [
                    'num'=>'04',
                    'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                    'title'=>'Sampai Rumah',
                    'desc'=>'Laundry bersih dan rapi langsung diantar kembali ke rumah kamu.',
                    'color'=>'#6F4E37',
                    'bg'=>'#F8F2EE'
                ],
            ];
            @endphp

            @foreach($steps as $index => $step)

            <div class="group relative">

                {{-- connector line desktop --}}
                @if(!$loop->last)
                <div class="hidden lg:block absolute top-16 left-full w-7 h-[2px]"
                     style="background:linear-gradient(to right, rgba(125,164,255,.35), transparent)">
                </div>
                @endif

                {{-- card --}}
                <div class="relative h-full rounded-[30px] border p-7 transition-all duration-300
                            hover:-translate-y-2 hover:shadow-2xl"
                     style="background:white;
                            border-color:#E6EEFF;
                            box-shadow:0 10px 30px rgba(125,164,255,.08)">

                    {{-- top number --}}
                    <div class="flex items-center justify-between mb-7">

                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center step-icon-{{ $index }}">

                            <svg class="w-6 h-6"
                                 fill="none"
                                 stroke="{{ $step['color'] }}"
                                 stroke-width="2"
                                 viewBox="0 0 24 24">

                                {!! $step['icon'] !!}

                            </svg>

                        </div>

                        <span class="text-5xl font-black leading-none select-none"
                              style="color:rgba(125,164,255,.14)">

                            {{ $step['num'] }}

                        </span>

                    </div>

                    {{-- title --}}
                    <h3 class="text-xl font-black mb-3"
                        style="color:var(--navy)">

                        {{ $step['title'] }}

                    </h3>

                    {{-- desc --}}
                    <p class="text-sm leading-relaxed"
                       style="color:var(--navy); opacity:.6">

                        {{ $step['desc'] }}

                    </p>

                    {{-- hover accent --}}
                    <div class="absolute left-0 bottom-0 w-full h-1 rounded-b-[30px]
                                opacity-0 group-hover:opacity-100 transition-all duration-300 step-accent-{{ $index }}">
                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>


{{-- ═══════════════════════════════════════
     PRICING / SERVICES
════════════════════════════════════════ --}}
<section id="layanan"
         class="relative py-24 overflow-hidden"
         style="background:#F8FAFF">

    {{-- background bubble --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">

        <div class="absolute top-0 left-[-80px] w-[260px] h-[260px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.10)">
        </div>

        <div class="absolute bottom-0 right-[-80px] w-[240px] h-[240px] rounded-full blur-3xl"
             style="background:rgba(111,78,55,.06)">
        </div>

    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- heading --}}
        <div class="text-center max-w-2xl mx-auto mb-16">

            <span class="inline-flex items-center gap-2
                         text-xs font-black tracking-[.2em]
                         uppercase px-5 py-2 rounded-full mb-5"
                  style="color:var(--sky);
                         background:white;
                         border:1px solid var(--sky-light)">

                <span class="w-2 h-2 rounded-full"
                      style="background:var(--sky)">
                </span>

                Harga & Layanan

            </span>

            <h2 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight"
                style="color:var(--navy)">

                Pilihan layanan
                <span class="grad-text">
                    favorit pelanggan
                </span>

            </h2>

            <p class="mt-5 text-base leading-relaxed"
               style="color:var(--navy); opacity:.65">

                Semua layanan Washie dirancang biar cucian kamu
                lebih praktis, bersih, dan nyaman tanpa ribet.

            </p>

        </div>

        {{-- pricing --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7 max-w-6xl mx-auto items-stretch">

            {{-- PACKAGE 1 --}}
            <div class="group relative rounded-[34px] p-[1px]">

                <div class="absolute inset-0 rounded-[34px] opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl"
                     style="background:rgba(125,164,255,.18)">
                </div>

                <div class="relative h-full rounded-[34px] bg-white p-8 border flex flex-col transition-all duration-300 hover:-translate-y-2"
                     style="border-color:#E6EEFf">

                    {{-- icon --}}
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6"
                         style="background:#f1f5f9">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="#64748b"
                             stroke-width="2"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 4v16h16V4H4zm4 8h8m-8 4h5"/>

                        </svg>

                    </div>

                    <div class="mb-7">

                        <h3 class="text-xl font-black mb-2"
                            style="color:var(--navy)">
                            Cuci Kering Lipat
                        </h3>

                        <p class="text-sm leading-relaxed"
                           style="color:var(--navy); opacity:.55">

                            Cocok untuk pakaian harian
                            dengan hasil bersih dan rapi.

                        </p>

                    </div>

                    <div class="mb-8">

                        <div class="flex items-end gap-1">

                            <span class="text-5xl font-black tracking-tight"
                                  style="color:var(--navy)">
                                7K
                            </span>

                            <span class="text-sm font-bold mb-1"
                                  style="color:var(--navy); opacity:.45">
                                / Kg
                            </span>

                        </div>

                    </div>

                    <ul class="space-y-4 text-sm flex-1">

                        @foreach([
                            'Detergen ramah lingkungan',
                            'Lipat rapi & bersih',
                            'Estimasi selesai 2 hari',
                            'Notifikasi WhatsApp'
                        ] as $item)

                        <li class="flex items-start gap-3">

                            <div class="w-5 h-5 rounded-full flex items-center justify-center mt-0.5"
                                 style="background:#EEF6FF">

                                <svg class="w-3 h-3"
                                     fill="none"
                                     stroke="var(--sky)"
                                     stroke-width="3"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>

                                </svg>

                            </div>

                            <span style="color:var(--navy); opacity:.7">
                                {{ $item }}
                            </span>

                        </li>

                        @endforeach

                    </ul>

                    <button class="mt-8 w-full py-4 rounded-2xl text-sm font-black border transition-all duration-300 hover:-translate-y-0.5"
                            style="border-color:#E5EEFF;
                                   color:var(--navy);
                                   background:#F8FAFF">

                        Pilih Paket

                    </button>

                </div>

            </div>

            {{-- FEATURED --}}
            <div class="relative rounded-[36px] p-[1.5px]"
                 style="background:linear-gradient(145deg,#7DA4FF,#5A85F5)">

                <div class="absolute -top-4 left-1/2 -translate-x-1/2">

                    <div class="px-5 py-2 rounded-full text-[11px] font-black uppercase tracking-[.18em] text-white"
                         style="background:var(--navy);
                                box-shadow:0 10px 24px rgba(15,23,42,.18)">

                        Paling Populer

                    </div>

                </div>

                <div class="relative rounded-[35px] p-9 text-white overflow-hidden h-full">

                    {{-- bubbles --}}
                    <div class="absolute top-0 right-0 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-36 h-36 rounded-full bg-white/10 blur-2xl"></div>

                    {{-- icon --}}
                    <div class="relative w-14 h-14 rounded-2xl flex items-center justify-center mb-6 bg-white/15 backdrop-blur">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="white"
                             stroke-width="2"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>

                        </svg>

                    </div>

                    <div class="relative mb-7">

                        <h3 class="text-2xl font-black mb-2">
                            Cuci + Setrika Uap
                        </h3>

                        <p class="text-sm leading-relaxed text-white/75">

                            Pakaian lebih licin,
                            rapi, harum, dan nyaman dipakai.

                        </p>

                    </div>

                    <div class="relative mb-8">

                        <div class="flex items-end gap-1">

                            <span class="text-5xl font-black tracking-tight">
                                10K
                            </span>

                            <span class="text-sm font-bold mb-1 text-white/65">
                                / Kg
                            </span>

                        </div>

                    </div>

                    <ul class="space-y-4 text-sm flex-1 relative">

                        @foreach([
                            'Setrika uap anti kusut',
                            'Parfum premium pilihan',
                            'Packing plastik segel',
                            'Tracking real-time',
                            'Estimasi 1–2 hari'
                        ] as $item)

                        <li class="flex items-start gap-3">

                            <div class="w-5 h-5 rounded-full flex items-center justify-center bg-white">

                                <svg class="w-3 h-3"
                                     fill="none"
                                     stroke="#5A85F5"
                                     stroke-width="3"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>

                                </svg>

                            </div>

                            <span class="text-white/90">
                                {{ $item }}
                            </span>

                        </li>

                        @endforeach

                    </ul>

                    <button class="relative mt-8 w-full py-4 rounded-2xl text-sm font-black transition-all duration-300 hover:scale-[1.02]"
                            style="background:white;
                                   color:var(--sky);
                                   box-shadow:0 10px 24px rgba(255,255,255,.20)">

                        Pesan Sekarang

                    </button>

                </div>

            </div>

            {{-- PACKAGE 3 --}}
            <div class="group relative rounded-[34px] p-[1px]">

                <div class="absolute inset-0 rounded-[34px] opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl"
                     style="background:rgba(111,78,55,.12)">
                </div>

                <div class="relative h-full rounded-[34px] bg-white p-8 border flex flex-col transition-all duration-300 hover:-translate-y-2"
                     style="border-color:#EEE8E1">

                    {{-- icon --}}
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6"
                         style="background:var(--brown-light)">

                        <svg class="w-6 h-6"
                             fill="none"
                             stroke="var(--brown)"
                             stroke-width="2"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>

                        </svg>

                    </div>

                    <div class="mb-7">

                        <h3 class="text-xl font-black mb-2"
                            style="color:var(--navy)">
                            Cuci Satuan Premium
                        </h3>

                        <p class="text-sm leading-relaxed"
                           style="color:var(--navy); opacity:.55">

                            Untuk item spesial seperti jas,
                            sepatu, bedcover, dan lainnya.

                        </p>

                    </div>

                    <div class="mb-8">

                        <div class="flex items-end gap-1">

                            <span class="text-5xl font-black tracking-tight"
                                  style="color:var(--navy)">
                                15K
                            </span>

                            <span class="text-sm font-bold mb-1"
                                  style="color:var(--navy); opacity:.45">
                                / Pcs
                            </span>

                        </div>

                    </div>

                    <ul class="space-y-4 text-sm flex-1">

                        @foreach([
                            'Treatment noda khusus',
                            'Packaging eksklusif',
                            'Konsultasi fabric care',
                            'Estimasi selesai 3 hari'
                        ] as $item)

                        <li class="flex items-start gap-3">

                            <div class="w-5 h-5 rounded-full flex items-center justify-center"
                                 style="background:#F5EFE8">

                                <svg class="w-3 h-3"
                                     fill="none"
                                     stroke="var(--brown)"
                                     stroke-width="3"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 13l4 4L19 7"/>

                                </svg>

                            </div>

                            <span style="color:var(--navy); opacity:.7">
                                {{ $item }}
                            </span>

                        </li>

                        @endforeach

                    </ul>

                    <button class="mt-8 w-full py-4 rounded-2xl text-sm font-black transition-all duration-300 hover:-translate-y-0.5"
                            style="background:var(--brown-light);
                                   color:var(--brown)">

                        Pilih Paket

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ═══════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════ --}}
<section id="ulasan"
         class="relative py-24 overflow-hidden bg-white border-t"
         style="border-color:var(--sky-light)">

    {{-- background bubble --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">

        <div class="absolute top-0 right-[-100px] w-[260px] h-[260px] rounded-full blur-3xl"
             style="background:rgba(125,164,255,.08)">
        </div>

        <div class="absolute bottom-0 left-[-80px] w-[220px] h-[220px] rounded-full blur-3xl"
             style="background:rgba(111,78,55,.05)">
        </div>

    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- heading --}}
        <div class="text-center max-w-2xl mx-auto mb-16">

            <span class="inline-flex items-center gap-2
                         text-xs font-black tracking-[.2em]
                         uppercase px-5 py-2 rounded-full mb-5"
                  style="color:var(--sky);
                         background:white;
                         border:1px solid var(--sky-light)">

                <span class="w-2 h-2 rounded-full"
                      style="background:var(--sky)">
                </span>

                Ulasan Pelanggan

            </span>

            <h2 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight"
                style="color:var(--navy)">

                Dipercaya ribuan
                <span class="grad-text">
                    pelanggan Washie
                </span>

            </h2>

            <p class="mt-5 text-base leading-relaxed"
               style="color:var(--navy); opacity:.65">

                Pengalaman laundry yang lebih praktis,
                cepat, dan bikin pelanggan nyaman setiap hari.

            </p>

        </div>

        {{-- testimonial cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">

            @php
            $testimonials = [
                [
                    'name'=>'Rizky A.',
                    'role'=>'Mahasiswa',
                    'avatar'=>'#7DA4FF',
                    'quote'=>'Seriously game-changer! Cucian kos ku bersih banget, wangi, dan tepat waktu. Gak perlu ke laundry konvensional lagi.'
                ],
                [
                    'name'=>'Dewi S.',
                    'role'=>'Ibu Rumah Tangga',
                    'avatar'=>'#6F4E37',
                    'quote'=>'Bedcover dan jas suami hasilnya luar biasa bersih. Setrikanya rapi banget, noda bandel pun hilang.'
                ],
                [
                    'name'=>'Budi H.',
                    'role'=>'Karyawan Swasta',
                    'avatar'=>'#5A85F5',
                    'quote'=>'Tracking real-timenya keren, bisa tau status cucian kapanpun. Kurirnya juga ramah dan selalu on-time.'
                ],
            ];
            @endphp

            @foreach($testimonials as $index => $t)

            <div class="group relative rounded-[34px] p-[1px]">

                {{-- glow --}}
                <div class="absolute inset-0 rounded-[34px]
                            opacity-0 group-hover:opacity-100
                            transition-all duration-500 blur-xl"
                     style="background:rgba(125,164,255,.14)">
                </div>

                {{-- card --}}
                <div class="relative h-full rounded-[34px]
                            bg-white border p-8
                            transition-all duration-300
                            hover:-translate-y-2"
                     style="border-color:#E7EEFF">

                    {{-- quote icon --}}
                  

                    {{-- stars --}}
                    <div class="flex items-center gap-1 mb-5">

                        @for($i=0;$i<5;$i++)

                        <svg class="w-4 h-4"
                             fill="#FBBF24"
                             viewBox="0 0 24 24">

                            <path d="M12 2l3.09 6.26L22 9.27l-5
                                     4.87L18.18 21 12 17.77
                                     5.82 21 7 14.14 2 9.27
                                     l6.91-1.01L12 2z"/>

                        </svg>

                        @endfor

                    </div>

                    {{-- quote --}}
                    <p class="text-[15px] leading-relaxed mb-8"
                       style="color:var(--navy); opacity:.72">

                        “{{ $t['quote'] }}”

                    </p>

                    {{-- user --}}
                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-2xl
                                    flex items-center justify-center
                                    text-white font-black text-sm shadow-lg testi-avatar-{{ $index }}">

                            {{ substr($t['name'],0,1) }}

                        </div>

                        <div>

                            <p class="text-sm font-black"
                               style="color:var(--navy)">

                                {{ $t['name'] }}

                            </p>

                            <p class="text-xs font-semibold mt-0.5"
                               style="color:var(--navy); opacity:.45">

                                {{ $t['role'] }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        {{-- bottom trust --}}
        <div class="mt-16 flex flex-wrap justify-center gap-4">

            <div class="px-6 py-4 rounded-2xl bg-white border shadow-sm"
                 style="border-color:#E7EEFF">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center"
                         style="background:#EEF6FF">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="var(--sky)"
                             stroke-width="2.3"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>

                        </svg>

                    </div>

                    <div>

                        <p class="text-lg font-black"
                           style="color:var(--navy)">
                            12.400+
                        </p>

                        <p class="text-xs font-bold uppercase tracking-wide"
                           style="color:var(--navy); opacity:.45">

                            Cucian selesai dengan aman

                        </p>

                    </div>

                </div>

            </div>

            <div class="px-6 py-4 rounded-2xl bg-white border shadow-sm"
                 style="border-color:#E7EEFF">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center"
                         style="background:#ECFDF5">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="#10b981"
                             stroke-width="2.3"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                    </div>

                    <div>

                        <p class="text-lg font-black"
                           style="color:var(--navy)">
                            98%
                        </p>

                        <p class="text-xs font-bold uppercase tracking-wide"
                           style="color:var(--navy); opacity:.45">

                            Pengiriman tepat waktu

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- ═══════════════════════════════════════
     CTA SECTION
════════════════════════════════════════ --}}
<section id="pesan" class="py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="cta-section rounded-[40px] px-8 py-14 sm:px-14 text-center overflow-hidden relative"
             style="box-shadow:0 24px 64px rgba(125,164,255,.3)">

            {{-- decorative circles --}}
            <div class="absolute top-0 left-1/4 w-64 h-64 rounded-full pointer-events-none"
                 style="background:rgba(255,255,255,.06)">
            </div>

            <div class="absolute bottom-0 right-1/4 w-64 h-64 rounded-full pointer-events-none"
                 style="background:rgba(255,255,255,.06)">
            </div>

            {{-- floating small blur --}}
            <div class="absolute top-10 right-10 w-24 h-24 rounded-full blur-2xl"
                 style="background:rgba(255,255,255,.08)">
            </div>

            <div class="absolute bottom-10 left-10 w-20 h-20 rounded-full blur-2xl"
                 style="background:rgba(255,255,255,.08)">
            </div>

            <div class="relative z-10">

                {{-- logo --}}
                <div class="flex justify-center mb-7">

                    <div class="bg-white/10 backdrop-blur-md border border-white/10
                                rounded-[28px] px-8 py-5 shadow-2xl">

                        <img src="{{ asset('storage/washie-pala.png')}}"
                             alt="Washie"
                             class="h-17 object-contain">

                    </div>

                </div>

                {{-- badge --}}
                <span class="inline-flex items-center gap-2
                             text-xs font-black tracking-[.2em] uppercase
                             px-5 py-2 rounded-full mb-7
                             border border-white/15 bg-white/10 text-white/90">

                    <span class="w-2 h-2 rounded-full bg-emerald-300"></span>

                    Gratis Jemput Pertama

                </span>

                {{-- heading --}}
                <h2 class="text-4xl sm:text-5xl font-black text-white
                           tracking-tight leading-[1.08] mb-5">

                    Laundry modern
                    untuk hidup yang
                    lebih praktis.

                </h2>

                {{-- desc --}}
                <p class="text-base sm:text-lg max-w-2xl mx-auto
                          leading-relaxed mb-10"
                   style="color:rgba(255,255,255,.78)">

                    Washie bantu urus cucian kamu dari jemput,
                    cuci, setrika, sampai antar kembali ke rumah
                    dengan proses yang cepat, higienis, dan rapi.

                </p>

                {{-- buttons --}}
                <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">

                    <a href="#"
                       class="group inline-flex items-center justify-center gap-3
                              px-8 py-4 rounded-3xl text-base font-black
                              transition-all duration-300 hover:-translate-y-1"
                       style="
                            background:white;
                            color:var(--sky);
                            box-shadow:0 18px 30px rgba(0,0,0,.12);
                       ">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 5h18M3 12h18M3 19h18"/>
                        </svg>

                        <span>Pesan via WhatsApp</span>

                    </a>

                    @if (Route::has('register'))
                        @guest

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-3
                                  px-8 py-4 rounded-3xl text-base font-black text-white
                                  border border-white/20 bg-white/10 backdrop-blur-md
                                  transition-all duration-300 hover:bg-white/15">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.3"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M18 9v6m3-3h-6M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2h-3.586a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 0012.586 4H11.414a1 1 0 00-.707.293L9.293 5.707A1 1 0 018.586 6H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>

                            <span>Buat Akun Gratis</span>

                        </a>

                        @endguest
                    @endif

                </div>

                {{-- trust badges --}}
                <div class="flex flex-wrap justify-center gap-3">

                    @php
                    $trusts = [
                        [
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm0 0v2m6.938-2A8.959 8.959 0 0112 20c-2.485 0-4.735-1.007-6.364-2.636M15 7V5a3 3 0 00-6 0v2m-2 0h10a2 2 0 012 2v3a8 8 0 11-16 0V9a2 2 0 012-2z"/>',
                            'label' => 'Pembayaran Aman'
                        ],
                        [
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>',
                            'label' => 'Garansi Kehilangan'
                        ],
                        [
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                            'label' => 'Tepat Waktu'
                        ],
                        [
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>',
                            'label' => '100% Higienis'
                        ],
                    ];
                    @endphp

                    @foreach($trusts as $trust)

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl
                                border border-white/15 bg-white/10 backdrop-blur-md">

                        <svg class="w-4 h-4 text-white"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.3"
                             viewBox="0 0 24 24">
                            {!! $trust['icon'] !!}
                        </svg>

                        <span class="text-xs font-extrabold tracking-wide text-white/90">
                            {{ $trust['label'] }}
                        </span>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════
     FOOTER
════════════════════════════════════════ --}}
<footer class="bg-white border-t pt-14 pb-10" style="border-color:var(--sky-light)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            {{-- Brand col --}}
            <div class="md:col-span-2">
               <div class="mb-4">

   <img src="{{ asset('storage/washi-name.png') }}"
    alt="Washie"
    class="h-20 object-contain drop-shadow-sm hover:scale-105 transition-transform duration-300"
>

</div>
                <p class="text-sm leading-relaxed max-w-xs" style="color:var(--navy);opacity:.6">
                    Layanan laundry berbasis digital. Bersih, wangi, tepat waktu — langsung ke pintu kamu.
                </p>
                <div class="flex gap-3 mt-5">
                    @foreach([
                        'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
                        'M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z'
                    ] as $path)
                        <a href="#" class="w-9 h-9 rounded-xl flex items-center justify-center transition-colors"
                           style="background:var(--sky-light); color:var(--sky)">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Links --}}
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest mb-4" style="color:var(--navy);opacity:.4">Layanan</p>
                <ul class="space-y-2.5 text-sm" style="color:var(--navy)">
                    @foreach(['Cuci Kering Lipat','Cuci + Setrika Uap','Cuci Satuan Premium','Paket Express','Antar-Jemput'] as $l)
                        <li><a href="#" class="opacity-60 hover:opacity-100 transition-opacity">{{ $l }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest mb-4" style="color:var(--navy);opacity:.4">Perusahaan</p>
                <ul class="space-y-2.5 text-sm" style="color:var(--navy)">
                    @foreach(['Tentang Kami','Blog','Karier','Hubungi Kami','Kebijakan Privasi'] as $l)
                        <li><a href="#" class="opacity-60 hover:opacity-100 transition-opacity">{{ $l }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t flex flex-col sm:flex-row items-center justify-between gap-4"
     style="border-color:var(--sky-light)">

    {{-- logo --}}
    <div class="flex items-center gap-3">
        <img src="{{ asset('storage/tahun-washie.png') }}"
             alt="Washie"
             class="h-8 object-contain opacity-90">
        <span class="text-xs font-semibold"
              style="color:var(--navy);opacity:.45">
            All rights reserved.
        </span>
    </div>

    {{-- links --}}
    <div class="flex items-center gap-5 text-xs"
         style="color:var(--navy);opacity:.4">
        <a href="#"
           class="hover:opacity-100 transition-opacity">
            Syarat &amp; Ketentuan
        </a>
        <a href="#"
           class="hover:opacity-100 transition-opacity">
            Kebijakan Privasi
        </a>
    </div>
</div>
    </div>
</footer>


<script>
    const toggle   = document.getElementById('nav-toggle');
    const menu     = document.getElementById('mobile-menu');
    const iconMenu = document.getElementById('icon-menu');
    const iconX    = document.getElementById('icon-close');

    toggle?.addEventListener('click', () => {
        const open = menu.classList.toggle('open');
        iconMenu.classList.toggle('hidden', open);
        iconX.classList.toggle('hidden', !open);
    });

    document.querySelectorAll('#mobile-menu a').forEach(a => {
        a.addEventListener('click', () => {
            menu.classList.remove('open');
            iconMenu.classList.remove('hidden');
            iconX.classList.add('hidden');
        });
    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.feat-card, .testi-card, .price-card, .stat-card').forEach(el => {
        el.classList.add('fade-up');
        observer.observe(el);
    });

    window.addEventListener('scroll', () => {
        const nav = document.querySelector('nav');
        nav?.classList.toggle('shadow-sm', window.scrollY > 10);
    }, { passive: true });
</script>

</body>
</html>