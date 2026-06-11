<x-customer-layout>

    <div class="mb-6">
        <h1 class="text-lg font-bold text-gray-900">Profil Saya</h1>
    </div>

    {{-- Avatar & Name --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-5 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-xl font-bold mx-auto shadow-md shadow-blue-200/40 mb-3">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <h2 class="text-[15px] font-bold text-gray-900">{{ $user->name }}</h2>
        <p class="text-[12px] text-gray-400 mt-0.5">{{ $user->email }}</p>
    </div>

    {{-- Info --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">
        <div class="divide-y divide-gray-50">
            <div class="px-5 py-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-medium">Nomor HP</p>
                    <p class="text-[13px] font-medium text-gray-800">{{ $user->customer?->phone ?? '-' }}</p>
                </div>
            </div>
            <div class="px-5 py-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-medium">Alamat</p>
                    <p class="text-[13px] font-medium text-gray-800">{{ $user->customer?->address ?? '-' }}</p>
                </div>
            </div>
            <div class="px-5 py-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-medium">Bergabung Sejak</p>
                    <p class="text-[13px] font-medium text-gray-800">{{ $user->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full py-3 rounded-xl border border-rose-200 text-rose-600 text-[13px] font-semibold hover:bg-rose-50 transition">
            Keluar dari Akun
        </button>
    </form>

</x-customer-layout>
