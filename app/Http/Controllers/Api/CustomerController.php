<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')->latest()->get()->map(fn($c) => [
            'id'      => $c->id,
            'user_id' => $c->user_id,
            'name'    => $c->user->name ?? '-',
            'email'   => $c->user->email ?? '-',
            'phone'   => $c->phone,
            'address' => $c->address,
        ]);

        return response()->json(['message' => 'Daftar pelanggan.', 'data' => $customers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'phone.required'    => 'Nomor HP wajib diisi.',
            'address.required'  => 'Alamat wajib diisi.',
        ]);

        $customer = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'customer',
            ]);

            return $user->customer()->create([
                'phone'   => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        $customer->load('user');

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan.',
            'data'    => [
                'id'    => $customer->id,
                'name'  => $customer->user->name,
                'email' => $customer->user->email,
                'phone' => $customer->phone,
                'address' => $customer->address,
            ],
        ], 201);
    }

    public function show($id)
    {
        $customer = Customer::with('user')->find($id);
        if (! $customer) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan.'], 404);
        }

        return response()->json([
            'message' => 'Detail pelanggan.',
            'data'    => [
                'id'      => $customer->id,
                'name'    => $customer->user->name,
                'email'   => $customer->user->email,
                'phone'   => $customer->phone,
                'address' => $customer->address,
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::with('user')->find($id);
        if (! $customer) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $customer->user_id,
            'phone'   => 'required|string|max:15',
            'address' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $customer) {
            $customer->user()->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
            ]);
            $customer->update([
                'phone'   => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        return response()->json([
            'message' => 'Pelanggan berhasil diperbarui.',
            'data'    => [
                'id'      => $customer->id,
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'phone'   => $validated['phone'],
                'address' => $validated['address'],
            ],
        ]);
    }

    public function destroy($id)
    {
        $customer = Customer::with('user')->find($id);
        if (! $customer) {
            return response()->json(['message' => 'Pelanggan tidak ditemukan.'], 404);
        }

        DB::transaction(function () use ($customer) {
            $customer->user()->delete();
            $customer->delete();
        });

        return response()->json(['message' => 'Pelanggan berhasil dihapus.']);
    }
}
