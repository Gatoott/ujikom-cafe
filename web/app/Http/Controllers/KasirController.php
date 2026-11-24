<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class KasirController
{
    public function index()
    {
        $user = Auth::user();

        if(!$user) {
            return redirect('/login')->with('error', 'anda belum login');
        }

        if($user->role != 'kasir') {
            abort(403);
        }

        $menus = Menu::with('kategori')->where('is_aktif', true)->has('reseps')->get();

        return view('kasir.kasir', compact('menus'));
    }

    public function pesanan()
    {
        $pesanans = Pesanan::with('details.menu')->latest()->get();

        return view('kasir.antrian', compact('pesanans'));
    }

    public function reset_pw() {
        $pelanggans = User::where('role', 'pelanggan')->get();

        return view('kasir.reset', compact('pelanggans'));
    }

}
