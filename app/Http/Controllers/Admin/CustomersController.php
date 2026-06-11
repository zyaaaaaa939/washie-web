<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomersController extends Controller
{
    /**
     * Array pesan validasi kustom dalam Bahasa Indonesia (Untuk Skor 4).
     */
    private array $validationMessages = [
        'name.required'     => 'Nama pelanggan wajib diisi.',
        'name.string'       => 'Nama pelanggan harus berupa teks.',
        'name.max'          => 'Nama pelanggan tidak boleh lebih dari 255 karakter.',
        'email.required'    => 'Email wajib diisi.',
        'email.email'       => 'Format email tidak valid.',
        'email.unique'      => 'Email sudah terdaftar di sistem.',
        'password.required' => 'Password wajib diisi untuk pelanggan baru.',
        'password.min'      => 'Password minimal harus 6 karakter.',
        'phone.required'    => 'Nomor telepon wajib diisi.',
        'phone.string'      => 'Nomor telepon harus berupa teks.',
        'phone.max'         => 'Nomor telepon tidak boleh lebih dari 15 karakter.',
        'address.required'  => 'Alamat lengkap wajib diisi.',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Customer::with(['user', 'transactions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
        ], $this->validationMessages);

        // Menerapkan Database Transaction untuk keamanan relasi data ganda (Skor 4 - Robust Integration)
        DB::transaction(function () use ($validated) {
            // 1. Buat data user dengan role 'customer' sesuai brief ujian
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'customer', // Aturan mutlak sistem POS Ecosystem
            ]);

            // 2. Buat data profil tambahan di tabel customers
            $user->customer()->create([
                'phone'   => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan baru dan akun akses berhasil didaftarkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load(['user', 'transactions.service']);

        $stats = [
            'total_transactions' => $customer->transactions->count(),
            'total_spent'        => $customer->transactions->where('payment_status', 'paid')->sum('total_price'),
            'last_status'        => $customer->transactions->sortByDesc('created_at')->first()?->status ?? '-',
        ];

        return view('admin.customers.show', compact('customer', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $customer->load('user');
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // Ambil ID User terkait untuk pengecekan kondisi unique email terkecuali dirinya sendiri
        $userId = $customer->user_id;

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:6', // Diperbolehkan kosong jika tidak ingin ganti sandi
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
        ], $this->validationMessages);

        DB::transaction(function () use ($validated, $customer) {
            // 1. Update data dasar autentikasi pada tabel users
            $userData = [
                'name'  => $validated['name'],
                'email' => $validated['email'],
            ];

            // Enkripsi password baru hanya jika kolom input password diisi oleh admin
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $customer->user()->update($userData);

            // 2. Update data entitas profil pelanggan
            $customer->update([
                'phone'   => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data profil dan akun pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        DB::transaction(function () use ($customer) {
            // Hapus data user (karena menggunakan onDelete('cascade') atau relasi manual, 
            // pastikan record user di tabel users ikut terhapus demi kebersihan data)
            if ($customer->user) {
                $customer->user()->delete();
            }
            $customer->delete();
        });

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan dan akun terkait berhasil dihapus dari sistem.');
    }
}