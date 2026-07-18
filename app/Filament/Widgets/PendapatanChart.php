<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PendapatanChart extends ChartWidget
{
    protected ?string $heading = 'Tren Pendapatan Harian (30 Hari Terakhir)';
    protected string $color = 'success';
    protected static ?int $sort = 2;
    protected ?string $maxHeight = '160px';
    
    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getData(): array
    {
        // Mendapatkan data pendapatan harian selama 30 hari terakhir
        // Menggunakan CAST(created_at AS DATE) agar kompatibel dengan MySQL & PostgreSQL
        $data = Order::query()
            ->select(
                DB::raw('CAST(created_at AS DATE) as date'),
                DB::raw('SUM(total_price) as sum')
            )
            ->whereIn('status', ['done', 'completed'])
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('sum', 'date')
            ->toArray();

        $chartData = [];
        $labels = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d');
            
            $labels[] = $date->translatedFormat('d M Y');
            $chartData[] = $data[$dateString] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $chartData,
                    'fill' => 'start',
                    'tension' => 0.2,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
