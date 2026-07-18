# Dokumentasi Flow Graph — OrderController.php

Dokumen ini berisi **Flow Graph** (grafik alur kontrol) dari setiap metode yang ada di file `OrderController.php`. Flow graph menggambarkan setiap jalur yang mungkin dilalui program saat dieksekusi, termasuk titik-titik keputusan dan perulangan.

---

## Daftar Isi

1. [Pengantar Flow Graph](#1-pengantar-flow-graph)
2. [Metode `index($table)`](#2-metode-indextable)
3. [Metode `store(Request $request)`](#3-metode-storerequest-request)
4. [Metode `verifyProof(...)`](#4-metode-verifyproof)
5. [Ringkasan Kompleksitas](#5-ringkasan-kompleksitas)

---

## 1. Pengantar Flow Graph

**Flow Graph** (atau Control Flow Graph / CFG) adalah diagram yang menggambarkan alur eksekusi sebuah program.

| Simbol | Keterangan |
|:------:|:-----------|
| ⭕ Lingkaran | **Node** — satu langkah atau proses dalam program. Semua node, termasuk titik keputusan (IF/kondisi/loop), berbentuk lingkaran |
| → Panah | **Edge** — arah alur eksekusi dari satu node ke node berikutnya |
| **T** | Label pada panah yang berarti kondisi **Tidak / False** |
| **Y** | Label pada panah yang berarti kondisi **Ya / True** |

> **Catatan:** Dalam standar Control Flow Graph (CFG), **semua node berbentuk lingkaran**, termasuk node percabangan. Berbeda dengan Flowchart biasa yang menggunakan berlian/diamond untuk keputusan.

**Kode yang dianalisis:** [OrderController.php](file:///Users/dheanurhairunnisa/Documents/Resto/app/Http/Controllers/OrderController.php)

---

## 2. Metode `index($table)`

### Fungsi
Menampilkan halaman pemesanan kepada pelanggan berdasarkan nomor meja yang diterima dari URL (`/{table}`).

### Kode
```php
public function index($table)
{
    $categories = Category::with(['menus' => function ($q) {
        $q->where('is_active', true);
    }])->whereHas('menus', function ($q) {
        $q->where('is_active', true);
    })->get();

    $store          = Store::first();
    $paketMenus     = PaketMenu::active()->get();
    $paymentSetting = \App\Models\PaymentSetting::first();

    return view('order', compact('categories', 'table', 'store', 'paketMenus', 'paymentSetting'));
}
```

### Daftar Node

| Node | Keterangan |
|:----:|:-----------|
| **1** | START — Menerima request GET `/{table}` |
| **2** | Menerima parameter `$table` dari URL |
| **3** | **[Keputusan]** Apakah parameter `$table` berupa angka? (validasi regex routing) |
| **4** | Return 404 — parameter tidak valid |
| **5** | Query `Category::with(['menus'])` dengan filter `is_active = true` |
| **6** | Query `Store::first()` |
| **7** | Query `PaketMenu::active()->get()` |
| **8** | Query `PaymentSetting::first()` |
| **9** | END — Return `view('order', compact(...))` |

### Daftar Edge

| Edge | Dari → Ke | Keterangan |
|:----:|:----------|:-----------|
| e1 | 1 → 2 | — |
| e2 | 2 → 3 | — |
| e3 | 3 → 4 | **T** — parameter bukan angka, return 404 |
| e4 | 3 → 5 | **Y** — parameter angka valid |
| e5 | 5 → 6 | — |
| e6 | 6 → 7 | — |
| e7 | 7 → 8 | — |
| e8 | 8 → 9 | — |
| e9 | 4 → 9 | — |

### Gambar Flow Graph

![Flow Graph: index($table)](docs/images/flowgraph_index.png)

### Cyclomatic Complexity

> **CC = E − N + 2P = 9 − 9 + 2(1) = 2**

| Elemen | Nilai |
|:-------|------:|
| Jumlah Node (N) | 9 |
| Jumlah Edge (E) | 9 |
| Jumlah Komponen (P) | 1 |
| **Cyclomatic Complexity** | **2** |

**Jalur Independen:**

| Jalur | Alur Node | Skenario |
|:-----:|:----------|:---------|
| Path 1 | 1 → 2 → 3 → **4** → 9 | Parameter URL bukan angka → HTTP 404 |
| Path 2 | 1 → 2 → 3 → 5 → 6 → 7 → 8 → 9 | Parameter valid → halaman pemesanan ditampilkan |

---

## 3. Metode `store(Request $request)`

### Fungsi
Memproses request POST dari pelanggan untuk membuat pesanan baru. Memvalidasi input, menghitung total harga dari setiap item dalam loop, lalu menyimpan pesanan ke database.

### Kode
```php
public function store(Request $request)
{
    $request->validate([
        'table_number'   => 'required',
        'items'          => 'required|array',
        'items.*.id'     => 'required',
        'items.*.name'   => 'required|string',
        'items.*.price'  => 'required|numeric',
        'items.*.qty'    => 'required|integer|min:1',
        'payment_method' => 'required|in:qris,transfer',
    ]);

    $total = 0;
    foreach ($request->items as $item) {
        $total += $item['price'] * $item['qty'];
    }

    $order = Order::create([
        'table_number'   => $request->table_number,
        'items'          => $request->items,
        'total_price'    => $total,
        'payment_method' => $request->payment_method,
        'payment_status' => 'pending',
    ]);

    return response()->json([
        'success'  => true,
        'message'  => 'Pesanan berhasil dibuat',
        'order_id' => $order->id,
    ]);
}
```

### Daftar Node

> **Catatan Koreksi:** Node 7 dan Node 8 versi sebelumnya digabung menjadi satu node (Node 7), karena operasi di dalam loop hanya satu baris: `$total += $item['price'] * $item['qty']`.

| Node | Keterangan |
|:----:|:-----------|
| **1** | START — Menerima request POST `/orders` |
| **2** | Validasi input: `table_number`, `items[]`, `payment_method` |
| **3** | **[Keputusan]** Apakah validasi lulus? |
| **4** | Return HTTP 422 — validasi gagal |
| **5** | Inisialisasi `$total = 0` |
| **6** | **[Keputusan Loop]** Apakah masih ada item di `foreach $request->items`? |
| **7** | Hitung subtotal dan akumulasi: `$total += $item['price'] * $item['qty']` (kembali ke Node 6) |
| **8** | `Order::create([...])` — simpan pesanan ke database |
| **9** | Return JSON: `{ success: true, message, order_id }` |
| **10** | END |

### Daftar Edge

| Edge | Dari → Ke | Keterangan |
|:----:|:----------|:-----------|
| e1 | 1 → 2 | — |
| e2 | 2 → 3 | — |
| e3 | 3 → 4 | **T** — validasi gagal, return 422 |
| e4 | 3 → 5 | **Y** — validasi lulus |
| e5 | 5 → 6 | — |
| e6 | 6 → 7 | **ada item** — loop berlanjut |
| e7 | 7 → 6 | **loop** — kembali ke cek kondisi |
| e8 | 6 → 8 | **selesai** — semua item sudah dihitung |
| e9 | 8 → 9 | — |
| e10 | 9 → 10 | — |
| e11 | 4 → 10 | — |

### Gambar Flow Graph

![Flow Graph: store(Request $request)](docs/images/flowgraph_store.png)

### Cyclomatic Complexity

> **CC = E − N + 2P = 11 − 10 + 2(1) = 3**

| Elemen | Nilai |
|:-------|------:|
| Jumlah Node (N) | 10 |
| Jumlah Edge (E) | 11 |
| Jumlah Komponen (P) | 1 |
| **Cyclomatic Complexity** | **3** |

**Jalur Independen:**

| Jalur | Alur Node | Skenario |
|:-----:|:----------|:---------|
| Path 1 | 1 → 2 → 3 → **4** → 10 | Validasi gagal → HTTP 422 |
| Path 2 | 1 → 2 → 3 → 5 → 6 → 8 → 9 → 10 | Items kosong, langsung simpan |
| Path 3 | 1 → 2 → 3 → 5 → 6 → **7 → 6** → 8 → 9 → 10 | Loop kalkulasi tiap item → pesanan berhasil dibuat |

---

## 4. Metode `verifyProof(...)`

### Fungsi
Menerima foto bukti pembayaran dari pelanggan, menjalankan OCR untuk membaca nominal angka, lalu membandingkannya dengan total pesanan. Status pembayaran diperbarui otomatis: `paid` jika cocok, atau `manual_review` jika tidak.

### Kode
```php
public function verifyProof(Request $request, OcrService $ocrService)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'proof'    => 'required|file|image|max:5120',
    ]);

    $order = Order::findOrFail($request->order_id);

    $path = $request->file('proof')->store('payment-proofs', 'public');
    $order->update(['payment_proof' => $path]);

    $imagePath = Storage::disk('public')->path($path);
    $rawText   = $ocrService->extractText($imagePath);

    $extracted = null;
    if ($rawText !== null) {
        if (preg_match('/.../', $rawText, $matches)) {
            // ... ekstrak nominal ...
            $extracted = (int) $amountStr;
        }
    }

    $matched = $extracted !== null && $extracted === (int) $order->total_price;
    $order->update(['payment_status' => $matched ? 'paid' : 'manual_review']);

    return response()->json([
        'success'   => true,
        'matched'   => $matched,
        'extracted' => $extracted,
        'expected'  => (int) $order->total_price,
        'order_id'  => $order->id,
    ]);
}
```

### Daftar Node

| Node | Keterangan |
|:----:|:-----------|
| **1** | START — Menerima request POST `/orders/verify-proof` |
| **2** | Validasi input: `order_id` (harus ada di DB) dan `proof` (file gambar, maks 5MB) |
| **3** | **[Keputusan]** Apakah validasi lulus? |
| **4** | Return HTTP 422 — validasi gagal |
| **5** | `Order::findOrFail($request->order_id)` — ambil data pesanan |
| **6** | Simpan gambar bukti ke storage (`payment-proofs/`) & update `payment_proof` |
| **7** | Jalankan OCR: `$ocrService->extractText($imagePath)` |
| **8** | **[Keputusan]** Apakah OCR berhasil membaca teks? (`$rawText !== null`) |
| **9** | `$extracted = null` — teks tidak terbaca |
| **10** | Ekstrak nominal angka dari teks OCR menggunakan regex |
| **11** | **[Keputusan]** Apakah nominal yang diekstrak sama dengan total pesanan? |
| **12** | Update `payment_status = 'manual_review'` — nominal tidak cocok |
| **13** | Update `payment_status = 'paid'` — nominal cocok, terverifikasi |
| **14** | Return JSON response: `{ success, matched, extracted, expected, order_id }` |
| **15** | END |

### Daftar Edge

| Edge | Dari → Ke | Keterangan |
|:----:|:----------|:-----------|
| e1 | 1 → 2 | — |
| e2 | 2 → 3 | — |
| e3 | 3 → 4 | **T** — validasi gagal |
| e4 | 3 → 5 | **Y** — validasi lulus |
| e5 | 5 → 6 | — |
| e6 | 6 → 7 | — |
| e7 | 7 → 8 | — |
| e8 | 8 → 9 | **T** — teks tidak terbaca / `$rawText = null` |
| e9 | 8 → 10 | **Y** — teks berhasil dibaca |
| e10 | 9 → 11 | — |
| e11 | 10 → 11 | — |
| e12 | 11 → 12 | **T** — nominal tidak cocok |
| e13 | 11 → 13 | **Y** — nominal cocok |
| e14 | 12 → 14 | — |
| e15 | 13 → 14 | — |
| e16 | 14 → 15 | — |
| e17 | 4 → 15 | — |

### Gambar Flow Graph

![Flow Graph: verifyProof(...)](docs/images/flowgraph_verifyproof.png)

### Cyclomatic Complexity

> **CC = E − N + 2P = 17 − 15 + 2(1) = 4**

| Elemen | Nilai |
|:-------|------:|
| Jumlah Node (N) | 15 |
| Jumlah Edge (E) | 17 |
| Jumlah Komponen (P) | 1 |
| **Cyclomatic Complexity** | **4** |

**Jalur Independen:**

| Jalur | Alur Node | Skenario |
|:-----:|:----------|:---------|
| Path 1 | 1 → 2 → 3 → **4** → 15 | Validasi gagal → HTTP 422 |
| Path 2 | 1 → ... → 8 → **9** → 11 → **12** → 14 → 15 | OCR gagal baca → nominal null → `manual_review` |
| Path 3 | 1 → ... → 8 → 10 → 11 → **12** → 14 → 15 | OCR baca teks tapi nominal tidak cocok → `manual_review` |
| Path 4 | 1 → ... → 8 → 10 → 11 → **13** → 14 → 15 | OCR cocok → `paid` |

---

## 5. Ringkasan Kompleksitas

| No | Metode | Node (N) | Edge (E) | CC | Interpretasi |
|:--:|:-------|:--------:|:--------:|:--:|:-------------|
| 1 | `index($table)` | 9 | 9 | **2** | Rendah — mudah diuji |
| 2 | `store(Request $request)` | 10 | 11 | **3** | Rendah — mudah diuji |
| 3 | `verifyProof(...)` | 15 | 17 | **4** | Rendah — mudah diuji |

> **Panduan Cyclomatic Complexity (CC):**
> - CC 1–5 → Sederhana, risiko rendah ✅
> - CC 6–10 → Sedang, perlu beberapa kasus uji ⚠️
> - CC > 10 → Kompleks, risiko tinggi ❌

**Rumus yang digunakan:**
```
CC = E − N + 2P
```
Di mana: **E** = jumlah edge, **N** = jumlah node, **P** = jumlah komponen terhubung (= 1)
