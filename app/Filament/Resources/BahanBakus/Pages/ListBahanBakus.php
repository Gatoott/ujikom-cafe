<?php

namespace App\Filament\Resources\BahanBakus\Pages;

use App\Filament\Imports\BahanBakuImporter;
use App\Filament\Resources\BahanBakus\Action\SinkronHargaAction;
use App\Filament\Resources\BahanBakus\BahanBakuResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListBahanBakus extends ListRecords
{
    protected static string $resource = BahanBakuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            SinkronHargaAction::make()
                ->color('info'),
            ImportAction::make()
                ->importer(BahanBakuImporter::class)
        ];
    }
}
