<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Illuminate\Support\Carbon;

class HourlyOrdersChart extends ChartWidget
{
    protected ?string $heading = 'Jam Sibuk Pemesanan (30 Hari Terakhir)';
    protected static ?int $sort = 5;
    protected string $color = 'info';
    protected ?string $maxHeight = '160px';

    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getData(): array
    {
        // Mengambil pesanan sukses 30 hari terakhir
        $orders = Order::query()
            ->whereIn('status', ['done', 'completed'])
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->get(['created_at']);

        // Inisialisasi hitungan jam operasional standar (09:00 sampai 22:00)
        $hourlyCounts = [];
        for ($hour = 9; $hour <= 22; $hour++) {
            $formattedHour = str_pad((string)$hour, 2, '0', STR_PAD_LEFT);
            $hourlyCounts[$formattedHour] = 0;
        }

        foreach ($orders as $order) {
            $hour = $order->created_at->format('H');
            if (isset($hourlyCounts[$hour])) {
                $hourlyCounts[$hour]++;
            }
        }

        $labels = [];
        $data = [];
        foreach ($hourlyCounts as $hour => $count) {
            $labels[] = $hour . ':00';
            $data[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pesanan',
                    'data' => $data,
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#2563eb',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
