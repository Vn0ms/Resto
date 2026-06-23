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
    public int $receivedAmount = 0;
    
    // Receipt data for printer modal
    public ?array $receiptData = null;
    public bool $showReceiptModal = false;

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

    public function addToCart($menuId)
    {
        $menu = Menu::find($menuId);
        if (!$menu) return;

        if (isset($this->cart[$menuId])) {
            $this->cart[$menuId]['qty']++;
        } else {
            $this->cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'qty' => 1,
                'image' => $menu->image,
                'notes' => '',
            ];
        }

        Notification::make()
            ->title("{$menu->name} ditambahkan ke keranjang")
            ->success()
            ->send();
    }

    public function incrementQty($menuId)
    {
        if (isset($this->cart[$menuId])) {
            $this->cart[$menuId]['qty']++;
        }
    }

    public function decrementQty($menuId)
    {
        if (isset($this->cart[$menuId])) {
            if ($this->cart[$menuId]['qty'] > 1) {
                $this->cart[$menuId]['qty']--;
            } else {
                unset($this->cart[$menuId]);
            }
        }
    }

    public function deleteFromCart($menuId)
    {
        if (isset($this->cart[$menuId])) {
            unset($this->cart[$menuId]);
        }
    }

    public function updateCartNotes($menuId, $notes)
    {
        if (isset($this->cart[$menuId])) {
            $this->cart[$menuId]['notes'] = $notes;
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
            'status' => 'done', // Langsung selesai jika transaksi di POS kasir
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
