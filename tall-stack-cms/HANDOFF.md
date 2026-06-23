# HANDOFF.md — Jembatan Claude ↔ Gemini
**CMS Website Pemerintah · TALL Stack · Laravel 12**

> **Cara pakai:**
> Saat Claude mendekati limit → ketik `/handoff` → Claude isi file ini → paste ke Gemini bersama GEMINI.md + DESIGN-SYSTEM.md
> Gemini akan langsung tahu persis di mana Anda berhenti dan melanjutkan dengan standar yang sama.

---

## 📋 STATUS PROYEK SAAT INI

```
Nama Proyek    : CMS Progres Kaltim (Kaltim Kece)
Instansi       : Kaltim Kece
Fase           : Development — Settings selesai, Frontend sudah ada, siap fitur lanjutan
Terakhir update: 24 April 2026
Dikerjakan oleh: Claude (Antigravity)
```

---

## 🎨 DESIGN SYSTEM YANG SUDAH DISEPAKATI
> Bagian ini adalah "kontrak desain" — penerima WAJIB mengikuti ini tanpa mengubah apapun.

```
Stack CSS    : Tailwind CSS v4 (menggunakan @theme di app.css)
Preset       : Tema Gelap CMS (Kaltim Kece)

Warna (dari @theme di app.css):
  --color-primary        : #1E3A5F
  --color-primary-light  : #2952A3
  --color-primary-dark   : #152844
  --color-secondary      : #C8973A
  --color-accent         : #E63946
  --color-cms-bg         : #0F172A
  --color-cms-sidebar    : #0D1526
  --color-cms-surface    : #1E293B
  --color-cms-surface-2  : #263348

Font:
  Display (judul) : Plus Jakarta Sans
  Body (teks)     : Inter

Komponen Utama:
  .btn-primary, .btn-secondary, .btn-ghost, .btn-danger
  .cms-card, .cms-input, .cms-table
  .nav-item, .nav-item.active, .nav-group-label
  .badge-primary, .badge-success, .badge-warning, .badge-danger

Catatan UI: Halaman-halaman baru menggunakan inline custom CSS scoped per
komponen (lihat categories/index.blade.php sebagai referensi gaya).
```

---

## ✅ HALAMAN & KOMPONEN YANG SUDAH SELESAI

| Halaman / Komponen | File | Status | Catatan |
|---|---|---|---|
| CSS & Design System | `resources/css/app.css` | ✅ Selesai | @theme lengkap, semua komponen CMS |
| Layout Utama CMS | `resources/views/layouts/cms.blade.php` | ✅ Selesai | Sidebar Alpine.js, Topbar, Responsive |
| Layout Frontend | `resources/views/components/layouts/frontend.blade.php` | ✅ Selesai | Navbar, footer frontend publik |
| Dashboard | `app/Livewire/Cms/Dashboard/Index.php` | ✅ Selesai | Stat cards, welcome section |
| Media Library | `app/Livewire/Cms/Media/Index.php` | ✅ Selesai | Upload, folder, watermark, galleries |
| Kandela List | `app/Livewire/Cms/Kandela/KandelaList.php` | ✅ Selesai | Search, sort, select-all, delete |
| Kandela Form | `app/Livewire/Cms/Kandela/KandelaForm.php` | ✅ Selesai | Block editor (cover/lead/markdown/html/image/credit/ads) |
| Posts List | `app/Livewire/Cms/Posts/Index.php` | ✅ Selesai | Filter by type (posts/kandela) |
| Posts Form | `app/Livewire/Cms/Posts/Form.php` | ✅ Selesai | Block editor + image upload to Media Library |
| Categories | `app/Livewire/Cms/Categories/Index.php` | ✅ Selesai | Modal CRUD, parent-child, is_menu, SEO |
| Visitor Tracking | `app/Livewire/Cms/Visitors/Index.php` | ✅ Selesai | Log tracking dengan middleware |
| Visitor Show | `app/Livewire/Cms/Visitors/Show.php` | ✅ Selesai | Detail per halaman |
| Settings → General | `app/Livewire/Cms/Settings/General.php` | ✅ Selesai | Form site_settings key-value |
| Settings → Watermark | `app/Livewire/Cms/Settings/Watermark.php` | ✅ Selesai | WatermarkService + canvas generator |
| Settings → Pages | `app/Livewire/Cms/Settings/Pages/Index.php` | ✅ Selesai | CRUD halaman statis |
| Settings → Pages Form | `app/Livewire/Cms/Settings/Pages/Form.php` | ✅ Selesai | Cover image, SEO, TinyMCE |
| Settings → Users | `app/Livewire/Cms/Settings/Users.php` | ✅ Selesai | Manajemen user |
| Settings → Ads | `app/Livewire/Cms/Settings/Ads.php` | ✅ Selesai | CRUD iklan, is_active, start/end date |
| **Settings → Navigations** | `app/Livewire/Cms/Settings/Navigations/Index.php` | ✅ **BARU** | List navigations |
| **Settings → Navigations Form** | `app/Livewire/Cms/Settings/Navigations/Form.php` | ✅ **BARU** | Edit nav + items CRUD + reorder ↑↓ |
| Routing CMS | `routes/web.php` | ✅ Selesai | Semua route grup cms. terdaftar |
| Frontend Home | `resources/views/frontend/beranda.blade.php` | ✅ Selesai | Halaman beranda publik |
| Frontend Kandela Detail | `resources/views/frontend/kandela-detail.blade.php` | ✅ Selesai | Detail artikel Kandela |
| Frontend Post Detail | via `FrontendController@show` | ✅ Selesai | Detail artikel biasa |
| Sitemap | `app/Http/Controllers/SitemapController.php` | ✅ Selesai | sitemap.xml + news-sitemap.xml |

---

## 🗄️ SKEMA DATABASE SAAT INI

### Tabel yang sudah ada (migrations sudah dibuat & dijalankan):

```
users                    ← default Laravel + Breeze + kolom role
cache / jobs             ← default Laravel
media                    ← Media Library (dengan parent_id untuk folder)
categories               ← Kategori artikel (parent_id, is_menu, SEO fields)
posts                    ← Posts & Kandela (type: artikel/kandela/video/infografik)
post_blocks              ← Blok konten per post (JSON data)
visitor_pages            ← Halaman yang ditrack per site
visitor_logs             ← Log kunjungan (dispatched via queue)
ads                      ← Manajemen iklan (is_active, start_date, end_date)
settings                 ← Site settings (key-value, group)
pages                    ← Halaman statis (is_published, cover_image, SEO)
navigations              ← Navigasi menu (name, slug, description, meta json)       ← BARU
navigation_items         ← Item per navigasi (parent self-ref, polymorphic, order)   ← BARU
```

### Model yang sudah ada:
```
App\Models\Post            ← HasMany(PostBlock), BelongsTo(Category), BelongsTo(User)
App\Models\PostBlock       ← BelongsTo(Post), field: type, order, data (json)
App\Models\Category        ← HasMany(Category as children), HasMany(Post)
App\Models\Media           ← Media library dengan watermark support
App\Models\Ad              ← scopeRunning(), isRunning(), getImageUrlAttribute()
App\Models\Page            ← BelongsTo(User as author), getUrlAttribute()
App\Models\Setting         ← key-value store
App\Models\Navigation      ← HasMany(NavigationItem), topLevelItems()               ← BARU
App\Models\NavigationItem  ← BelongsTo(Navigation), parent/children self-ref,
                             MorphTo(linkable), getResolvedUrlAttribute()            ← BARU
```

---

## 🔄 PEKERJAAN YANG BELUM SELESAI / STUB

### Routes yang masih stub:
```php
Route::get('/authors', ...)           → cms.authors          ← STUB
Route::get('/settings/profile', ...)  → cms.settings.profile ← STUB
```

### Fitur yang belum diimplementasikan:
1. **Halaman Authors** — User management / penulis (masih stub closure)
2. **Halaman Settings → Profile** — Form edit profil user yang sedang login
3. **Navigations → Konsumsi di Frontend** — `layouts/frontend.blade.php` navbar masih hardcoded. Perlu baca `Navigation::where('slug','main')->first()->topLevelItems` di layout atau FrontendController.
4. **Visitor Analytics** — Chart/grafik tren pengunjung belum ada (candidate: Chart.js atau ApexCharts)
5. **Kandela/Post: image block ↔ Media Library** — Blok tipe `image` menyimpan path tapi belum terhubung ke modal picker Media Library

---

## 📐 POLA KODE YANG SUDAH DIPAKAI

### Livewire Pattern
```php
// Render dengan layout CMS
public function render()
{
    return view('livewire.cms.settings.navigations.index')
        ->layout('layouts.cms', [
            'title'      => 'Navigations',
            'breadcrumb' => 'Settings / Navigations',
        ]);
}

// Computed property (auto-cached) — selalu unset setelah mutasi
#[Computed]
public function navigations() { return Navigation::query()->paginate(); }

unset($this->navigations); // paksa refresh
```

### Navigation Item Types
```php
// navigation_items.type enum:
'link'     → URL bebas (manual input)
'category' → linkable = App\Models\Category   → URL: /kategori/{slug}
'page'     → linkable = App\Models\Page        → URL: /{slug}
'post'     → linkable = App\Models\Post        → URL: /{slug}
```

### Post Model — WAJIB DIINGAT
```php
// ❌ SALAH — kolom 'status' TIDAK ADA di tabel posts
Post::where('status', 'published')->get();

// ✅ BENAR — gunakan is_published (boolean)
Post::where('is_published', true)->get();
```

---

## ⚠️ MASALAH & KEPUTUSAN PENTING

1. **Tailwind v4** — Sepenuhnya tanpa `tailwind.config.js`. Semua `@theme` di `app.css`.
2. **Livewire v3** — Gunakan `#[Computed]`, `#[On]`, `#[Url]`, `wire:model.blur` (bukan `.lazy`).
3. **Post status** — Tabel `posts` pakai `is_published` (boolean). **Tidak ada kolom `status`.**
4. **File Upload** — `WithFileUploads` + `store('media', 'public')`.
5. **Storage symlink** — Windows/Laragon: ada fallback route `/storage/{path}` di `web.php`.
6. **Queue** — Visitor logs → queue `visitors`. Butuh `php artisan queue:work --queue=visitors`.
7. **Navigation reorder** — Tombol ↑↓, bukan drag-and-drop.
8. **Navigation polymorphic** — `linkable_type` menyimpan full class name (`App\Models\Category`, dll).

---

## 📝 INSTRUKSI KHUSUS UNTUK PENERIMA

1. **Konfirmasi pemahaman** — Baca DESIGN-SYSTEM.md untuk warna `.cms-*` dan komponen CSS
2. **Jangan ubah design system** — Kelas dan variabel CSS di `app.css` sudah settled
3. **File referensi terbaik** untuk meniru pola:
   - List page → `navigations/index.blade.php`
   - Form page dengan modal → `navigations/form.blade.php`
   - Livewire logic → `app/Livewire/Cms/Settings/Navigations/Form.php`
4. **Pekerjaan yang paling perlu dilanjutkan** (prioritas urutan):
   1. Navbar frontend dinamis dari tabel `navigations` (slug: `main`) → `layouts/frontend.blade.php`
   2. Implementasi **Authors** → `/cms/authors` (CRUD user/penulis, masih stub)
   3. **Settings → Profile** → `/cms/settings/profile` (form edit profil user yang login)
   4. **Visitor Analytics** — grafik tren pengunjung (Chart.js atau ApexCharts)
   5. **Image Block ↔ Media Library** — blok `image` di block editor belum terhubung ke modal picker
