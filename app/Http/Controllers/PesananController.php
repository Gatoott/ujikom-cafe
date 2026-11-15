<?php

namespace App\Http\Controllers;

use App\Services\BuatPesanan;
use Illuminate\Http\Request;

class PesananController
{
    public function store(Request $request, BuatPesanan $buatPesanan) {
         $user = $request->user();

        $kasir_id = $user->role === 'kasir' ? $user->id : null;
        $pelanggan_id = $user->role === 'pelanggan' ? $user->id : null;

        $validated = $request->validate([
            'no_meja' => 'required|integer|min:1|max:10',
            'metode_bayar' => 'required|in:tunai,qris',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $pesanan = $buatPesanan->buat(
            $validated['items'],
            $pelanggan_id,
            $kasir_id,
            $validated['no_meja'],
            $validated['metode_bayar']
        );

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $pesanan->load('details'),
        ], 201);
    }
}
