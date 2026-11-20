<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\BahanBaku;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BuatPesanan
{
    public function buat($items, $pelanggan_id, $kasir_id, $no_meja, $metode_bayar)
    {
        return DB::transaction(function () use ($items, $pelanggan_id, $kasir_id, $no_meja, $metode_bayar) {

            if (($pelanggan_id === null) === ($kasir_id === null)) {
                throw ValidationException::withMessages([
                    'akun' => 'Pesanan harus berasal dari pelanggan atau kasir',
                ]);
            }

            if ($pelanggan_id !== null && Pesanan::where('pelanggan_id', $pelanggan_id)->where('status', 'baru')->exists()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Kamu masih memiliki pesanan yang belum diproses',
                ]);
            }

            $kebutuhan_bahan = [];
            $detail = [];
            $subtotal = 0;
            $diskon = 0;

            $jam = now()->format('H:i:s');
            $promo_aktif = $jam >= '14:00:00' && $jam < '16:00:00';

            foreach ($items as $item) {
                $menu = Menu::with('reseps')->find($item['menu_id']);

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'menu' => 'Menu tidak ditemukan.',
                    ]);
                }

                $jumlah = $item['jumlah'];

                if (!$menu->is_aktif || $menu->reseps->isEmpty()) {
                    throw ValidationException::withMessages([
                        'menu' => "Menu {$menu->nama_menu} tidak aktif atau belum memiliki resep",
                    ]);
                }

                if ($menu->status === 'habis') {
                    throw ValidationException::withMessages([
                        'menu' => "Menu {$menu->nama_menu} sedang habis",
                    ]);
                }

                $harga = (float) $menu->harga;
                $total = $harga * $jumlah;

                if ($promo_aktif && $menu->kategori->nama_kategori === 'Minuman') {
                    $diskon += $total * 0.20;
                }

                $subtotal += $total;

                $detail[] = [
                    'menu_id' => $menu->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $harga,
                    'subtotal' => $total,
                ];

                foreach ($menu->reseps as $resep) {
                    $bahan_id = $resep->bahan_id;

                    $kebutuhan_bahan[$bahan_id] = ($kebutuhan_bahan[$bahan_id] ?? 0) + ($resep->takaran * $jumlah);
                }
            }

            $bahans = BahanBaku::whereIn('id', array_keys($kebutuhan_bahan)) ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $stok_kurang = [];

            foreach ($kebutuhan_bahan as $id => $dibutuhkan) {
                $bahan = $bahans->get($id);

                if (!$bahan || $bahan->stok < $dibutuhkan) {
                    $stok_kurang[] = $bahan ? "{$bahan->nama_bahan}: stok tidak mencukupi." : "Bahan dengan ID {$id} tidak ditemukan";
                }
            }

            if ($stok_kurang) {
                app(UpdateStatusTersedia::class)->update_status_tersedia();
                
                throw ValidationException::withMessages([
                    'stok' => $stok_kurang,
                ]);
            }

            $subtotal_diskon = $subtotal - $diskon;

            $biaya_service = round($subtotal_diskon * 0.05, 2);
            $pajak = round(($subtotal_diskon + $biaya_service) * 0.10, 2);

            do {
                $kode_pesanan = 'KS-' . Str::upper(Str::random(4));
            } while (Pesanan::where('kode_pesanan', $kode_pesanan)->exists());

            $pesanan = Pesanan::create([
                'kode_pesanan' => $kode_pesanan,
                'no_meja' => $no_meja,
                'kasir_id' => $kasir_id,
                'pelanggan_id' => $pelanggan_id,
                'metode_bayar' => $metode_bayar,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'biaya_service' => $biaya_service,
                'pajak' => $pajak,
                'total_akhir' => $subtotal_diskon + $biaya_service + $pajak,
                'status' => 'baru',
            ]);

            $pesanan->details()->createMany($detail);

            foreach ($kebutuhan_bahan as $id => $dibutuhkan) {
                $bahans->get($id)->decrement('stok', $dibutuhkan);
            }

            app(UpdateStatusTersedia::class)->update_status_tersedia();

            return $pesanan;
        });
    }
}
