# DESIGN-SYSTEM.md — Kontrak Desain CMS Pemerintah
**Sumber Kebenaran Tunggal untuk Seluruh Desain**
**Stack: Tailwind CSS v4 (gunakan @theme, BUKAN tailwind.config.js)**

> File ini dibaca oleh **Claude DAN Gemini**.
> Jika ada konflik desain antara CLAUDE.md atau GEMINI.md dengan file ini — **file ini yang menang**.

---

## 📋 STATUS FILE INI

```
Status       : [x] Terisi — proyek aktif, ikuti semua yang ada di bawah
Preset       : Government Clean (Website Pemerintah/Instansi)
Terisi oleh  : Claude
Terakhir update: [isi tanggal saat /init]
```

---

## 🎨 IDENTITAS VISUAL PROYEK

```
Nama Proyek  : [isi saat /init]
Instansi     : [nama instansi/lembaga]
Jenis        : Pemerintah / Instansi
Nuansa       : Formal-Modern — terpercaya, bersih, profesional
Target User  : Warga umum (frontend) · Staf instansi (CMS admin)
Target Device: 65% mobile (frontend) · 70% laptop (CMS admin)
Aksesibilitas: WCAG 2.1 AA minimum
```

---

## 🎨 PALET WARNA (Tailwind v4 — @theme)

> Salin persis ke `resources/css/app.css` dalam blok `@theme {}`.
> **Tidak boleh ada hex lain** di seluruh proyek selain yang didaftarkan di sini.

```css
/* resources/css/app.css */
@import "tailwindcss";

@theme {
  /* === WARNA UTAMA === */
  --color-primary:       #1E3A5F;   /* Biru navy — tombol utama, sidebar, heading */
  --color-primary-light: #2952A3;   /* Biru terang — hover state */
  --color-primary-dark:  #152844;   /* Biru gelap — active state */
  --color-secondary:     #C8973A;   /* Emas — aksen resmi, badge penting */
  --color-accent:        #E63946;   /* Merah — CTA penting, notifikasi bahaya */

  /* === BACKGROUND === */
  --color-surface:       #F8FAFC;   /* Background halaman utama */
  --color-surface-2:     #EEF2F7;   /* Background section bergantian / tabel header */
  --color-surface-dark:  #1A2332;   /* Background sidebar CMS */

  /* === TEKS === */
  --color-text-main:     #1A2332;   /* Heading & teks utama */
  --color-text-muted:    #64748B;   /* Teks sekunder, caption, placeholder */
  --color-text-inverse:  #FFFFFF;   /* Teks di atas background gelap */

  /* === STATUS === */
  --color-success:       #16A34A;   /* Status berhasil, published */
  --color-warning:       #D97706;   /* Status peringatan, draft */
  --color-danger:        #DC2626;   /* Status bahaya, hapus */
  --color-info:          #0284C7;   /* Status informasi */

  /* === UI === */
  --color-border:        #CBD5E1;   /* Garis border default */
  --color-border-focus:  #1E3A5F;   /* Border saat focus */

  /* === FONT === */
  --font-display: "Plus Jakarta Sans", sans-serif;   /* h1, h2, tagline */
  --font-body:    "Inter", sans-serif;               /* p, label, input, tabel */

  /* === RADIUS === */
  --radius-sm:   0.375rem;   /* 6px  — input, badge kecil */
  --radius-btn:  0.5rem;     /* 8px  — tombol */
  --radius-card: 0.75rem;    /* 12px — card, panel */
  --radius-lg:   1rem;       /* 16px — modal, popup besar */

  /* === SHADOW === */
  --shadow-card: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
  --shadow-elevated: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
}
```

**Google Fonts CDN (paste di `<head>` layouts):**
```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
```

---

## ✍️ TIPOGRAFI

```
Font Display : Plus Jakarta Sans — h1, h2, h3, tagline besar
Font Body    : Inter — p, li, label, input, tabel, caption
```

**Skala ukuran wajib — tidak boleh improvisasi:**

```
=== FRONTEND PUBLIK ===
h1 hero       : text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight font-display
h1 halaman    : text-3xl md:text-4xl font-bold font-display
h2 section    : text-2xl md:text-3xl font-bold font-display
h3 card       : text-xl font-semibold font-display
body besar    : text-lg text-text-muted leading-relaxed
body normal   : text-base text-text-muted leading-relaxed
caption       : text-sm text-text-muted
label section : text-xs font-semibold text-primary uppercase tracking-widest

=== CMS ADMIN ===
page title    : text-2xl font-bold text-text-main font-display
section title : text-lg font-semibold text-text-main
table header  : text-xs font-semibold text-text-muted uppercase tracking-wider
table cell    : text-sm text-text-main
label form    : text-sm font-medium text-text-main
help text     : text-xs text-text-muted
```

---

## 📐 SPACING & LAYOUT

```
=== FRONTEND PUBLIK ===
Container     : max-w-7xl mx-auto px-4 sm:px-6 lg:px-8
Section norm  : py-16 md:py-24
Section feat  : py-24 md:py-32
Card padding  : p-6 md:p-8
Grid gap      : gap-4 md:gap-6 lg:gap-8

=== CMS ADMIN ===
Page padding  : p-6
Card padding  : p-4 md:p-6
Table cell    : px-4 py-3
Section gap   : space-y-6
Sidebar width : w-64 (expanded) · w-16 (collapsed)
Topbar height : h-16
```

---

## 🧩 KOMPONEN STANDAR

> Pola ini wajib dipakai di seluruh proyek. Definisikan di `@layer components`.

```css
/* resources/css/app.css — dalam @layer components */
@layer components {

  /* ===== TOMBOL ===== */
  .btn-primary {
    @apply bg-primary text-white px-5 py-2.5 rounded-btn font-medium text-sm
           hover:bg-primary-light active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed
           transition-all duration-200 inline-flex items-center gap-2 cursor-pointer;
  }

  .btn-secondary {
    @apply border-2 border-primary text-primary px-5 py-2.5 rounded-btn font-medium text-sm
           hover:bg-primary hover:text-white transition-all duration-200
           inline-flex items-center gap-2 cursor-pointer;
  }

  .btn-danger {
    @apply bg-danger text-white px-5 py-2.5 rounded-btn font-medium text-sm
           hover:bg-danger/90 active:scale-95 disabled:opacity-50
           transition-all duration-200 inline-flex items-center gap-2 cursor-pointer;
  }

  .btn-ghost {
    @apply text-text-muted px-4 py-2 rounded-btn font-medium text-sm
           hover:bg-surface-2 hover:text-text-main transition-all duration-200
           inline-flex items-center gap-2 cursor-pointer;
  }

  /* ===== CARD ===== */
  .card {
    @apply bg-white rounded-card border border-border shadow-card
           transition-shadow duration-200;
  }

  .card-hover {
    @apply card hover:shadow-elevated;
  }

  /* ===== FORM ===== */
  .input-field {
    @apply w-full border border-border rounded-sm px-4 py-2.5
           text-sm text-text-main placeholder-text-muted bg-white
           focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
           disabled:bg-surface-2 disabled:cursor-not-allowed
           transition-all duration-200;
  }

  .select-field {
    @apply input-field appearance-none cursor-pointer;
  }

  .textarea-field {
    @apply input-field resize-y min-h-[120px];
  }

  .form-label {
    @apply block text-sm font-medium text-text-main mb-1.5;
  }

  .form-help {
    @apply text-xs text-text-muted mt-1.5;
  }

  .form-error {
    @apply text-xs text-danger mt-1.5;
  }

  /* ===== BADGE ===== */
  .badge {
    @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium;
  }

  .badge-primary { @apply badge bg-primary/10 text-primary; }
  .badge-success { @apply badge bg-success/10 text-success; }
  .badge-warning { @apply badge bg-warning/10 text-warning; }
  .badge-danger  { @apply badge bg-danger/10 text-danger; }
  .badge-info    { @apply badge bg-info/10 text-info; }
  .badge-gold    { @apply badge bg-secondary/10 text-secondary; }

  /* ===== LABEL SECTION (frontend publik) ===== */
  .section-label {
    @apply text-xs font-semibold text-primary uppercase tracking-widest mb-3 block;
  }

  /* ===== ALERT / NOTIFIKASI ===== */
  .alert {
    @apply p-4 rounded-card border text-sm flex items-start gap-3;
  }

  .alert-success { @apply alert bg-success/5 border-success/20 text-success; }
  .alert-warning { @apply alert bg-warning/5 border-warning/20 text-warning; }
  .alert-danger  { @apply alert bg-danger/5  border-danger/20  text-danger; }
  .alert-info    { @apply alert bg-info/5    border-info/20    text-info; }

  /* ===== TABEL CMS ===== */
  .cms-table {
    @apply w-full text-sm;
  }

  .cms-table th {
    @apply px-4 py-3 text-left text-xs font-semibold text-text-muted
           uppercase tracking-wider bg-surface-2;
  }

  .cms-table td {
    @apply px-4 py-3 text-text-main;
  }

  .cms-table tbody tr {
    @apply border-t border-border hover:bg-surface/50 transition-colors;
  }

  /* ===== SIDEBAR NAVIGATION ===== */
  .nav-item {
    @apply flex items-center gap-3 px-3 py-2.5 rounded-btn text-sm font-medium
           text-white/70 hover:text-white hover:bg-white/10 transition-all duration-200;
  }

  .nav-item.active {
    @apply text-white bg-white/20;
  }

  /* ===== STAT CARD (Dashboard) ===== */
  .stat-card {
    @apply card p-6 flex items-start justify-between;
  }
}
```

---

## 🗂️ LAYOUT CMS — STRUKTUR HTML

### Layout Frontend Publik (`layouts/app.blade.php`)
```
header (sticky, bg-white, shadow-sm)
  └── container max-w-7xl
        ├── logo instansi
        ├── nav links (hidden mobile)
        └── hamburger (mobile)
main
  └── slot (konten halaman)
footer (bg-primary text-white)
  └── container max-w-7xl
        ├── col 1: logo + deskripsi instansi
        ├── col 2: menu navigasi
        ├── col 3: kontak & media sosial
        └── copyright bar
```

### Layout CMS Admin (`layouts/cms.blade.php`)
```
div.flex.h-screen (root container)
  ├── aside (sidebar, w-64, bg-surface-dark)
  │     ├── logo instansi
  │     ├── nav-item: Dashboard
  │     ├── nav-item: Artikel
  │     ├── nav-item: Halaman
  │     ├── nav-item: Media
  │     ├── nav-item: Pengguna (admin only)
  │     └── nav-item: Pengaturan (super_admin only)
  └── div.flex-1.overflow-auto
        ├── header (topbar, h-16, bg-white, border-b)
        │     ├── toggle sidebar button
        │     ├── breadcrumb
        │     └── user dropdown (nama + role + logout)
        └── main (p-6)
              └── slot
```

---

## 📋 REGISTRY HALAMAN & KOMPONEN

> Diupdate setiap kali halaman atau komponen selesai dibuat.
> **Cek tabel ini sebelum membuat apapun** — jangan buat ulang yang sudah ada.

### Halaman Frontend Publik
| Nama | File Blade | Status | AI Pembuat | Catatan |
|---|---|---|---|---|
| Home | `views/pages/home.blade.php` | 📋 Antrian | - | Hero + berita terbaru + pengumuman |
| Artikel (list) | `views/pages/articles/index.blade.php` | 📋 Antrian | - | Grid artikel + filter kategori |
| Artikel (detail) | `views/pages/articles/show.blade.php` | 📋 Antrian | - | Full konten + artikel terkait |
| Halaman statis | `views/pages/static-page.blade.php` | 📋 Antrian | - | Template halaman umum |
| Kontak | `views/pages/contact.blade.php` | 📋 Antrian | - | Form kontak + peta |

### Halaman CMS Admin
| Nama | File Livewire | Status | AI Pembuat | Catatan |
|---|---|---|---|---|
| Dashboard | `livewire/cms/dashboard/index.blade.php` | ✅ Selesai | Claude | Welcome card + info card |
| Artikel (list) | `livewire/cms/articles/article-list.blade.php` | ✅ Selesai | Claude | Tabel + filter + search + checkbox |
| Artikel (form) | `livewire/cms/articles/article-form.blade.php` | 📋 Antrian | - | Form buat/edit + rich editor |
| Halaman (list) | `livewire/cms/pages/page-list.blade.php` | 📋 Antrian | - | |
| Halaman (form) | `livewire/cms/pages/page-form.blade.php` | 📋 Antrian | - | |
| Media Library | `livewire/cms/media/index.blade.php` | ✅ Selesai | Claude | Grid + upload area |
| Visitors | `livewire/cms/visitors/index.blade.php` | ✅ Selesai | Claude | Stats + visitor list |
| User (list) | `livewire/cms/users/user-list.blade.php` | 📋 Antrian | - | |
| User (form) | `livewire/cms/users/user-form.blade.php` | 📋 Antrian | - | |

### Blade Components
| Nama | Tag | File | Status | Catatan |
|---|---|---|---|---|
| Navbar Frontend | `<x-frontend.navbar>` | `components/frontend/navbar.blade.php` | 📋 Antrian | |
| Footer Frontend | `<x-frontend.footer>` | `components/frontend/footer.blade.php` | 📋 Antrian | |
| Article Card | `<x-frontend.article-card>` | `components/frontend/article-card.blade.php` | 📋 Antrian | |
| CMS Sidebar | `<x-cms.sidebar>` | `components/cms/sidebar.blade.php` | 📋 Antrian | |
| CMS Topbar | `<x-cms.topbar>` | `components/cms/topbar.blade.php` | 📋 Antrian | |
| Stat Card | `<x-cms.stat-card>` | `components/cms/stat-card.blade.php` | 📋 Antrian | |
| Modal Konfirmasi | `<x-cms.modal-confirm>` | `components/cms/modal-confirm.blade.php` | 📋 Antrian | |
| File Upload | `<x-cms.file-upload>` | `components/cms/file-upload.blade.php` | 📋 Antrian | |

### Livewire Components
| Nama | Class | Status | Catatan |
|---|---|---|---|
| ArticleList | `App\Livewire\Cms\Articles\ArticleList` | ✅ Selesai | |
| ArticleForm | `App\Livewire\Cms\Articles\ArticleForm` | 📋 Antrian | |
| PageList | `App\Livewire\Cms\Pages\PageList` | 📋 Antrian | |
| PageForm | `App\Livewire\Cms\Pages\PageForm` | 📋 Antrian | |
| Media | `App\Livewire\Cms\Media\Index` | ✅ Selesai | |
| Visitors | `App\Livewire\Cms\Visitors\Index` | ✅ Selesai | |
| UserList | `App\Livewire\Cms\Users\UserList` | 📋 Antrian | |
| Dashboard | `App\Livewire\Cms\Dashboard\Index` | ✅ Selesai | |

> Status: 📋 Antrian · 🔄 Dalam pengerjaan · ✅ Selesai · ⚠️ Perlu revisi

---

## 🔒 ATURAN TIDAK BOLEH DILANGGAR

Berlaku untuk Claude DAN Gemini:

- ❌ Hardcode hex di class Tailwind → selalu pakai token CSS var
- ❌ `tailwind.config.js` → sudah tidak ada di v4, gunakan `@theme`
- ❌ `@tailwind base/components/utilities` → ganti `@import "tailwindcss"`
- ❌ Ganti font setelah disepakati tanpa konfirmasi
- ❌ Buat komponen baru jika yang ada di registry bisa dipakai
- ❌ `grid-cols-2` atau lebih di mobile — selalu mulai dari `grid-cols-1`
- ❌ Lorem Ipsum — selalu generate teks relevan konteks pemerintah
- ❌ Form tanpa label yang terhubung (aksesibilitas wajib)
- ❌ Gambar tanpa `alt` text (aksesibilitas wajib)
- ✅ `transition-all duration-200` pada semua elemen interaktif
- ✅ `wire:loading` pada setiap tombol aksi Livewire
- ✅ Rasio kontras WCAG 2.1 AA (4.5:1 untuk teks normal)
- ✅ Test responsivitas: 390px (mobile) · 768px (tablet) · 1366px (laptop kantor)
- ✅ Update registry setiap kali halaman/komponen selesai
