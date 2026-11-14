<?php

namespace App\Filament\Clusters\Laporan\Resources\Margins\Pages;

use App\Filament\Clusters\Laporan\Resources\Margins\MarginResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMargin extends EditRecord
{
    protected static string $resource = MarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }
}
