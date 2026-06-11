{{-- Sidebar --}}
<aside
    x-data="{ open: false }"
    @sidebar-open.window="open = true"
    @keydown.escape.window="open = false"
    class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col transition-transform duration-300 lg:translate-x-0"
    :class="{ '-translate-x-full': !open, 'translate-x-0': open }"
    style="background: #2C3E50;">

    {{-- Brand --}}
    <div class="h-[64px] flex items-center px-5 border-b border-white/[.06]">
        <img src="{{ asset('storage/washi-name.png') }}" alt="Washie" class="h-8 brightness-0 invert opacity-90">
    </div>

    {{-- Nav --}}
    <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-5 space-y-1">

        <p class="px-3 mb-3 text-[10px] font-semibold uppercase tracking-[.15em] text-white/30">Menu</p>

        <x-sidebar-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </x-slot>
            Dashboard
        </x-sidebar-nav-link>

        <x-sidebar-nav-link :href="route('admin.transaction.index')" :active="request()->routeIs('admin.transaction.*') || request()->routeIs('admin.transactions.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </x-slot>
            Transaksi
        </x-sidebar-nav-link>

        <x-sidebar-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/>
                </svg>
            </x-slot>
            Layanan
        </x-sidebar-nav-link>

        <x-sidebar-nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </x-slot>
            Pelanggan
        </x-sidebar-nav-link>

        <x-sidebar-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M18 20V10M12 20V4M6 20v-6"/>
                </svg>
            </x-slot>
            Laporan
        </x-sidebar-nav-link>

        <div class="pt-5">
            <p class="px-3 mb-3 text-[10px] font-semibold uppercase tracking-[.15em] text-white/30">Akun</p>
        </div>

        <x-sidebar-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
            <x-slot name="icon">
                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
            </x-slot>
            Profil
        </x-sidebar-nav-link>

    </nav>

    {{-- User --}}
    <div class="px-4 py-4 border-t border-white/[.06]">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#7DA4FF] flex items-center justify-center text-white text-[11px] font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-[12px] font-semibold text-white/90 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-white/40 truncate">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-white/30 hover:text-rose-400 hover:bg-white/5 transition" title="Logout">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </div>

</aside>

{{-- Mobile overlay --}}
<div x-data="{ open: false }" @sidebar-open.window="open = true" @sidebar-close.window="open = false">
    <div x-show="open" @click="open = false; $dispatch('sidebar-close')"
         class="fixed inset-0 z-40 bg-black/30 lg:hidden"
         x-transition.opacity.duration.200ms></div>
</div>
