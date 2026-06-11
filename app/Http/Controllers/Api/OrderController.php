<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * POST /api/orders
     * Customer membuat pesanan laundry dari mobile app.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type' => 'required|in:cuci,setrika,cuci_setrika',
            'weight'       => 'required|numeric|min:1',
            'pickup_date'  => 'nullable|date_format:Y-m-d',
            'address'      => 'required|string',
            'notes'        => 'nullable|string|max:500',
        ]);

        // Harga per Kg
        $pricing = [
            'cuci'         => 7000,
            'setrika'      => 5000,
            'cuci_setrika' => 10000,
        ];

        $serviceNames = [
            'cuci'         => 'Cuci',
            'setrika'      => 'Setrika',
            'cuci_setrika' => 'Cuci & Setrika',
        ];

        $pricePerKg = $pricing[$validated['service_type']];
        $totalPrice = $pricePerKg * $validated['weight'];

        $user = $request->user();
        $customer = $user->customer;

        if (! $customer) {
            return response()->json(['message' => 'Data customer tidak ditemukan.'], 404);
        }

        $transaction = Transaction::create([
            'invoice_code'     => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'admin_id'         => 1, // Will be assigned by admin later
            'customer_id'      => $customer->id,
            'service_id'       => 1, // Default service, admin can reassign
            'service_unit'     => $validated['weight'],
            'total_price'      => $totalPrice,
            'status'           => 'antrian',
            'payment_method'   => 'cash',
            'payment_status'   => 'pending',
            'delivery_type'    => 'delivery',
            'delivery_address' => $validated['address'],
        ]);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'data'    => [
                'id'             => $transaction->id,
                'invoice_code'   => $transaction->invoice_code,
                'service_name'   => $serviceNames[$validated['service_type']],
                'service_unit'   => (float) $validated['weight'],
                'unit'           => 'Kg',
                'total_price'    => (float) $totalPrice,
                'status'         => $transaction->status,
                'payment_method' => $transaction->payment_method,
                'payment_status' => $transaction->payment_status,
                'created_at'     => $transaction->created_at->format('Y-m-d H:i:s'),
                'updated_at'     => $transaction->updated_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }
}
