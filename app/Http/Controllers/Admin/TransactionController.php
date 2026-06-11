<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['customer.user', 'service', 'admin']);

        // Fitur Pencarian & Filter Ringan
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer.user', function($sub) use ($request) {
                      $sub->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::with('user')->get();
        $services = Service::all();
        return view('admin.transactions.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'service_id'     => 'required|exists:services,id',
            'total_price'    => 'required|numeric|min:0',
            'status'         => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil,selesai',
            'payment_method' => 'required|in:cash,transfer',
            'payment_status' => 'required|in:pending,paid',
            'payment_proof'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'item_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'delivery_type'  => 'required|in:pickup,delivery',
            'delivery_address' => 'nullable|string',
        ]);

        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        if ($request->hasFile('item_photo')) {
            $validated['item_photo'] = $request->file('item_photo')->store('item_photos', 'public');
        }

        // Auto-generate invoice_code
        $validated['invoice_code'] = 'INV-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5));
        $validated['admin_id'] = Auth::id();

        if ($validated['payment_status'] === 'paid') {
            $validated['paid_at'] = now();
        }

        Transaction::create($validated);

        return redirect()->route('admin.transaction.index')->with('success', 'Transaksi baru berhasil dibuat!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer.user', 'service', 'admin']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $customers = Customer::with('user')->get();
        $services = Service::all();
        return view('admin.transactions.edit', compact('transaction', 'customers', 'services'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'service_id'     => 'required|exists:services,id',
            'total_price'    => 'required|numeric|min:0',
            'status'         => 'required|in:antrian,dicuci,disetrika,siap diambil,diambil,selesai',
            'payment_method' => 'required|in:cash,transfer',
            'payment_status' => 'required|in:pending,paid',
            'payment_proof'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'item_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'delivery_type'  => 'required|in:pickup,delivery',
            'delivery_address' => 'nullable|string',
        ]);

        if ($request->hasFile('payment_proof')) {
            if ($transaction->payment_proof) {
                Storage::disk('public')->delete($transaction->payment_proof);
            }
            $validated['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        if ($request->hasFile('item_photo')) {
            if ($transaction->item_photo) {
                Storage::disk('public')->delete($transaction->item_photo);
            }
            $validated['item_photo'] = $request->file('item_photo')->store('item_photos', 'public');
        }

        // Atur timestamp paid_at secara otomatis jika status berubah jadi paid
        if ($validated['payment_status'] === 'paid' && $transaction->payment_status !== 'paid') {
            $validated['paid_at'] = now();
        } elseif ($validated['payment_status'] === 'pending') {
            $validated['paid_at'] = null;
        }

        $transaction->update($validated);

        return redirect()->route('admin.transaction.index')->with('success', 'Data transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->payment_proof) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }
        
        $transaction->delete();

        return redirect()->route('admin.transaction.index')->with('success', 'Transaksi berhasil dihapus dari sistem.');
    }
    public function updateStatus(Request $request, Transaction $transaction)
{
    $request->validate([
        'status' => 'required'
    ]);

    $transaction->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Status transaksi berhasil diperbarui');
}
public function updatePayment(Request $request, Transaction $transaction)
{
    $request->validate([
        'payment_status' => 'required|in:pending,paid',
    ]);

    $transaction->update([
        'payment_status' => $request->payment_status
    ]);

    return back()->with('success', 'Status pembayaran berhasil diperbarui');
}

public function invoice(Transaction $transaction)
{
    $transaction->load(['customer.user', 'service', 'admin']);
    return view('admin.transactions.invoice', compact('transaction'));
}
}