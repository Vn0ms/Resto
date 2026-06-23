# TALL Stack CMS System — Website Pemerintah
**Versi 3.0 · Laravel 12 · Livewire 3 · Tailwind CSS v4 · Alpine.js v3**

---

## 📁 Isi Paket Ini

```
tall-stack-cms/
├── CLAUDE.md           ← Lampirkan ke Claude di setiap sesi (aturan coding)
├── GEMINI.md           ← Lampirkan ke Gemini di setiap sesi (aturan desain)
├── DESIGN-SYSTEM.md    ← Lampirkan ke Claude & Gemini (palet warna, komponen)
├── CMS-SCHEMA.md       ← Lampirkan ke Claude (struktur database)
├── HANDOFF.md          ← Diisi Claude saat handoff ke Gemini
├── README.md           ← File ini
└── tasks/
    ├── lessons.md      ← Error & pelajaran (otomatis diisi Claude)
    └── progress.md     ← Progres proyek antar sesi
```

---

## 🚀 Cara Pakai

### Memulai Sesi Claude
Lampirkan file-file ini ke Claude:
1. **Wajib**: `CLAUDE.md` + `DESIGN-SYSTEM.md`
2. **Opsional tapi direkomendasikan**: `CMS-SCHEMA.md` + `tasks/progress.md`
3. Jika lanjut dari Gemini: tambahkan `HANDOFF.md`

Lalu ketik: *"Saya ingin melanjutkan proyek CMS. Baca semua file yang dilampirkan."*

### Memulai Sesi Gemini
Lampirkan file-file ini ke Gemini:
1. **Wajib**: `GEMINI.md` + `DESIGN-SYSTEM.md`
2. Jika lanjut dari Claude: tambahkan `HANDOFF.md`

### Pindah dari Claude ke Gemini
1. Ketik `/handoff` di Claude
2. Claude akan mengisi `HANDOFF.md`
3. Copy isi `HANDOFF.md` yang sudah diisi
4. Buka Gemini, lampirkan `GEMINI.md` + `DESIGN-SYSTEM.md` + `HANDOFF.md`

---

## 📌 Perubahan Besar vs Versi Lama

| Aspek | Versi Lama | Versi Baru (3.0) |
|---|---|---|
| Laravel | 11 | **12** |
| Tailwind | v3 (`tailwind.config.js`) | **v4 (`@theme` di CSS)** |
| Livewire props | `$listeners`, `$rules` | **`#[On]`, `#[Validate]`** |
| Computed | Method biasa | **`#[Computed]` attribute** |
| `.lazy` modifier | `wire:model.lazy` | **`wire:model.blur`** |
| Tailwind import | `@tailwind base/components/utils` | **`@import "tailwindcss"`** |
| Plugin build | PostCSS + tailwindcss | **`@tailwindcss/vite`** |
| CMS | Tidak ada | **✅ Artikel, Halaman, Media, User & Role** |
| Auth Role | Manual | **Spatie Laravel Permission** |
| Schema doc | Tidak ada | **`CMS-SCHEMA.md`** |

---

## ⚡ Quick Start Commands

```bash
# Setup proyek baru
composer create-project laravel/laravel nama-proyek
cd nama-proyek
composer require livewire/livewire
composer require laravel/breeze --dev
php artisan breeze:install livewire
npm install tailwindcss @tailwindcss/vite
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
php artisan storage:link
npm run dev
```
