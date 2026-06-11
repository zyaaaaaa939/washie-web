<x-customer-layout>

    <div class="mb-5">
        <a href="{{ route('customer.orders') }}" class="inline-flex items-center gap-1 text-[12px] text-gray-400 hover:text-gray-600 transition mb-3">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="text-lg font-bold text-gray-900">Pesan Laundry</h1>
        <p class="text-[12px] text-gray-400 mt-0.5">Pilih layanan dan kirim cucian kamu</p>
    </div>

    <form method="POST" action="{{ route('customer.order.store') }}" enctype="multipart/form-data" class="space-y-4" x-data="orderForm()">
        @csrf

        {{-- Service Selection --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-[12px] font-semibold text-gray-700 mb-3">Pilih Layanan</p>

            <div class="space-y-2.5">
                @foreach($services as $svc)
                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition-all duration-200"
                       :class="serviceId == {{ $svc->id }} ? 'border-[#7DA4FF] bg-[#7DA4FF]/5 shadow-sm' : 'border-gray-100 hover:border-gray-200'">
                    <input type="radio" name="service_id" value="{{ $svc->id }}"
                           x-model="serviceId"
                           data-price="{{ $svc->price }}" data-unit="{{ $svc->unit }}"
                           @change="selectService($event)"
                           class="w-4 h-4 text-[#7DA4FF] border-gray-300 focus:ring-[#7DA4FF]/20"
                           {{ old('service_id') == $svc->id ? 'checked' : '' }}>
                    <div class="flex-1">
                        <p class="text-[13px] font-semibold text-gray-800">{{ $svc->service_name }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Rp {{ number_format($svc->price, 0, ',', '.') }} / {{ $svc->unit }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-[#6F4E37]/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-[#6F4E37]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                    </div>
                </label>
                @endforeach
            </div>
            @error('service_id')<p class="mt-2 text-[11px] text-rose-600">{{ $message }}</p>@enderror
        </div>

        {{-- Quantity --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <label class="block text-[12px] font-semibold text-gray-700 mb-2">Jumlah / Berat</label>
            <div class="relative">
                <input type="number" name="qty" step="0.1" min="0.1" x-model="qty" @input="calcTotal()"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 text-[14px] font-semibold focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition"
                       placeholder="0" value="{{ old('qty', 1) }}">
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[12px] text-gray-400 font-medium" x-text="unit || 'unit'"></span>
            </div>
            @error('qty')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror

            {{-- Total preview --}}
            <div class="mt-3 p-3 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-between" x-show="total > 0" x-transition>
                <span class="text-[12px] text-gray-500">Estimasi Total</span>
                <span class="text-[15px] font-bold text-gray-900">Rp <span x-text="Number(total).toLocaleString('id')">0</span></span>
            </div>
        </div>

        {{-- Payment Method --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-[12px] font-semibold text-gray-700 mb-3">Metode Pembayaran</p>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col items-center gap-2 p-4 rounded-xl border cursor-pointer transition-all duration-200"
                       :class="paymentMethod === 'cash' ? 'border-[#7DA4FF] bg-[#7DA4FF]/5' : 'border-gray-100'">
                    <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="sr-only">
                    <svg class="w-6 h-6" :class="paymentMethod === 'cash' ? 'text-[#7DA4FF]' : 'text-gray-400'" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                    <span class="text-[12px] font-semibold" :class="paymentMethod === 'cash' ? 'text-[#7DA4FF]' : 'text-gray-600'">Cash</span>
                </label>
                <label class="flex flex-col items-center gap-2 p-4 rounded-xl border cursor-pointer transition-all duration-200"
                       :class="paymentMethod === 'transfer' ? 'border-[#7DA4FF] bg-[#7DA4FF]/5' : 'border-gray-100'">
                    <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod" class="sr-only">
                    <svg class="w-6 h-6" :class="paymentMethod === 'transfer' ? 'text-[#7DA4FF]' : 'text-gray-400'" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span class="text-[12px] font-semibold" :class="paymentMethod === 'transfer' ? 'text-[#7DA4FF]' : 'text-gray-600'">Transfer</span>
                </label>
            </div>
            @error('payment_method')<p class="mt-2 text-[11px] text-rose-600">{{ $message }}</p>@enderror

            {{-- Upload proof --}}
            <div x-show="paymentMethod === 'transfer'" x-transition class="mt-4">
                <p class="text-[11px] font-medium text-gray-500 mb-2">Upload Bukti Transfer</p>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center hover:border-[#7DA4FF]/40 transition-colors">
                    <input type="file" name="payment_proof" accept="image/*" class="hidden" id="proof-upload" @change="previewFile($event)">
                    <div x-show="!preview">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <label for="proof-upload" class="text-[12px] font-medium text-[#7DA4FF] cursor-pointer">Upload gambar</label>
                        <p class="text-[10px] text-gray-400 mt-1">JPG, PNG maks 2MB</p>
                    </div>
                    <div x-show="preview" class="relative inline-block">
                        <img :src="preview" class="max-h-32 rounded-lg">
                        <button type="button" @click="preview = null; document.getElementById('proof-upload').value = ''" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center text-xs shadow">✕</button>
                    </div>
                </div>
                @error('payment_proof')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#7DA4FF] text-white text-[14px] font-bold hover:bg-[#6b94f0] shadow-md shadow-blue-200/40 transition-all duration-200 hover:-translate-y-px"
                :disabled="!serviceId || !qty || qty <= 0"
                :class="{ 'opacity-50 cursor-not-allowed': !serviceId || !qty || qty <= 0 }">
            Pesan Sekarang
        </button>

    </form>

    @push('scripts')
    <script>
    function orderForm() {
        return {
            serviceId: '{{ old("service_id", "") }}',
            price: 0,
            unit: '',
            qty: {{ old('qty', 1) }},
            total: 0,
            paymentMethod: '{{ old("payment_method", "cash") }}',
            preview: null,

            selectService(e) {
                const opt = e.target;
                this.price = parseFloat(opt.dataset.price) || 0;
                this.unit = opt.dataset.unit || 'unit';
                this.calcTotal();
            },

            calcTotal() {
                this.total = Math.round(this.price * this.qty);
            },

            previewFile(e) {
                const file = e.target.files[0];
                if (file) this.preview = URL.createObjectURL(file);
            },

            init() {
                const checked = document.querySelector('input[name=service_id]:checked');
                if (checked) {
                    this.price = parseFloat(checked.dataset.price) || 0;
                    this.unit = checked.dataset.unit || 'unit';
                    this.calcTotal();
                }
            }
        }
    }
    </script>
    @endpush

</x-customer-layout>
