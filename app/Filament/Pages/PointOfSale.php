<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Store;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;

class PointOfSale extends Page
{
    use \BezhanSalleh\FilamentShield\Traits\HasPageShield;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Point of Sale (POS)';
    protected static ?string $title = 'Kasir / Point of Sale';
    protected static string|\UnitEnum|null $navigationGroup = 'Dasbor';
    protected string $view = 'filament.pages.point-of-sale';
    protected static ?int $navigationSort = 1;

    public string $search = '';
    public ?int $selectedCategory = null;
    
    public array $cart = [];
    public string $tableNumber = 'takeaway';
    public string $paymentMethod = 'tunai';
    public string $paymentStatus = 'paid';
    public ?int $receivedAmount = null;
    
    // Receipt data for printer modal
    public ?array $receiptData = null;
    public bool $showReceiptModal = false;

    public bool $showVariantModal = false;
    public ?array $selectedMenuConfig = null;
    public ?string $selectedSajian = null;
    public ?string $selectedOns = null;
    public ?string $selectedMinuman = null;
    public array $onsOptions = [];
    public int $hargaPerOns = 0;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public function getCategories()
    {
        return Category::withCount('menus')->get();
    }

    public function getMenus()
    {
        $query = Menu::query()->where('is_active', true);

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        return $query->get();
    }

    public function selectCategory($categoryId = null)
    {
        $this->selectedCategory = $categoryId;
    }

    public function selectMenu($menuId)
    {
        $menu = Menu::find($menuId);
        if (!$menu) return;

        $hasSajian = !empty($menu->sajian);
        $hasOns = (bool) $menu->tambah_ons;
        $hasMinuman = !empty($menu->minuman_type);

        if ($hasSajian || $hasOns || $hasMinuman) {
            $this->selectedMenuConfig = $menu->toArray();
            $this->selectedSajian = null;
            $this->selectedOns = null;
            $this->selectedMinuman = null;
            $this->onsOptions = [];
            $this->hargaPerOns = $menu->price;

            if ($hasOns) {
                $onsUkuran = $menu->ons_ukuran ?? [];
                if (isset($onsUkuran['harga_per_ons']) && $onsUkuran['harga_per_ons'] !== '') {
                    $this->hargaPerOns = (int) $onsUkuran['harga_per_ons'];
                }

                $ukuranOrder = ['kecil', 'sedang', 'besar'];
                $ukuranLabel = ['kecil' => 'Kecil', 'sedang' => 'Sedang', 'besar' => 'Besar'];
                $hasStructuredOns = false;

                foreach ($ukuranOrder as $uk) {
                    $data = $onsUkuran[$uk] ?? null;
                    if ($data && !empty($data['enabled'])) {
                        $hasStructuredOns = true;
                        $dari = isset($data['dari']) && $data['dari'] !== '' ? (int) $data['dari'] : null;
                        $ke = isset($data['ke']) && $data['ke'] !== '' ? (int) $data['ke'] : null;
                        
                        if ($dari !== null && $ke !== null && $dari <= $ke) {
                            for ($i = $dari; $i <= $ke; $i++) {
                                $this->onsOptions[] = $ukuranLabel[$uk] . " - {$i} ons";
                            }
                        } else {
                            $this->onsOptions[] = $ukuranLabel[$uk];
                        }
                    }
                }
                
                // Fallback if no structured data
                if (!$hasStructuredOns) {
                    $rawOnsLower = strtolower($menu->tambah_ons ?? '');
                    if (str_contains($rawOnsLower, 'kecil')) {
                        for ($i=5; $i<=7; $i++) $this->onsOptions[] = "Kecil - {$i} ons";
                    }
                    if (str_contains($rawOnsLower, 'sedang')) {
                        for ($i=8; $i<=10; $i++) $this->onsOptions[] = "Sedang - {$i} ons";
                    }
                    if (str_contains($rawOnsLower, 'besar')) {
                        for ($i=10; $i<=12; $i++) $this->onsOptions[] = "Besar - {$i} ons";
                    }
                }
            }

            $this->showVariantModal = true;
        } else {
            $this->addToCartDirectly($menu->id, $menu->name, $menu->price, $menu->image);
        }
    }

    public function closeVariantModal()
    {
        $this->showVariantModal = false;
        $this->selectedMenuConfig = null;
    }

    public function confirmAddToCart()
    {
        if (!$this->selectedMenuConfig) return;

        $menuId = $this->selectedMenuConfig['id'];
        $name = $this->selectedMenuConfig['name'];
        $basePrice = $this->selectedMenuConfig['price'];
        $image = $this->selectedMenuConfig['image'] ?? null;
        
        $finalPrice = $basePrice;
        $notesArr = [];

        if ($this->selectedSajian) {
            $notesArr[] = $this->selectedSajian;
        }
        if ($this->selectedMinuman) {
            $notesArr[] = $this->selectedMinuman;
        }
        if ($this->selectedOns) {
            $notesArr[] = $this->selectedOns;
            // parse selectedOns e.g. "Kecil - 2 ons"
            if (preg_match('/(\d+)\s*ons/i', $this->selectedOns, $matches)) {
                $onsCount = (int) $matches[1];
                $finalPrice = $onsCount * $this->hargaPerOns;
            }
        }

        $variantNotes = implode(', ', $notesArr);

        $this->addToCartDirectly($menuId, $name, $finalPrice, $image, $variantNotes);
        $this->closeVariantModal();
    }

    private function addToCartDirectly($id, $name, $price, $image, $notes = '')
    {
        // composite key id_notes so same item with different variants don't merge
        $cartKey = $id . ($notes ? '_' . md5($notes) : '');

        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['qty']++;
        } else {
            $this->cart[$cartKey] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'qty' => 1,
                'image' => $image,
                'notes' => $notes,
            ];
        }

        Notification::make()
            ->title("{$name} ditambahkan ke keranjang")
            ->success()
            ->send();
    }

    public function incrementQty($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['qty']++;
        }
    }

    public function decrementQty($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            if ($this->cart[$cartKey]['qty'] > 1) {
                $this->cart[$cartKey]['qty']--;
            } else {
                unset($this->cart[$cartKey]);
            }
        }
    }

    public function deleteFromCart($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            unset($this->cart[$cartKey]);
        }
    }

    public function updateCartNotes($cartKey, $notes)
    {
        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['notes'] = $notes;
        }
    }

    public function getSubtotalProperty()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }

    public function getChangeProperty()
    {
        $subtotal = $this->getSubtotalProperty();
        if ($this->receivedAmount < $subtotal) {
            return 0;
        }
        return $this->receivedAmount - $subtotal;
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('Keranjang masih kosong')
                ->danger()
                ->send();
            return;
        }

        $subtotal = $this->getSubtotalProperty();

        // Validasi uang tunai jika tunai
        if ($this->paymentMethod === 'tunai' && $this->receivedAmount < $subtotal && $this->paymentStatus === 'paid') {
            Notification::make()
                ->title('Uang tunai yang diterima kurang dari total belanja')
                ->danger()
                ->send();
            return;
        }

        // Format items array for Order
        $orderItems = [];
        foreach ($this->cart as $item) {
            $orderItems[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'qty' => $item['qty'],
                'sajian' => $item['notes'] ?: null,
            ];
        }

        // Buat Order baru
        $order = Order::create([
            'table_number' => $this->tableNumber,
            'items' => $orderItems,
            'total_price' => $subtotal,
            'payment_method' => $this->paymentMethod,
            'payment_status' => $this->paymentStatus,
            'status' => 'processing', // Diteruskan ke dapur (KDS) untuk disiapkan
            'notes' => null,
        ]);

        $store = Store::first();

        // Siapkan data untuk struk print
        $this->receiptData = [
            'id' => $order->id,
            'invoice_number' => 'INV-' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
            'date' => $order->created_at->format('d/m/Y H:i'),
            'table_number' => $this->tableNumber === 'takeaway' ? 'Takeaway' : 'Meja ' . $this->tableNumber,
            'items' => $orderItems,
            'total_price' => $subtotal,
            'payment_method' => strtoupper($this->paymentMethod),
            'payment_status' => strtoupper($this->paymentStatus),
            'received_amount' => $this->paymentMethod === 'tunai' ? $this->receivedAmount : $subtotal,
            'change' => $this->paymentMethod === 'tunai' ? $this->getChangeProperty() : 0,
            'store_name' => $store?->brand_name ?? $store?->name ?? 'Dunia Seafood',
            'store_hours' => $store?->hours ?? '',
        ];

        // Kosongkan keranjang dan form
        $this->cart = [];
        $this->receivedAmount = 0;
        $this->tableNumber = 'takeaway';
        $this->paymentMethod = 'tunai';
        $this->paymentStatus = 'paid';
        $this->search = '';
        $this->selectedCategory = null;

        $this->showReceiptModal = true;

        Notification::make()
            ->title('Transaksi Berhasil!')
            ->success()
            ->send();
    }

    public function closeReceiptModal()
    {
        $this->showReceiptModal = false;
        $this->receiptData = null;
    }
}
