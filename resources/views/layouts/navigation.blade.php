{{-- resources/views/layouts/navigation.blade.php --}}

<aside
    x-data="{ open: false }"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200
           flex flex-col transition-transform duration-300
           sm:translate-x-0 shadow-sm"
    :class="{ '-translate-x-full': !open, 'translate-x-0': open }">

    {{-- BRAND --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-100">

        <div class="w-10 h-10 rounded-2xl bg-blue-600
                    flex items-center justify-center shadow-sm">

            <x-application-logo
                class="block h-5 w-auto fill-current text-white" />

        </div>

        <div>
            <p class="text-sm font-bold text-slate-800">
                CleanSync
            </p>

            <p class="text-xs text-slate-400">
                Laundry Management
            </p>
        </div>

    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

        {{-- MAIN --}}
        <div class="px-3 pb-2">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em]
                     text-slate-400">
                Main Menu
            </p>
        </div>

        {{-- DASHBOARD --}}
        <x-sidebar-nav-link
            :href="route('admin.dashboard')"
            :active="request()->routeIs('admin.dashboard')">

            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24">

                    <rect x="3" y="3" width="7" height="7"/>
                    <rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/>

                </svg>
            </x-slot>

            Dashboard

        </x-sidebar-nav-link>

        {{-- TRANSAKSI --}}
        <x-sidebar-nav-link
            :href="route('admin.transaction.index')"
            :active="request()->routeIs('admin.transaction.*')">

            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24">

                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="2"/>
                    <line x1="9" y1="12" x2="15" y2="12"/>
                    <line x1="9" y1="16" x2="13" y2="16"/>

                </svg>
            </x-slot>

            Transaksi

        </x-sidebar-nav-link>

        {{-- LAYANAN --}}
        <x-sidebar-nav-link
            :href="route('admin.services.index')"
            :active="request()->routeIs('admin.services.*')">

            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24">

                    <path d="M19.428 15.428a4 4 0 00-5.656 0L6 23"/>
                    <path d="M6 8a6 6 0 1112 0c0 7-6 13-6 13S6 15 6 8z"/>

                </svg>
            </x-slot>

            Layanan

        </x-sidebar-nav-link>

        {{-- CUSTOMER --}}
        <x-sidebar-nav-link
            :href="route('admin.customers.index')"
            :active="request()->routeIs('admin.customers.*')">

            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24">

                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                    <path d="M16 3.13a4 4 0 010 7.75"/>

                </svg>
            </x-slot>

            Customer

        </x-sidebar-nav-link>

        {{-- SETTINGS --}}
        <div class="px-3 pt-6 pb-2">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em]
                     text-slate-400">
                Account
            </p>
        </div>

        {{-- PROFILE --}}
        <x-sidebar-nav-link
            :href="route('profile.edit')"
            :active="request()->routeIs('profile.*')">

            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    viewBox="0 0 24 24">

                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>

                </svg>
            </x-slot>

            Profil

        </x-sidebar-nav-link>

    </nav>

    {{-- USER --}}
    <div class="px-4 py-4 border-t border-slate-100">

        <div class="flex items-center gap-3">

            {{-- AVATAR --}}
            <div class="w-10 h-10 rounded-full
                        bg-gradient-to-br from-blue-500 to-indigo-600
                        flex items-center justify-center
                        text-white text-xs font-bold shadow-sm">

                {{ strtoupper(substr(Auth::user()->name,0,2)) }}

            </div>

            {{-- INFO --}}
            <div class="flex-1 min-w-0">

                <p class="text-sm font-semibold text-slate-800 truncate">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-xs text-slate-400 truncate">
                    {{ Auth::user()->email }}
                </p>

            </div>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-9 h-9 rounded-xl border border-slate-200
                           flex items-center justify-center
                           text-slate-500 hover:text-red-500
                           hover:border-red-200 hover:bg-red-50
                           transition-all duration-150">

                    <svg class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24">

                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>

                    </svg>

                </button>
            </form>

        </div>

    </div>

</aside>

{{-- MOBILE OVERLAY --}}
<div x-data="{ open: false }"
     @sidebar-open.window="open = true"
     @sidebar-close.window="open = false">

    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 z-40 bg-black/40 sm:hidden"
        x-transition:enter="transition-opacity duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100">

    </div>

</div>