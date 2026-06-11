<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * GET /api/status-laundry
     * Sesuai soal: menampilkan transaksi milik customer yang sedang login.
     */
    public function statusLaundry(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return response()->json(['message' => 'Data customer tidak ditemukan.', 'data' => []], 404);
        }

        $transactions = $customer->transactions()
            ->with('service')
            ->latest()
            ->get()
            ->map(fn($trx) => [
                'id'             => $trx->id,
                'invoice_code'   => $trx->invoice_code,
                'service_name'   => $trx->service->service_name ?? '-',
                'service_unit'   => $trx->service_unit,
                'unit'           => $trx->service->unit ?? '-',
                'total_price'    => (float) $trx->total_price,
                'status'         => $trx->status,
                'payment_method' => $trx->payment_method,
                'payment_status' => $trx->payment_status,
                'created_at'     => $trx->created_at->format('Y-m-d H:i:s'),
                'updated_at'     => $trx->updated_at->format('Y-m-d H:i:s'),
            ]);

        return response()->json([
            'message' => 'Status laundry customer.',
            'data'    => $transactions,
        ]);
    }

    /**
     * GET /api/transactions
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return response()->json(['message' => 'Data customer tidak ditemukan.', 'data' => []], 404);
        }

        $transactions = $customer->transactions()
            ->with('service')
            ->latest()
            ->get()
            ->map(fn($trx) => [
                'id'             => $trx->id,
                'invoice_code'   => $trx->invoice_code,
                'service_name'   => $trx->service->service_name ?? '-',
                'service_unit'   => $trx->service_unit,
                'unit'           => $trx->service->unit ?? '-',
                'total_price'    => (float) $trx->total_price,
                'status'         => $trx->status,
                'payment_method' => $trx->payment_method,
                'payment_status' => $trx->payment_status,
                'created_at'     => $trx->created_at->format('Y-m-d H:i:s'),
            ]);

        return response()->json(['message' => 'Data transaksi.', 'data' => $transactions]);
    }

    /**
     * GET /api/transactions/active
     */
    public function active(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return response()->json(['message' => 'Data customer tidak ditemukan.', 'data' => []], 404);
        }

        $transactions = $customer->transactions()
            ->with('service')
            ->whereNotIn('status', ['diambil', 'selesai'])
            ->latest()
            ->get()
            ->map(fn($trx) => [
                'id'           => $trx->id,
                'invoice_code' => $trx->invoice_code,
                'service_name' => $trx->service->service_name ?? '-',
                'total_price'  => (float) $trx->total_price,
                'status'       => $trx->status,
                'created_at'   => $trx->created_at->format('Y-m-d H:i:s'),
            ]);

        return response()->json(['message' => 'Transaksi aktif.', 'data' => $transactions]);
    }

    /**
     * GET /api/transactions/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return response()->json(['message' => 'Data customer tidak ditemukan.'], 404);
        }

        $trx = $customer->transactions()->with(['service', 'admin'])->find($id);

        if (! $trx) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'message' => 'Detail transaksi.',
            'data'    => [
                'id'             => $trx->id,
                'invoice_code'   => $trx->invoice_code,
                'service_name'   => $trx->service->service_name ?? '-',
                'service_price'  => (float) ($trx->service->price ?? 0),
                'service_unit'   => $trx->service_unit,
                'unit'           => $trx->service->unit ?? '-',
                'total_price'    => (float) $trx->total_price,
                'status'         => $trx->status,
                'payment_method' => $trx->payment_method,
                'payment_status' => $trx->payment_status,
                'payment_proof'  => $trx->payment_proof ? asset('storage/' . $trx->payment_proof) : null,
                'item_photo'     => $trx->item_photo ? asset('storage/' . $trx->item_photo) : null,
                'delivery_type'  => $trx->delivery_type,
                'delivery_address' => $trx->delivery_address,
                'paid_at'        => $trx->paid_at,
                'admin_name'     => $trx->admin->name ?? '-',
                'created_at'     => $trx->created_at->format('Y-m-d H:i:s'),
                'updated_at'     => $trx->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * POST /api/transactions (Admin create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'service_id'     => 'required|exists:services,id',
            'service_unit'   => 'required|numeric|min:0.1',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $totalPrice = $service->price * $validated['service_unit'];

        $data = [
            'invoice_code'   => 'LND-' . str_pad(Transaction::count() + 1, 3, '0', STR_PAD_LEFT),
            'admin_id'       => $request->user()->id,
            'customer_id'    => $validated['customer_id'],
            'service_id'     => $validated['service_id'],
            'service_unit'   => $validated['service_unit'],
            'total_price'    => $totalPrice,
            'status'         => 'antrian',
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
        ];

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $transaction = Transaction::create($data);

        return response()->json([
            'message' => 'Transaksi berhasil dibuat.',
            'data'    => [
                'id'           => $transaction->id,
                'invoice_code' => $transaction->invoice_code,
                'total_price'  => (float) $transaction->total_price,
                'status'       => $transaction->status,
            ],
        ], 201);
    }

    /**
     * PUT /api/transactions/{id}/status (Admin update status)
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status berhasil diperbarui.',
            'data'    => [
                'id'     => $transaction->id,
                'status' => $transaction->status,
            ],
        ]);
    }
}
