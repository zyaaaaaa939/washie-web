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

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f7f8fb; }
        .bottom-nav { box-shadow: 0 -4px 20px rgba(0,0,0,.04); }
    </style>
    @stack('styles')
</head>
<body class="antialiased text-gray-800 pb-20 lg:pb-0">

<div class="min-h-screen max-w-lg mx-auto lg:max-w-none">

    {{-- Mobile Top Bar --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-gray-100 px-5 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('storage/washi-name.png') }}" alt="Washie" class="h-6">
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('customer.profile') }}" class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-[11px] font-bold shadow-sm">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </a>
        </div>
    </header>

    {{-- Flash --}}
    @if(session('success'))
    <div class="px-5 pt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)" x-transition.opacity>
        <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200/60 text-emerald-800 text-[13px] font-medium">
            <svg class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    </div>
    @endif

    {{-- Content --}}
    <main class="px-5 py-5 lg:px-8">
        {{ $slot }}
    </main>

    {{-- Bottom Navigation --}}
    <nav class="bottom-nav fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-gray-100 lg:hidden">
        <div class="max-w-lg mx-auto flex items-center justify-around py-2">
            @php
                $navItems = [
                    ['route' => 'customer.home', 'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>', 'label' => 'Home'],
                    ['route' => 'customer.orders', 'icon' => '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/>', 'label' => 'Order'],
                    ['route' => 'customer.track', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>', 'label' => 'Track'],
                    ['route' => 'customer.transactions', 'icon' => '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/>', 'label' => 'Riwayat'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl transition {{ $active ? 'text-[#7DA4FF]' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="{{ $active ? '2' : '1.7' }}" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                    <span class="text-[10px] font-semibold">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

</div>

@stack('scripts')
</body>
</html>
