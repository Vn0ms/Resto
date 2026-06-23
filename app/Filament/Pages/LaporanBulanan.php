<?php

namespace App\Filament\Pages;

use App\Models\Order;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanBulananExport;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class LaporanBulanan extends Page implements HasTable
{
    use InteractsWithTable, \BezhanSalleh\FilamentShield\Traits\HasPageShield;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Laporan Bulanan';
    protected static ?string $title = 'Rekapitulasi Harian';
    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';
    protected string $view = 'filament.pages.laporan-bulanan';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\LaporanStatsOverview::class,
        ];
    }

    public function table(Table $table): Table
    {
        $query = Order::query()
            ->select('*')
            ->fromSub(
                Order::query()
                    ->select(
                        DB::raw('DATE(created_at) as tanggal'),
                        DB::raw('COUNT(id) as total_pesanan'),
                        DB::raw('SUM(total_price) as total_pendapatan'),
                        DB::raw('MAX(id) as id') // Sediakan ID agregat
                    )
                    ->whereIn('status', ['done', 'completed'])
                    ->groupBy('tanggal'),
                'rekap_orders'
            );

        $query->getModel()->setTable('rekap_orders');

        return $table
            ->query($query)
            ->paginated(false)
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable(),
                TextColumn::make('total_pesanan')
                    ->label('Jumlah Pesanan')
                    ->numeric()
                    ->badge()
                    ->color('info'),
                TextColumn::make('total_pendapatan')
                    ->label('Total Pendapatan')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),
            ])
            ->filters([
                Filter::make('tanggal')
                    ->form([
                        DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn ($query, $date) => $query->where('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn ($query, $date) => $query->where('tanggal', '<=', $date),
                            );
                    })
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_pdf')
                ->label('Ekspor PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    $data = Order::query()
                        ->select(
                            DB::raw('DATE(created_at) as tanggal'),
                            DB::raw('COUNT(id) as total_pesanan'),
                            DB::raw('SUM(total_price) as total_pendapatan')
                        )
                        ->whereIn('status', ['done', 'completed'])
                        ->groupBy('tanggal')
                        ->orderBy('tanggal', 'desc')
                        ->get();

                    $pdf = Pdf::loadView('exports.laporan-pdf', ['data' => $data]);
                    return response()->streamDownload(fn () => print($pdf->output()), 'laporan-bulanan.pdf');
                }),

            Action::make('export_excel')
                ->label('Ekspor Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    return Excel::download(new LaporanBulananExport, 'laporan-bulanan.xlsx');
                }),
        ];
    }
}
