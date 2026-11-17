<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuContoller
{
    public function index() {
        $menus = Menu::with('kategori')->where('is_aktif', true)->get();

        return response()->json([
            'menu' => $menus,
        ], 201);
    }
}
