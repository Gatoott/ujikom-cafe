<?php

namespace App\Filament\Resources\Reseps\Pages;

use App\Filament\Imports\ResepImporter;
use App\Filament\Resources\Reseps\ResepResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class ListReseps extends ListRecords
{
    protected static string $resource = ResepResource::class;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Resep'),
            ImportAction::make()
                ->importer(ResepImporter::class)
        ];
    }
}
