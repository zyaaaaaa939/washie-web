<x-customer-layout>

    <div class="mb-5">
        <h1 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h1>
        <p class="text-[12px] text-gray-400 mt-0.5">Total pengeluaran: <span class="font-bold text-gray-700">Rp {{ number_format($totalSpent, 0, ',', '.') }}</span></p>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('customer.transactions') }}" class="mb-5">
        <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari invoice..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition bg-white">
        </div>
    </form>

    {{-- Transactions --}}
    <div class="space-y-3">
        @forelse($transactions as $trx)
            @php
                $payBadge = $trx->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700';
                $statusColor = match($trx->status) {
                    'antrian' => 'text-gray-500',
                    'dicuci' => 'text-blue-600',
                    'disetrika' => 'text-amber-600',
                    'siap diambil' => 'text-emerald-600',
                    'diambil', 'selesai' => 'text-slate-600',
                    default => 'text-gray-500',
                };
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="text-[13px] font-bold text-gray-800">{{ $trx->service->service_name ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $trx->invoice_code }}</p>
                    </div>
                    <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-semibold {{ $payBadge }}">
                        {{ $trx->payment_status === 'paid' ? 'Lunas' : 'Pending' }}
                    </span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</span>
                        <span class="text-[11px] font-medium {{ $statusColor }}">· {{ ucfirst($trx->status) }}</span>
                    </div>
                    <p class="text-[13px] font-bold text-gray-900">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <p class="text-[13px] font-medium text-gray-500">Belum ada transaksi</p>
                <p class="text-[11px] text-gray-400 mt-1">Riwayat pembayaran kamu akan muncul di sini</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(method_exists($transactions, 'hasPages') && $transactions->hasPages())
        <div class="mt-5">{{ $transactions->links() }}</div>
    @endif

</x-customer-layout>
