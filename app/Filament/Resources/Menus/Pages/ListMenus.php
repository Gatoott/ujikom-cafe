<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Imports\MenuImporter;
use App\Filament\Imports\ResepImporter;
use App\Filament\Resources\Menus\MenuResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            ImportAction::make('import_menu')
                ->importer(MenuImporter::class),
            ImportAction::make('import_resep')
                ->importer(ResepImporter::class)
        ];
    }
}
