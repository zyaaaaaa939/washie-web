<x-app-layout>
    <x-slot name="header">Detail Layanan</x-slot>

    <div class="max-w-[1000px] space-y-5">

        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[12px] text-gray-400">
                <a href="{{ route('admin.services.index') }}" class="hover:text-gray-600 transition">Layanan</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-600 font-medium">{{ $service->service_name }}</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 text-[12px] font-medium text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-rose-200 text-[12px] font-medium text-rose-600 hover:bg-rose-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        {{-- Service info card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#6F4E37]/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#6F4E37]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $service->service_name }}</h2>
                        <p class="text-[12px] text-gray-400 mt-0.5">Ditambahkan {{ $service->created_at->format('d F Y') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[11px] font-semibold mt-1">per {{ $service->unit }}</span>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                        <svg class="w-4 h-4 text-[#7DA4FF]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium">Total Transaksi</p>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_transactions'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium">Total Pendapatan</p>
                </div>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    <p class="text-[11px] text-gray-400 font-medium">Rata-rata / Order</p>
                </div>
                <p class="text-2xl font-bold text-gray-900">
                    Rp {{ $stats['total_transactions'] > 0 ? number_format($stats['total_revenue'] / $stats['total_transactions'], 0, ',', '.') : '0' }}
                </p>
            </div>
        </div>

        {{-- Recent transactions --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h3 class="text-[14px] font-bold text-gray-900">Transaksi Terkait</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">10 transaksi terakhir menggunakan layanan ini</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100">
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Invoice</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Pelanggan</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentTransactions as $trx)
                        @php
                            $statusBadge = match($trx->status) {
                                'antrian' => 'bg-gray-100 text-gray-600',
                                'dicuci' => 'bg-blue-50 text-blue-700',
                                'disetrika' => 'bg-amber-50 text-amber-700',
                                'siap diambil' => 'bg-emerald-50 text-emerald-700',
                                'diambil', 'selesai' => 'bg-slate-100 text-slate-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/40 transition-colors duration-150">
                            <td class="px-6 py-3.5 text-[12px] font-mono text-gray-700">{{ $trx->invoice_code }}</td>
                            <td class="px-6 py-3.5 text-[13px] font-medium text-gray-800">{{ $trx->customer->user->name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-[13px] font-semibold text-gray-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $statusBadge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-[12px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="text-[13px] text-gray-500">Belum ada transaksi</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Layanan ini belum pernah digunakan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
