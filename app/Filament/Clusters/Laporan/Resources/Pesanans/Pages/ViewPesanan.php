<?php

namespace App\Filament\Clusters\Laporan\Resources\Pesanans\Pages;

use App\Filament\Clusters\Laporan\Resources\Pesanans\PesananResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPesanan extends ViewRecord
{
    protected static string $resource = PesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }
}
