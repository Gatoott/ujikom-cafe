<?php
namespace App\Filament\Resources\BahanBakus\Action;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Services\SinkronHarga;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Throwable;

class SinkronHargaAction
{
    public static function make(): Action
    {
        return Action::make('sinkron_harga')
            ->label('Update Harga Bahan baku')
            ->modalHeading('Upadate Harga Bahan Baku')
            ->modalSubmitActionLabel('Simpan Perubahan')

            ->mountUsing(function (Schema $schema, Action $action) {
                try {
                    $perubahan = app(SinkronHarga::class)->cek_perubahan();
                } catch (Throwable $e) {
                    Notification::make()
                        ->title('Gagal mengambil data API')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();

                    $action->halt();
                }

                if (empty($perubahan['bahan'])) {
                    Notification::make()
                        ->title('Harga bahan sudah terbaru')
                        ->success()
                        ->send();

                    $action->halt();
                }

                $schema->fill($perubahan);
            })

            ->schema([
                Section::make('Perubahan Harga Bahan')
                    ->schema([
                        Repeater::make('bahan')
                            ->label('Bahan yang mengalami perubahan')
                            ->schema([
                                TextInput::make('kode_bahan')
                                    ->disabled(),
                                TextInput::make('nama_bahan')
                                    ->disabled(),
                                TextInput::make('harga_lama')
                                    ->label('Harga Lama')
                                    ->prefix('Rp')
                                    ->disabled(),
                                TextInput::make('harga_baru')
                                    ->label('Harga Baru dari API')
                                    ->prefix('Rp')
                                    ->disabled(),
                            ])
                            ->columns(4)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false),
                    ]),

                Section::make('Menu yang Terdampak')
                    ->schema([
                        Repeater::make('menus')
                            ->label('Menu')
                            ->schema([
                                Hidden::make('menu_id'),

                                TextInput::make('nama_menu')
                                    ->label('Nama Menu')
                                    ->disabled(),

                                TextInput::make('hpp_baru')
                                    ->label('HPP Baru')
                                    // ->inputMode('decimal')
                                    ->prefix('Rp')
                                    ->disabled(),

                                TextInput::make('harga_jual')
                                    ->label('Harga Jual')
                                    ->prefix('Rp')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0),
                            ])
                            ->columns(3)
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false),
                    ]),
            ])

            ->action(function (array $data) {
                try {
                    $perubahan = app(SinkronHarga::class)->cek_perubahan();

                    DB::transaction(function () use ($perubahan, $data) {

                        foreach ($perubahan['bahan'] as $bahan) {
                            BahanBaku::where('kode_bahan', $bahan['kode_bahan'])
                                ->update([
                                    'harga' => $bahan['harga_baru'],
                                    'tgl_update_harga' => $perubahan['tanggal'],
                                ]);
                        }

                        $menu_diizinkan = collect($perubahan['menus'])->pluck('menu_id');

                        foreach ($data['menus'] ?? [] as $menuData) {
                            if (!$menu_diizinkan->contains($menuData['menu_id'])) {
                                continue;
                            }

                            Menu::whereKey($menuData['menu_id'])
                                ->update([
                                    'harga' => $menuData['harga_jual'],
                                ]);
                        }
                    });

                    Notification::make()
                        ->title('Sinkronisasi berhasil')
                        ->success()
                        ->send();

                } catch (Throwable $e) {
                    Notification::make()
                        ->title('Gagal menyimpan perubahan')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();

                    throw $e;
                }
            });
    }
}
