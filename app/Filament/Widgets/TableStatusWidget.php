<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Order;

class TableStatusWidget extends Widget
{
    protected string $view = 'filament.widgets.table-status-widget';
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getViewData(): array
    {
        // Mengambil pesanan aktif (status: pending, processing)
        $activeOrders = Order::query()
            ->whereIn('status', ['pending', 'processing'])
            ->get(['id', 'table_number']);

        // Mengelompokkan nomor meja yang terisi (hanya karakter numerik)
        $occupiedTables = [];
        foreach ($activeOrders as $order) {
            $tableNum = (int) filter_var($order->table_number, FILTER_SANITIZE_NUMBER_INT);
            if ($tableNum > 0) {
                // Simpan ID pesanan agar kasir bisa klik langsung untuk meninjau
                $occupiedTables[$tableNum] = $order->id;
            }
        }

        // Tentukan jumlah meja dinamis (minimal 10 meja, atau menyesuaikan nomor meja tertinggi yang terisi)
        $maxTable = 10;
        if (!empty($occupiedTables)) {
            $maxTable = max(10, max(array_keys($occupiedTables)));
        }

        // Kumpulkan data meja
        $tables = [];
        for ($i = 1; $i <= $maxTable; $i++) {
            $tables[] = [
                'number' => $i,
                'is_occupied' => isset($occupiedTables[$i]),
                'order_id' => $occupiedTables[$i] ?? null,
            ];
        }

        return [
            'tables' => $tables,
        ];
    }
}
