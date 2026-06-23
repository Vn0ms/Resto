# tasks/lessons.md — Database Pelajaran dari Error

> File ini dikelola otomatis oleh Claude setiap kali `/debug` berhasil memecahkan masalah.
> **Jangan hapus entri lama** — ini adalah memori kolektif proyek kita.

---

## Cara Membaca File Ini
- Gunakan **Tag** untuk cari cepat: `#livewire` `#blade` `#alpine` `#query` `#validasi` `#vite` `#tailwind-v4` `#auth` `#upload` `#cms`
- Entri terbaru ada di **paling atas**
- Setiap entri punya status: ✅ Selesai | ⚠️ Perlu Monitor

---

## Entri Pelajaran

---
## 2026-04-21 — `Unknown column 'status'` di tabel posts
**Status**: ✅ Selesai
**Tag**: #query #model #posts

- **Konteks**: Komponen `Navigations/Form.php` saat memuat dropdown "Link To" untuk tipe `post`
- **Gejala**: `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'status' in 'where clause'`
- **Penyebab**: Tabel `posts` proyek ini menggunakan kolom `is_published` (boolean), **bukan** kolom `status` (string). Asumsi salah karena CLAUDE.md mendokumentasikan kolom `status` untuk tabel `articles` (template generik), bukan untuk tabel `posts` aktual proyek ini.
- **Solusi**:
  ```php
  // ❌ SALAH
  Post::where('status', 'published')->get();

  // ✅ BENAR (sesuai migration 2026_04_06_164305_create_posts_table.php)
  Post::where('is_published', true)->get();
  ```
- **Pencegahan**: Sebelum menulis query, selalu cek migration aktual di `database/migrations/` untuk memverifikasi nama kolom yang tepat. Jangan assume dari dokumentasi generik.

---


## Template untuk Claude (salin saat menambah entri baru):

```markdown
---
## [YYYY-MM-DD] — [Judul Error Singkat]
**Status**: ✅ Selesai
**Tag**: #[tag1] #[tag2]

- **Konteks**: [Di komponen/fitur/halaman apa error ini terjadi?]
- **Gejala**: [Pesan error atau perilaku yang terlihat oleh user]
- **Penyebab**: [Root cause sebenarnya — bukan hanya gejala]
- **Solusi**:
  ```php/html/js
  [kode solusinya di sini]
  ```
- **Pencegahan**: [Apa yang harus selalu dilakukan/dihindari agar ini tidak terulang?]
---
```

---

## Pola Error Umum TALL Stack — Pre-loaded Knowledge

### #tailwind-v4 — Class tidak aktif / styling tidak muncul
**Konteks**: Setelah migrasi ke Tailwind v4
**Penyebab**: Masih pakai `tailwind.config.js` atau `@tailwind` directives
**Solusi**:
```css
/* Ganti ini: */
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Dengan ini: */
@import "tailwindcss";

/* Dan pindah konfigurasi warna ke @theme: */
@theme {
  --color-primary: #1E3A5F;
}
```

### #tailwind-v4 — Custom color tidak terbaca
**Penyebab**: Masih definisikan di `tailwind.config.js` yang sudah tidak ada
**Solusi**: Pindahkan semua custom color ke `@theme {}` di `app.css`
```css
@theme {
  --color-primary: #1E3A5F;
  /* lalu pakai: bg-primary, text-primary, dll. */
}
```

### #vite — Plugin Tailwind error di vite.config.js
**Penyebab**: Tailwind v4 tidak lagi pakai `@tailwindcss/postcss`, pakai plugin Vite langsung
**Solusi**:
```js
// vite.config.js
import tailwindcss from '@tailwindcss/vite'  // ← import ini
export default defineConfig({
    plugins: [
        laravel({ ... }),
        tailwindcss(),  // ← tambah ini
    ],
})
// Hapus postcss.config.js jika ada
```

### #livewire — Property tidak tersimpan (Livewire v3)
**Penyebab**: Lupa tambahkan nama property ke `$fillable` di Model
**Solusi**: Cek `protected $fillable` di Model terkait

### #livewire — `wire:model.lazy` tidak ada di v3
**Penyebab**: Breaking change Livewire v3 — `.lazy` diganti `.blur`
**Solusi**: Ganti `wire:model.lazy` dengan `wire:model.blur`
```html
<!-- v2: -->
<input wire:model.lazy="title">
<!-- v3: -->
<input wire:model.blur="title">
```

### #livewire — Computed property tidak update
**Penyebab**: Di Livewire v3, computed property di-cache. Perlu di-unset untuk refresh.
**Solusi**:
```php
#[Computed]
public function articles() { ... }

// Untuk refresh computed:
unset($this->articles);
```

### #livewire — Event listener tidak jalan (v3)
**Penyebab**: Livewire v3 pakai attribute #[On] bukan listener array
**Solusi**:
```php
// ❌ v2:
protected $listeners = ['article-deleted' => 'refreshList'];

// ✅ v3:
#[On('article-deleted')]
public function refreshList(): void { ... }
```

### #query — Data relasi tidak muncul (N+1)
**Penyebab**: Tidak menggunakan `with()` saat query
**Solusi**: `Article::with(['author', 'category', 'tags'])->get()`

### #auth — Role tidak terbaca di middleware
**Penyebab**: Belum publish config Spatie Permission atau belum clear cache
**Solusi**:
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan optimize:clear
php artisan migrate
```

### #upload — File upload Livewire gagal (max size)
**Penyebab**: PHP `upload_max_filesize` atau `post_max_size` terlalu kecil, atau Livewire upload timeout
**Solusi**:
```php
// config/livewire.php
'temporary_file_upload' => [
    'disk'         => 'local',
    'rules'        => ['required', 'file', 'max:10240'],  // 10MB
    'directory'    => 'livewire-tmp',
    'middleware'   => 'throttle:60,1',
    'preview_mimes' => ['png', 'gif', 'bmp', 'svg', 'wav', 'mp4', ...],
    'max_upload_time' => 5,   // menit
],
```
