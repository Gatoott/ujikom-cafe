<?php

namespace App\Filament\Resources\Reseps\Pages;

use App\Filament\Resources\Reseps\ResepResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Override;

class EditResep extends EditRecord
{
    protected static string $resource = ResepResource::class;

    #[Override]
    public function getTitle(): string|Htmlable
    {
        return "Ubah Resep ". $this->record->nama_menu;
    }

    #[Override]
    public function getRelationManagers(): array
    {
        return [];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['menu_id'] = $this->record->id;

        $data['daftar_bahan'] = $this->record->reseps()
            ->get()
            ->map(fn ($resep) => [
                'bahan_id' => $resep->bahan_id,
                'takaran' => $resep->takaran,
            ])
            ->toArray();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        DB::transaction(function () use ($record, $data) {
            $record->reseps()->delete();

            foreach ($data['daftar_bahan'] as $bahan) {
                $record->reseps()->create([
                    'bahan_id' => $bahan['bahan_id'],
                    'takaran' => $bahan['takaran'],
                ]);
            }

        });

        return $record;
    }

    #[Override]
    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
