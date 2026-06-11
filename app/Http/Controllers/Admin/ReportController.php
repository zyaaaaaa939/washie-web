<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Halaman laporan.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $query = Transaction::with(['customer.user', 'service'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->get();

        // Stats
        $totalRevenue = $transactions->where('payment_status', 'paid')->sum('total_price');
        $totalTransactions = $transactions->count();
        $totalPaid = $transactions->where('payment_status', 'paid')->count();
        $totalPending = $transactions->where('payment_status', 'pending')->count();

        return view('admin.reports.index', compact(
            'transactions', 'startDate', 'endDate',
            'totalRevenue', 'totalTransactions', 'totalPaid', 'totalPending'
        ));
    }

    /**
     * Export CSV.
     */
    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $query = Transaction::with(['customer.user', 'service'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->get();

        $filename = 'laporan-washie-' . $startDate . '-' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');

            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header
            fputcsv($file, [
                'Invoice', 'Tanggal', 'Customer', 'Layanan', 'Total Harga',
                'Metode Bayar', 'Status Bayar', 'Status Laundry'
            ]);

            // Data
            foreach ($transactions as $trx) {
                fputcsv($file, [
                    $trx->invoice_code,
                    $trx->created_at->format('d/m/Y H:i'),
                    $trx->customer->user->name ?? '-',
                    $trx->service->service_name ?? '-',
                    $trx->total_price,
                    $trx->payment_method,
                    $trx->payment_status === 'paid' ? 'Lunas' : 'Pending',
                    ucfirst($trx->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
