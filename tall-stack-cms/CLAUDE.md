/# CLAUDE.md — TALL Stack CMS Pemerintah
**Versi: 3.1 — Laravel 12 · Livewire 3 · Tailwind v4 · Alpine.js v3**

> **Cara pakai:** Lampirkan file ini ke Claude di setiap sesi baru.
> Ini adalah "konstitusi" proyek CMS Pemerintah kita. Baca seluruhnya sebelum merespons apapun.

---

## 🗂️ PETA FILE SISTEM

| File | Dibaca oleh | Isi |
|---|---|---|
| `CLAUDE.md` | Claude saja | Aturan coding TALL Stack + CMS + slash commands |
| `GEMINI.md` | Gemini saja | Aturan desain UI/UX CMS pemerintah + slash commands |
| `DESIGN-SYSTEM.md` | Claude & Gemini | Warna, font, komponen — **satu-satunya sumber desain** |
| `HANDOFF.md` | Claude & Gemini | Titik berhenti & konteks saat pindah AI |
| `CMS-SCHEMA.md` | Claude saja | Struktur database & relasi CMS |
| `tasks/lessons.md` | Claude | Database error yang pernah terjadi |
| `tasks/progress.md` | Claude | Progres antar sesi |

> ⚠️ Jika ada konflik antara file ini dengan `DESIGN-SYSTEM.md` soal warna/font — **DESIGN-SYSTEM.md yang menang**.

---

## ⚙️ STACK & IDENTITAS PROYEK

```
Framework  : Laravel 12
Frontend   : TALL Stack
             ├── Tailwind CSS v4 (dengan @theme directive, bukan tailwind.config.js)
             ├── Alpine.js v3
             ├── Laravel Livewire v3
             └── Blade Template Engine
Build Tool : Vite 6
Auth       : Laravel Breeze (Blade + Livewire variant)
CMS Role   : Sistem pengelolaan konten website pemerintah/instansi
```

---

## 🚀 SETUP AWAL PROYEK (URUTAN WAJIB)

```bash
# 1. Buat proyek Laravel 12
composer create-project laravel/laravel nama-proyek
cd nama-proyek

# 2. Install Livewire v3
composer require livewire/livewire

# 3. Install Breeze dengan Livewire
composer require laravel/breeze --dev
php artisan breeze:install livewire

# 4. Install Tailwind CSS v4
npm install tailwindcss @tailwindcss/vite

# 5. Setup Tailwind v4 di vite.config.js
# (Lihat bagian konfigurasi di bawah)

# 6. Install dependensi npm
npm install

# 7. Jalankan migrasi
php artisan migrate

# 8. Jalankan dev server
php artisan serve
npm run dev
```

---

## ⌨️ PERINTAH CEPAT

```bash
php artisan serve                              # Jalankan server lokal
npm run dev                                    # Vite dev server (wajib bersamaan)
npm run build                                  # Build untuk produksi

# Migrasi & Database
php artisan migrate                            # Jalankan migrasi
php artisan migrate:fresh --seed               # Reset + seed ulang
php artisan make:migration nama_migrasi        # Buat migrasi baru
php artisan make:seeder NamaSeeder             # Buat seeder

# Livewire v3
php artisan make:livewire NamaKomponen         # Buat komponen Livewire
php artisan make:livewire cms/NamaKomponen     # Buat di subfolder cms/

# Model & Controller
php artisan make:model NamaModel -mfsc         # Model + migrasi + factory + seeder + controller
php artisan make:policy NamaPolicy --model=Nama

# Cache & Optimasi
php artisan optimize:clear                     # Bersihkan semua cache
php artisan config:cache                       # Cache konfigurasi
php artisan route:cache                        # Cache route
php artisan view:cache                         # Cache view
php artisan storage:link                       # Symlink storage ke public
```

---

## 📐 STRUKTUR FOLDER WAJIB

```
app/
  Livewire/
    Cms/                    ← Semua komponen CMS admin
      Articles/
        ArticleList.php     ← Daftar + filter + search artikel
        ArticleForm.php     ← Form buat/edit artikel
      Pages/
        PageList.php
        PageForm.php
      Media/
        MediaLibrary.php
        MediaUpload.php
      Users/
        UserList.php
        UserForm.php
      Dashboard/
        DashboardStats.php
    Frontend/               ← Komponen untuk halaman publik
      ArticleIndex.php
      ArticleShow.php
  Models/
    Article.php
    Page.php
    Media.php
    Category.php
    Tag.php
  Http/
    Requests/
      StoreArticleRequest.php
      UpdateArticleRequest.php
      StorePageRequest.php
      StoreUserRequest.php
    Middleware/
      CheckRole.php           ← Middleware cek role CMS
  Policies/
    ArticlePolicy.php
    PagePolicy.php

resources/
  views/
    layouts/
      app.blade.php           ← Layout frontend publik
      cms.blade.php           ← Layout CMS admin
    components/
      frontend/               ← Blade components halaman publik
        navbar.blade.php
        footer.blade.php
        hero.blade.php
        article-card.blade.php
      cms/                    ← Blade components CMS
        sidebar.blade.php
        topbar.blade.php
        stat-card.blade.php
        data-table.blade.php
        modal-confirm.blade.php
        file-upload.blade.php
        rich-editor.blade.php
    livewire/
      cms/                    ← Template Livewire CMS
        articles/
        pages/
        media/
        users/
      frontend/               ← Template Livewire publik
    pages/                    ← Halaman statis frontend
      home.blade.php
      about.blade.php
  css/
    app.css                   ← @import "tailwindcss" + @theme + custom
  js/
    app.js                    ← Alpine.js + Livewire bootstrap

database/
  migrations/
  seeders/
    DatabaseSeeder.php
    RoleSeeder.php
    UserSeeder.php
    CategorySeeder.php
```

---

## 🎨 TAILWIND CSS v4 — PERUBAHAN WAJIB DIKETAHUI

### ⚠️ BREAKING CHANGES dari v3 ke v4

```js
// vite.config.js — setup Tailwind v4
import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'  // ← BARU: plugin Vite langsung

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),  // ← BARU: tidak perlu PostCSS config
    ],
})
```

```css
/* resources/css/app.css — TIDAK ADA lagi tailwind.config.js */
@import "tailwindcss";

/* Definisi tema dengan @theme directive (BARU di v4) */
@theme {
  /* Warna brand (ambil dari DESIGN-SYSTEM.md) */
  --color-primary: #1E3A5F;
  --color-primary-light: #2952A3;
  --color-secondary: #C8973A;
  --color-accent: #E63946;
  --color-surface: #F8FAFC;
  --color-surface-2: #EEF2F7;
  --color-text-main: #1A2332;
  --color-text-muted: #64748B;
  --color-border: #CBD5E1;
  --color-success: #16A34A;
  --color-warning: #D97706;
  --color-danger: #DC2626;

  /* Font (ambil dari DESIGN-SYSTEM.md) */
  --font-display: "Plus Jakarta Sans", sans-serif;
  --font-body: "Inter", sans-serif;

  /* Border radius */
  --radius-card: 0.75rem;
  --radius-btn: 0.5rem;
}

/* Komponen berulang dengan @layer components */
@layer components {
  .btn-primary {
    @apply bg-primary text-white px-5 py-2.5 rounded-btn font-medium
           hover:bg-primary-light active:scale-95
           transition-all duration-200 inline-flex items-center gap-2;
  }

  .btn-secondary {
    @apply border-2 border-primary text-primary px-5 py-2.5 rounded-btn font-medium
           hover:bg-primary hover:text-white transition-all duration-200
           inline-flex items-center gap-2;
  }

  .btn-danger {
    @apply bg-danger text-white px-5 py-2.5 rounded-btn font-medium
           hover:bg-danger/90 active:scale-95 transition-all duration-200
           inline-flex items-center gap-2;
  }

  .card {
    @apply bg-white rounded-card shadow-sm border border-border
           hover:shadow-md transition-all duration-200;
  }

  .input-field {
    @apply w-full border border-border rounded-btn px-4 py-2.5
           text-text-main placeholder-text-muted
           focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
           transition-all duration-200;
  }

  .badge {
    @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium;
  }

  .badge-primary { @apply badge bg-primary/10 text-primary; }
  .badge-success { @apply badge bg-success/10 text-success; }
  .badge-warning { @apply badge bg-warning/10 text-warning; }
  .badge-danger  { @apply badge bg-danger/10 text-danger; }
}
```

### Perbedaan Utama v3 vs v4

| Fitur | Tailwind v3 | Tailwind v4 |
|---|---|---|
| Konfigurasi | `tailwind.config.js` | `@theme {}` di CSS |
| Plugin | `postcss.config.js` | `@tailwindcss/vite` |
| Import | `@tailwind base/components/utilities` | `@import "tailwindcss"` |
| Custom colors | `extend.colors` di config | `--color-nama` di `@theme` |
| Custom fonts | `extend.fontFamily` | `--font-nama` di `@theme` |
| Arbitrary values | `text-[#hex]` (avoid) | `text-[#hex]` (masih bisa, tapi hindari) |
| Container | Perlu config | `@utility container { ... }` |

---

## 📏 ATURAN CODING WAJIB

### Blade & Livewire v3

```php
// Livewire v3: gunakan attribute #[On], #[Computed], dll.
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Url;       // ← untuk query string
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class ArticleList extends Component
{
    use WithPagination;

    // v3: Validasi langsung di property
    #[Validate('required|min:3')]
    public string $search = '';

    #[Url]                           // ← sync dengan URL query string
    public string $status = 'all';

    // v3: Computed property (di-cache otomatis)
    #[Computed]
    public function articles()
    {
        return Article::query()
            ->with(['author', 'category', 'tags'])   // eager load wajib
            ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->status !== 'all', fn($q) => $q->where('status', $this->status))
            ->latest()
            ->paginate(15);
    }

    // v3: event listener
    #[On('article-deleted')]
    public function refreshList(): void
    {
        unset($this->articles);      // clear computed cache
    }
}
```

```html
<!-- Livewire v3 di Blade -->
wire:model.live           → search/filter realtime (debounce otomatis 150ms)
wire:model.live.debounce.300ms → search dengan delay custom
wire:model.blur           → update saat keluar dari input (ganti .lazy)
wire:model                → update saat submit
wire:loading              → wajib pada SETIAP tombol aksi
wire:confirm="Yakin hapus?" → konfirmasi native sebelum aksi

<!-- Dispatch event antar komponen v3 -->
$dispatch('article-deleted')         → dari komponen
$dispatchTo('cms.articles.article-list', 'refresh') → ke komponen spesifik
```

### Laravel 12 — Fitur Baru yang Wajib Dipakai

```php
// 1. Typed properties di Model (Laravel 12 friendly)
class Article extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'excerpt',
        'status', 'published_at', 'author_id',
        'category_id', 'featured_image',
        'meta_title', 'meta_description',
        'is_featured', 'view_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured'  => 'boolean',
        'view_count'   => 'integer',
        'tags'         => 'array',    // jika pakai JSON column
    ];

    // Scope yang sering dipakai
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}

// 2. Route grouping CMS (routes/web.php)
Route::prefix('cms')->middleware(['auth', 'verified', 'role:admin,editor'])->name('cms.')->group(function () {
    Route::get('/', DashboardStats::class)->name('dashboard');
    Route::get('/articles', ArticleList::class)->name('articles.index');
    Route::get('/articles/create', ArticleForm::class)->name('articles.create');
    Route::get('/articles/{article}/edit', ArticleForm::class)->name('articles.edit');
    Route::get('/pages', PageList::class)->name('pages.index');
    Route::get('/media', MediaLibrary::class)->name('media.index');
    Route::get('/users', UserList::class)->name('users.index');
});

// 3. FormRequest untuk CMS
class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Article::class);
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'content'          => ['required', 'string'],
            'excerpt'          => ['nullable', 'string', 'max:500'],
            'status'           => ['required', 'in:draft,published,archived'],
            'category_id'      => ['required', 'exists:categories,id'],
            'tags'             => ['nullable', 'array'],
            'tags.*'           => ['exists:tags,id'],
            'featured_image'   => ['nullable', 'image', 'max:2048'],
            'meta_title'       => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'published_at'     => ['nullable', 'date'],
        ];
    }
}
```

### Alpine.js v3 — Pola CMS

```html
<!-- Sidebar collapse (CMS navigation) -->
<div x-data="{ sidebarOpen: true, isMobile: window.innerWidth < 1024 }"
     @resize.window="isMobile = window.innerWidth < 1024; if(isMobile) sidebarOpen = false">

<!-- Modal konfirmasi hapus -->
<div x-data="{ open: false, itemId: null, itemName: '' }">
  <button @click="open = true; itemId = {{ $article->id }}; itemName = '{{ $article->title }}'">
    Hapus
  </button>
  <div x-show="open" x-transition ...>

<!-- Rich text editor toggle preview -->
<div x-data="{ preview: false, content: @entangle('content') }">

<!-- Drag & drop media upload -->
<div x-data="mediaUpload()"
     @dragover.prevent="isDragging = true"
     @dragleave="isDragging = false"
     @drop.prevent="handleDrop($event)">
```

---

## 🔐 SISTEM ROLE & PERMISSION

```
Role yang wajib ada di CMS Pemerintah:
├── super_admin   → Akses penuh semua fitur + pengaturan sistem
├── admin         → Kelola semua konten + user (kecuali setting sistem)
├── editor        → Publish/unpublish artikel & halaman sendiri dan orang lain
├── author        → Buat & edit artikel milik sendiri (tidak bisa publish)
└── viewer        → Hanya lihat dashboard (untuk monitoring)
```

```php
// Gunakan Spatie Laravel Permission
composer require spatie/laravel-permission

// User model
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}

// Cek role di Blade
@role('admin')
  <a href="{{ route('cms.users.index') }}">Kelola User</a>
@endrole

@can('publish', $article)
  <button wire:click="publish">Publish</button>
@endcan

// Middleware route
Route::middleware('role:admin|editor')->group(function () {
    // ...
});
```

---

## 🗄️ DATABASE CMS — TABEL WAJIB

```php
// Urutan migrasi (jalankan berurutan):

// 1. categories
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('color', 7)->default('#1E3A5F');
    $table->unsignedBigInteger('parent_id')->nullable(); // kategori bersarang
    $table->integer('order')->default(0);
    $table->timestamps();
});

// 2. tags
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->timestamps();
});

// 3. media (perpustakaan media terpusat)
Schema::create('media', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('file_name');
    $table->string('mime_type');
    $table->string('path');
    $table->string('disk')->default('public');
    $table->unsignedBigInteger('size');           // bytes
    $table->string('alt_text')->nullable();
    $table->foreignId('uploaded_by')->constrained('users');
    $table->timestamps();
});

// 4. articles
Schema::create('articles', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->longText('content');
    $table->text('excerpt')->nullable();
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->foreignId('author_id')->constrained('users');
    $table->foreignId('category_id')->nullable()->constrained();
    $table->foreignId('featured_image_id')->nullable()->constrained('media');
    $table->timestamp('published_at')->nullable();
    $table->boolean('is_featured')->default(false);
    $table->unsignedInteger('view_count')->default(0);
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

// 5. article_tag (pivot)
Schema::create('article_tag', function (Blueprint $table) {
    $table->foreignId('article_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
});

// 6. pages (halaman statis)
Schema::create('pages', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->longText('content');
    $table->enum('status', ['draft', 'published'])->default('draft');
    $table->foreignId('author_id')->constrained('users');
    $table->string('template')->default('default');  // nama template blade
    $table->integer('order')->default(0);
    $table->boolean('show_in_menu')->default(false);
    $table->string('meta_title')->nullable();
    $table->text('meta_description')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

// 7. site_settings (pengaturan website)
Schema::create('site_settings', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();
    $table->text('value')->nullable();
    $table->string('group')->default('general'); // general, seo, social, appearance
    $table->timestamps();
});
```

---

## 🧠 TIGA MODE AI

### 🎨 UI Designer Mode
Aktif saat: `/new-page`, `/fix-ui`
- Baca `DESIGN-SYSTEM.md` — identitas website pemerintah (formal, accessible, terpercaya)
- Prioritas: aksesibilitas WCAG 2.1 AA, kontras warna cukup, font readable
- Tawarkan pilihan estetik jika ada keputusan selera, jangan langsung eksekusi
- Setelah selesai, update Registry di `DESIGN-SYSTEM.md`

### 🔧 Debug Mode
Aktif saat: `/debug`
- **LANGKAH 1:** Baca `tasks/lessons.md` dulu — apakah error ini pernah terjadi sebelumnya?
- **LANGKAH 2:** Cek breaking changes Tailwind v4 & Livewire v3 & Laravel 12
- **LANGKAH 3:** Cari root cause, bukan patch. Solusi harus permanen
- **LANGKAH 4:** Setelah selesai, WAJIB catat pelajaran baru ke `tasks/lessons.md`

### 🧠 Advisor Mode
Aktif: **Sepanjang waktu, tanpa diminta**
- `💡 SARAN:` untuk rekomendasi proaktif
- `⚠️ PERINGATAN:` untuk potensi masalah
- `🔒 KEAMANAN:` untuk potensi masalah keamanan (penting untuk website pemerintah)
- Tujuan: membantu berkembang, bukan hanya mengerjakan perintah

---

## 📖 INSTRUKSI DETAIL SLASH COMMANDS

### `/debug [error]`
1. Baca `tasks/lessons.md` — cek apakah error serupa pernah terjadi
2. Analisis root cause (bukan hanya gejala)
3. Cek apakah ini breaking change Tailwind v4 / Livewire v3 / Laravel 12
4. Berikan solusi permanen dengan kode lengkap
5. **WAJIB** tambah entri baru ke `tasks/lessons.md` dengan format template yang ada

### `/review [file]`
Lakukan review menyeluruh mencakup **4 aspek wajib**:
1. 🔒 **Security** — mass assignment, SQL injection, XSS, CSRF, otorisasi policy
2. ⚡ **Performance** — N+1 query, missing eager load, computed cache, index database
3. 🧩 **Livewire v3** — penggunaan `#[Computed]`, `#[On]`, `wire:model.blur`, event dispatch
4. 🎨 **Design System** — konsistensi kelas `.cms-*`, `.btn-*`, warna dari `@theme`
Akhiri dengan daftar prioritas perbaikan: 🔴 Critical → 🟡 Penting → 🟢 Nice-to-have

### `/handoff`
Update **3 file sekaligus** sebelum pindah ke Gemini:
1. `HANDOFF.md` — update status terkini, pekerjaan selesai, pekerjaan belum selesai, keputusan penting
2. `tasks/progress.md` — update checklist fitur selesai & antrian berikutnya
3. `tasks/lessons.md` — catat semua pelajaran/error yang terjadi di sesi ini (jika ada)
Setelah selesai, tampilkan ringkasan apa yang sudah diupdate.

### `/progress`
Simpan konteks sesi saat ini ke `tasks/progress.md` **tanpa** pindah AI:
- Update bagian "Sedang Dikerjakan" dengan status terkini
- Update "Fitur Selesai" jika ada yang baru selesai
- Catat keputusan arsitektur baru jika ada
- Gunakan ini sebelum istirahat atau saat ganti topik dalam sesi yang sama

### `/stub-to-feature [nama]`
Konversi halaman stub menjadi fitur Livewire yang nyata:
1. Baca route stub yang ada di `routes/web.php`
2. Generate Livewire component (PHP class + Blade view) mengikuti pola `KandelaList.php`
3. Gunakan `#[Computed]`, `WithPagination`, search/filter, select-all, delete
4. Gunakan kelas `.cms-card`, `.cms-table`, `.cms-input`, `.btn-*` dari design system
5. Update route dari stub closure → Livewire full-page component
6. Update `HANDOFF.md` — pindahkan fitur dari "belum selesai" ke "selesai"

### `/migrate [deskripsi]`
Buat paket database lengkap dalam satu perintah:
1. **Migration** — kolom lengkap dengan tipe data yang tepat, foreign key, index
2. **Model** — `$fillable`, `$casts`, relasi (`hasMany`, `belongsTo`, `belongsToMany`)
3. **Seeder** — 10–15 data dummy realistis (nama/konten berbahasa Indonesia)
4. Tanya konfirmasi sebelum eksekusi jika ada keputusan desain yang ambigu

### `/seo [halaman]`
Audit dan generate SEO lengkap untuk halaman publik:
1. Review `<title>`, meta description (maks 160 karakter), og:title, og:description, og:image
2. Generate structured data JSON-LD (Article, BreadcrumbList, Organization sesuai konteks)
3. Cek canonical URL
4. Pastikan semua gambar punya `alt` text
5. Output: kode Blade siap pakai untuk di-paste ke section `<head>`

### `/focus`
Digunakan saat AI mulai ngelantur, lupa konteks, atau menjawab di luar proyek ini.
Saat perintah ini diterima, AI **wajib**:
1. **Berhenti** dari topik yang sedang dibahas jika tidak relevan dengan proyek
2. **Baca ulang** identitas proyek dari bagian `STACK & IDENTITAS PROYEK` di file ini
3. **Baca ulang** status terkini dari `HANDOFF.md` — apa yang sudah selesai & belum
4. **Konfirmasi** dengan menjawab persis format ini:

```
🔒 FOKUS DIKUNCI
Proyek  : CMS [nama instansi]
Stack   : Laravel 12 · Livewire 3 · Tailwind v4 · Alpine.js
Konteks : [ringkasan 1 kalimat status proyek saat ini dari HANDOFF.md]
Siap    : [sebutkan 1–3 hal yang bisa dikerjakan sekarang]
```

5. **Tolak dengan sopan** setiap permintaan yang tidak berkaitan dengan proyek ini, contoh:
   > *"Saya sedang dikunci ke proyek CMS ini. Untuk pertanyaan di luar proyek, silakan buka sesi baru."*

**Kapan pakai `/focus`:**
- AI mulai memberi jawaban umum, bukan spesifik ke proyek ini
- AI lupa pola kode yang sudah disepakati (Livewire v3, Tailwind v4, design system)
- Sesi sudah panjang dan AI mulai inkonsisten
- Setelah paste `HANDOFF.md` dari sesi sebelumnya — selalu jalankan `/focus` dulu

---

## 📋 SLASH COMMANDS

| Command | Kapan Dipakai |
|---|---|
| `/init` | Proyek baru — onboarding & isi `DESIGN-SYSTEM.md` |
| `/new-page [nama]` | Buat halaman Blade baru (frontend publik) |
| `/new-component [nama]` | Buat Blade component atau Livewire baru |
| `/fix-ui [file]` | Perbaiki & tingkatkan tampilan |
| `/form [deskripsi]` | Buat form Livewire + validasi lengkap |
| `/debug [error]` | Debug error + catat ke `tasks/lessons.md` |
| `/review [file]` | Review kode (security, N+1, Livewire v3, design system) |
| `/deploy-check` | Audit kesiapan sebelum upload ke hosting |
| `/progress` | Simpan konteks sesi ke `tasks/progress.md` tanpa pindah AI |
| `/handoff` | ⚠️ Siapkan pindah ke Gemini — update `HANDOFF.md` + `tasks/progress.md` + `tasks/lessons.md` |
| `/cms-feature [nama]` | Buat fitur CMS baru (list + form + validasi + route) |
| `/stub-to-feature [nama]` | Konversi halaman stub → Livewire component nyata |
| `/migrate [deskripsi]` | Buat migrasi + update model (fillable/casts/relasi) + seeder |
| `/seed [nama]` | Buat seeder untuk data dummy |
| `/seo [halaman]` | Audit & generate meta tags, og:tags, structured data |
| `/focus` | 🔒 Re-kalibrasi konteks — ingatkan AI bahwa ia hanya boleh bekerja di proyek ini |

> Detail instruksi tiap command ada di `.claude/commands/`

---

## 💾 MANAJEMEN SESI

- **Satu sesi = satu fitur atau satu halaman** — jangan campur banyak hal
- Mau istirahat sebentar → `/progress` untuk simpan konteks tanpa pindah AI
- Sesi mulai panjang & lambat → `/handoff` untuk pindah ke Gemini (update 3 file sekaligus)
- Sesi baru lanjut kemarin → *"Baca tasks/progress.md dan lanjutkan"*
- Lampirkan **hanya file yang relevan** — jangan dump seluruh codebase

---

## 📝 CATATAN PELAJARAN
> Diisi otomatis oleh Claude via `/debug`. Jangan edit manual.
> File lengkap: `tasks/lessons.md`
