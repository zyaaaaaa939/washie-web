<x-app-layout>
    <x-slot name="header">Detail Pelanggan</x-slot>

    <div class="max-w-[1100px] space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[12px] text-gray-400">
            <a href="{{ route('admin.customers.index') }}" class="hover:text-gray-600 transition">Pelanggan</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">{{ $customer->user->name }}</span>
        </div>

        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="relative h-24 bg-gradient-to-r from-[#2C3E50] to-[#34495e]">
                <div class="absolute -bottom-8 left-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-lg font-bold shadow-lg shadow-blue-200/40 ring-4 ring-white">
                        {{ strtoupper(substr($customer->user->name, 0, 2)) }}
                    </div>
                </div>
            </div>

            <div class="pt-12 pb-6 px-6">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $customer->user->name }}</h2>
                        <p class="text-[13px] text-gray-500 mt-0.5">{{ $customer->user->email }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.customers.edit', $customer) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 text-[12px] font-medium text-gray-600 hover:bg-gray-50 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-rose-200 text-[12px] font-medium text-rose-600 hover:bg-rose-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats + Info --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Stats --}}
            <div class="space-y-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Total Transaksi</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_transactions'] }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Status Terakhir</p>
                    @php
                        $lastBadge = match($stats['last_status']) {
                            'antrian' => 'bg-gray-100 text-gray-600',
                            'dicuci' => 'bg-blue-50 text-blue-700',
                            'disetrika' => 'bg-amber-50 text-amber-700',
                            'siap diambil' => 'bg-emerald-50 text-emerald-700',
                            'diambil', 'selesai' => 'bg-slate-100 text-slate-700',
                            default => 'bg-gray-100 text-gray-500',
                        };
                    @endphp
                    <span class="inline-flex px-3 py-1.5 rounded-lg text-[12px] font-semibold {{ $lastBadge }}">
                        {{ $stats['last_status'] !== '-' ? ucfirst($stats['last_status']) : 'Belum ada' }}
                    </span>
                </div>
            </div>

            {{-- Info --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-[14px] font-bold text-gray-900 mb-4">Informasi Kontak</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-medium">Nomor HP</p>
                            <p class="text-[13px] text-gray-800 font-medium mt-0.5">{{ $customer->phone }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-medium">Email</p>
                            <p class="text-[13px] text-gray-800 font-medium mt-0.5">{{ $customer->user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-medium">Alamat</p>
                            <p class="text-[13px] text-gray-800 font-medium mt-0.5">{{ $customer->address }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-medium">Terdaftar Sejak</p>
                            <p class="text-[13px] text-gray-800 font-medium mt-0.5">{{ $customer->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Transaction History --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h3 class="text-[14px] font-bold text-gray-900">Riwayat Transaksi</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Semua transaksi pelanggan ini</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/60 border-b border-gray-100">
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Invoice</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Layanan</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Pembayaran</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($customer->transactions->sortByDesc('created_at') as $trx)
                        @php
                            $statusBadge = match($trx->status) {
                                'antrian' => 'bg-gray-100 text-gray-600',
                                'dicuci' => 'bg-blue-50 text-blue-700',
                                'disetrika' => 'bg-amber-50 text-amber-700',
                                'siap diambil' => 'bg-emerald-50 text-emerald-700',
                                'diambil', 'selesai' => 'bg-slate-100 text-slate-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                            $payBadge = $trx->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700';
                        @endphp
                        <tr class="hover:bg-gray-50/40 transition-colors duration-150">
                            <td class="px-6 py-3.5 text-[12px] font-mono text-gray-700">{{ $trx->invoice_code }}</td>
                            <td class="px-6 py-3.5 text-[13px] text-gray-600">{{ $trx->service->service_name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-[13px] font-semibold text-gray-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $statusBadge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $payBadge }}">{{ $trx->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-[12px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="text-[13px] text-gray-500">Belum ada transaksi</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Pelanggan ini belum memiliki riwayat order</p>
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
