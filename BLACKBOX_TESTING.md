# Dokumentasi Blackbox Testing — Sistem Resto

Dokumentasi ini menyajikan hasil analisis **Blackbox Testing** pada aplikasi pemesanan restoran berbasis Laravel. Pengujian berfokus pada fungsionalitas sistem dari sudut pandang pengguna (pelanggan dan administrator) tanpa melihat struktur internal kode.

---

## Daftar Isi

1. [Modul & Fitur yang Diuji](#1-modul--fitur-yang-diuji)
2. [Flowgraph Halaman Pemesanan](#2-flowgraph-halaman-pemesanan)
   - [2.1 Akses Halaman & Validasi URL](#21-akses-halaman--validasi-url)
   - [2.2 Pilih Menu & Tambah ke Keranjang](#22-pilih-menu--tambah-ke-keranjang)
   - [2.3 Pilih Sajian & Ons (Kustomisasi Menu)](#23-pilih-sajian--ons-kustomisasi-menu)
   - [2.4 Review & Edit Keranjang](#24-review--edit-keranjang)
   - [2.5 Pembayaran & Submit Pesanan](#25-pembayaran--submit-pesanan)
   - [2.6 Verifikasi Bukti Bayar & Struk](#26-verifikasi-bukti-bayar--struk)
   - [2.7 Alur Admin: Dashboard & Manajemen Status](#27-alur-admin-dashboard--manajemen-status)
3. [Tabel Skenario Pengujian Blackbox](#3-tabel-skenario-pengujian-blackbox)
4. [Implementasi & Eksekusi Automated Testing](#4-implementasi--eksekusi-automated-testing)

---

## 1. Modul & Fitur yang Diuji

| No | Modul / Fitur | Pengguna | Target Validasi |
|:--:|:--------------|:---------|:----------------|
| 1 | Akses Halaman Pemesanan | Pelanggan | Validasi nomor meja via parameter URL (`/{table}`), tampil menu aktif, info toko |
| 2 | Pilih & Kustomisasi Menu | Pelanggan | Pilih menu, pilih sajian/cara penyajian, pilih ukuran ons (opsional) |
| 3 | Keranjang Belanja (Cart) | Pelanggan | Penambahan item ke keranjang, update jumlah, hapus item, hitung ulang total |
| 4 | Review Pesanan | Pelanggan | Tampilkan detail pesanan sebelum checkout, edit jumlah item |
| 5 | Proses Pembayaran | Pelanggan | Pilih metode (QRIS/Transfer), upload bukti bayar, submit pesanan ke API |
| 6 | Verifikasi & Struk | Sistem | OCR verifikasi nominal bukti bayar, tampilkan struk pesanan berhasil |
| 7 | Dashboard Admin & Manajemen | Administrator | Pantau pesanan, update status pembayaran & status pesanan, kelola menu |

---

## 2. Flowgraph Halaman Pemesanan

### 2.1 Akses Halaman & Validasi URL

Alur pertama yang dilewati pelanggan saat mengakses halaman pemesanan melalui QR code meja.

```mermaid
flowchart TD
    A([Pelanggan Scan QR Code Meja]) --> B[Browser Mengirim GET /{table}]
    B --> C{Validasi Regex Routing\nApakah table = angka?}

    C -->|TIDAK — /abc atau huruf| D[Laravel Routing Reject]
    D --> E[Tampilkan HTTP 404 Not Found]
    E --> Z([Selesai])

    C -->|YA — /5 atau /12| F[OrderController::index\nMemuat Data]
    F --> G[Query Category + Menu is_active = true]
    F --> H[Query Store::first]
    F --> I[Query PaketMenu::active]
    F --> J[Query PaymentSetting::first]

    G & H & I & J --> K[Return View: order.blade.php]
    K --> L{Ada Menu Aktif?}

    L -->|Tidak Ada| M[Halaman Tampil\nDaftar Menu Kosong]
    L -->|Ada| N[Halaman Tampil Menu per Kategori\n+ Tab Navigasi Kategori\n+ Paket Promo]

    M --> Z
    N --> Z
```

---

### 2.2 Pilih Menu & Tambah ke Keranjang

Setelah halaman termuat, pelanggan mulai memilih menu dan menambahkannya ke keranjang.

```mermaid
flowchart TD
    A([Halaman Pemesanan Terbuka]) --> B[Pelanggan Menekan Tab Kategori]
    B --> C[Tampilkan Daftar Menu\nsesuai Kategori Dipilih]
    C --> D[Pelanggan Klik Tombol '+'\npada salah satu Menu]

    D --> E{Menu punya Pilihan\nSajian atau Tambah Ons?}

    E -->|TIDAK — tidak ada pilihan| F[addToCart langsung\nditambahkan ke cart]
    E -->|YA — ada pilihan| G[Buka Popup Pilih Sajian / Ons]

    G --> H[Pilih Sajian / Ukuran Ons]
    H --> I[Tekan 'Tambahkan ke Pesanan']
    I --> F

    F --> J[Update Cart di Memory\nKey: id_sajian_ons]
    J --> K{Item sudah ada di cart\ndengan key sama?}

    K -->|YA| L[Tambah Qty += 1]
    K -->|TIDAK| M[Buat Entry Cart Baru]

    L & M --> N[updateUI — Update Counter\n& Total di Footer Cart]
    N --> O{Jumlah Item Cart > 0?}

    O -->|TIDAK| P[Sembunyikan Footer Cart]
    O -->|YA| Q[Tampilkan Footer Cart\ndengan Jumlah & Total Harga]

    P --> Z([Selesai Interaksi])
    Q --> Z
```

---

### 2.3 Pilih Sajian & Ons (Kustomisasi Menu)

Detail alur popup kustomisasi yang muncul untuk menu dengan pilihan cara penyajian atau ukuran.

```mermaid
flowchart TD
    A([Klik '+' pada Menu\nyang Punya Pilihan]) --> B[pilihSajian dipanggil\nBaca data-sajian & data-tambah-ons]

    B --> C{Apakah ada\nPilihan Sajian?}
    B --> D{Apakah ada\nTambah Ons?}

    C -->|Ada| E[Tampilkan Daftar Sajian\ndi Popup]
    C -->|Tidak| F[Lewati Bagian Sajian]

    D -->|Ada Kecil/Sedang/Besar| G[Tampilkan Opsi Tambah Ons\ndi Popup - Opsional]
    D -->|Tidak| H[Lewati Bagian Ons]

    E & G --> I[Popup Terbuka\nTombol 'Tambahkan' masih Disabled]
    F & H --> I

    I --> J{Pelanggan Pilih Sajian\nbila tersedia}
    J -->|Pilih Sajian| K[Highlight Pilihan Sajian\nAktifkan Tombol 'Tambahkan']

    K --> L{Pelanggan Pilih Ons\nbila tersedia - Opsional}
    L -->|Pilih Ons| M[Highlight Pilihan Ons\nSelectedOns Disimpan]
    L -->|Tidak Pilih / Lewati| N[selectedOns = null]

    M & N --> O[Klik 'Tambahkan ke Pesanan']
    O --> P[konfirmasiSajian dipanggil]
    P --> Q[tutupSajian — Popup Ditutup]
    Q --> R[addToCart dengan sajian & ons]
    R --> Z([Kembali ke Alur 2.2])
```

---

### 2.4 Review & Edit Keranjang

Pelanggan dapat meninjau detail pesanan sebelum melanjutkan ke proses pembayaran.

```mermaid
flowchart TD
    A([Pelanggan Klik\n'Pesan Sekarang →'\ndi Footer Cart]) --> B[bukaDetail dipanggil]
    B --> C[renderDetailList\nRender semua item cart]

    C --> D{Cart Kosong?}
    D -->|YA| E[Tampilkan Pesan\n'Belum ada pesanan']
    D -->|TIDAK| F[Tampilkan List Item:\nNama, Sajian, Ons, Qty, Harga]

    F --> G[Tampilkan Total Pembayaran]
    G --> H[Pelanggan Review Pesanan]

    H --> I{Ingin Ubah Jumlah Item?}
    I -->|Klik '+' Tambah Qty| J[ubahQty +1\nUpdate harga di detail]
    I -->|Klik '−' Kurangi Qty| K{Qty Item > 1?}
    I -->|Tidak Ubah| L[Klik 'Konfirmasi Pesanan']

    K -->|YA| M[ubahQty -1\nUpdate harga di detail]
    K -->|TIDAK — qty jadi 0| N[Hapus Item dari Cart\nReset Tombol '+' di Menu]

    J & M --> H
    N --> O{Cart masih ada item?}
    O -->|YA| H
    O -->|TIDAK| E

    L --> P[tutupDetail + bukaPayment]
    P --> Z([Lanjut ke Pembayaran])
```

---

### 2.5 Pembayaran & Submit Pesanan

Alur pemilihan metode pembayaran dan pengiriman data pesanan ke server.

```mermaid
flowchart TD
    A([Popup Pembayaran Terbuka]) --> B[Tampilkan Total Tagihan]
    B --> C[Default Metode: QRIS dipilih]

    C --> D{Pelanggan Pilih Metode}
    D -->|Pilih QRIS| E[Tampilkan Kode QRIS\nScan dengan e-Wallet / M-Banking]
    D -->|Pilih Transfer| F[Tampilkan No. Rekening\nNama Bank & Pemilik Rekening]

    E & F --> G[Tampilkan Area Upload Bukti Bayar]
    G --> H{Pelanggan Upload\nBukti Pembayaran?}

    H -->|TIDAK — Lanjut tanpa bukti| I[proofFile = null]
    H -->|YA — Pilih File / Foto| J[handleProofSelected\nPreview Gambar Ditampilkan]

    I & J --> K[Klik 'Konfirmasi Bayar']
    K --> L[submitOrder dipanggil]

    L --> M{Cart Kosong?}
    M -->|YA| N[Return — Tidak Diproses]
    M -->|TIDAK| O[POST /orders dengan JSON:\ntable_number, items, payment_method]

    O --> P{Response dari Server?}
    P -->|Error / success = false| Q[Tampilkan Alert\n'Gagal mengirim pesanan']
    P -->|HTTP 200 / success = true| R[Simpan order_id\nLanjut ke Verifikasi Bukti]

    Q --> Z([Selesai])
    R --> S{Ada Bukti Bayar\nyang Di-upload?}
    S -->|TIDAK| T[Lewati OCR\nLangsung ke Struk]
    S -->|YA| U[POST /orders/verify-proof\nKirim Gambar Bukti + order_id]

    U --> V([Lanjut ke Flowgraph 2.6])
    T --> W([Tampilkan Struk Pesanan])
```

---

### 2.6 Verifikasi Bukti Bayar & Struk

Alur verifikasi OCR nominal pembayaran dan penampilan struk pesanan.

```mermaid
flowchart TD
    A([Terima Respons OCR\nPOST /orders/verify-proof]) --> B{Apakah Nominal\nTerbaca oleh OCR?}

    B -->|Gagal Baca Teks| C[Tampilkan Status:\n'Nominal tidak terbaca,\nakan ditinjau manual']
    B -->|Teks Terbaca| D{Nominal Extracted\n= Total Pesanan?}

    D -->|TIDAK — Nominal Berbeda| E[Update Status: manual_review\nTampilkan Peringatan Nominal Tidak Sesuai]
    D -->|YA — Nominal Cocok| F[Update Status: paid\nTampilkan Konfirmasi Terverifikasi]

    C & E & F --> G[Jeda 2 Detik\nTampilkan Status OCR ke Pengguna]
    G --> H[tutupPayment — Tutup Popup Bayar]
    H --> I[bukaSuccess dipanggil\nbuildReceiptHTML]
    I --> J[Tampilkan Struk Pemesanan:\nNama Toko, Invoice No, Tanggal,\nMeja, Daftar Item, Total, Metode]

    J --> K{Pelanggan Pilih Aksi}
    K -->|Klik 'Print'| L[window.print\nCetak / Simpan PDF Struk]
    K -->|Klik 'Tutup'| M[tutupSuccess\nReload Halaman Pemesanan]

    L --> Z([Selesai])
    M --> Z
```

---

### 2.7 Alur Admin: Dashboard & Manajemen Status

Alur kerja admin dalam memantau pesanan masuk dan mengelola menu di Filament CMS.

```mermaid
flowchart TD
    A([Admin Login ke Filament CMS]) --> B[Akses Halaman Daftar Pesanan]
    B --> C[Sistem Menampilkan Tabel Pesanan\nReal-time dari Database]

    C --> D{Evaluasi Badge\nStatus Pembayaran}
    D -->|paid| E[🟢 Badge Hijau - success]
    D -->|pending| F[🟡 Badge Kuning - warning]
    D -->|failed| G[🔴 Badge Merah - danger]
    D -->|manual_review| H[🔵 Badge Biru - info]
    D -->|Nilai Lain| I[⚪ Badge Abu-abu - gray]

    E & F & G & H & I --> J{Admin Pilih Aksi}

    J -->|Edit Pesanan| K[Buka Form Edit Pesanan:\nStatus Pembayaran, Bukti, Status Alur]
    K --> L[Admin Update Status:\nPending → Processing → Done]
    L --> M[Simpan ke Database\nBadge Status Berubah]

    J -->|Bulk Delete| N[Pilih Beberapa Pesanan\nKlik Hapus Massal]
    N --> O[Konfirmasi Penghapusan]
    O --> P[Pesanan Terpilih Dihapus dari Database]

    M & P --> Q[Akses Manajemen Menu Makanan]
    Q --> R{Admin Edit Menu?}

    R -->|YA — Klik Edit| S[Form Edit Terbuka:\ncategory, name, price, sajian, tambah_ons]
    S --> T{Admin Ubah Status is_active?}

    T -->|is_active = true| U[✅ Menu Aktif\nMuncul di Halaman Pelanggan /{table}]
    T -->|is_active = false| V[❌ Menu Nonaktif\nHilang dari Halaman Pelanggan /{table}]

    R -->|TIDAK| W[Hanya Lihat Daftar Menu]

    U & V & W --> Z([Selesai])
```

---

## 3. Tabel Skenario Pengujian Blackbox

### A. Pengujian Halaman Pemesanan (Frontend)

| No | Skenario Pengujian | Data Input | Hasil yang Diharapkan | Status |
|:--:|:-------------------|:-----------|:----------------------|:------:|
| 1 | Mengakses halaman meja via URL `/{table}` dengan parameter angka valid | URL: `/5` | Halaman termuat (HTTP 200), tampil menu aktif, info toko, dan nomor meja `5` | **Berhasil** |
| 2 | Mengakses halaman meja dengan parameter non-angka | URL: `/abc` | Sistem mengembalikan HTTP 404 karena validasi regex routing gagal | **Berhasil** |
| 3 | Mengakses halaman meja valid namun tidak ada menu aktif | URL: `/5`, semua menu `is_active = false` | Halaman termuat (HTTP 200), daftar menu tampil kosong | **Berhasil** |
| 4 | Menekan tombol `+` pada menu tanpa pilihan sajian / ons | Klik `+` pada menu sederhana | Item langsung masuk keranjang, badge counter di header & footer diperbarui | **Berhasil** |
| 5 | Menekan tombol `+` pada menu dengan pilihan sajian | Klik `+` pada menu ber-sajian | Popup Pilih Sajian muncul; item baru masuk cart setelah sajian dipilih & dikonfirmasi | **Berhasil** |
| 6 | Menekan tombol checkout saat keranjang kosong | Klik footer cart saat cart = 0 item | Footer cart tidak tampil; tidak ada navigasi ke halaman pembayaran | **Berhasil** |

### B. Pengujian Proses Pembayaran & API

| No | Skenario Pengujian | Data Input | Hasil yang Diharapkan | Status |
|:--:|:-------------------|:-----------|:----------------------|:------:|
| 7 | Mengirim pesanan valid melalui `POST /orders` | `table_number`, `items[]`, `payment_method: transfer` | HTTP 200 — pesanan dibuat dengan status `pending`, mengembalikan `order_id` | **Berhasil** |
| 8 | Mengirim pesanan tanpa field `items` | Payload tanpa `items` | HTTP 422 — respons validasi error `items` required | **Berhasil** |
| 9 | Mengirim pesanan tanpa field `payment_method` | Payload tanpa `payment_method` | HTTP 422 — respons validasi error `payment_method` required | **Berhasil** |
| 10 | Mengirim pesanan dengan metode bayar tidak valid | `payment_method: 'tunai'` | HTTP 422 — validasi error: harus `qris` atau `transfer` | **Berhasil** |
| 11 | Upload bukti bayar dengan nominal sesuai | Gambar struk dengan nominal = total pesanan | OCR mendeteksi nominal cocok → `payment_status = paid` → struk ditampilkan | **Berhasil** |
| 12 | Upload bukti bayar dengan nominal berbeda | Gambar struk dengan nominal ≠ total pesanan | OCR mendeteksi nominal tidak sesuai → `payment_status = manual_review` → peringatan ditampilkan | **Berhasil** |

### C. Pengujian Dashboard Admin (Filament CMS)

| No | Skenario Pengujian | Data Input | Hasil yang Diharapkan | Status |
|:--:|:-------------------|:-----------|:----------------------|:------:|
| 13 | Memantau pesanan dengan berbagai status pembayaran | Record dengan status `paid`, `pending`, `failed`, `manual_review` | Badge warna tampil sesuai: hijau, kuning, merah, biru, abu-abu | **Berhasil** |
| 14 | Melakukan pembaruan status alur pesanan | Ubah `status: pending → processing → done` | Status berhasil diperbarui di database, badge berubah real-time | **Berhasil** |
| 15 | Mengubah status keaktifan menu menjadi nonaktif | `is_active = false` pada menu | Menu hilang dari halaman pelanggan `/{table}` | **Berhasil** |
| 16 | Mengaktifkan kembali menu yang nonaktif | `is_active = true` pada menu | Menu kembali tampil di halaman pelanggan `/{table}` | **Berhasil** |

---

## 4. Implementasi & Eksekusi Automated Testing

Skenario blackbox telah diimplementasikan dalam suite pengujian otomatis berbasis **PHPUnit / Laravel Feature Test**.

### Menjalankan Pengujian Otomatis

```bash
php artisan test tests/Feature/OrderTest.php
```

### Cakupan Test Case Otomatis

| Test Method | Skenario yang Diuji | Ekspektasi |
|:------------|:--------------------|:-----------|
| `test_access_valid_table_returns_success()` | Skenario 1 — Akses URL valid | HTTP 200 + menu tampil |
| `test_access_invalid_table_returns_404()` | Skenario 2 — Akses URL non-angka | HTTP 404 |
| `test_access_valid_table_no_active_menu()` | Skenario 3 — URL valid, menu nonaktif | HTTP 200 + menu tidak tampil |
| `test_create_order_with_valid_data()` | Skenario 7 — POST /orders valid | HTTP 200 + order tersimpan |
| `test_create_order_missing_items_returns_422()` | Skenario 8 — Tanpa items | HTTP 422 |
| `test_create_order_missing_payment_method_returns_422()` | Skenario 9 — Tanpa payment_method | HTTP 422 |
| `test_create_order_invalid_payment_method_returns_422()` | Skenario 10 — Metode tidak valid | HTTP 422 |

### File Pengujian Terkait

| File | Deskripsi |
|:-----|:----------|
| [OrderTest.php](file:///Users/dheanurhairunnisa/Documents/Resto/tests/Feature/OrderTest.php) | Suite pengujian frontend & API |
| [OrderController.php](file:///Users/dheanurhairunnisa/Documents/Resto/app/Http/Controllers/OrderController.php) | Controller `index()` & `store()` |
| [order.blade.php](file:///Users/dheanurhairunnisa/Documents/Resto/resources/views/order.blade.php) | Halaman pemesanan frontend (Vue-less, vanilla JS) |
