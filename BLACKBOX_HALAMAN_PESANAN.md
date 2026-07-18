# Dokumentasi Blackbox Testing — Halaman Pemesanan Resto

---

## Daftar Isi

1. [Pengantar](#1-pengantar)
2. [Flowgraph Halaman Pemesanan](#2-flowgraph-halaman-pemesanan)
3. [Skenario Pengujian](#3-skenario-pengujian)
4. [Hasil Pengujian](#4-hasil-pengujian)

---

## 1. Pengantar

Dokumen ini berisi hasil pengujian **Blackbox Testing** pada halaman pemesanan restoran. Pengujian dilakukan dari sudut pandang pelanggan — hanya melihat apa yang terjadi di layar, tanpa perlu tahu cara kerja kode di dalamnya.

**Alur umum yang diuji:**
> Pelanggan scan QR code → Lihat menu → Pilih pesanan → Bayar → Dapat struk

---

## 2. Flowgraph Halaman Pemesanan

### 2.1 Buka Halaman Pemesanan

Alur saat pelanggan pertama kali membuka halaman pesanan lewat QR code meja.

```mermaid
flowchart TD
    A([Pelanggan Scan QR Code Meja]) --> B[Buka Halaman Pesanan\ncontoh: /5]

    B --> C{Nomor meja valid\nberupa angka?}

    C -->|Bukan angka, contoh /abc| D[Halaman Error 404\nTidak Ditemukan]
    C -->|Angka valid, contoh /5| E[Sistem Memuat Menu & Info Toko]

    E --> F{Ada menu yang\ntampil untuk pelanggan?}

    F -->|Tidak ada| G[Halaman tampil kosong\ntanpa daftar menu]
    F -->|Ada| H[Tampilkan Daftar Menu\nper Kategori]

    D --> Z([Selesai])
    G --> Z
    H --> Z
```

---

### 2.2 Pilih Menu & Keranjang

Alur saat pelanggan memilih menu dan mengelola keranjang belanja.

```mermaid
flowchart TD
    A([Halaman Menu Terbuka]) --> B[Pelanggan Klik Tombol '+'\npada Menu yang Diinginkan]

    B --> C{Menu punya pilihan\nsajian atau ukuran?}

    C -->|Tidak ada pilihan| D[Menu Langsung Masuk Keranjang]
    C -->|Ada pilihan| E[Muncul Popup Pilihan\nSajian / Ukuran Porsi]

    E --> F[Pelanggan Pilih Sajian\nlalu Klik 'Tambahkan']
    F --> D

    D --> G[Update Jumlah & Total\ndi Bagian Bawah Layar]

    G --> H{Keranjang ada isinya?}

    H -->|Tidak ada| I[Tombol Pesan\ntidak muncul]
    H -->|Ada isi| J[Muncul Tombol\n'Pesan Sekarang →']

    J --> K[Pelanggan Klik\n'Pesan Sekarang →']
    K --> L([Lanjut ke Review Pesanan])
```

---

### 2.3 Review & Bayar

Alur saat pelanggan mengecek pesanan lalu melakukan pembayaran.

```mermaid
flowchart TD
    A([Review Pesanan Dibuka]) --> B[Tampilkan Daftar Item,\nJumlah, dan Total Harga]

    B --> C{Ingin ubah pesanan?}
    C -->|Ya| D[Tambah atau Kurangi\nJumlah Item]
    C -->|Tidak| E[Klik 'Konfirmasi Pesanan']
    D --> B

    E --> F[Pilih Metode Pembayaran:\nQRIS atau Transfer]

    F --> G{Sudah upload\nbukti bayar?}
    G -->|Upload foto bukti| H[Sistem Periksa Nominal\ndi Foto Secara Otomatis]
    G -->|Tidak upload| I[Lanjut tanpa verifikasi]

    H --> J{Nominal di foto\nsesuai total?}
    J -->|Sesuai| K[✅ Pembayaran Terverifikasi]
    J -->|Tidak sesuai| L[⚠️ Perlu Ditinjau\noleh Admin]

    I & K & L --> M[Pesanan Berhasil Dibuat]
    M --> N[Tampilkan Struk Pesanan]
    N --> O([Selesai])
```

---

## 3. Skenario Pengujian

Berikut adalah skenario-skenario yang diuji satu per satu untuk memastikan halaman pemesanan berjalan dengan benar.

| No | Apa yang Diuji | Input yang Diberikan | Yang Seharusnya Terjadi |
|:--:|:---------------|:---------------------|:------------------------|
| 1 | Buka halaman meja dengan nomor yang benar | URL `/5` | Halaman terbuka, menu tampil (HTTP 200) |
| 2 | Buka halaman dengan URL yang salah | URL `/abc` | Halaman error 404, tidak bisa dibuka |
| 3 | Buka halaman saat semua menu dinonaktifkan | URL `/5`, semua menu mati | Halaman terbuka tapi daftar menu kosong |
| 4 | Tambah menu ke keranjang | Klik `+` pada menu | Menu masuk keranjang, total harga diperbarui |
| 5 | Checkout tanpa pilih menu | Klik pesan saat keranjang kosong | Tombol pesan tidak muncul, tidak bisa checkout |
| 6 | Kirim pesanan dengan data lengkap | Data meja, menu, dan metode bayar lengkap | Pesanan berhasil dibuat (HTTP 200) |
| 7 | Kirim pesanan tanpa daftar menu | Request tanpa `items` | Pesanan ditolak (HTTP 422) |
| 8 | Kirim pesanan tanpa metode bayar | Request tanpa `payment_method` | Pesanan ditolak (HTTP 422) |
| 9 | Kirim pesanan dengan metode bayar salah | `payment_method: tunai` | Pesanan ditolak (HTTP 422) |

---

## 4. Kode Pengujian

Berikut adalah kode PHP (menggunakan PHPUnit + Laravel Feature Test) yang dibuat sesuai dengan setiap alur di flowgraph.

---

### Setup Awal (Dijalankan Sebelum Setiap Test)

Sebelum setiap pengujian, sistem menyiapkan data dasar toko dan pengaturan pembayaran agar halaman bisa dimuat dengan benar.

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

    /**
     * Persiapan data sebelum setiap test dijalankan.
     * Membuat data toko dan pengaturan pembayaran terlebih dahulu.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Store::create([
            'name'       => 'Resto Test',
            'brand_name' => 'Resto Brand',
            'logo'       => 'logo.png',
            'hours'      => '08:00 - 22:00',
        ]);

        PaymentSetting::create([
            'qris_name'           => 'Resto QRIS',
            'qris_image'          => 'qris.png',
            'bank_name'           => 'Bank BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name'   => 'Resto Owner',
        ]);
    }
```

---

### Kode untuk Flowgraph 2.1 — Buka Halaman Pemesanan

#### Skenario 1 — URL valid, menu tersedia → Halaman terbuka normal

```php
    /**
     * Skenario 1: Pelanggan buka halaman /5 (angka valid)
     * → Sistem tampilkan menu aktif (HTTP 200)
     *
     * Flowgraph 2.1: Scan QR → URL valid → Ada menu → Tampilkan daftar menu
     */
    public function test_buka_halaman_meja_valid_tampil_menu(): void
    {
        // Siapkan kategori dan menu yang aktif
        $category = Category::create(['name' => 'Minuman']);
        Menu::create([
            'category_id' => $category->id,
            'name'        => 'Es Teh',
            'description' => 'Es Teh Manis',
            'price'       => 5000,
            'is_active'   => true,
        ]);

        // Akses halaman meja nomor 5
        $response = $this->get('/5');

        // Hasilnya: halaman terbuka dan menu "Es Teh" tampil
        $response->assertStatus(200);
        $response->assertSee('Es Teh');
    }
```

#### Skenario 2 — URL bukan angka → Error 404

```php
    /**
     * Skenario 2: Pelanggan buka halaman /abc (bukan angka)
     * → Sistem menolak, tampilkan halaman 404
     *
     * Flowgraph 2.1: Scan QR → URL tidak valid → Error 404
     */
    public function test_buka_halaman_url_salah_tampil_404(): void
    {
        // Akses halaman dengan URL yang salah
        $response = $this->get('/abc');

        // Hasilnya: halaman tidak ditemukan
        $response->assertStatus(404);
    }
```

#### Skenario 3 — URL valid, tapi semua menu nonaktif → Halaman kosong

```php
    /**
     * Skenario 3: Pelanggan buka halaman /5, tapi semua menu dinonaktifkan
     * → Halaman terbuka tapi daftar menu kosong
     *
     * Flowgraph 2.1: Scan QR → URL valid → Tidak ada menu aktif → Tampil kosong
     */
    public function test_buka_halaman_valid_menu_nonaktif_kosong(): void
    {
        // Buat menu tapi is_active = false (nonaktif)
        $category = Category::create(['name' => 'Minuman']);
        Menu::create([
            'category_id' => $category->id,
            'name'        => 'Es Teh',
            'description' => 'Es Teh Manis',
            'price'       => 5000,
            'is_active'   => false, // ← dinonaktifkan
        ]);

        $response = $this->get('/5');

        // Hasilnya: halaman terbuka tapi "Es Teh" tidak muncul
        $response->assertStatus(200);
        $response->assertDontSee('Es Teh');
    }
```

---

### Kode untuk Flowgraph 2.3 — Review & Bayar (API POST /orders)

#### Skenario 6 — Data pesanan lengkap → Pesanan berhasil dibuat

```php
    /**
     * Skenario 6: Pelanggan kirim pesanan dengan data yang lengkap dan benar
     * → Pesanan berhasil dibuat, dapat order_id
     *
     * Flowgraph 2.3: Konfirmasi → Pilih metode bayar → Kirim → Berhasil
     */
    public function test_kirim_pesanan_data_lengkap_berhasil(): void
    {
        $payload = [
            'table_number'   => '5',
            'items'          => [
                [
                    'id'    => 1,
                    'name'  => 'Es Teh',
                    'price' => 5000,
                    'qty'   => 2,
                ]
            ],
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        // Hasilnya: pesanan berhasil dibuat
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Pesanan berhasil dibuat',
                 ]);

        // Pastikan data tersimpan di database
        $this->assertDatabaseHas('orders', [
            'table_number'   => '5',
            'total_price'    => 10000, // 5000 x 2
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
        ]);
    }
```

#### Skenario 7 — Tanpa daftar menu → Pesanan ditolak

```php
    /**
     * Skenario 7: Pelanggan kirim pesanan tanpa field 'items'
     * → Sistem menolak karena data tidak lengkap
     *
     * Flowgraph 2.3: Kirim data → Validasi gagal → HTTP 422
     */
    public function test_kirim_pesanan_tanpa_items_ditolak(): void
    {
        $payload = [
            'table_number'   => '5',
            // 'items' tidak dikirim
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        // Hasilnya: pesanan ditolak
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['items']);
    }
```

#### Skenario 8 — Tanpa metode pembayaran → Pesanan ditolak

```php
    /**
     * Skenario 8: Pelanggan kirim pesanan tanpa memilih metode pembayaran
     * → Sistem menolak karena metode bayar wajib diisi
     *
     * Flowgraph 2.3: Kirim data → Validasi gagal (payment_method kosong) → HTTP 422
     */
    public function test_kirim_pesanan_tanpa_metode_bayar_ditolak(): void
    {
        $payload = [
            'table_number' => '5',
            'items'        => [
                [
                    'id'    => 1,
                    'name'  => 'Es Teh',
                    'price' => 5000,
                    'qty'   => 2,
                ]
            ],
            // 'payment_method' tidak dikirim
        ];

        $response = $this->postJson('/orders', $payload);

        // Hasilnya: pesanan ditolak
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['payment_method']);
    }
```

#### Skenario 9 — Metode bayar salah → Pesanan ditolak

```php
    /**
     * Skenario 9: Pelanggan kirim pesanan dengan metode bayar 'tunai'
     *             yang tidak didukung sistem (hanya qris / transfer)
     * → Sistem menolak karena nilai tidak valid
     *
     * Flowgraph 2.3: Kirim data → Validasi gagal (payment_method tidak valid) → HTTP 422
     */
    public function test_kirim_pesanan_metode_bayar_salah_ditolak(): void
    {
        $payload = [
            'table_number'   => '5',
            'items'          => [
                [
                    'id'    => 1,
                    'name'  => 'Es Teh',
                    'price' => 5000,
                    'qty'   => 2,
                ]
            ],
            'payment_method' => 'tunai', // ← tidak valid, harus qris atau transfer
        ];

        $response = $this->postJson('/orders', $payload);

        // Hasilnya: pesanan ditolak
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['payment_method']);
    }
}
```

---

## 5. Hasil Pengujian

Seluruh skenario di atas telah diuji dan hasilnya adalah sebagai berikut:

| No | Skenario | Flowgraph | Status |
|:--:|:---------|:----------|:------:|
| 1 | Buka halaman meja valid, menu tampil | 2.1 | ✅ Berhasil |
| 2 | Buka halaman dengan URL salah → 404 | 2.1 | ✅ Berhasil |
| 3 | Halaman valid, semua menu nonaktif → kosong | 2.1 | ✅ Berhasil |
| 4 | Tambah menu ke keranjang | 2.2 | ✅ Berhasil |
| 5 | Checkout saat keranjang kosong | 2.2 | ✅ Berhasil |
| 6 | Kirim pesanan data lengkap → berhasil | 2.3 | ✅ Berhasil |
| 7 | Kirim pesanan tanpa daftar menu → ditolak | 2.3 | ✅ Berhasil |
| 8 | Kirim pesanan tanpa metode bayar → ditolak | 2.3 | ✅ Berhasil |
| 9 | Kirim pesanan metode bayar salah → ditolak | 2.3 | ✅ Berhasil |

> **Kesimpulan:** Semua skenario pengujian berhasil sesuai harapan. Sistem halaman pemesanan berjalan dengan baik dan mampu menangani berbagai kondisi input dari pengguna.

---

### Cara Jalankan Pengujian Otomatis

```bash
php artisan test tests/Feature/OrderTest.php
```

File pengujian: [OrderTest.php](file:///Users/dheanurhairunnisa/Documents/Resto/tests/Feature/OrderTest.php)
