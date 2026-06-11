<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="space-y-6 max-w-[1200px]">

        {{-- Welcome banner --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2C3E50] to-[#34495e] p-6 lg:p-7">
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <p class="text-[13px] text-blue-200/80 font-medium">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <h2 class="text-xl font-bold text-white mt-1">Selamat datang kembali, {{ explode(' ', Auth::user()->name)[0] }}</h2>
                    <p class="text-[13px] text-slate-300 mt-1.5">Berikut ringkasan operasional laundry hari ini.</p>
                </div>
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('admin.transaction.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#7DA4FF] text-white text-[13px] font-semibold hover:bg-[#6b94f0] shadow-lg shadow-[#7DA4FF]/25 transition-all duration-200 hover:-translate-y-px">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                        Transaksi Baru
                    </a>
                </div>
            </div>
            {{-- Decorative --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#7DA4FF]/10 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
            <div class="absolute bottom-0 left-1/3 w-32 h-32 bg-[#6F4E37]/10 rounded-full translate-y-1/2 blur-xl"></div>
        </div>

        {{-- Stats grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Revenue --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#7DA4FF]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                    </div>
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pendapatan</p>
                </div>
                <p class="text-[22px] font-bold text-gray-900 leading-tight">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="text-[11px] text-gray-400 mt-1">Total pembayaran lunas</p>
            </div>

            {{-- Transactions --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Transaksi</p>
                </div>
                <p class="text-[22px] font-bold text-gray-900 leading-tight">{{ $totalTransactions }}</p>
                <p class="text-[11px] text-gray-400 mt-1">Total order masuk</p>
            </div>

            {{-- Customers --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        </svg>
                    </div>
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan</p>
                </div>
                <p class="text-[22px] font-bold text-gray-900 leading-tight">{{ $totalCustomers }}</p>
                <p class="text-[11px] text-gray-400 mt-1">Terdaftar di sistem</p>
            </div>

            {{-- Queue --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Antrian</p>
                </div>
                <p class="text-[22px] font-bold text-gray-900 leading-tight">{{ $activeQueue }}</p>
                <p class="text-[11px] text-gray-400 mt-1">Sedang diproses</p>
            </div>

        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

            {{-- Bar chart --}}
            <div class="lg:col-span-3 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-[14px] font-bold text-gray-900">Aktivitas Transaksi</h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">7 hari terakhir</p>
                    </div>
                    <div class="flex items-center gap-4 text-[11px]">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-[#7DA4FF]"></span><span class="text-gray-500">Transaksi</span></span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded bg-[#6F4E37]/30"></span><span class="text-gray-500">Revenue</span></span>
                    </div>
                </div>
                <div style="height:260px"><canvas id="salesChart"></canvas></div>
            </div>

            {{-- Donut --}}
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <h3 class="text-[14px] font-bold text-gray-900 mb-1">Status Pesanan</h3>
                <p class="text-[11px] text-gray-400 mb-5">Distribusi status saat ini</p>

                <div class="flex justify-center mb-5" style="height:170px">
                    <canvas id="statusChart"></canvas>
                </div>

                <div class="space-y-2.5">
                    @php
                        $statusMeta = [
                            'antrian' => ['color' => '#94a3b8', 'label' => 'Antrian'],
                            'dicuci' => ['color' => '#7DA4FF', 'label' => 'Dicuci'],
                            'disetrika' => ['color' => '#fbbf24', 'label' => 'Disetrika'],
                            'siap diambil' => ['color' => '#34d399', 'label' => 'Siap Diambil'],
                            'diambil' => ['color' => '#2C3E50', 'label' => 'Diambil'],
                        ];
                    @endphp
                    @foreach($statusMeta as $key => $meta)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded" style="background: {{ $meta['color'] }}"></span>
                            <span class="text-[12px] text-gray-600">{{ $meta['label'] }}</span>
                        </div>
                        <span class="text-[12px] font-semibold text-gray-800">{{ $statusBreakdown[$key] ?? 0 }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Recent transactions --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                <div>
                    <h3 class="text-[14px] font-bold text-gray-900">Transaksi Terbaru</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">10 order terakhir yang masuk</p>
                </div>
                <a href="{{ route('admin.transaction.index') }}" class="text-[12px] font-semibold text-[#7DA4FF] hover:text-[#5a8af5] transition-colors">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/60">
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Pelanggan</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Layanan</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Pembayaran</th>
                            <th class="text-left px-6 py-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($latestTransactions as $trx)
                        @php
                            $statusBadge = match($trx->status) {
                                'antrian' => 'bg-gray-100 text-gray-600',
                                'dicuci' => 'bg-blue-50 text-blue-700',
                                'disetrika' => 'bg-amber-50 text-amber-700',
                                'siap diambil' => 'bg-emerald-50 text-emerald-700',
                                'diambil', 'selesai' => 'bg-slate-100 text-slate-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                            $payBadge = $trx->payment_status === 'paid'
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'bg-orange-50 text-orange-700';
                        @endphp
                        <tr class="hover:bg-gray-50/40 transition-colors duration-150">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-[11px] font-bold text-gray-600">
                                        {{ strtoupper(substr($trx->customer->user->name ?? 'N', 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-medium text-gray-800">{{ $trx->customer->user->name ?? '-' }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $trx->invoice_code }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-[13px] text-gray-600">{{ $trx->service->service_name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-[13px] font-semibold text-gray-800">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $statusBadge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-semibold {{ $payBadge }}">{{ $trx->payment_status === 'paid' ? 'Lunas' : 'Pending' }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-[12px] text-gray-400">{{ $trx->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="text-[13px] font-medium text-gray-500">Belum ada transaksi</p>
                                    <p class="text-[11px] text-gray-400 mt-1">Buat transaksi pertama untuk memulai</p>
                                    <a href="{{ route('admin.transaction.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#7DA4FF] text-white text-[12px] font-semibold hover:bg-[#6b94f0] transition shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                                        Buat Transaksi
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#9ca3af';

        // Bar chart
        const salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [
                        {
                            label: 'Transaksi',
                            data: @json($dataTransactions),
                            backgroundColor: '#7DA4FF',
                            borderRadius: 8,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        },
                        {
                            label: 'Revenue (Rp)',
                            data: @json($dataRevenue),
                            backgroundColor: 'rgba(111,78,55,.15)',
                            borderRadius: 8,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', titleFont: { weight: '600' }, padding: 12, cornerRadius: 10 } },
                    scales: {
                        x: { grid: { display: false }, border: { display: false } },
                        y: { beginAtZero: true, grid: { color: '#f3f4f6', drawBorder: false }, border: { display: false }, ticks: { precision: 0 } }
                    }
                }
            });
        }

        // Donut
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Antrian','Dicuci','Disetrika','Siap Diambil','Diambil'],
                    datasets: [{
                        data: [{{ $statusBreakdown['antrian'] ?? 0 }}, {{ $statusBreakdown['dicuci'] ?? 0 }}, {{ $statusBreakdown['disetrika'] ?? 0 }}, {{ $statusBreakdown['siap diambil'] ?? 0 }}, {{ $statusBreakdown['diambil'] ?? 0 }}],
                        backgroundColor: ['#94a3b8','#7DA4FF','#fbbf24','#34d399','#2C3E50'],
                        borderWidth: 0,
                        spacing: 3,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8 } }
                }
            });
        }
    });
    </script>
    @endpush
</x-app-layout>
