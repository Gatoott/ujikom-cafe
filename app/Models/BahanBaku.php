<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_bahan', 'nama_bahan', 'harga', 'stok', 'satuan_dasar', 'batas_min', 'tgl_update_harga'])]
class BahanBaku extends Model
{
    public function reseps() {
        return $this->hasMany(Resep::class);
    }
}
