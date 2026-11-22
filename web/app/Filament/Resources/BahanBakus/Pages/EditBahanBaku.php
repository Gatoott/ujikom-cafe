<?php

namespace App\Filament\Resources\BahanBakus\Pages;

use App\Filament\Resources\BahanBakus\BahanBakuResource;
use App\Filament\Resources\Bahanmenipis\Schemas\BahanmenipisEditForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Override;

class EditBahanBaku extends EditRecord
{
    protected static string $resource = BahanBakuResource::class;

    #[Override]
    public function form(Schema $schema): Schema
    {
        return BahanmenipisEditForm::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            // DeleteAction::make(),
        ];
    }
}
