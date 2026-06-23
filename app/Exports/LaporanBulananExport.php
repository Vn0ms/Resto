<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanBulananExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Order::query()
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(id) as total_pesanan'),
                DB::raw('SUM(total_price) as total_pendapatan')
            )
            ->whereIn('status', ['done', 'completed'])
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Total Pesanan',
            'Total Pendapatan (Rp)',
        ];
    }

    public function map($row): array
    {
        return [
            \Carbon\Carbon::parse($row->tanggal)->format('d F Y'),
            $row->total_pesanan,
            $row->total_pendapatan,
        ];
    }
}
