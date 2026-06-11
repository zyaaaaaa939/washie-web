<x-app-layout>
    <x-slot name="header">Buat Transaksi</x-slot>

    <div class="max-w-3xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[12px] text-gray-400 mb-6">
            <a href="{{ route('admin.transaction.index') }}" class="hover:text-gray-600 transition">Transaksi</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">Buat Baru</span>
        </div>

        <form method="POST" action="{{ route('admin.transaction.store') }}" enctype="multipart/form-data" class="space-y-5" x-data="transactionForm()">
            @csrf

            {{-- Customer & Service --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="text-[14px] font-bold text-gray-900">Detail Order</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Pilih pelanggan dan layanan</p>
                </div>
                <div class="p-6 space-y-4">
                    {{-- Customer --}}
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Pelanggan</label>
                        <select name="customer_id" x-model="customerId" @change="fillAddress()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                            <option value="">Pilih pelanggan...</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->user->name }} — {{ $c->phone }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Service & Price --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Layanan</label>
                            <select name="service_id" x-model="serviceId" @change="calcPrice()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                <option value="">Pilih layanan...</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc->id }}" data-price="{{ $svc->price }}" data-unit="{{ $svc->unit }}" {{ old('service_id') == $svc->id ? 'selected' : '' }}>{{ $svc->service_name }} (Rp {{ number_format($svc->price, 0, ',', '.') }}/{{ $svc->unit }})</option>
                                @endforeach
                            </select>
                            @error('service_id')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Jumlah / Berat</label>
                            <div class="relative">
                                <input type="number" step="0.1" min="0" x-model="qty" @input="calcPrice()"
                                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition"
                                       placeholder="0">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[11px] text-gray-400 font-medium" x-text="unit || 'unit'"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Total --}}
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Total Harga</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[13px] text-gray-400">Rp</span>
                            <input type="number" name="total_price" x-model="totalPrice" readonly
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-[13px] font-semibold text-gray-800">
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
                                    <option value="{{ $s }}" {{ old('status', 'antrian') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            @error('status')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Metode Bayar</label>
                            <select name="payment_method" x-model="paymentMethod" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            @error('payment_method')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Status Bayar</label>
                            <select name="payment_status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                                <option value="pending" {{ old('payment_status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            @error('payment_status')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Upload proof (only for transfer) --}}
                    <div x-show="paymentMethod === 'transfer'" x-transition class="pt-2">
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Bukti Transfer</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-[#7DA4FF]/40 transition-colors">
                            <input type="file" name="payment_proof" accept="image/*" class="hidden" id="proof-upload" @change="previewFile($event)">
                            <div x-show="!preview">
                                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <label for="proof-upload" class="text-[12px] font-medium text-[#7DA4FF] cursor-pointer hover:underline">Upload gambar</label>
                                <p class="text-[11px] text-gray-400 mt-1">JPG, PNG maks 2MB</p>
                            </div>
                            <div x-show="preview" class="relative">
                                <img :src="preview" class="max-h-40 mx-auto rounded-lg">
                                <button type="button" @click="preview = null; document.getElementById('proof-upload').value = ''" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-xs">✕</button>
                            </div>
                        </div>
                        @error('payment_proof')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Upload foto kondisi baju --}}
                    <div class="pt-2">
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Foto Kondisi Baju <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <p class="text-[11px] text-gray-400 mb-2">Upload foto kondisi baju saat masuk untuk menghindari komplain</p>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-[#6F4E37]/30 transition-colors">
                            <input type="file" name="item_photo" accept="image/*" class="hidden" id="item-photo-upload" @change="previewItemPhoto($event)">
                            <div x-show="!itemPhotoPreview">
                                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                                <label for="item-photo-upload" class="text-[12px] font-medium text-[#6F4E37] cursor-pointer hover:underline">Upload foto baju</label>
                                <p class="text-[11px] text-gray-400 mt-1">JPG, PNG maks 2MB</p>
                            </div>
                            <div x-show="itemPhotoPreview" class="relative">
                                <img :src="itemPhotoPreview" class="max-h-40 mx-auto rounded-lg">
                                <button type="button" @click="itemPhotoPreview = null; document.getElementById('item-photo-upload').value = ''" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-xs">✕</button>
                            </div>
                        </div>
                        @error('item_photo')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Delivery --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="text-[14px] font-bold text-gray-900">Pengambilan</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Pilih cara pengambilan cucian</p>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-all"
                               :class="deliveryType === 'pickup' ? 'border-[#7DA4FF] bg-blue-50/50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="delivery_type" value="pickup" x-model="deliveryType" class="accent-[#7DA4FF]" checked>
                            <div>
                                <p class="text-[13px] font-semibold text-gray-800">Ambil Sendiri</p>
                                <p class="text-[11px] text-gray-400">Customer datang ke outlet</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-all"
                               :class="deliveryType === 'delivery' ? 'border-[#7DA4FF] bg-blue-50/50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="delivery_type" value="delivery" x-model="deliveryType" class="accent-[#7DA4FF]">
                            <div>
                                <p class="text-[13px] font-semibold text-gray-800">Delivery</p>
                                <p class="text-[11px] text-gray-400">Antar ke alamat customer</p>
                            </div>
                        </label>
                    </div>

                    <div x-show="deliveryType === 'delivery'" x-transition>
                        <label class="block text-[12px] font-semibold text-gray-700 mb-1.5">Alamat Pengiriman</label>
                        <textarea name="delivery_address" rows="2" x-model="deliveryAddress"
                                  class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition resize-none"
                                  placeholder="Alamat otomatis dari data customer">{{ old('delivery_address') }}</textarea>
                        <p class="text-[10px] text-gray-400 mt-1">Alamat diambil dari data customer. Bisa diedit jika berbeda.</p>
                        @error('delivery_address')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.transaction.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200">Simpan Transaksi</button>
            </div>
        </form>

    </div>

    @push('scripts')
    <script>
    function transactionForm() {
        return {
            serviceId: '{{ old("service_id", "") }}',
            customerId: '{{ old("customer_id", "") }}',
            qty: {{ old("qty", 1) }},
            totalPrice: {{ old("total_price", 0) }},
            unit: '',
            paymentMethod: '{{ old("payment_method", "cash") }}',
            preview: null,
            itemPhotoPreview: null,
            deliveryType: '{{ old("delivery_type", "pickup") }}',
            deliveryAddress: '{{ old("delivery_address") }}',
            customerAddresses: {
                @foreach($customers as $c)
                    {{ $c->id }}: '{{ addslashes($c->address) }}',
                @endforeach
            },

            calcPrice() {
                const select = document.querySelector('[name=service_id]');
                const opt = select.options[select.selectedIndex];
                if (opt && opt.dataset.price) {
                    this.totalPrice = Math.round(parseFloat(opt.dataset.price) * this.qty);
                    this.unit = opt.dataset.unit || 'unit';
                } else {
                    this.totalPrice = 0;
                }
            },

            previewFile(e) {
                const file = e.target.files[0];
                if (file) this.preview = URL.createObjectURL(file);
            },

            previewItemPhoto(e) {
                const file = e.target.files[0];
                if (file) this.itemPhotoPreview = URL.createObjectURL(file);
            },

            fillAddress() {
                if (this.customerId && this.customerAddresses[this.customerId]) {
                    this.deliveryAddress = this.customerAddresses[this.customerId];
                }
            },

            init() {
                this.calcPrice();
                this.fillAddress();
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
