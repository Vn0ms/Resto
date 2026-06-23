<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use UnitEnum;

class QrCodeGenerator extends Page
{
    protected string $view = 'filament.pages.qr-code-generator';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';
    protected static ?string $navigationLabel = 'QR Code Meja';
    protected static ?string $title = 'Generator QR Code Meja';
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 12;

    public int $jumlahMeja = 5;
    public bool $sudahGenerate = false;

    /** @var array<int, array{meja: int, url: string, svg: string}> */
    public array $qrCodes = [];

    public function generate(): void
    {
        $this->qrCodes = [];
        $baseUrl = rtrim(config('app.url'), '/');

        for ($i = 1; $i <= $this->jumlahMeja; $i++) {
            $url = $baseUrl . '/' . $i;

            $svg = (string) QrCode::format('svg')
                ->size(200)
                ->errorCorrection('H')
                ->margin(1)
                ->generate($url);

            $this->qrCodes[] = [
                'meja' => $i,
                'url'  => $url,
                'svg'  => $svg,
            ];
        }

        $this->sudahGenerate = true;
    }
}
