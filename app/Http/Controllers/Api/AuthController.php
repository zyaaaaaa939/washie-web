<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login customer dan generate token Sanctum.
     */
    public function login(Request $request)
    {
        // Jika GET request (browser test), tampilkan info
        if ($request->isMethod('get')) {
            return response()->json([
                'message' => 'Endpoint login Washie API.',
                'method'  => 'POST',
                'params'  => [
                    'email'    => 'required|email',
                    'password' => 'required|string',
                ],
                'example' => [
                    'email'    => 'customer@gmail.com',
                    'password' => 'password',
                ],
            ]);
        }

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Revoke token lama
        $user->tokens()->delete();

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
                'phone' => $user->customer?->phone,
                'address' => $user->customer?->address,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Logout dan revoke token.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * Get profil user yang sedang login.
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $user->load('customer');

        return response()->json([
            'user' => [
                'id'      => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'role'    => $user->role,
                'phone'   => $user->customer?->phone,
                'address' => $user->customer?->address,
            ],
        ]);
    }

    /**
     * Update profil customer.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'    => 'sometimes|string|max:255',
            'phone'   => 'sometimes|string|max:15',
            'address' => 'sometimes|string',
        ]);

        if (isset($validated['name'])) {
            $user->update(['name' => $validated['name']]);
        }

        if ($user->customer && (isset($validated['phone']) || isset($validated['address']))) {
            $user->customer->update(array_filter([
                'phone'   => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]));
        }

        $user->refresh()->load('customer');

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user'    => [
                'id'      => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'phone'   => $user->customer?->phone,
                'address' => $user->customer?->address,
            ],
        ]);
    }
}
