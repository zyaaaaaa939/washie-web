<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Washie') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fb; }
        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 10px; }
    </style>
    @stack('styles')
</head>
<body class="antialiased text-gray-800">

<div class="min-h-screen flex">
    @include('layouts.navigation')

    <div class="flex-1 flex flex-col lg:ml-[256px]">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 h-[60px] bg-white border-b border-gray-100 flex items-center justify-between px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <button x-data @click="$dispatch('sidebar-open')" class="lg:hidden w-9 h-9 rounded-lg flex items-center justify-center text-gray-500 hover:bg-gray-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    @isset($header)
                        <h1 class="text-[15px] font-bold text-gray-900">{{ $header }}</h1>
                    @endisset
                    <p class="text-[11px] text-gray-400 mt-px hidden sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                {{-- Search --}}
                <button class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
                </button>

                {{-- Notification --}}
                <button class="relative w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                </button>

                <div class="w-px h-7 bg-gray-200 mx-1"></div>

                {{-- User --}}
                <div class="flex items-center gap-2.5 cursor-pointer group">
                    <div class="hidden sm:block text-right">
                        <p class="text-[12px] font-semibold text-gray-700 leading-tight group-hover:text-gray-900 transition">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-400">Admin</p>
                    </div>
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-[#7DA4FF] flex items-center justify-center text-white text-[11px] font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash --}}
        @if(session('success'))
        <div class="px-6 lg:px-8 pt-5" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200/60 text-emerald-800 text-[13px] font-medium shadow-sm shadow-emerald-100/50">
                <svg class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="px-6 lg:px-8 pt-5" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition.opacity>
            <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200/60 text-red-800 text-[13px] font-medium shadow-sm shadow-red-100/50">
                <svg class="w-4 h-4 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                {{ session('error') }}
            </div>
        </div>
        @endif

        {{-- Content --}}
        <main class="flex-1 p-6 lg:p-8">
            {{ $slot }}
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
