<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'nama_menu', 'kategori', 'harga', 'is_aktif', 'status'])]
class Menu extends Model
{
    public function reseps() {
        return $this->hasMany(Resep::class);
    }

    public function details() {
        return $this->hasMany(DetailPesanan::class);
    }
}
