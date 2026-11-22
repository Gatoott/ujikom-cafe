<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_menu', 'nama_menu', 'kategori_id', 'harga', 'is_aktif', 'status'])]
class Menu extends Model
{
    public function kategori() {
        return $this->belongsTo(Kategori::class);
    }

    public function reseps() {
        return $this->hasMany(Resep::class);
    }

    public function details() {
        return $this->hasMany(DetailPesanan::class);
    }

    public function getHppAttribute()
    {
        return $this->reseps->sum(function ($resep) {
            return $resep->takaran * $resep->bahan->harga;
        });
    }

    public function getMarginAttribute()
    {
        return $this->harga - $this->hpp;
    }

    protected static function booted(): void
    {
        static::creating(function ($menu) {
            if(!$menu->kode_menu) {
                $nomor = Menu::max('id') + 1;
                
                $menu->kode_menu = 'MNU-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
