<x-app-layout>
    <x-slot name="header">Detail Transaksi</x-slot>

    <div class="max-w-[1100px] space-y-5">

        {{-- Breadcrumb --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[12px] text-gray-400">
                <a href="{{ route('admin.transaction.index') }}" class="hover:text-gray-600 transition">Transaksi</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-600 font-medium">{{ $transaction->invoice_code }}</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.transaction.edit', $transaction) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 text-[12px] font-medium text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-gray-200 text-[12px] font-medium text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Print
                </button>
                <a href="{{ route('admin.transactions.invoice', $transaction) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gray-900 text-white text-[12px] font-medium hover:bg-gray-800 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Invoice
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Left: Main info --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Invoice card --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-start justify-between mb-5">
                        <div>
                            <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wide">Invoice</p>
                            <p class="text-lg font-bold text-gray-900 mt-0.5">{{ $transaction->invoice_code }}</p>
                            <p class="text-[12px] text-gray-400 mt-1">{{ $transaction->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        @php
                            $statusBadge = match($transaction->status) {
                                'antrian' => 'bg-gray-100 text-gray-700',
                                'dicuci' => 'bg-blue-50 text-blue-700',
                                'disetrika' => 'bg-amber-50 text-amber-700',
                                'siap diambil' => 'bg-emerald-50 text-emerald-700',
                                'diambil', 'selesai' => 'bg-slate-700 text-white',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="inline-flex px-3 py-1.5 rounded-xl text-[12px] font-semibold {{ $statusBadge }}">{{ ucfirst($transaction->status) }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-[11px] text-gray-400 mb-0.5">Layanan</p>
                            <p class="text-[13px] font-semibold text-gray-800">{{ $transaction->service->service_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 mb-0.5">Total Harga</p>
                            <p class="text-[13px] font-bold text-gray-900">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 mb-0.5">Metode Bayar</p>
                            <p class="text-[13px] font-medium text-gray-700 capitalize">{{ $transaction->payment_method }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 mb-0.5">Pengambilan</p>
                            <p class="text-[13px] font-medium text-gray-700">{{ $transaction->delivery_type === 'delivery' ? 'Delivery' : 'Ambil Sendiri' }}</p>
                            @if($transaction->delivery_type === 'delivery' && $transaction->delivery_address)
                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $transaction->delivery_address }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 mb-0.5">Status Bayar</p>
                            @php $payBadge = $transaction->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-orange-50 text-orange-700'; @endphp
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $payBadge }}">{{ $transaction->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Status Timeline --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-[14px] font-bold text-gray-900 mb-5">Progress Laundry</h3>

                    @php
                        $steps = ['antrian', 'dicuci', 'disetrika', 'siap diambil', 'diambil'];
                        $currentIdx = array_search($transaction->status, $steps);
                        if ($currentIdx === false) $currentIdx = count($steps) - 1;

                        $stepIcons = [
                            '<path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                            '<path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
                            '<path d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                            '<path d="M5 13l4 4L19 7"/>',
                            '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                        ];
                    @endphp

                    <div class="flex items-start justify-between relative">
                        {{-- Line --}}
                        <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-100 mx-8"></div>
                        <div class="absolute top-5 left-0 h-0.5 bg-[#7DA4FF] mx-8" style="width: {{ $currentIdx > 0 ? ($currentIdx / (count($steps) - 1)) * 100 : 0 }}%; max-width: calc(100% - 4rem);"></div>

                        @foreach($steps as $i => $step)
                        <div class="relative flex flex-col items-center flex-1">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center z-10 transition-all
                                {{ $i <= $currentIdx ? 'bg-[#7DA4FF] text-white shadow-sm shadow-blue-200/50' : 'bg-gray-100 text-gray-400' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $stepIcons[$i] !!}</svg>
                            </div>
                            <p class="text-[10px] font-medium mt-2 text-center {{ $i <= $currentIdx ? 'text-gray-700' : 'text-gray-400' }}">{{ ucfirst($step) }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment proof --}}
                @if($transaction->payment_proof)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-[14px] font-bold text-gray-900 mb-4">Bukti Pembayaran</h3>
                    <img src="{{ asset('storage/' . $transaction->payment_proof) }}" alt="Bukti Transfer" class="max-h-64 rounded-xl border border-gray-100">
                </div>
                @endif

                {{-- Item photo --}}
                @if($transaction->item_photo)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-[14px] font-bold text-gray-900 mb-4">Foto Kondisi Baju Masuk</h3>
                    <img src="{{ asset('storage/' . $transaction->item_photo) }}" alt="Kondisi Baju" class="max-h-64 rounded-xl border border-gray-100">
                    <p class="text-[11px] text-gray-400 mt-2">Foto diambil saat baju diterima untuk dokumentasi</p>
                </div>
                @endif

            </div>

            {{-- Right: Customer info --}}
            <div class="space-y-5">

                {{-- Customer card --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h3 class="text-[13px] font-bold text-gray-900 mb-4">Pelanggan</h3>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-[12px] font-bold shadow-sm">
                            {{ strtoupper(substr($transaction->customer->user->name ?? 'N', 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-gray-800">{{ $transaction->customer->user->name ?? '-' }}</p>
                            <p class="text-[11px] text-gray-400">{{ $transaction->customer->user->email ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="space-y-3 pt-3 border-t border-gray-100">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <span class="text-[12px] text-gray-600">{{ $transaction->customer->phone ?? '-' }}</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span class="text-[12px] text-gray-600">{{ $transaction->customer->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Admin info --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h3 class="text-[13px] font-bold text-gray-900 mb-3">Diproses Oleh</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-800 flex items-center justify-center text-white text-[10px] font-bold">
                            {{ strtoupper(substr($transaction->admin->name ?? 'A', 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-[12px] font-medium text-gray-700">{{ $transaction->admin->name ?? '-' }}</p>
                            <p class="text-[10px] text-gray-400">Administrator</p>
                        </div>
                    </div>
                </div>

                {{-- Quick actions --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h3 class="text-[13px] font-bold text-gray-900 mb-3">Update Cepat</h3>

                    {{-- Status update --}}
                    <form method="POST" action="{{ route('admin.transactions.updateStatus', $transaction) }}" class="mb-3">
                        @csrf @method('PATCH')
                        <label class="block text-[11px] font-medium text-gray-500 mb-1">Status Laundry</label>
                        <div class="flex gap-2">
                            <select name="status" class="flex-1 px-3 py-2 rounded-lg border border-gray-200 text-[12px] focus:border-[#7DA4FF] focus:ring-1 focus:ring-[#7DA4FF]/10">
                                @foreach(['antrian','dicuci','disetrika','siap diambil','diambil','selesai'] as $s)
                                    <option value="{{ $s }}" {{ $transaction->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-2 rounded-lg bg-gray-900 text-white text-[11px] font-medium hover:bg-gray-800 transition">Update</button>
                        </div>
                    </form>

                    {{-- Payment update --}}
                    <form method="POST" action="{{ route('admin.transactions.updatePayment', $transaction) }}">
                        @csrf @method('PATCH')
                        <label class="block text-[11px] font-medium text-gray-500 mb-1">Status Bayar</label>
                        <div class="flex gap-2">
                            <select name="payment_status" class="flex-1 px-3 py-2 rounded-lg border border-gray-200 text-[12px] focus:border-[#7DA4FF] focus:ring-1 focus:ring-[#7DA4FF]/10">
                                <option value="pending" {{ $transaction->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $transaction->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            <button type="submit" class="px-3 py-2 rounded-lg bg-gray-900 text-white text-[11px] font-medium hover:bg-gray-800 transition">Update</button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
