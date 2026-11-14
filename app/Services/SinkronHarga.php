<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;
use Illuminate\Support\Facades\Http;

class SinkronHarga{
    public function ambil_api(): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => env('LAYANAN_API_KEY'),
            ])
            ->timeout(15)
            ->get(env('LAYANAN_URL'));

        $response->throw();

        return $response->json();
    }

    public function cek_perubahan(): array
    {
        $api = $this->ambil_api();

        $bahan_db = BahanBaku::all()->keyBy('kode_bahan');

        $bahan_berubah = [];

        foreach ($api['data'] as $data) {
            $bahan = $bahan_db->get($data['kode']);
            
            if (!$bahan) {
                continue;
            }

            $harga_lama = (float) $bahan->harga;
            $harga_baru = (float) $data['harga_per_satuan'];

            if (round($harga_lama, 2) != round($harga_baru, 2)) {

                $bahan_berubah[] = [
                    'id' => $bahan->id,
                    'kode_bahan' => $bahan->kode_bahan,
                    'nama_bahan' => $bahan->nama_bahan,
                    'harga_lama' => $harga_lama,
                    'harga_baru' => $harga_baru,
                ];
            }
        }

        $menus = Menu::with('reseps.bahan')->get();

        $menu_terdampak = [];

        foreach ($menus as $menu) {

            $hpp_baru = 0;
            $terdampak = false;

            foreach ($menu->reseps as $resep) {

                $harga_bahan = $resep->bahan->harga;

                foreach ($bahan_berubah as $bahan) {
                    if ($resep->bahan_id == $bahan['id']) {
                        $harga_bahan = $bahan['harga_baru'];
                        $terdampak = true;
                        break;
                    }
                }

                $hpp_baru += $resep->takaran * $harga_bahan;
            }

            if ($terdampak) {
                $menu_terdampak[] = [
                    'menu_id' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'hpp_lama' => $menu->hpp,
                    'hpp_baru' => $hpp_baru,
                    'harga_jual' => $menu->harga,
                ];
            }
        }

        return [
            'bahan' => $bahan_berubah,
            'menus' => $menu_terdampak,
            'tanggal' => $api['diperbarui'] ?? now()->toDateString(),
        ];
    }

}