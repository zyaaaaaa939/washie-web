<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customer;

        $activeOrders = collect();

        if ($customer) {
            $activeOrders = $customer->transactions()
                ->with('service')
                ->whereNotIn('status', ['diambil', 'selesai'])
                ->latest()
                ->get();
        }

        return view('customer.track', compact('activeOrders'));
    }
}
