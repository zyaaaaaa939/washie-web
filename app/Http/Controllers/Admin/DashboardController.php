<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

        /*
        |--------------------------------------------------------------------------
        | BASIC STATS
        |--------------------------------------------------------------------------
        */

        $totalTransactions = Transaction::count();

        $totalRevenue = Transaction::where('payment_status', 'paid')
            ->sum('total_price');

        $completedToday = Transaction::whereDate('updated_at', today())
            ->where('status', 'diambil')
            ->count();

        $activeQueue = Transaction::whereNotIn('status', [
            'diambil', 'selesai'
        ])->count();

        $totalCustomers = Customer::count();

        $totalServices = Service::count();


        /*
        |--------------------------------------------------------------------------
        | CHART DATA (7 HARI TERAKHIR)
        |--------------------------------------------------------------------------
        */

        $chartData = Transaction::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total_transaction'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = [];

        $dataTransactions = [];

        $dataRevenue = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = now()
                ->subDays($i)
                ->format('Y-m-d');

            $found = $chartData->firstWhere('tanggal', $date);

            $labels[] = now()
                ->subDays($i)
                ->locale('id')
                ->isoFormat('ddd');

            $dataTransactions[] = $found
                ? (int) $found->total_transaction
                : 0;

            $dataRevenue[] = $found
                ? (float) $found->total_revenue
                : 0;
        }


        /*
        |--------------------------------------------------------------------------
        | TOP SERVICES
        |--------------------------------------------------------------------------
        */

        $topServices = Transaction::select(
                'service_id',
                DB::raw('COUNT(*) as total_order'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->with('service')
            ->groupBy('service_id')
            ->orderByDesc('total_order')
            ->limit(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | LATEST TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $latestTransactions = Transaction::with([
                'customer.user',
                'service'
            ])
            ->latest()
            ->limit(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STATUS BREAKDOWN
        |--------------------------------------------------------------------------
        */

        $statusBreakdown = [
            'antrian'       => Transaction::where('status', 'antrian')->count(),

            'dicuci'        => Transaction::where('status', 'dicuci')->count(),

            'disetrika'     => Transaction::where('status', 'disetrika')->count(),

            'siap diambil'  => Transaction::where('status', 'siap diambil')->count(),

            'diambil'       => Transaction::where('status', 'diambil')->count(),

            'selesai'       => Transaction::where('status', 'selesai')->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(

            'totalTransactions',

            'totalRevenue',

            'completedToday',

            'activeQueue',

            'totalCustomers',

            'totalServices',

            'labels',

            'dataTransactions',

            'dataRevenue',

            'topServices',

            'latestTransactions',

            'statusBreakdown'
        ));
    }
}