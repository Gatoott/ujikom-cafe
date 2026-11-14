<?php

namespace App\Filament\Clusters\Laporan\Resources\Margins\Pages;

use App\Filament\Clusters\Laporan\Resources\Margins\MarginResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMargins extends ListRecords
{
    protected static string $resource = MarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
