<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #e31c23; padding-bottom: 10px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 5px; color: #e31c23; }
        .subtitle { font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; color: #333; font-weight: bold; }
        tr:nth-child(even) { background-color: #fafafa; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #fcebeb !important; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">DUNIA SEAFOOD</div>
        <div class="subtitle">Laporan Rekapitulasi Penjualan Harian</div>
        <div class="subtitle">Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="10%">No</th>
                <th width="30%">Tanggal</th>
                <th class="text-center" width="25%">Total Pesanan</th>
                <th class="text-right" width="35%">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $grandTotal = 0; 
                $totalPesanan = 0;
            @endphp
            @forelse($data as $index => $row)
                @php 
                    $grandTotal += $row->total_pendapatan; 
                    $totalPesanan += $row->total_pesanan;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d F Y') }}</td>
                    <td class="text-center">{{ $row->total_pesanan }}</td>
                    <td class="text-right">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="2" class="text-right">GRAND TOTAL</td>
                <td class="text-center">{{ $totalPesanan }}</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
