# CMS-SCHEMA.md — Struktur Database & Relasi CMS
**Dibaca oleh: Claude saja**

---

## 🗄️ DIAGRAM RELASI

```
users (Spatie HasRoles)
  ├──< articles (author_id)
  ├──< pages (author_id)
  └──< media (uploaded_by)

categories
  ├──< articles (category_id)
  └──< categories (parent_id — self-referential)

tags
  └──>< articles (pivot: article_tag)

media
  └──< articles (featured_image_id)

site_settings (key-value store)
```

---

## 📋 DETAIL TABEL

### users + roles (Spatie Permission)
```
users: id, name, email, password, avatar, bio, timestamps
roles: id, name, guard_name, timestamps
permissions: id, name, guard_name, timestamps
model_has_roles: role_id, model_type, model_id
role_has_permissions: permission_id, role_id
```

### Hierarki Role
```
super_admin → semua akses + pengaturan sistem
admin       → kelola semua konten + user
editor      → publish/unpublish semua artikel & halaman
author      → buat & edit artikel milik sendiri
viewer      → hanya lihat dashboard (monitoring)
```

### Permission yang wajib di-seed
```php
// Article permissions
'article.viewAny', 'article.view', 'article.create',
'article.update', 'article.delete', 'article.publish', 'article.restore'

// Page permissions
'page.viewAny', 'page.view', 'page.create',
'page.update', 'page.delete', 'page.publish'

// Media permissions
'media.viewAny', 'media.upload', 'media.delete'

// User permissions
'user.viewAny', 'user.view', 'user.create',
'user.update', 'user.delete', 'user.assignRole'

// Setting permissions
'setting.view', 'setting.update'
```

---

## 🌱 SEEDER WAJIB

```php
// DatabaseSeeder.php — urutan wajib
$this->call([
    RolePermissionSeeder::class,  // roles & permissions dulu
    UserSeeder::class,             // super admin awal
    CategorySeeder::class,         // kategori default
    TagSeeder::class,              // tag default
    SiteSettingSeeder::class,      // pengaturan awal website
    ArticleSeeder::class,          // artikel dummy (jika dev)
    PageSeeder::class,             // halaman statis dummy (jika dev)
]);
```

### SiteSettingSeeder — Key yang wajib ada
```php
$settings = [
    // General
    ['key' => 'site_name',        'value' => 'Nama Instansi',   'group' => 'general'],
    ['key' => 'site_tagline',     'value' => 'Tagline Instansi', 'group' => 'general'],
    ['key' => 'site_description', 'value' => '...',              'group' => 'general'],
    ['key' => 'site_logo',        'value' => null,               'group' => 'general'],
    ['key' => 'site_favicon',     'value' => null,               'group' => 'general'],
    ['key' => 'contact_email',    'value' => null,               'group' => 'general'],
    ['key' => 'contact_phone',    'value' => null,               'group' => 'general'],
    ['key' => 'contact_address',  'value' => null,               'group' => 'general'],

    // SEO
    ['key' => 'meta_title',       'value' => null,               'group' => 'seo'],
    ['key' => 'meta_description', 'value' => null,               'group' => 'seo'],
    ['key' => 'google_analytics', 'value' => null,               'group' => 'seo'],

    // Social
    ['key' => 'social_facebook',  'value' => null,               'group' => 'social'],
    ['key' => 'social_twitter',   'value' => null,               'group' => 'social'],
    ['key' => 'social_instagram', 'value' => null,               'group' => 'social'],
    ['key' => 'social_youtube',   'value' => null,               'group' => 'social'],
];
```

---

## 🔑 CARA AKSES site_settings

```php
// Helper function (tambah ke AppServiceProvider atau buat helper.php)
function setting(string $key, mixed $default = null): mixed
{
    return cache()->remember("setting:{$key}", 3600, function () use ($key, $default) {
        return \App\Models\SiteSetting::where('key', $key)->value('value') ?? $default;
    });
}

// Cara pakai di Blade
{{ setting('site_name') }}
{{ setting('contact_email', 'belum diisi') }}

// Cara update (otomatis clear cache)
// Di Model SiteSetting, tambah:
protected static function booted(): void
{
    static::saved(function ($setting) {
        cache()->forget("setting:{$setting->key}");
    });
}
```

---

## 📌 QUERY PATTERNS WAJIB

```php
// ✅ BENAR — eager loading selalu
Article::with(['author:id,name', 'category:id,name,slug', 'tags:id,name', 'featuredImage'])
       ->published()
       ->latest('published_at')
       ->paginate(12);

// ✅ BENAR — select spesifik untuk list (hemat memori)
Article::select('id', 'title', 'slug', 'excerpt', 'status', 'published_at', 'author_id', 'category_id')
       ->with(['author:id,name', 'category:id,name'])
       ->paginate(15);

// ❌ SALAH — N+1 query
foreach ($articles as $article) {
    echo $article->author->name; // query per baris!
}

// ❌ SALAH — ambil semua kolom untuk list
Article::all(); // jangan, terlalu berat
```
