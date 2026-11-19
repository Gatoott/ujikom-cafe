<?php

namespace App\Filament\Widgets;

use App\Models\BahanBaku;
use App\Models\Pesanan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Overview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Penjualan Hari Ini',
                'Rp ' . number_format( Pesanan::whereDate('created_at', today())->sum('total_akhir'), 0, ',', '.'))
                ->description('Total penjualan hari ini')
                ->descriptionIcon('heroicon-m-banknotes'),

            Stat::make(
                'Total Pesanan Hari Ini',
                Pesanan::whereDate('created_at', today())->count())
                ->description('Jumlah pesanan hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag'),

            Stat::make(
                'Stok Menipis',
                BahanBaku::whereColumn('stok', '<=', 'batas_min')->count())
                ->description('Bahan baku mencapai batas minimum')
                ->descriptionIcon('heroicon-m-exclamation-triangle'),
        ];
    }
}
