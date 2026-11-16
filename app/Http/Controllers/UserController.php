<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        if(Auth::user()->role === 'manager') {
            return redirect('/manager')->with('success', 'berhasil login');
        }
        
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

    public function reset_pw_pelanggan(User $user) {
        if(Auth::user()->role != 'kasir') {
            abort(403);
        }

        $pasword_baru = 'cafe-'. Str::random(4);

        $user->update([
            'password' => Hash::make($pasword_baru),
            'is_password_sementara' => true,
        ]);

        return back()->with('success', 'Berhasil ganti password. Password baru: '. $pasword_baru);
    }
}
