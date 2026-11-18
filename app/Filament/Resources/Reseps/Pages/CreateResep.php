<?php

namespace App\Filament\Resources\Reseps\Pages;

use App\Filament\Resources\Reseps\ResepResource;
use App\Models\Menu;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Override;

class CreateResep extends CreateRecord
{
    protected static string $resource = ResepResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $menu = Menu::findOrFail($data['menu_id']);

            foreach ($data['daftar_bahan'] as $bahan) {
                $menu->reseps()->create([
                    'bahan_id' => $bahan['bahan_id'],
                    'takaran' => $bahan['takaran'],
                ]);
            }

            return $menu;
        });
    }

    #[Override]
    public function getTitle(): string|Htmlable
    {
        return "Buat Resep";
    }

     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
