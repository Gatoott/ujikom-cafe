<?php

namespace App\Filament\Resources\Reseps\Pages;

use App\Filament\Resources\Reseps\ResepResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class ViewResep extends ViewRecord
{
    protected static string $resource = ResepResource::class;

    #[Override]
    public function getTitle(): string|Htmlable
    {
        return "Lihat Resep". $this->record->nama_menu;
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
