<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController
{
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

    public function logout_kasir(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function update_pw(Request $request) {
        $validated = $request->validate([
            'password' => 'required|confirmed',
        ]);

        $user = Auth::user();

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

    public function logout_pelanggan(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout'
        ]);
    }
    
}
