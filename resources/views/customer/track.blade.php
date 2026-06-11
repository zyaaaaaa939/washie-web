<x-customer-layout>

    <div class="mb-5">
        <h1 class="text-lg font-bold text-gray-900">Track Cucian</h1>
        <p class="text-[12px] text-gray-400 mt-0.5">Pantau progress laundry kamu</p>
    </div>

    @php
        $steps = ['antrian', 'dicuci', 'disetrika', 'siap diambil', 'diambil'];
        $stepLabels = ['Antrian', 'Dicuci', 'Disetrika', 'Siap Diambil', 'Diambil'];
        $stepIcons = [
            '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            '<path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
            '<path d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            '<path d="M5 13l4 4L19 7"/>',
            '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        ];
    @endphp

    @forelse($activeOrders as $order)
        @php
            $currentIdx = array_search($order->status, $steps);
            if ($currentIdx === false) $currentIdx = 0;
        @endphp

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-[13px] font-bold text-gray-800">{{ $order->service->service_name ?? '-' }}</p>
                    <p class="text-[11px] text-gray-400 font-mono mt-0.5">{{ $order->invoice_code }}</p>
                </div>
                <p class="text-[13px] font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
            </div>

            {{-- Timeline --}}
            <div class="relative">
                @foreach($steps as $i => $step)
                    @php
                        $done = $i <= $currentIdx;
                        $isCurrent = $i === $currentIdx;
                    @endphp
                    <div class="flex items-start gap-3 {{ !$loop->last ? 'pb-5' : '' }} relative">
                        {{-- Line --}}
                        @if(!$loop->last)
                            <div class="absolute left-[15px] top-[30px] w-0.5 h-[calc(100%-20px)] {{ $i < $currentIdx ? 'bg-[#7DA4FF]' : 'bg-gray-200' }}"></div>
                        @endif

                        {{-- Dot --}}
                        <div class="relative z-10 w-[30px] h-[30px] rounded-lg flex items-center justify-center flex-shrink-0 transition-all
                            {{ $done ? 'bg-[#7DA4FF] text-white shadow-sm shadow-blue-200/50' : 'bg-gray-100 text-gray-400' }}
                            {{ $isCurrent ? 'ring-4 ring-[#7DA4FF]/15' : '' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $stepIcons[$i] !!}</svg>
                        </div>

                        {{-- Label --}}
                        <div class="pt-1">
                            <p class="text-[12px] font-semibold {{ $done ? 'text-gray-800' : 'text-gray-400' }}">{{ $stepLabels[$i] }}</p>
                            @if($isCurrent)
                                <p class="text-[10px] text-[#7DA4FF] font-medium mt-0.5">Sedang diproses</p>
                            @elseif($done)
                                <p class="text-[10px] text-gray-400 mt-0.5">Selesai</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Footer --}}
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between">
                <p class="text-[11px] text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700' }}">
                    {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                </span>
            </div>
        </div>

    @empty
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#7DA4FF]/10 to-[#7DA4FF]/5 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-[#7DA4FF]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-[14px] font-semibold text-gray-700">Semua cucian selesai!</p>
            <p class="text-[12px] text-gray-400 mt-1">Tidak ada cucian yang sedang diproses saat ini</p>
        </div>
    @endforelse

</x-customer-layout>
