<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['bahan_id', 'menu_id', 'takaran'])]
class Resep extends Model
{
    public function menu() {
        return $this->belongsTo(Menu::class);
    }

    public function bahan_baku() {
        return $this->belongsTo(BahanBaku::class);
    }
}
