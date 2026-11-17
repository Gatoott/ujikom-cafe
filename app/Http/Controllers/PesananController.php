<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Services\BuatPesanan;
use App\Services\UpdateStatusTersedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController
{
    public function riwayat() {
        $user = Auth::user();

        if(!$user) {
            return response()->json([
                'message' => 'anda belum login'
            ], 401);
        }

        $pesanan = Pesanan::where('pelanggan_id', $user->id)->latest()->get();

        return response()->json([
            'pesanan' => $pesanan
        ]);
    }

    public function struk($kode) {
        $user = Auth::user();

        if(!$user) {
            return response()->json([
                'message' => 'anda belum login'
            ], 401);
        }

        if($user->role === 'kasir') {
            $pesanan = Pesanan::with('details')->where('kode_pesanan', $kode)->firstOrFail();
            
            return view('struk', compact('pesanan'));
        }
        $pesanan = Pesanan::with('details.menu')->where('kode_pesanan', $kode)->where('pelanggan_id', $user->id)->first();

        if (!$pesanan) {
            return response()->json([
                'message' => 'Struk tidak ditemukan',
            ], 404);
        }

        if ($pesanan->pelanggan_id !== $user->id) {
            return response()->json([
                'message' => 'Struk ini bukan milik anda',
            ], 403);
        }

        return response()->json([
            'pesanan' => $pesanan,
        ]);
    }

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

    public function update(Pesanan $pesanan) {
        if (Auth::user()->role !== 'kasir') {
            abort(403);
        }

        if($pesanan->status === 'baru') {
            $pesanan->update([
                'status' => 'proses'
            ]);

            return back()->with('success', 'Berhasil update status pesanan');
        }

        if($pesanan->status === 'proses') {
            $pesanan->update([
                'status' => 'selesai'
            ]);

            return back()->with('success', 'Berhasil update status pesanan');
        }

        return back()->with('error', 'Pesanan berstatus {$pesanan->status} tidak bisa diubah lagi');
    }

    public function batalkan($id)
    {
        if (Auth::user()->role !== 'kasir') {
            abort(403);
        }

        return DB::transaction(function () use ($id) {

            $pesanan = Pesanan::with('details.menu.reseps')->lockForUpdate()->findOrFail($id);

            if ($pesanan->status !== 'baru') {
                return back()->with('error', 'Pesana ini tidak bisa dibatalkan');
            }

            $pengembalian = [];

            foreach ($pesanan->details as $detail) {
                foreach ($detail->menu->reseps as $resep) {
                    $id_bahan = $resep->bahan_id;

                    $pengembalian[$id_bahan] = ($pengembalian[$id_bahan] ?? 0) + ($resep->takaran * $detail->jumlah);
                }
            }

            foreach ($pengembalian as $id_bahan => $jumlah) {
                BahanBaku::where('id', $id_bahan)->increment('stok', $jumlah);
            } 

            $pesanan->update([
                'status' => 'batal',
            ]);

            app(UpdateStatusTersedia::class)->update_status_tersedia();

            return back()->with('success', 'Berhasil membatalkan pesanan');

        });
    }
}
