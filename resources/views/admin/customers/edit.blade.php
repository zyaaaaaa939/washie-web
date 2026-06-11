<x-app-layout>
    <x-slot name="header">Edit Pelanggan</x-slot>

    <div class="max-w-2xl">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-[12px] text-gray-400 mb-6">
            <a href="{{ route('admin.customers.index') }}" class="hover:text-gray-600 transition">Pelanggan</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">{{ $customer->user->name }}</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 font-medium">Edit</span>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#7DA4FF] to-[#5a8af5] flex items-center justify-center text-white text-[12px] font-bold shadow-sm">
                        {{ strtoupper(substr($customer->user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h3 class="text-[15px] font-bold text-gray-900">{{ $customer->user->name }}</h3>
                        <p class="text-[12px] text-gray-400">Terdaftar {{ $customer->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $customer->user->name) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                    @error('name')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Email & Password --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $customer->user->email) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                        @error('email')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Password Baru</label>
                        <input type="password" id="password" name="password"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] placeholder:text-gray-400 focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition"
                               placeholder="Kosongkan jika tidak diubah">
                        @error('password')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Nomor HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition">
                    @error('phone')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="block text-[12px] font-semibold text-gray-700 mb-1.5">Alamat Lengkap</label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-[13px] focus:border-[#7DA4FF] focus:ring-2 focus:ring-[#7DA4FF]/10 transition resize-none">{{ old('address', $customer->address) }}</textarea>
                    @error('address')<p class="mt-1.5 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-50">
                    <a href="{{ route('admin.customers.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-gray-200 text-[13px] font-medium text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-sm shadow-blue-200/40 transition-all duration-200">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
