<x-app-layout>
    <x-slot name="header">Tambah Layanan</x-slot>

    <div class="max-w-xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[12px] text-gray-400 mb-6">
            <a href="{{ route('admin.services.index') }}" class="hover:text-gray-600 transition">Layanan</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">Tambah Baru</span>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50">
                <h3 class="text-[15px] font-bold text-gray-900">Informasi Layanan</h3>
                <p class="text-[12px] text-gray-400 mt-0.5">Tambahkan paket layanan laundry baru</p>
            </div>

            <form method="POST" action="{{ route('admin.services.store') }}" class="p-6 space-y-5">
                @csrf

                {{-- Service Name --}}
                <div>
                    <label for="service_name" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Nama Layanan</label>
                    <input type="text" id="service_name" name="service_name" value="{{ old('service_name') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition"
                           placeholder="Contoh: Cuci Kering Lipat">
                    @error('service_name')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Price & Unit --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Harga</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[13px] text-gray-400">Rp</span>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="500"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition"
                                   placeholder="7000">
                        </div>
                        @error('price')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="unit" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Satuan</label>
                        <select id="unit" name="unit" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                            <option value="">Pilih satuan...</option>
                            <option value="Kg" {{ old('unit') === 'Kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                            <option value="Pcs" {{ old('unit') === 'Pcs' ? 'selected' : '' }}>Pcs (Satuan)</option>
                            <option value="Meter" {{ old('unit') === 'Meter' ? 'selected' : '' }}>Meter</option>
                            <option value="Pasang" {{ old('unit') === 'Pasang' ? 'selected' : '' }}>Pasang</option>
                        </select>
                        @error('unit')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Preview --}}
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100" x-data="{ name: '{{ old('service_name') }}', price: '{{ old('price') }}', unit: '{{ old('unit') }}' }">
                    <p class="text-[11px] font-medium text-gray-400 mb-2">Preview</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-[#6F4E37]/10 flex items-center justify-center">
                                <svg class="w-4 h-4 text-[#6F4E37]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                            </div>
                            <span class="text-[13px] font-semibold text-gray-800" x-text="document.getElementById('service_name')?.value || 'Nama Layanan'">Nama Layanan</span>
                        </div>
                        <div class="text-right">
                            <p class="text-[13px] font-bold text-gray-800">Rp <span x-text="Number(document.getElementById('price')?.value || 0).toLocaleString('id')">0</span></p>
                            <p class="text-[10px] text-gray-400">per <span x-text="document.getElementById('unit')?.value || '-'">-</span></p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-50">
                    <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200">Simpan Layanan</button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
