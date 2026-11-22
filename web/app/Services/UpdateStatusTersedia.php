<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;

class UpdateStatusTersedia
{
    /**
     * Create a new class instance.
     */
    public function update_status_tersedia()
    {
        $bahans = BahanBaku::all()->keyBy('id');
        $menus = Menu::with('reseps')->get();

        foreach ($menus as $menu) {
            if ($menu->reseps->isEmpty()) {
                continue;
            }

            $tersedia = true;

            foreach ($menu->reseps as $resep) {
                $bahan = $bahans->get($resep->bahan_id);

                if (!$bahan || $bahan->stok < $resep->takaran) {
                    $tersedia = false;
                    break;
                }
            }

            $status_baru = $tersedia ? 'tersedia' : 'habis';

            if ($menu->status !== $status_baru) {
                $menu->update(['status' => $status_baru]);
            }
        }
    }
}
