<x-customer-layout>

    {{-- Welcome --}}
    <div class="mb-6">
        <p class="text-[13px] text-gray-400">Halo,</p>
        <h1 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }} 👋</h1>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
            <p class="text-lg font-bold text-[#7DA4FF]">{{ $stats['active_orders'] }}</p>
            <p class="text-[10px] text-gray-400 font-medium mt-0.5">Aktif</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
            <p class="text-lg font-bold text-gray-900">{{ $stats['total_transactions'] }}</p>
            <p class="text-[10px] text-gray-400 font-medium mt-0.5">Total Order</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
            <p class="text-lg font-bold text-emerald-600">{{ number_format($stats['total_spent'] / 1000, 0) }}K</p>
            <p class="text-[10px] text-gray-400 font-medium mt-0.5">Pengeluaran</p>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-2 gap-3 mb-6">
        <a href="{{ route('customer.order.create') }}" class="bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] rounded-2xl p-5 text-white shadow-md shadow-blue-200/40 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-6 h-6 mb-2 opacity-90" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
            <p class="text-[13px] font-bold">Pesan Laundry</p>
            <p class="text-[10px] opacity-75 mt-0.5">Buat pesanan baru</p>
        </a>
        <a href="{{ route('customer.track') }}" class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-6 h-6 mb-2 text-[#6F4E37]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <p class="text-[13px] font-bold text-gray-800">Track Cucian</p>
            <p class="text-[10px] text-gray-400 mt-0.5">Lihat progress</p>
        </a>
    </div>

    {{-- Recent Orders --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-[14px] font-bold text-gray-900">Cucian Terbaru</h2>
            <a href="{{ route('customer.orders') }}" class="text-[11px] font-semibold text-[#7DA4FF]">Lihat Semua</a>
        </div>

        <div class="space-y-3">
            @forelse($recentOrders as $order)
                @php
                    $statusColor = match($order->status) {
                        'antrian' => 'bg-gray-100 text-gray-600',
                        'dicuci' => 'bg-blue-50 text-blue-700',
                        'disetrika' => 'bg-amber-50 text-amber-700',
                        'siap diambil' => 'bg-emerald-50 text-emerald-700',
                        'diambil', 'selesai' => 'bg-slate-100 text-slate-700',
                        default => 'bg-gray-100 text-gray-600',
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[13px] font-semibold text-gray-800">{{ $order->service->service_name ?? '-' }}</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">{{ $order->invoice_code }} · {{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-semibold {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                            <p class="text-[12px] font-bold text-gray-800 mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-[13px] text-gray-500">Belum ada pesanan</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Pesanan laundry kamu akan muncul di sini</p>
                </div>
            @endforelse
        </div>
    </div>

</x-customer-layout>
