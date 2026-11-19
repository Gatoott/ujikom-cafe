<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['bahan_id', 'jumlah', 'catatan', 'tanggal_masuk'])]
class StokMasuk extends Model
{
    public function bahan()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}
