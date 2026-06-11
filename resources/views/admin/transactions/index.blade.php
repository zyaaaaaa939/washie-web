<x-app-layout>
    <x-slot name="header">Transaksi</x-slot>

    <div class="space-y-5 max-w-[1200px]">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Daftar Transaksi</h2>
                <p class="text-[13px] text-gray-500 mt-0.5">Kelola semua transaksi laundry</p>
            </div>
            <a href="{{ route('admin.transaction.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200 hover:-translate-y-px">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                Transaksi Baru
            </a>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <form method="GET" action="{{ route('admin.transaction.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari invoice atau nama customer..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                </div>
                <select name="status" class="px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] text-gray-600 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                    <option value="">Semua Status</option>
                    @foreach(['antrian','dicuci','disetrika','siap diambil','diambil','selesai'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <select name="payment_status" class="px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] text-gray-600 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                    <option value="">Semua Pembayaran</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gray-900 text-white text-[13px] font-medium hover:bg-gray-800 transition">Filter</button>
                @if(request()->hasAny(['search','status','payment_status']))
                    <a href="{{ route('admin.transaction.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition text-center">Reset</a>
                @endif
            </form>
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
                            <th class="text-right px-5 py-3.5 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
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
                        <tr class="hover:bg-gray-50/40 transition-colors duration-150">
                            <td class="px-5 py-3.5">
                                <span class="text-[12px] font-mono font-medium text-gray-700">{{ $trx->invoice_code }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-md bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-[9px] font-bold">
                                        {{ strtoupper(substr($trx->customer->user->name ?? 'N', 0, 2)) }}
                                    </div>
                                    <span class="text-[13px] font-medium text-gray-800">{{ $trx->customer->user->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[13px] text-gray-600">{{ $trx->service->service_name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $payBadge }}">{{ $trx->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $statusBadge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.transaction.show', $trx) }}" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-400 hover:text-[#7DA4FF] hover:bg-blue-50 transition" title="Detail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="{{ route('admin.transaction.edit', $trx) }}" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition" title="Edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.transaction.destroy', $trx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    </div>
                                    <p class="text-[13px] font-medium text-gray-500">Belum ada transaksi</p>
                                    <p class="text-[11px] text-gray-400 mt-1">Buat transaksi pertama untuk memulai</p>
                                    <a href="{{ route('admin.transaction.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#7DA4FF] text-white text-[12px] font-semibold hover:bg-[#6b94f0] transition shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                                        Buat Transaksi
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>

    </div>
</x-app-layout>
