<x-app-layout>
    <x-slot name="header">Layanan</x-slot>

    <div class="space-y-5 max-w-[1100px]">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Daftar Layanan</h2>
                <p class="text-[13px] text-gray-500 mt-0.5">Kelola paket layanan laundry Washie</p>
            </div>
            <a href="{{ route('admin.services.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200 hover:-translate-y-px">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                Tambah Layanan
            </a>
        </div>

        {{-- Stats mini --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4">
                <p class="text-[11px] text-gray-400 font-medium">Total Layanan</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">{{ $services->total() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4">
                <p class="text-[11px] text-gray-400 font-medium">Harga Terendah</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">Rp {{ number_format($services->min('price') ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4 hidden sm:block">
                <p class="text-[11px] text-gray-400 font-medium">Harga Tertinggi</p>
                <p class="text-xl font-bold text-gray-900 mt-0.5">Rp {{ number_format($services->max('price') ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Search --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <form method="GET" action="{{ route('admin.services.index') }}" class="flex gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama layanan..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-[13px] font-medium hover:bg-gray-800 transition">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition">Reset</a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100">
                            <th class="text-left px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Layanan</th>
                            <th class="text-left px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Harga</th>
                            <th class="text-left px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Unit</th>
                            <th class="text-left px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Transaksi</th>
                            <th class="text-left px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Dibuat</th>
                            <th class="text-right px-6 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($services as $service)
                        <tr class="hover:bg-gray-50/40 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#6F4E37]/10 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-[#6F4E37]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                                    </div>
                                    <span class="text-[13px] font-semibold text-gray-800">{{ $service->service_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-[13px] font-semibold text-gray-800">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[11px] font-semibold">{{ $service->unit }}</span>
                            </td>
                            <td class="px-6 py-4 text-[13px] text-gray-600">{{ $service->transactions_count }} order</td>
                            <td class="px-6 py-4 text-[12px] text-gray-400">{{ $service->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.services.show', $service) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-[#7DA4FF] hover:bg-blue-50 transition" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                                    </div>
                                    <p class="text-[13px] font-medium text-gray-500">Belum ada layanan</p>
                                    <p class="text-[11px] text-gray-400 mt-1">Tambahkan layanan pertama untuk memulai</p>
                                    <a href="{{ route('admin.services.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#7DA4FF] text-white text-[12px] font-semibold hover:bg-[#6b94f0] transition shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                                        Tambah Layanan
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($services->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $services->links() }}
            </div>
            @endif
        </div>

    </div>
</x-app-layout>
