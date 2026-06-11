<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        $stats = [
            'total_transactions' => 0,
            'total_spent' => 0,
            'active_orders' => 0,
        ];

        $recentOrders = collect();

        if ($customer) {
            $stats['total_transactions'] = $customer->transactions()->count();
            $stats['total_spent'] = $customer->transactions()->where('payment_status', 'paid')->sum('total_price');
            $stats['active_orders'] = $customer->transactions()->whereNotIn('status', ['diambil', 'selesai'])->count();

            $recentOrders = $customer->transactions()
                ->with('service')
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('customer.home', compact('stats', 'recentOrders'));
    }
}
