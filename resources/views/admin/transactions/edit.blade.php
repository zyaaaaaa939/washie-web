<x-app-layout>
    <x-slot name="header">Edit Transaksi</x-slot>

    <div class="max-w-3xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[12px] text-gray-400 mb-6">
            <a href="{{ route('admin.transaction.index') }}" class="hover:text-gray-600 transition">Transaksi</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-500">{{ $transaction->invoice_code }}</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">Edit</span>
        </div>

        <form method="POST" action="{{ route('admin.transaction.update', $transaction) }}" enctype="multipart/form-data" class="space-y-5" x-data="editForm()">
            @csrf
            @method('PUT')

            {{-- Invoice info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div>
                        <p class="text-[13px] font-bold text-gray-800">{{ $transaction->invoice_code }}</p>
                        <p class="text-[11px] text-gray-400">Dibuat {{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.transaction.show', $transaction) }}" class="text-[12px] font-medium text-[#7DA4FF] hover:underline">Lihat Detail →</a>
            </div>

            {{-- Customer & Service --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="text-[14px] font-bold text-gray-900">Detail Order</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Pelanggan</label>
                            <select name="customer_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('customer_id', $transaction->customer_id) == $c->id ? 'selected' : '' }}>{{ $c->user->name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Layanan</label>
                            <select name="service_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                @foreach($services as $svc)
                                    <option value="{{ $svc->id }}" {{ old('service_id', $transaction->service_id) == $svc->id ? 'selected' : '' }}>{{ $svc->service_name }}</option>
                                @endforeach
                            </select>
                            @error('service_id')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Total Harga</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[13px] text-gray-400">Rp</span>
                            <input type="number" name="total_price" value="{{ old('total_price', $transaction->total_price) }}"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] font-semibold focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                        </div>
                        @error('total_price')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Status & Payment --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="text-[14px] font-bold text-gray-900">Status & Pembayaran</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Status Laundry</label>
                            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                @foreach(['antrian','dicuci','disetrika','siap diambil','diambil','selesai'] as $s)
                                    <option value="{{ $s }}" {{ old('status', $transaction->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Metode Bayar</label>
                            <select name="payment_method" x-model="paymentMethod" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                <option value="cash" {{ old('payment_method', $transaction->payment_method) === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="transfer" {{ old('payment_method', $transaction->payment_method) === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Status Bayar</label>
                            <select name="payment_status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                <option value="pending" {{ old('payment_status', $transaction->payment_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('payment_status', $transaction->payment_status) === 'paid' ? 'selected' : '' }}>Lunas</option>
                            </select>
                        </div>
                    </div>

                    {{-- Upload proof --}}
                    <div x-show="paymentMethod === 'transfer'" x-transition class="pt-2">
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Bukti Transfer</label>

                        @if($transaction->payment_proof)
                        <div class="mb-3 p-3 rounded-xl bg-gray-50 border border-gray-100 inline-block">
                            <p class="text-[11px] text-gray-500 mb-2">Bukti saat ini:</p>
                            <img src="{{ asset('storage/' . $transaction->payment_proof) }}" class="max-h-32 rounded-lg">
                        </div>
                        @endif

                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center hover:border-[#7DA4FF]/40 transition-colors">
                            <input type="file" name="payment_proof" accept="image/*" class="hidden" id="proof-upload" @change="previewFile($event)">
                            <div x-show="!preview">
                                <label for="proof-upload" class="text-[12px] font-medium text-[#7DA4FF] cursor-pointer hover:underline">Upload bukti baru</label>
                                <p class="text-[11px] text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah</p>
                            </div>
                            <div x-show="preview" class="relative inline-block">
                                <img :src="preview" class="max-h-32 rounded-lg">
                                <button type="button" @click="preview = null; document.getElementById('proof-upload').value = ''" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-xs shadow">✕</button>
                            </div>
                        </div>
                        @error('payment_proof')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.transaction.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200">Simpan Perubahan</button>
            </div>
        </form>

    </div>

    @push('scripts')
    <script>
    function editForm() {
        return {
            paymentMethod: '{{ old("payment_method", $transaction->payment_method) }}',
            preview: null,
            previewFile(e) {
                const file = e.target.files[0];
                if (file) this.preview = URL.createObjectURL(file);
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
