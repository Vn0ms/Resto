# tasks/progress.md — Pelacak Progres Proyek CMS

> Gunakan file ini untuk menyimpan konteks sebelum `/handoff` atau menutup sesi.
> Saat mulai sesi baru, minta Claude: "Baca tasks/progress.md dan lanjutkan."

---

## Status Proyek
**Proyek**        : CMS Progres Kaltim (Kaltim Kece)
**Terakhir update**: 2026-04-24
**Fase saat ini** : Development — Settings selesai, siap lanjutkan fitur Authors, Profile, dan integrasi Frontend

---

## Fitur Selesai ✅

### Core & Auth
- [x] Layout CMS (sidebar, topbar, Alpine.js collapse)
- [x] Auth (login, logout, middleware)
- [x] Dashboard dengan stat cards

### Konten
- [x] Kandela List + Form (block-based editor: cover/lead/markdown/html/image/credit/ads)
- [x] Posts List + Form (block-based editor, sama dengan Kandela)
- [x] Categories CRUD (modal, hierarki parent-child, is_menu toggle, SEO fields)
- [x] Media Library (upload, folder, watermark)

### Settings
- [x] Settings → General (site_settings key-value)
- [x] Settings → Watermark (WatermarkService + canvas generator)
- [x] Settings → Pages (CRUD halaman statis, cover image, SEO)
- [x] Settings → Users (manajemen user)
- [x] Settings → Ads (manajemen iklan, is_active, start/end date)
- [x] Settings → Navigations ← **BARU (sesi ini)**

### Visitor Tracking
- [x] Visitor Tracking Index (log kunjungan + filter)
- [x] Visitor Show (detail per halaman)

### Frontend Publik
- [x] Home (beranda)
- [x] Listing artikel per kategori
- [x] Detail artikel / post
- [x] Detail Kandela
- [x] Sitemap.xml + news-sitemap.xml

---

## Fitur Navigations (selesai sesi ini) 🆕

**Tabel baru:**
- `navigations` — name, slug, description, meta (json)
- `navigation_items` — navigation_id, parent_id (self-ref), type (link/category/page/post),
  linkable_type + linkable_id (polymorphic), label, url, target, description, meta, order

**File baru:**
- `app/Models/Navigation.php`
- `app/Models/NavigationItem.php`
- `app/Livewire/Cms/Settings/Navigations/Index.php`
- `app/Livewire/Cms/Settings/Navigations/Form.php`
- `resources/views/livewire/cms/settings/navigations/index.blade.php`
- `resources/views/livewire/cms/settings/navigations/form.blade.php`

**Routes:** `/cms/settings/navigations`, `/create`, `/{navigation}/edit`

**Bug yang diperbaiki sesi ini:**
- `Post::where('status', ...)` → `Post::where('is_published', true)` — tabel `posts` tidak punya kolom `status`, gunakan `is_published` (boolean)

---

## Sedang Dikerjakan 🔄
_(kosong — sesi 2026-04-24 hanya `/init` + `/focus` + `/handoff`, tidak ada kode baru)_

---

## Antrian Berikutnya 📋

1. **Frontend Navbar Dinamis** — `layouts/frontend.blade.php` navbar masih hardcoded; perlu konsumsi `Navigation::where('slug','main')->first()->topLevelItems()` di layout atau FrontendController
2. **Authors** — halaman `/cms/authors` masih stub closure, perlu CRUD user/penulis (list, create, edit, delete, role)
3. **Settings → Profile** — halaman `/cms/settings/profile` masih stub; form edit profil user yang sedang login (nama, email, password, avatar)
4. **Visitor Analytics** — grafik/chart tren pengunjung harian/mingguan (kandidat: Chart.js atau ApexCharts)
5. **Image Block ↔ Media Library** — blok tipe `image` di block editor simpan path tapi belum terhubung ke modal picker Media Library

---

## Keputusan Arsitektur 🏗️
- **CSS**: Tailwind v4 — semua custom di `@theme {}`, tanpa `tailwind.config.js`
- **Livewire**: v3 — pakai `#[Computed]`, `#[On]`, `wire:model.blur`
- **Rich Text**: TinyMCE (sudah terpasang via `<x-tinymce>` component)
- **Storage**: public disk lokal; ada fallback route `/storage/{path}` untuk Windows/Laragon
- **Navigation Items**: Reorder via tombol ↑↓ (bukan drag-and-drop)
- **Navigation Items type post**: filter `is_published = true` (bukan kolom `status`)
- **Queue**: Visitor logs di-dispatch ke queue `visitors` (butuh `php artisan queue:work --queue=visitors`)

---

## Catatan Pelajaran 📝
_(error dan pelajaran yang sudah terjadi — lihat tasks/lessons.md untuk detail)_
