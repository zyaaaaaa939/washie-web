<x-customer-layout>

    <div class="mb-5">
        <h1 class="text-lg font-bold text-gray-900">Pesanan Saya</h1>
        <p class="text-[12px] text-gray-400 mt-0.5">Semua order laundry kamu</p>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('customer.orders') }}" class="mb-5 space-y-3">
        <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari invoice..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition bg-white">
        </div>
        <div class="flex gap-2 overflow-x-auto pb-1">
            <a href="{{ route('customer.orders') }}" class="flex-shrink-0 px-3.5 py-1.5 rounded-lg text-[11px] font-semibold transition {{ !request('status') ? 'bg-[#7DA4FF] text-white' : 'bg-white border border-gray-200 text-gray-600' }}">Semua</a>
            @foreach(['antrian','dicuci','disetrika','siap diambil','diambil'] as $s)
                <a href="{{ route('customer.orders', ['status' => $s, 'search' => request('search')]) }}" class="flex-shrink-0 px-3.5 py-1.5 rounded-lg text-[11px] font-semibold transition {{ request('status') === $s ? 'bg-[#7DA4FF] text-white' : 'bg-white border border-gray-200 text-gray-600' }}">{{ ucfirst($s) }}</a>
            @endforeach
        </div>
    </form>

    {{-- Orders --}}
    <div class="space-y-3">
        @forelse($orders as $order)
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
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-[13px] font-bold text-gray-800">{{ $order->service->service_name ?? '-' }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5 font-mono">{{ $order->invoice_code }}</p>
                    </div>
                    <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-semibold {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-gray-50">
                    <div class="flex items-center gap-3 text-[11px] text-gray-400">
                        <span>{{ $order->created_at->format('d M Y') }}</span>
                        <span class="capitalize">{{ $order->payment_method }}</span>
                    </div>
                    <p class="text-[13px] font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-[13px] font-medium text-gray-500">Belum ada pesanan</p>
                <p class="text-[11px] text-gray-400 mt-1">Order laundry kamu akan muncul di sini</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(method_exists($orders, 'hasPages') && $orders->hasPages())
        <div class="mt-5">{{ $orders->links() }}</div>
    @endif

</x-customer-layout>
