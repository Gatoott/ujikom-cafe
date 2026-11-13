<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['pesanan_id', 'menu_id', 'jumlah', 'harga_satuan', 'subtotal'])]

class DetailPesanan extends Model
{
    public function pesanan() {
        return $this->belongsTo(Pesanan::class);
    }

    public function menu() {
        return $this->belongsTo(Pesanan::class);
    }
}
