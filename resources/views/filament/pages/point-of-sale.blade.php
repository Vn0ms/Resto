<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Sisi Kiri: Menu Makanan & Pencarian -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Pencarian & Filter Kategori -->
            <x-filament::section>
                <div class="flex flex-col gap-4">
                    <!-- Search Bar -->
                    <div class="w-full">
                        <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                            <x-filament::input
                                type="search"
                                placeholder="Cari makanan atau minuman..."
                                wire:model.live.debounce.300ms="search"
                            />
                        </x-filament::input.wrapper>
                    </div>

                    <!-- Category Pills -->
                    <div class="flex flex-wrap gap-2 items-center">
                        <button 
                            type="button"
                            wire:click="selectCategory(null)"
                            class="px-4 py-2 rounded-full text-xs font-bold tracking-wide transition duration-200 {{ is_null($selectedCategory) ? 'bg-primary-600 text-white dark:bg-primary-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}"
                        >
                            Semua Menu
                        </button>
                        @foreach($this->getCategories() as $cat)
                            <button 
                                type="button"
                                wire:click="selectCategory({{ $cat->id }})"
                                class="px-4 py-2 rounded-full text-xs font-bold tracking-wide transition duration-200 {{ $selectedCategory == $cat->id ? 'bg-primary-600 text-white dark:bg-primary-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}"
                            >
                                {{ $cat->name }} ({{ $cat->menus_count }})
                            </button>
                        @endforeach
                    </div>
                </div>
            </x-filament::section>

            <!-- Grid Menu Items -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @forelse($this->getMenus() as $menu)
                    <div 
                        wire:click="selectMenu({{ $menu->id }})"
                        class="group relative flex flex-col justify-between overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 transition duration-200 hover:-translate-y-1 hover:shadow-md dark:bg-gray-900 dark:ring-white/10 border-2 border-transparent hover:border-primary-500 cursor-pointer"
                    >
                        <!-- Image Container with Price Badge -->
                        <div class="relative w-full aspect-[4/3] bg-gray-100 dark:bg-gray-800 overflow-hidden">
                            @if($menu->image)
                                <img src="{{ Storage::url($menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition duration-300 group-hover:scale-105" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-gray-600 bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900">
                                    <span class="text-4xl group-hover:scale-110 transition duration-300">🍽️</span>
                                </div>
                            @endif
                            <div class="absolute top-2 right-2 px-2 py-1 text-xs font-black tracking-wide rounded-lg bg-gray-950/80 text-primary-400 backdrop-blur-sm shadow-sm">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Menu Details -->
                        <div class="p-3.5 space-y-1">
                            <h4 class="font-bold text-sm text-gray-800 dark:text-gray-200 group-hover:text-primary-500 transition duration-150 line-clamp-1">
                                {{ $menu->name }}
                            </h4>
                            @if($menu->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed">
                                    {{ $menu->description }}
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center text-gray-400 dark:text-gray-500">
                        <span class="text-6xl block mb-3">🍽️</span>
                        <h3 class="font-bold text-gray-600 dark:text-gray-300 text-lg">Menu Tidak Ditemukan</h3>
                        <p class="text-sm mt-1">Coba cari dengan kata kunci lain atau pilih kategori yang berbeda.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sisi Kanan: Keranjang Pesanan & Pembayaran -->
        <div class="lg:col-span-4 space-y-6">
            <x-filament::section class="sticky top-6">
                <x-slot name="heading">
                    <div class="flex items-center gap-2 text-primary-600 dark:text-primary-500">
                        <x-filament::icon icon="heroicon-o-shopping-bag" class="h-5 w-5" />
                        <span class="font-black tracking-wide">Keranjang Belanja</span>
                    </div>
                </x-slot>

                <!-- List Items in Cart -->
                <div class="divide-y divide-gray-100 dark:divide-gray-800 max-h-[350px] overflow-y-auto pr-1">
                    @forelse($cart as $id => $item)
                        <div class="flex flex-col gap-2 py-3.5 first:pt-0">
                            <!-- Name and Total Price -->
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h5 class="font-bold text-sm text-gray-800 dark:text-gray-200">{{ $item['name'] }}</h5>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['qty'] }}
                                    </span>
                                </div>
                                <span class="font-extrabold text-sm text-gray-900 dark:text-gray-100">
                                    Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Qty Controls and Note -->
                            <div class="flex items-center justify-between gap-3">
                                <!-- Qty controls -->
                                <div class="flex items-center gap-1 bg-gray-50 dark:bg-gray-800 px-1.5 py-1 rounded-lg ring-1 ring-gray-950/5 dark:ring-white/5">
                                    <button 
                                        type="button" 
                                        wire:click="decrementQty('{{ $id }}')" 
                                        class="p-1 rounded bg-white dark:bg-gray-700 text-gray-500 hover:text-primary-600 dark:hover:text-primary-400 shadow-sm"
                                    >
                                        <x-filament::icon icon="heroicon-o-minus" class="h-3.5 w-3.5" />
                                    </button>
                                    <span class="text-xs font-black w-6 text-center text-gray-800 dark:text-gray-200">
                                        {{ $item['qty'] }}
                                    </span>
                                    <button 
                                        type="button" 
                                        wire:click="incrementQty('{{ $id }}')" 
                                        class="p-1 rounded bg-white dark:bg-gray-700 text-gray-500 hover:text-primary-600 dark:hover:text-primary-400 shadow-sm"
                                    >
                                        <x-filament::icon icon="heroicon-o-plus" class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <!-- Inline note -->
                                <div class="flex-1">
                                    <x-filament::input.wrapper>
                                        <x-filament::input
                                            type="text"
                                            placeholder="Catatan..."
                                            value="{{ $item['notes'] }}"
                                            wire:change="updateCartNotes('{{ $id }}', $event.target.value)"
                                            class="text-xs py-1"
                                        />
                                    </x-filament::input.wrapper>
                                </div>

                                <!-- Delete button -->
                                <button 
                                    type="button" 
                                    wire:click="deleteFromCart('{{ $id }}')" 
                                    class="p-1 text-danger-500 hover:text-danger-700 transition duration-150"
                                >
                                    <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-gray-400 dark:text-gray-500">
                            <span class="text-5xl block mb-3">🛒</span>
                            <p class="text-sm font-semibold">Keranjang masih kosong</p>
                            <p class="text-xs mt-1">Pilih produk makanan/minuman di samping untuk menambahkan.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Transaction Form -->
                <div class="border-t border-gray-100 dark:border-gray-800 pt-4 space-y-4">
                    <!-- Meja dan Metode Pembayaran -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-500 dark:text-gray-400">Nomor Meja</label>
                            <select 
                                wire:model.live="tableNumber" 
                                class="w-full text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-transparent px-3 py-2 text-gray-700 dark:text-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 focus:outline-none"
                            >
                                <option value="takeaway">Takeaway</option>
                                @for($i=1; $i<=30; $i++)
                                    <option value="{{ $i }}">Meja {{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-500 dark:text-gray-400">Metode</label>
                            <select 
                                wire:model.live="paymentMethod" 
                                class="w-full text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-transparent px-3 py-2 text-gray-700 dark:text-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 focus:outline-none"
                            >
                                <option value="tunai">Tunai / Cash</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer Bank</option>
                            </select>
                        </div>
                    </div>

                    <!-- Status Pembayaran & Kalkulator Tunai -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-500 dark:text-gray-400">Status Pembayaran</label>
                            <select 
                                wire:model.live="paymentStatus" 
                                class="w-full text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-transparent px-3 py-2 text-gray-700 dark:text-gray-300 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 focus:outline-none"
                            >
                                <option value="paid">Lunas (Paid)</option>
                                <option value="pending">Belum Lunas (Pending)</option>
                            </select>
                        </div>
                        
                        @if($paymentMethod === 'tunai')
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-gray-500 dark:text-gray-400">Uang Diterima</label>
                                <x-filament::input.wrapper prefix="Rp">
                                    <x-filament::input 
                                        type="number" 
                                        wire:model.live="receivedAmount" 
                                        class="text-xs" 
                                        placeholder="Nominal..."
                                    />
                                </x-filament::input.wrapper>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Cash Buttons -->
                    @if($paymentMethod === 'tunai' && $this->getSubtotalProperty() > 0)
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @php
                                $sub = $this->getSubtotalProperty();
                                $quickCash = [$sub];
                                if ($sub < 10000) $quickCash[] = 10000;
                                if ($sub < 20000) $quickCash[] = 20000;
                                if ($sub < 50000) $quickCash[] = 50000;
                                if ($sub < 100000) $quickCash[] = 100000;
                                $quickCash = array_unique($quickCash);
                                sort($quickCash);
                            @endphp
                            @foreach($quickCash as $cash)
                                <button 
                                    type="button" 
                                    wire:click="$set('receivedAmount', {{ $cash }})"
                                    class="px-2 py-1 text-[10px] font-black rounded-lg bg-gray-100 hover:bg-primary-500 hover:text-white dark:bg-gray-800 dark:hover:bg-primary-500 dark:hover:text-white border border-gray-200 dark:border-gray-700 transition duration-150"
                                >
                                    @if($cash == $sub)
                                        Uang Pas
                                    @else
                                        Rp {{ number_format($cash, 0, ',', '.') }}
                                    @endif
                                </button>
                            @endforeach
                        </div>

                        <!-- Uang Kembalian display -->
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-800 ring-1 ring-gray-950/5 dark:ring-white/5">
                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400">Kembalian:</span>
                            <span class="text-sm font-extrabold text-success-600 dark:text-success-400">
                                Rp {{ number_format($this->getChangeProperty(), 0, ',', '.') }}
                            </span>
                        </div>
                    @endif

                    <!-- Subtotal & Checkout Button -->
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-800 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-700 dark:text-gray-300">Total Transaksi:</span>
                            <span class="text-2xl font-black text-primary-600 dark:text-primary-500">
                                Rp {{ number_format($this->getSubtotalProperty(), 0, ',', '.') }}
                            </span>
                        </div>

                        <x-filament::button 
                            type="button"
                            wire:click="checkout" 
                            color="primary" 
                            size="lg" 
                            icon="heroicon-o-check-circle"
                            class="w-full font-bold tracking-wide"
                            :disabled="empty($cart)"
                        >
                            Proses & Cetak Transaksi
                        </x-filament::button>
                    </div>
                </div>
            </x-filament::section>
        </div>
    </div>

    <!-- Modal Cetak Struk / Invoice Thermal -->
    @if($showReceiptModal && $receiptData)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-gray-950/80 p-4">
            <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-sm w-full p-6 shadow-2xl ring-1 ring-gray-900/10 dark:ring-white/10 space-y-6">
                <div class="text-center space-y-1">
                    <span class="text-5xl">🎉</span>
                    <h3 class="font-black text-lg text-gray-800 dark:text-gray-200">Transaksi Selesai!</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Struk belanja siap untuk dicetak.</p>
                </div>
                
                <!-- Struk Thermal Container -->
                <div id="thermal-receipt" class="p-4 bg-white text-black rounded-lg font-mono text-[11px] w-[76mm] mx-auto border border-gray-200 shadow-sm">
                    <div class="text-center space-y-1 pb-3 border-b border-dashed border-gray-400">
                        <h4 class="font-bold text-sm uppercase tracking-wider">{{ $receiptData['store_name'] }}</h4>
                        @if($receiptData['store_hours'])
                            <p class="text-[9px] text-gray-600">Jam Buka: {{ $receiptData['store_hours'] }}</p>
                        @endif
                    </div>

                    <div class="py-2 text-[10px] space-y-0.5 border-b border-dashed border-gray-400">
                        <div class="flex justify-between"><span>No. Nota:</span><span>{{ $receiptData['invoice_number'] }}</span></div>
                        <div class="flex justify-between"><span>Tanggal:</span><span>{{ $receiptData['date'] }}</span></div>
                        <div class="flex justify-between"><span>Tipe:</span><span>{{ $receiptData['table_number'] }}</span></div>
                    </div>

                    <div class="py-2 border-b border-dashed border-gray-400 space-y-1.5">
                        @foreach($receiptData['items'] as $item)
                            <div class="space-y-0.5">
                                <div class="flex justify-between font-bold">
                                    <span>{{ $item['name'] }}</span>
                                    <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-600">
                                    <span>{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                    @if(!empty($item['sajian']))
                                        <span class="italic">({{ $item['sajian'] }})</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="py-2 space-y-1 text-[10px] border-b border-dashed border-gray-400">
                        <div class="flex justify-between font-bold text-xs"><span>Total:</span><span>Rp {{ number_format($receiptData['total_price'], 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Metode:</span><span>{{ $receiptData['payment_method'] }} ({{ $receiptData['payment_status'] }})</span></div>
                        @if($receiptData['payment_method'] === 'TUNAI')
                            <div class="flex justify-between"><span>Bayar:</span><span>Rp {{ number_format($receiptData['received_amount'], 0, ',', '.') }}</span></div>
                            <div class="flex justify-between font-bold"><span>Kembali:</span><span>Rp {{ number_format($receiptData['change'], 0, ',', '.') }}</span></div>
                        @endif
                    </div>

                    <div class="text-center pt-3 text-[10px] text-gray-600 space-y-0.5">
                        <p>Terima Kasih Atas Kunjungan Anda!</p>
                        <p>Silakan Datang Kembali</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 justify-end">
                    <x-filament::button color="gray" wire:click="closeReceiptModal" class="font-bold">
                        Tutup
                    </x-filament::button>
                    <x-filament::button color="primary" icon="heroicon-o-printer" onclick="printReceipt()" class="font-bold">
                        Cetak Struk
                    </x-filament::button>
                </div>
            </div>
        </div>

        <!-- Custom Print Script -->
        <script>
            function printReceipt() {
                const printContents = document.getElementById('thermal-receipt').innerHTML;
                const printWindow = window.open('', '', 'width=350,height=600');
                
                printWindow.document.write('<html><head><title>Cetak Struk - Resto</title>');
                printWindow.document.write('<style>');
                printWindow.document.write('body { font-family: monospace; font-size: 11px; margin: 0; padding: 10px; width: 72mm; color: #000; background: #fff; }');
                printWindow.document.write('.text-center { text-align: center; }');
                printWindow.document.write('.font-bold { font-weight: bold; }');
                printWindow.document.write('.uppercase { text-transform: uppercase; }');
                printWindow.document.write('.pb-3 { padding-bottom: 8px; }');
                printWindow.document.write('.py-2 { padding-top: 6px; padding-bottom: 6px; }');
                printWindow.document.write('.pt-3 { padding-top: 8px; }');
                printWindow.document.write('.border-b { border-bottom: 1px dashed #000; }');
                printWindow.document.write('.space-y-0\\.5 > * { margin-bottom: 2px; }');
                printWindow.document.write('.space-y-1 > * { margin-bottom: 4px; }');
                printWindow.document.write('.flex { display: flex; justify-content: space-between; }');
                printWindow.document.write('.text-\\[10px\\] { font-size: 9px; color: #333; }');
                printWindow.document.write('.text-xs { font-size: 10px; }');
                printWindow.document.write('.text-sm { font-size: 12px; }');
                printWindow.document.write('</style></head><body>');
                printWindow.document.write(printContents);
                printWindow.document.write('</body></html>');
                
                printWindow.document.close();
                printWindow.focus();
                
                // Allow a small delay for content rendering before printing
                setTimeout(function() {
                    printWindow.print();
                    printWindow.close();
                }, 250);
            }
        </script>
    @endif

    <!-- Modal Varian Menu (Sajian, Ons, Minuman) -->
    @if($showVariantModal && $selectedMenuConfig)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-gray-950/80 p-4">
            <div class="bg-white dark:bg-gray-900 rounded-2xl max-w-md w-full p-6 shadow-2xl ring-1 ring-gray-900/10 dark:ring-white/10 space-y-6">
                <div class="space-y-1">
                    <h3 class="font-black text-xl text-gray-800 dark:text-gray-200">{{ $selectedMenuConfig['name'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pilih varian untuk menu ini.</p>
                </div>

                <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-2">
                    <!-- Pilihan Sajian -->
                    @if(!empty($selectedMenuConfig['sajian']))
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Pilih Sajian</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($selectedMenuConfig['sajian'] as $sajian)
                                    @php $sajianNama = is_array($sajian) ? ($sajian['nama'] ?? '') : $sajian; @endphp
                                    <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer transition-colors {{ $selectedSajian === $sajianNama ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                                        <input type="radio" wire:model.live="selectedSajian" value="{{ $sajianNama }}" class="text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $sajianNama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Pilihan Minuman -->
                    @if(!empty($selectedMenuConfig['minuman_type']))
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Tipe Minuman</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($selectedMenuConfig['minuman_type'] as $minuman)
                                    <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer transition-colors {{ $selectedMinuman === $minuman ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                                        <input type="radio" wire:model.live="selectedMinuman" value="{{ $minuman }}" class="text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $minuman }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Pilihan Ukuran Ons -->
                    @if($selectedMenuConfig['tambah_ons'] && !empty($onsOptions))
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Ukuran (Ons)</label>
                            <p class="text-xs text-gray-500">Harga dasar: Rp {{ number_format($hargaPerOns, 0, ',', '.') }} / ons</p>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($onsOptions as $val)
                                    <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer transition-colors {{ $selectedOns === $val ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                                        <input type="radio" wire:model.live="selectedOns" value="{{ $val }}" class="text-primary-600 focus:ring-primary-500">
                                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $val }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex gap-3 justify-end pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-filament::button color="gray" wire:click="closeVariantModal" class="font-bold w-full sm:w-auto">
                        Batal
                    </x-filament::button>
                    <x-filament::button color="primary" wire:click="confirmAddToCart" icon="heroicon-o-shopping-cart" class="font-bold w-full sm:w-auto">
                        Tambahkan
                    </x-filament::button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
