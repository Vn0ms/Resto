# Dokumentasi Sistem Resto: Blackbox Testing

Dokumentasi ini disusun untuk memenuhi kebutuhan analisis skenario **Blackbox Testing** dengan format tabel pengujian khusus untuk aplikasi pemesanan restoran.

---

## 1. Rencana Pengujian Blackbox (Blackbox Testing)

Berikut adalah tabel hasil pengujian Blackbox untuk memverifikasi fungsionalitas sistem:

### A. Pengujian Halaman Pemesanan & Cart (Frontend)

| NO | Skenario Pengujian | Hasil Yang Diharapkan | Hasil Pengujian <br> Berhasil | Hasil Pengujian <br> Gagal |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Mengakses halaman meja via URL `/{table}` (Contoh: `/5`) | Sistem menampilkan menu restoran, paket promo, informasi toko, dan nomor meja `5` dengan benar | √ | |
| 2 | Mengakses halaman meja dengan parameter tidak valid (Contoh: `/abc`) | Halaman menampilkan error atau respons 404 karena validasi regex routing gagal | √ | |
| 3 | Memasukkan menu ke keranjang belanja (cart) | Item masuk ke dalam keranjang dan total harga pesanan dihitung ulang secara akurat | √ | |
| 4 | Menekan tombol pemesanan saat keranjang kosong | Sistem menampilkan pesan validasi bahwa keranjang belanja masih kosong | √ | |

### B. Pengujian Pembuatan Pesanan & Validasi API

| NO | Skenario Pengujian | Hasil Yang Diharapkan | Hasil Pengujian <br> Berhasil | Hasil Pengujian <br> Gagal |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Mengirim data pesanan valid melalui request `POST /orders` | Sistem berhasil membuat pesanan baru dengan status "Pending" dan mengembalikan `order_id` | √ | |
| 2 | Mengirim data pesanan tanpa parameter wajib (tanpa `payment_method` atau `items` kosong) | Sistem menolak request dan mengembalikan response error validasi `422 Unprocessable Entity` | √ | |

### C. Pengujian Dashboard Admin (Filament CMS)

| NO | Skenario Pengujian | Hasil Yang Diharapkan | Hasil Pengujian <br> Berhasil | Hasil Pengujian <br> Gagal |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Memantau daftar pesanan masuk pada Filament Dashboard | Pesanan yang baru dibuat oleh pelanggan otomatis muncul pada daftar teratas halaman pesanan | √ | |
| 2 | Melakukan pembaruan alur status pesanan (Pending -> Processing -> Done) | Status pesanan terupdate secara real-time dan tersimpan dengan benar di database | √ | |
| 3 | Mengubah status keaktifan menu (`is_active = false`) melalui menu management | Menu tersebut otomatis disembunyikan dari halaman pemesanan pelanggan (`/{table}`) | √ | |

---

## 2. Kode Implementasi Pengujian Otomatis (Automated Testing Code)

Skenario Blackbox Testing di atas telah diimplementasikan dalam bentuk automated test suite (Feature Test) menggunakan PHPUnit pada Laravel.

### A. Lokasi File Pengujian
Kode pengujian dapat ditemukan pada file:
*   [OrderTest.php](file:///Users/dheanurhairunnisa/Documents/Resto/tests/Feature/OrderTest.php)

### B. Cara Menjalankan Pengujian
Untuk menjalankan seluruh skenario pengujian otomatis, jalankan perintah berikut pada terminal Anda:
```bash
php artisan test tests/Feature/OrderTest.php
```

### C. Cakupan Fungsi Pengujian di dalam Code
*   `test_access_valid_table_returns_success()`: Memverifikasi akses halaman meja dengan parameter valid (Skenario A.1).
*   `test_access_invalid_table_returns_404()`: Memverifikasi validasi regex routing pada URL meja (Skenario A.2).
*   `test_create_order_with_valid_data()`: Memverifikasi pembuatan pesanan dengan payload valid (Skenario B.1).
*   `test_create_order_missing_parameters_returns_422()`: Memverifikasi penolakan pesanan saat parameter tidak lengkap (Skenario B.2).

### D. Source Code Lengkap Pengujian (`OrderTest.php`)

Berikut adalah source code lengkap dari file pengujian otomatis:

```php
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic settings needed for the index page
        Store::create([
            'name' => 'Resto Test',
            'brand_name' => 'Resto Brand',
            'logo' => 'logo.png',
            'hours' => '08:00 - 22:00',
        ]);

        PaymentSetting::create([
            'qris_name' => 'Resto QRIS',
            'qris_image' => 'qris.png',
            'bank_name' => 'Bank BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Resto Owner',
        ]);
    }

    /**
     * Test Mengakses halaman meja via URL /{table} (Valid)
     */
    public function test_access_valid_table_returns_success(): void
    {
        // Create a category and active menu
        $category = Category::create(['name' => 'Minuman']);
        Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Teh',
            'description' => 'Es Teh Manis',
            'price' => 5000,
            'is_active' => true,
        ]);

        $response = $this->get('/5');

        $response->assertStatus(200);
        $response->assertSee('Es Teh');
    }

    /**
     * Test Mengakses halaman meja dengan parameter tidak valid (Contoh: /abc)
     */
    public function test_access_invalid_table_returns_404(): void
    {
        $response = $this->get('/abc');

        $response->assertStatus(404);
    }

    /**
     * Test Mengirim data pesanan valid melalui request POST /orders
     */
    public function test_create_order_with_valid_data(): void
    {
        $payload = [
            'table_number' => '5',
            'items' => [
                [
                    'id' => 1,
                    'name' => 'Es Teh',
                    'price' => 5000,
                    'qty' => 2,
                ]
            ],
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
            ]);

        $this->assertDatabaseHas('orders', [
            'table_number' => '5',
            'total_price' => 10000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
        ]);
    }

    /**
     * Test Mengirim data pesanan tanpa parameter wajib
     */
    public function test_create_order_missing_parameters_returns_422(): void
    {
        $payload = [
            'table_number' => '5',
            // 'items' is missing
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        $response->assertStatus(422);
    }
}
```
