<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserApiController
{
    public function register(Request $request) {
        $validated = $request->validate([
            'no_hp'    => 'required|regex:/^08[0-9]{8,13}$/|min:10|max:15|unique:users,no_hp',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'no_hp'    => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan'
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil',
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
        ], 201);
    }

    public function login(Request $request) { 
        $validated = $request->validate([
            'no_hp'    => 'required|string',
            'password' => 'required|string',
        ]);
 
        if (!Auth::attempt(['no_hp' => $validated['no_hp'], 'password' => $validated['password']])) {
            return response()->json([
                'success' => false,
                'message' => 'No HP atau password salah',
            ], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'data'    => [
                'user'  => $user,
                'token' => $token,
            ],
        ], 200);
    }
    
    public function update(Request $request) {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed', 
        ]);

        $user = $request->user();

        if(!$user->is_password_sementara) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda bukan kasir'
            ], 403);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
            'is_password_sementara' => false
        ]);
        
        return response()->json([
            'status' => 'succes',
            'message' => 'Berhasil mengubah password'
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout'
        ]);
    }
}
