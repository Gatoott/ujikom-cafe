<?php

namespace App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Pages;

use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\BahanmenipisResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBahanmenipis extends ListRecords
{
    protected static string $resource = BahanmenipisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
