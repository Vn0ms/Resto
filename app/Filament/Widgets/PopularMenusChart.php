<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Illuminate\Support\Carbon;

class PopularMenusChart extends ChartWidget
{
    protected ?string $heading = '5 Menu Terpopuler (30 Hari Terakhir)';
    protected static ?int $sort = 3;
    protected ?string $maxHeight = '160px';
    
    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getData(): array
    {
        // Mendapatkan pesanan sukses dalam 30 hari terakhir
        $orders = Order::query()
            ->whereIn('status', ['done', 'completed'])
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->get(['items']);

        $menuCounts = [];
        
        foreach ($orders as $order) {
            $items = $order->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $name = $item['name'] ?? 'Unknown';
                    $qty = (int)($item['qty'] ?? 0);
                    
                    if (isset($menuCounts[$name])) {
                        $menuCounts[$name] += $qty;
                    } else {
                        $menuCounts[$name] = $qty;
                    }
                }
            }
        }

        // Urutkan berdasarkan penjualan terbanyak dan ambil 5 teratas
        arsort($menuCounts);
        $topMenus = array_slice($menuCounts, 0, 5, true);

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Porsi Terjual',
                    'data' => array_values($topMenus),
                    'backgroundColor' => [
                        '#e31c23', // Primary Red
                        '#3b82f6', // Info Blue
                        '#10b981', // Success Green
                        '#f59e0b', // Warning Amber
                        '#8b5cf6', // Violet
                    ],
                ],
            ],
            'labels' => array_keys($topMenus),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
