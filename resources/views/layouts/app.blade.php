<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LaundryApp') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap"
          rel="stylesheet" />

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:#f8fafc;
        }

        ::-webkit-scrollbar{
            width:6px;
            height:6px;
        }

        ::-webkit-scrollbar-thumb{
            background:#cbd5e1;
            border-radius:999px;
        }

        ::-webkit-scrollbar-track{
            background:transparent;
        }
    </style>
</head>

<body class="antialiased text-slate-800">

<div class="min-h-screen flex bg-slate-50">

    {{-- SIDEBAR --}}
    @include('layouts.navigation')

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col sm:ml-64 min-h-screen">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 h-16 bg-white/80 backdrop-blur-xl
                       border-b border-slate-200 flex items-center justify-between px-6">

            {{-- LEFT --}}
            <div class="flex items-center gap-4">

                {{-- Mobile Button --}}
                <button
                    x-data
                    @click="$dispatch('sidebar-open')"
                    class="sm:hidden inline-flex items-center justify-center
                           w-10 h-10 rounded-xl border border-slate-200
                           text-slate-600 hover:bg-slate-100 transition">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Header --}}
                <div>
                    @isset($header)
                        <h1 class="text-[15px] font-bold text-slate-800">
                            {{ $header }}
                        </h1>
                    @endisset

                    <p class="text-xs text-slate-400 mt-0.5">
                        Laundry Management System
                    </p>
                </div>

            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-3">

                {{-- Notification --}}
                <button
                    class="relative inline-flex items-center justify-center
                           w-10 h-10 rounded-xl border border-slate-200
                           bg-white text-slate-500
                           hover:bg-slate-100 transition">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118
                                 14.158V11a6.002 6.002 0 00-4-5.659V5
                                 a2 2 0 10-4 0v.341C7.67 6.165 6 8.388
                                 6 11v3.159c0 .538-.214 1.055-.595
                                 1.436L4 17h5m6 0v1a3 3 0
                                 11-6 0v-1m6 0H9"/>
                    </svg>

                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-blue-500"></span>
                </button>

                {{-- USER --}}
                <div class="flex items-center gap-3 pl-2">

                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-700 leading-tight">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Administrator
                        </p>
                    </div>

                    {{-- Avatar --}}
                    <div
                        class="w-10 h-10 rounded-2xl bg-blue-600
                               text-white flex items-center justify-center
                               text-sm font-bold shadow-sm">

                        {{ strtoupper(substr(Auth::user()->name,0,2)) }}
                    </div>

                </div>

            </div>

        </header>

        {{-- PAGE --}}
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

    </div>

</div>

</body>
</html>