<div class="bg-white dark:bg-gray-900 rounded-xl shadow-md border border-gray-200 dark:border-white/10 overflow-hidden flex flex-col h-full">
    {{-- Header --}}
    <div class="px-4 py-3 {{ $getRecord()->status === 'pending' ? 'bg-red-500' : 'bg-amber-500' }} flex justify-between items-center text-white">
        <span class="font-bold text-lg tracking-wider">
            Meja #{{ $getRecord()->table_number }}
        </span>
        <span class="text-xs font-semibold px-2 py-1 bg-white/20 rounded-md">
            {{ $getRecord()->created_at->diffForHumans() }}
        </span>
    </div>

    {{-- Body / Items --}}
    <div class="p-4 flex-1 overflow-y-auto max-h-64 space-y-3">
        @php
            $items = $getRecord()->items ?? [];
            if(is_string($items)) {
                $items = json_decode($items, true) ?? [];
            }
        @endphp

        @forelse($items as $item)
            <div class="flex justify-between items-start border-b border-gray-100 dark:border-gray-800 pb-2 last:border-0 last:pb-0">
                <div class="flex-1">
                    <div class="font-semibold text-gray-800 dark:text-gray-200 text-sm">
                        {{ $item['name'] ?? 'Menu Tidak Diketahui' }}
                    </div>
                    @if(!empty($item['note']))
                        <div class="text-xs text-red-500 font-medium mt-0.5 flex items-start gap-1">
                            <x-heroicon-m-chat-bubble-bottom-center-text class="w-3 h-3 mt-0.5 shrink-0" />
                            {{ $item['note'] }}
                        </div>
                    @endif
                </div>
                <div class="font-bold text-lg text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded-md min-w-[2rem] text-center">
                    {{ $item['qty'] ?? 1 }}x
                </div>
            </div>
        @empty
            <div class="text-center text-gray-400 text-sm py-4">Tidak ada item</div>
        @endforelse
    </div>

    {{-- Order Notes (Global) --}}
    @if($getRecord()->notes)
        <div class="px-4 py-2 bg-yellow-50 dark:bg-yellow-900/20 border-t border-yellow-100 dark:border-yellow-900/30">
            <div class="text-xs font-bold text-yellow-800 dark:text-yellow-500 uppercase tracking-wider mb-1">Catatan Tambahan:</div>
            <div class="text-sm text-yellow-900 dark:text-yellow-100">{{ $getRecord()->notes }}</div>
        </div>
    @endif
</div>
