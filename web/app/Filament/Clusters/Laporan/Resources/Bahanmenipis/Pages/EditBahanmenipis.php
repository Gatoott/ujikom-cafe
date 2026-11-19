<?php

namespace App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Pages;

use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\BahanmenipisResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBahanmenipis extends EditRecord
{
    protected static string $resource = BahanmenipisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
