<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController
{
    public function login_pelanggan(Request $request) {
        $credentials = $request->validate([
            'no_hp' => 'required',
            'password' => 'required',
        ]);

        if(!Auth::attempt($credentials)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomer HP atau password salah'
            ], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('auth-sanctum')->plainTextToken;
        
        return response()->json([
            'status' => 'succes',
            'message' => 'Berhasil login',
            'data' => $user,
            'token' => $token
        ], 200);
    }


    public function login_kasir(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if(!Auth::attempt($credentials)) {
            return back()->with('error', 'Username atau password salah!');
        }

        $request->session()->regenerate();
        
        return redirect('/kasir')->with('success', 'berhasil login');
    }

    public function logout_kasir(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function logout_pelanggan(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout'
        ]);
    }
}
