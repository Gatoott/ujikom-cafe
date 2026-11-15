<?php

namespace App\Filament\Resources\StokMasuks\Pages;

use App\Filament\Resources\StokMasuks\StokMasukResource;
use App\Models\BahanBaku;
use App\Models\StokMasuk;
use App\Services\UpdateStatusTersedia;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateStokMasuk extends CreateRecord
{
    protected static string $resource = StokMasukResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            $bahan = BahanBaku::findOrFail($data['bahan_id']);

            $stokMasuk = StokMasuk::create($data);

            $bahan->increment('stok', $data['jumlah']);
            
            app(UpdateStatusTersedia::class)->update_status_tersedia();

            return $stokMasuk;
        });
    }
}
