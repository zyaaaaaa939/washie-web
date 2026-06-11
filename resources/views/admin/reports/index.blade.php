<x-app-layout>
    <x-slot name="header">Laporan</x-slot>

    <div class="space-y-5 max-w-[1200px]">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Laporan Transaksi</h2>
                <p class="text-[13px] text-gray-500 mt-0.5">Rekap pendapatan dan transaksi per periode</p>
            </div>
            <a href="{{ route('admin.reports.export', request()->query()) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-[13px] font-semibold hover:bg-emerald-700 shadow-sm transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </a>
        </div>

        {{-- Filter --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col sm:flex-row gap-3 items-end">
                <div class="flex-1">
                    <label class="block text-[11px] font-semibold text-gray-500 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                </div>
                <div class="flex-1">
                    <label class="block text-[11px] font-semibold text-gray-500 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-gray-500 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                        <option value="">Semua</option>
                        @foreach(['antrian','dicuci','disetrika','siap diambil','diambil','selesai'] as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-[13px] font-medium hover:bg-gray-800 transition">Filter</button>
            </form>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Total Pendapatan</p>
                <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Total Transaksi</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ $totalTransactions }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Sudah Lunas</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">{{ $totalPaid }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Belum Bayar</p>
                <p class="text-xl font-bold text-orange-600 mt-1">{{ $totalPending }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100">
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Invoice</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Customer</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Layanan</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Bayar</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="text-left px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transactions as $trx)
                        @php
                            $statusBadge = match($trx->status) {
                                'antrian' => 'bg-gray-100 text-gray-600',
                                'dicuci' => 'bg-blue-50 text-blue-700',
                                'disetrika' => 'bg-amber-50 text-amber-700',
                                'siap diambil' => 'bg-emerald-50 text-emerald-700',
                                'diambil', 'selesai' => 'bg-slate-700 text-white',
                                default => 'bg-gray-100 text-gray-600',
                            };
                            $payBadge = $trx->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700';
                        @endphp
                        <tr class="hover:bg-gray-50/40 transition-colors">
                            <td class="px-5 py-3.5 text-[12px] font-mono text-gray-700">{{ $trx->invoice_code }}</td>
                            <td class="px-5 py-3.5 text-[13px] font-medium text-gray-800">{{ $trx->customer->user->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-600">{{ $trx->service->service_name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5"><span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $payBadge }}">{{ $trx->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</span></td>
                            <td class="px-5 py-3.5"><span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $statusBadge }}">{{ ucfirst($trx->status) }}</span></td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <p class="text-[13px] text-gray-500">Tidak ada transaksi pada periode ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
