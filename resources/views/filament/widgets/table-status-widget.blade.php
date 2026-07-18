<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <span class="p-1 rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-950 dark:text-primary-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                </span>
                <span class="text-sm font-bold">Status Ketersediaan Meja</span>
            </div>
        </x-slot>
        <x-slot name="description"><span class="text-[11px]">Kondisi keterisian meja secara langsung (realtime)</span></x-slot>

        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-2 mt-2">
            @foreach($tables as $table)
                <div class="relative flex flex-col items-center justify-between p-2 rounded-lg border transition duration-200 {{ $table['is_occupied'] ? 'bg-danger-50/30 border-danger-200 dark:bg-danger-950/10 dark:border-danger-900/40' : 'bg-success-50/30 border-success-200 dark:bg-success-950/10 dark:border-success-900/40' }} hover:shadow-xs">
                    
                    <!-- Indicator Dot (Blinking) -->
                    <span class="absolute top-2 right-2 flex h-1.5 w-1.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ $table['is_occupied'] ? 'bg-danger-400' : 'bg-success-400' }}"></span>
                      <span class="relative inline-flex rounded-full h-1.5 w-1.5 {{ $table['is_occupied'] ? 'bg-danger-500' : 'bg-success-500' }}"></span>
                    </span>

                    <div class="text-[8px] uppercase tracking-wider font-extrabold text-gray-400 dark:text-gray-500">Meja</div>
                    <div class="text-xl font-black my-0.5 {{ $table['is_occupied'] ? 'text-danger-600 dark:text-danger-400' : 'text-success-600 dark:text-success-400' }}">
                        {{ $table['number'] }}
                    </div>
                    
                    @if($table['is_occupied'])
                        <a href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('edit', ['record' => $table['order_id']]) }}" class="mt-1 w-full text-center py-0.5 rounded text-[9px] font-bold bg-danger-100/80 hover:bg-danger-200/90 dark:bg-danger-900/30 dark:hover:bg-danger-900/50 text-danger-700 dark:text-danger-300 transition">
                            Detail
                        </a>
                    @else
                        <span class="mt-1 w-full text-center py-0.5 rounded text-[9px] font-bold bg-success-100/50 dark:bg-success-900/20 text-success-700 dark:text-success-400 select-none">
                            Kosong
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
