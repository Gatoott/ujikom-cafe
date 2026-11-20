<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_pesanan', 'no_meja', 'kasir_id', 'pelanggan_id', 'metode_bayar', 'subtotal', 'pajak', 'biaya_service', 'pajak', 'total_akhir', 'status', 'diskon'])]
class Pesanan extends Model
{
    public function details() {
        return $this->hasMany(DetailPesanan::class);
    }

    public function kasir() {
        return $this->belongsTo(User::class, 'kasir_id');
    }
    
    public function pelanggan() {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }
}
