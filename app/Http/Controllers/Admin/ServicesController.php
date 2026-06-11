<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    /**
     * Array pesan validasi kustom dalam Bahasa Indonesia (Untuk Skor 4).
     */
    private array $validationMessages = [
        'service_name.required' => 'Nama layanan wajib diisi.',
        'service_name.string'   => 'Nama layanan harus berupa teks.',
        'service_name.max'      => 'Nama layanan tidak boleh lebih dari 255 karakter.',
        'price.required'        => 'Harga layanan wajib diisi.',
        'price.numeric'         => 'Harga harus berupa angka.',
        'price.min'             => 'Harga tidak boleh kurang dari 0.',
        'unit.required'         => 'Satuan (Unit) wajib diisi.',
        'unit.max'              => 'Satuan tidak boleh lebih dari 20 karakter.',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::withCount('transactions');

        if ($request->filled('search')) {
            $query->where('service_name', 'like', '%' . $request->search . '%');
        }

        $services = $query->latest()->paginate(10)->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Aturan validasi disesuaikan dengan database string (bukan enum kaku lagi)
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|string|max:20',
        ], $this->validationMessages);

        Service::create($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        $service->loadCount('transactions');

        $stats = [
            'total_transactions' => $service->transactions_count,
            'total_revenue'      => $service->transactions()->where('payment_status', 'paid')->sum('total_price'),
        ];

        $recentTransactions = $service->transactions()
            ->with('customer.user')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.services.show', compact('service', 'stats', 'recentTransactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|string|max:20',
        ], $this->validationMessages);

        $service->update($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus dari sistem.');
    }
}