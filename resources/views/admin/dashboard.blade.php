```php
{{-- resources/views/admin/dashboard.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <style>
        @import url('https://fonts.bunny.net/css?family=instrument-serif:400|plus-jakarta-sans:400,500,600');

        .dash-root {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .f-serif {
            font-family: 'Instrument Serif', serif;
        }

        .card-ui {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.3rem;
        }

        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.25rem;
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(59,130,246,.08);
        }

        .icon-wrap {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-wrap svg {
            width: 18px;
            height: 18px;
            color: #2563eb;
        }

        .trx-row {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr;
            padding: .85rem 1rem;
            border-radius: 12px;
            align-items: center;
            transition: .2s ease;
        }

        .trx-row:hover {
            background: #f8fafc;
        }

        .trx-head {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr;
            padding: .5rem 1rem;
            font-size: .75rem;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: .08em;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 600;
        }

        .pill-antrian {
            background: #fff7ed;
            color: #c2410c;
        }

        .pill-dicuci {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .pill-disetrika {
            background: #f5f3ff;
            color: #6d28d9;
        }

        .pill-siap {
            background: #ecfeff;
            color: #155e75;
        }

        .pill-diambil {
            background: #f0fdf4;
            color: #166534;
        }

        .dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
        }
    </style>

    <div class="dash-root max-w-7xl mx-auto space-y-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 font-semibold">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>

                <h1 class="f-serif text-4xl text-slate-900">
                    Dashboard
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Halo, {{ Auth::user()->name }}
                </p>
            </div>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- Revenue --}}
            <div class="stat-card">
                <div class="flex items-center justify-between mb-5">
                    <div class="icon-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1"/>
                        </svg>
                    </div>

                    <span class="text-xs font-semibold text-blue-500">
                        Revenue
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-slate-900">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Total pendapatan lunas
                </p>
            </div>

            {{-- Transactions --}}
            <div class="stat-card">
                <div class="flex items-center justify-between mb-5">
                    <div class="icon-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>

                    <span class="text-xs font-semibold text-blue-500">
                        Transactions
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $totalTransactions }}
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Total transaksi
                </p>
            </div>

            {{-- Customers --}}
            <div class="stat-card">
                <div class="flex items-center justify-between mb-5">
                    <div class="icon-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        </svg>
                    </div>

                    <span class="text-xs font-semibold text-blue-500">
                        Customers
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $totalCustomers }}
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Customer terdaftar
                </p>
            </div>

            {{-- Services --}}
            <div class="stat-card">
                <div class="flex items-center justify-between mb-5">
                    <div class="icon-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7"/>
                        </svg>
                    </div>

                    <span class="text-xs font-semibold text-blue-500">
                        Services
                    </span>
                </div>

                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $totalServices }}
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Layanan aktif
                </p>
            </div>

        </div>

        {{-- CHART --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

            {{-- LINE CHART --}}
            <div class="card-ui xl:col-span-2">
                <div class="mb-5">
                    <h3 class="text-lg font-semibold text-slate-900">
                        Tren Transaksi
                    </h3>

                    <p class="text-sm text-slate-400">
                        7 hari terakhir
                    </p>
                </div>

                <div style="height:300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- DONUT --}}
            <div class="card-ui">
                <div class="mb-5">
                    <h3 class="text-lg font-semibold text-slate-900">
                        Status Pesanan
                    </h3>

                    <p class="text-sm text-slate-400">
                        Breakdown status transaksi
                    </p>
                </div>

                <div class="flex justify-center">
                    <div style="width:250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- TRANSACTION TABLE --}}
        <div class="card-ui">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">
                        Transaksi Terbaru
                    </h3>

                    <p class="text-sm text-slate-400">
                        Data transaksi terbaru
                    </p>
                </div>
            </div>

            <div class="trx-head">
                <span>Customer</span>
                <span>Layanan</span>
                <span>Total</span>
                <span>Status</span>
                <span>Tanggal</span>
            </div>

            @forelse($latestTransactions as $trx)

                @php
                    $statusClass = match($trx->status) {
                        'antrian' => 'pill-antrian',
                        'dicuci' => 'pill-dicuci',
                        'disetrika' => 'pill-disetrika',
                        'siap diambil' => 'pill-siap',
                        'diambil' => 'pill-diambil',
                        default => '',
                    };
                @endphp

                <div class="trx-row">

                    <span class="font-medium text-slate-700">
                        {{ $trx->customer->user->name ?? '-' }}
                    </span>

                    <span class="text-slate-500">
                        {{ $trx->service->service_name ?? '-' }}
                    </span>

                    <span class="font-semibold text-slate-800">
                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                    </span>

                    <span>
                        <span class="pill {{ $statusClass }}">
                            {{ ucfirst($trx->status) }}
                        </span>
                    </span>

                    <span class="text-sm text-slate-400">
                        {{ $trx->created_at->format('d M Y') }}
                    </span>

                </div>

            @empty

                <div class="py-10 text-center text-slate-400">
                    Belum ada transaksi
                </div>

            @endforelse

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const labels = @json($labels);
        const dataTransactions = @json($dataTransactions);
        const dataRevenue = @json($dataRevenue);

        const statusData = [
            @json($statusBreakdown['antrian'] ?? 0),
            @json($statusBreakdown['dicuci'] ?? 0),
            @json($statusBreakdown['disetrika'] ?? 0),
            @json($statusBreakdown['siap diambil'] ?? 0),
            @json($statusBreakdown['diambil'] ?? 0),
        ];

        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        /*
        |--------------------------------------------------------------------------
        | LINE CHART
        |--------------------------------------------------------------------------
        */

        const salesCtx = document.getElementById('salesChart');

        if (salesCtx) {

            new Chart(salesCtx, {

                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Transaksi',
                        data: dataTransactions,

                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,.08)',

                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 4,
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | DONUT CHART
        |--------------------------------------------------------------------------
        */

        const statusCtx = document.getElementById('statusChart');

        if (statusCtx) {

            new Chart(statusCtx, {

                type: 'doughnut',

                data: {
                    labels: [
                        'Antrian',
                        'Dicuci',
                        'Disetrika',
                        'Siap Diambil',
                        'Diambil'
                    ],

                    datasets: [{
                        data: statusData,

                        backgroundColor: [
                            '#1d4ed8',
                            '#3b82f6',
                            '#60a5fa',
                            '#93c5fd',
                            '#bfdbfe'
                        ],

                        borderWidth: 0,
                    }]
                },

                options: {
                    responsive: true,

                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },

                    cutout: '70%',
                }

            });
        }

    });
</script>

</x-app-layout>