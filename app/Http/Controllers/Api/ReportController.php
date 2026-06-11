<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * GET /api/reports/revenue
     * Laporan Pendapatan: sum(total_price) dari transaksi berstatus paid.
     */
    public function revenue(Request $request)
    {
        $totalRevenue = Transaction::where('payment_status', 'paid')->sum('total_price');
        $totalTransactions = Transaction::where('payment_status', 'paid')->count();

        return response()->json([
            'message' => 'Laporan pendapatan.',
            'data'    => [
                'total_revenue'      => (float) $totalRevenue,
                'total_transactions' => $totalTransactions,
            ],
        ]);
    }

    /**
     * GET /api/reports/statistics
     * Statistik Laundry: jumlah transaksi per hari (7 hari terakhir).
     */
    public function statistics(Request $request)
    {
        $daily = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->where('created_at', '>=', now()->subDays(30)->startOfDay())
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        $statusCount = [
            'antrian'      => Transaction::where('status', 'antrian')->count(),
            'dicuci'       => Transaction::where('status', 'dicuci')->count(),
            'disetrika'    => Transaction::where('status', 'disetrika')->count(),
            'siap_diambil' => Transaction::where('status', 'siap diambil')->count(),
            'diambil'      => Transaction::where('status', 'diambil')->count(),
        ];

        return response()->json([
            'message' => 'Statistik laundry.',
            'data'    => [
                'daily'        => $daily,
                'status_count' => $statusCount,
                'total_all'    => Transaction::count(),
            ],
        ]);
    }
}
