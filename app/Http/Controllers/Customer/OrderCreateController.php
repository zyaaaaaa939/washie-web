<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderCreateController extends Controller
{
    public function create()
    {
        $services = Service::all();
        return view('customer.order-create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'qty'            => 'required|numeric|min:0.1',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        $customer = $user->customer;

        if (! $customer) {
            return back()->with('error', 'Data customer tidak ditemukan.');
        }

        $service = Service::findOrFail($validated['service_id']);
        $totalPrice = $service->price * $validated['qty'];

        $data = [
            'invoice_code'   => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'admin_id'       => 1, // Will be processed by admin later
            'customer_id'    => $customer->id,
            'service_id'     => $validated['service_id'],
            'total_price'    => $totalPrice,
            'status'         => 'antrian',
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
        ];

        if ($request->hasFile('payment_proof')) {
            $data['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        Transaction::create($data);

        return redirect()->route('customer.orders')->with('success', 'Pesanan berhasil dibuat! Cucian kamu akan segera diproses.');
    }
}
