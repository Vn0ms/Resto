<x-filament-panels::page>
    <style>
        /* ── Print CSS ── */
        @media print {
            html, body, .fi-layout, .fi-main {
                height: auto !important;
                overflow: visible !important;
                position: static !important;
                background: white !important;
            }
            
            body * {
                visibility: hidden;
            }
            
            #qr-print-area, #qr-print-area * {
                visibility: visible;
            }
            
            #qr-print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 0.8cm !important;
                padding: 0.5cm !important;
                margin: 0 !important;
            }

            .qr-card {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
                box-shadow: none !important;
                border: 2px solid #e5e7eb !important;
                border-radius: 8px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        
        .qr-code-wrap svg { width: 100% !important; height: 100% !important; }
    </style>

    {{-- Toolbar --}}
    <x-filament::section class="qr-toolbar-section">
        <div class="flex flex-wrap items-end gap-4">
            <div class="flex flex-col gap-1">
                <label for="jumlah-meja" class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                    Jumlah Meja
                </label>
                <x-filament::input.wrapper>
                    <x-filament::input
                        type="number"
                        id="jumlah-meja"
                        wire:model="jumlahMeja"
                        min="1"
                        max="99"
                        style="width: 100px;"
                    />
                </x-filament::input.wrapper>
            </div>

            <x-filament::button wire:click="generate" color="warning" icon="heroicon-o-qr-code">
                Generate QR Code
            </x-filament::button>

            @if($sudahGenerate)
                <x-filament::button color="gray" icon="heroicon-o-printer" onclick="window.print()">
                    Cetak Semua
                </x-filament::button>
            @endif

            <span class="ml-auto self-center text-sm text-gray-500 dark:text-gray-400">
                URL: {{ rtrim(config('app.url'), '/') }}/{nomor_meja}
            </span>
        </div>
    </x-filament::section>

    {{-- Grid QR Code --}}
    @if($sudahGenerate && count($qrCodes) > 0)
        <div class="qr-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="qr-print-area">
            @foreach($qrCodes as $item)
                <div class="qr-card flex flex-col items-center overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 transition duration-200 hover:-translate-y-1 hover:shadow-md dark:bg-gray-900 dark:ring-white/10">
                    {{-- Header --}}
                    <div class="flex w-full items-center justify-center gap-2 bg-gradient-to-br from-slate-800 to-slate-950 px-4 py-3 text-center text-xs font-bold uppercase tracking-widest text-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 11h8V3H3v8zm2-6h4v4H5V5zM3 21h8v-8H3v8zm2-6h4v4H5v-4zM13 3v8h8V3h-8zm6 6h-4V5h4v4z"/>
                        </svg>
                        SCAN TO ORDER
                    </div>

                    {{-- Body --}}
                    <div class="flex w-full flex-col items-center gap-3 p-4">
                        {{-- QR Code SVG --}}
                        <div class="qr-code-wrap flex h-[180px] w-[180px] items-center justify-center rounded-lg bg-white p-2 ring-1 ring-gray-200">
                            {!! $item['svg'] !!}
                        </div>

                        <div class="h-px w-3/5 bg-gray-200 dark:bg-gray-700"></div>

                        <span class="text-lg font-bold tracking-wide text-slate-800 dark:text-slate-200">🍽️ Meja No. {{ $item['meja'] }}</span>
                        <span class="break-all text-center text-xs text-gray-500 dark:text-gray-400">{{ $item['url'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty state --}}
        <div class="py-16 text-center text-gray-400 dark:text-gray-500">
            <div class="mb-4 text-6xl">📱</div>
            <p class="text-lg font-semibold text-gray-600 dark:text-gray-300">QR Code Belum Di-generate</p>
            <p class="mt-2 text-sm">Isi jumlah meja lalu klik <strong class="dark:text-white">Generate QR Code</strong></p>
        </div>
    @endif

</x-filament-panels::page>
