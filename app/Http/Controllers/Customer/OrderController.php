<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (! $customer) {
            $orders = collect();
            return view('customer.orders', compact('orders'));
        }

        $query = $customer->transactions()->with('service');

        if ($request->filled('search')) {
            $query->where('invoice_code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('customer.orders', compact('orders'));
    }
}
