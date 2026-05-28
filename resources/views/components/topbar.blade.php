{{--
 | components/topbar.blade.php
 | Tanggung jawab: HEADER BAR atas saja (hamburger, judul halaman, actions)
 | Props: $pageTitle, $pageSubtitle (opsional)
--}}
<header class="sticky top-0 z-20 flex items-center gap-3 px-4 sm:px-6 h-[68px] flex-shrink-0
               bg-white/90 backdrop-blur-md border-b border-slate-100"
        style="box-shadow:0 1px 4px rgba(148,163,184,.08);">

    {{-- Hamburger (mobile only) --}}
    <button id="cs-hamburger"
            onclick="csSidebar.open()"
            class="flex-shrink-0 w-9 h-9 rounded-xl flex items-center justify-center
                   text-slate-500 hover:bg-slate-100 hover:text-slate-700
                   transition-colors lg:hidden"
            aria-label="Buka Menu" aria-expanded="false" aria-controls="cs-sidebar">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6"  x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    {{-- Divider setelah hamburger --}}
    <div class="w-px h-6 bg-slate-200 flex-shrink-0 lg:hidden"></div>

    {{-- Judul halaman --}}
    <div class="flex-1 min-w-0">
        <h1 class="text-[15px] font-bold text-slate-800 leading-tight truncate"
            style="font-family:'DM Sans',sans-serif;letter-spacing:-.2px;">
            {{ $pageTitle ?? 'Dashboard' }}
        </h1>
        <p class="text-[11px] text-slate-400 mt-px truncate">
            {{ $pageSubtitle ?? now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    {{-- Actions kanan --}}
    <div class="flex items-center gap-1.5 flex-shrink-0">

        {{-- Search --}}
        <button class="w-9 h-9 rounded-xl flex items-center justify-center
                       text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
                aria-label="Cari">
            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"/>
                <path d="M21 21l-4.35-4.35"/>
            </svg>
        </button>

        {{-- Notifikasi --}}
        <button class="relative w-9 h-9 rounded-xl flex items-center justify-center
                       text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
                aria-label="Notifikasi">
            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 border-2 border-white"></span>
        </button>

        {{-- Divider --}}
        <div class="w-px h-6 bg-slate-200 mx-1"></div>

        {{-- User chip --}}
        <div class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-xl hover:bg-slate-100 transition-colors cursor-pointer">
            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-400 to-blue-600
                        flex items-center justify-center text-white text-[11px] font-bold shadow-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
            </div>
            <div class="hidden sm:block text-left">
                <p class="text-[12px] font-semibold text-slate-700 leading-none">
                    {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }}
                </p>
                <p class="text-[10px] text-slate-400 mt-px">
                    {{ auth()->user()->role ?? 'Admin' }}
                </p>
            </div>
            <svg class="w-3 h-3 text-slate-400 hidden sm:block" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </div>

    </div>
</header>