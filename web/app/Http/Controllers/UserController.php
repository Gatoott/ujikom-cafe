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

        $pasword_baru = Str::upper('cafe-'. Str::random(4));

        $user->update([
            'password' => Hash::make($pasword_baru),
            'is_password_sementara' => true,
        ]);

        return back()->with(
            'success',
            'Berhasil ganti password.<br><br>
            Password baru:<br>
            <strong style="font-size: 28px;">'. $pasword_baru .'</strong>'
        );
    }

    public function ganti_pw_kasir(Request $request) {
        $validated = $request->validateWithBag('gantiPassword', [
            'password_lama' => 'required|current_password',
            'password_baru' => 'required|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password_baru'])
        ]);

        return back()->with('success', 'Berhasil ganti password');
    }

    public function logout_kasir(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    
    
}
