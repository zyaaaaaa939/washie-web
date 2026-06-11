<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        if (! $customer) {
            $transactions = collect();
            return view('customer.transactions', ['transactions' => $transactions, 'totalSpent' => 0]);
        }

        $query = $customer->transactions()->with('service');

        if ($request->filled('search')) {
            $query->where('invoice_code', 'like', '%' . $request->search . '%');
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();
        $totalSpent = $customer->transactions()->where('payment_status', 'paid')->sum('total_price');

        return view('customer.transactions', compact('transactions', 'totalSpent'));
    }
}
