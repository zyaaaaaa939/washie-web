<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all()->map(fn($s) => [
            'id'           => $s->id,
            'service_name' => $s->service_name,
            'price'        => (float) $s->price,
            'unit'         => $s->unit,
        ]);

        return response()->json(['message' => 'Daftar layanan.', 'data' => $services]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|in:Kg,Pcs',
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'price.required'        => 'Harga wajib diisi.',
            'price.numeric'         => 'Harga harus berupa angka.',
            'unit.required'         => 'Satuan wajib diisi.',
            'unit.in'               => 'Satuan harus Kg atau Pcs.',
        ]);

        $service = Service::create($validated);

        return response()->json([
            'message' => 'Layanan berhasil ditambahkan.',
            'data'    => $service,
        ], 201);
    }

    public function show($id)
    {
        $service = Service::find($id);
        if (! $service) {
            return response()->json(['message' => 'Layanan tidak ditemukan.'], 404);
        }

        return response()->json(['message' => 'Detail layanan.', 'data' => $service]);
    }

    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        if (! $service) {
            return response()->json(['message' => 'Layanan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|in:Kg,Pcs',
        ]);

        $service->update($validated);

        return response()->json(['message' => 'Layanan berhasil diperbarui.', 'data' => $service]);
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        if (! $service) {
            return response()->json(['message' => 'Layanan tidak ditemukan.'], 404);
        }

        $service->delete();

        return response()->json(['message' => 'Layanan berhasil dihapus.']);
    }
}
