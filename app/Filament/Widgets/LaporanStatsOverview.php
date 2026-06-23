<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LaporanStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $startOfMonth = \Illuminate\Support\Carbon::now()->startOfMonth();
        $endOfMonth = \Illuminate\Support\Carbon::now()->endOfMonth();

        $totalPendapatan = \App\Models\Order::whereIn('status', ['done', 'completed'])
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_price');

        $totalPesanan = \App\Models\Order::whereIn('status', ['done', 'completed'])
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $avgPerOrder = $totalPesanan > 0 ? $totalPendapatan / $totalPesanan : 0;

        return [
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($totalPendapatan, 0, ',', '.'))
                ->description('Total pendapatan kotor bulan ini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Total Pesanan', $totalPesanan)
                ->description('Jumlah transaksi sukses')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
            Stat::make('Rata-rata per Meja', 'Rp ' . number_format($avgPerOrder, 0, ',', '.'))
                ->description('Rata-rata nilai transaksi')
                ->descriptionIcon('heroicon-m-presentation-chart-line'),
        ];
    }
}
