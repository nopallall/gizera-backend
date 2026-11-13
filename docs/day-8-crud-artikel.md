# LAPORAN TEKNIS DAY 8 — IMPLEMENTASI CRUD ARTIKEL WAWASAN
## REBUILD WEB GIZERA — BACKEND DEVELOPMENT

---

## A. Ringkasan Implementasi

Pada Day 8 telah berhasil diimplementasikan fitur **CRUD Artikel Wawasan** secara menyeluruh pada backend CMS Gizera berbasis Laravel 13, Filament v5.11.2, Livewire 4, dan MySQL lokal `gizera_cms`.

Fitur yang berhasil diselesaikan:
1. **Database Schema & Migrations**: Pembuatan tabel master data `categories` dan tabel utama `articles` dengan foreign key, unique constraints, dan SoftDeletes.
2. **Eloquent Models & Relationships**: Model `Category` dan `Article` dengan relasi `hasMany` / `belongsTo`, default values, casting datetime, query scopes (`published`, `draft`, `scheduled`, `archived`), mutator sanitasi HTML keamanan XSS, serta factories dan seeder kategori resmi.
3. **Filament Resources (v5.11.2)**:
   - `ArticleResource` (daftar artikel, form tambah, form edit, soft delete, restore, force delete, filter taksonomi, dan pencarian).
   - `CategoryResource` (manajemen taksonomi kategori master secara terpadu).
4. **Media Management**: Integrasi upload thumbnail menggunakan Laravel Filesystem dan Filament `FileUpload` (validasi format JPG/PNG/WEBP, batas ukuran 2MB, direktori `articles/thumbnails` dengan disk publik).
5. **Business Logic & Validation**:
   - Pembuatan slug otomatis dari judul artikel secara realtime.
   - Pengecekan keunikan slug ketat (slug tidak dapat digunakan ulang meskipun record terkait telah di-soft-delete).
   - Penanganan status publikasi (`draft`, `scheduled`, `published`, `archived`) dengan aturan waktu publikasi wajib jika terjadwal/dipublikasikan.
   - Pesan validasi berbahasa Indonesia yang informatif.
6. **UI/UX Gizera Adaptation**: Integrasi identitas visual website publik Gizera (`Gizera Web/index.html`) ke dalam dashboard Filament (Palet Warna Cobalt Blue `#0752ff`, Deep Navy `#00121c`, font Inter/Golos Text, border-radius lembut 12–14px, logo resmi Gizera, dan custom CSS styling).
7. **Pengujian & Verifikasi**: Seluruh unit & feature test Pest (18 tests, 60 assertions) dan analisis statis PHPStan (0 errors) lulus 100%.

---

## B. Analisis UI/UX Gizera

Analisis dilakukan terhadap source code `Gizera Web/index.html` dan aset `Gizera Web/assets/`:

1. **Color Palette**:
   - **Primary Brand Color**: `#0752ff` (Cobalt / Royal Blue) yang mencerminkan modernitas teknologi dan kecerdasan digital.
   - **Dark Neutral & Surface**: `#00121c` (Deep Navy) dan `#0c0e12` (Charcoal Black) digunakan untuk navbar, footer, dan nuansa kontras tinggi.
   - **Light Neutral / Background**: `#f5f7f7` dan `#f8f7f5` menghadirkan kesan bersih, modern, dan minimalis.
   - **Accent Colors**: `#056671` (Deep Teal), `#14f3c1` (Cyan Mint), dan `#e6edff` (Soft Blue Tint) sebagai aksen sekunder.
2. **Typography & Font**:
   - Font primer adalah **Golos Text** dan **Inter** dengan keterbacaan tinggi di berbagai ukuran resolusi.
   - Variasi bobot: Regular (400), Medium (500), SemiBold (600), dan Bold (700).
3. **Brand Identity & Karakter Visual**:
   - Logo Gizera original (`assets/gizera-logo.png`) menampilkan tipografi presisi dengan rasio proporsional.
   - Ciri khas desain: Modern, tech-forward, korporat profesional, tidak berantakan (clean layout), dengan sudut kartu lembut (*soft rounded corners*).
4. **Komponen yang Dijadikan Referensi**:
   - **Button Styling**: Sudut melengkung halus (*radius* 10–12px), teks berbobot medium, transisi halus, dan kontras tegas.
   - **Card & Table Styling**: Border lembut semi-transparan (`rgba(0, 0, 0, 0.06)` / `rgba(255, 255, 255, 0.08)`), *subtle shadow*, dan padding lapang.
   - **Badges**: Pill-shaped badge dengan warna status yang jelas (hijau untuk published, kuning/oranye untuk scheduled, abu-abu untuk draft, merah untuk archived).
5. **Cara Penerapan di CMS**:
   - Mendaftarkan palet warna primer `#0752ff` ke konfigurasi Filament `AdminPanelProvider`.
   - Menggunakan logo Gizera original (`public/images/gizera-logo.png`) pada brand logo dan favicon panel admin.
   - Menyuntikkan custom styling Blade (`resources/views/filament/custom-styling.blade.php`) melalui render hook `PanelsRenderHook::HEAD_END` untuk menyelaraskan font family (Golos Text / Inter), border-radius kartu, form input, dan tombol.

---

## C. Database

### 1. Tabel `categories`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED (Primary Key, Auto Increment) | Identifikasi unik kategori |
| `name` | VARCHAR(255) | Nama kategori artikel |
| `slug` | VARCHAR(255) (UNIQUE) | Slug URL unik kategori |
| `type` | VARCHAR(255) (NULLABLE, Default: 'article') | Klasifikasi kategori |
| `created_at` | TIMESTAMP (NULLABLE) | Waktu data dibuat |
| `updated_at` | TIMESTAMP (NULLABLE) | Waktu data diperbarui |

### 2. Tabel `articles`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED (Primary Key, Auto Increment) | Identifikasi unik artikel |
| `category_id` | BIGINT UNSIGNED (Foreign Key) | Terhubung ke `categories.id` (`restrictOnDelete`) |
| `title` | VARCHAR(255) | Judul artikel |
| `slug` | VARCHAR(255) (UNIQUE) | Slug URL unik artikel |
| `excerpt` | TEXT (NULLABLE) | Ringkasan singkat artikel |
| `author_name` | VARCHAR(255) (Default: 'Tim Gizera') | Nama penulis artikel |
| `thumbnail` | VARCHAR(255) (NULLABLE) | Path file gambar thumbnail |
| `content` | LONGTEXT | Isi artikel rich text format |
| `status` | VARCHAR(255) (Default: 'draft') | Status: `draft`, `scheduled`, `published`, `archived` |
| `published_at` | TIMESTAMP (NULLABLE) | Waktu publikasi terjadwal/rilis |
| `seo_title` | VARCHAR(255) (NULLABLE) | Meta title untuk mesin pencari |
| `seo_description` | TEXT (NULLABLE) | Meta description untuk SEO |
| `created_at` | TIMESTAMP (NULLABLE) | Waktu pembuatan record |
| `updated_at` | TIMESTAMP (NULLABLE) | Waktu pembaruan record |
| `deleted_at` | TIMESTAMP (NULLABLE) | Dukungan SoftDeletes |

### 3. Migration & Relasi
- Migration: `2026_11_10_034950_create_categories_table.php`
- Migration: `2026_11_10_034956_create_articles_table.php`
- Foreign Key: `articles.category_id` mereferensikan `categories.id` dengan *restrict on delete* untuk integritas data.
- Unique Index pada `articles.slug` memastikan slug tidak dapat diduplikasi, bahkan jika record sebelumnya berstatus soft-deleted.

---

## D. Model

### 1. `App\Models\Category`
- Menggunakan trait `HasFactory`.
- `$fillable`: `['name', 'slug', 'type']`.
- Relasi `articles(): HasMany` menghubungkan kategori ke seluruh artikel terkait.

### 2. `App\Models\Article`
- Menggunakan trait `HasFactory` dan `SoftDeletes`.
- `$attributes`: Default `author_name` = `'Tim Gizera'`, `status` = `'draft'`.
- `$fillable`: Seluruh atribut artikel dilindungi secara aman terhadap mass-assignment.
- Relasi `category(): BelongsTo` menghubungkan artikel ke kategori master.
- Type casting: `'published_at' => 'datetime'`.
- Query Scopes:
  - `scopePublished()`: Hanya artikel dengan status `published` dan `published_at <= now()`.
  - `scopeDraft()`: Filter status draft.
  - `scopeScheduled()`: Filter status scheduled.
  - `scopeArchived()`: Filter status archived.
- Sanitasi HTML:
  - Mutator `setContentAttribute(?string $value)` menjalankan `sanitizeHtml(?string $html)`.
  - Menghapus tag `<script>`, `<iframe>`, inline handler berbahaya (`onclick`, `onload`, `onerror`), dan pseudo-protocol `javascript:` untuk menjamin keamanan dari serangan XSS.

---

## E. Filament CMS

### 1. Article Resource (`App\Filament\Resources\Articles\ArticleResource`)
- **Navigasi**: Label "Artikel Wawasan", Grup "Manajemen Konten", Icon `Heroicon::OutlinedDocumentText`.
- **Form Schema (`ArticleForm`)**:
  - Layout Grid 3-kolom responsif (2 kolom konten utama, 1 kolom taksonomi & thumbnail).
  - Field `title`: Text input, required, max 255, live on blur memicu pembuatan slug otomatis pada create.
  - Field `slug`: Text input, required, max 255, unique terhadap model `Article` (memvalidasi bentrok dengan artikel aktif maupun soft-deleted).
  - Field `excerpt`: Textarea, max 500 karakter dengan petunjuk preview.
  - Field `content`: RichEditor dengan toolbar lengkap dan penyimpanan attachment aman.
  - Field `seo_title` & `seo_description`: Bagian SEO collapsible untuk optimasi mesin pencari.
  - Field `category_id`: Select searchable & preloaded dengan relasi Eloquent ke Category, dilengkapi modal `createOptionForm` untuk menambahkan kategori langsung jika diperlukan.
  - Field `status`: Select dengan opsi Draft, Terjadwal, Dipublikasikan, dan Diarsipkan.
  - Field `published_at`: DateTimePicker dengan validasi kondisional jika status terjadwal/dipublikasikan.
  - Field `author_name`: Text input dengan default 'Tim Gizera'.
  - Field `thumbnail`: FileUpload image validator (JPG, PNG, WEBP), max 2MB, direktori `articles/thumbnails`.
- **Table Schema (`ArticlesTable`)**:
  - Kolom thumbnail (preview gambar persegi rapi), judul artikel (wrap & searchable), kategori (badge info), status (badge warna cerdas), waktu publikasi, dan waktu pembuatan.
  - Filter: Kategori, Status Publikasi, dan TrashedFilter (Semua, Aktif, Sampah/Arsip).
  - Actions: Edit, Delete (Soft Delete), Restore (Memulihkan), Force Delete (Hapus Permanen).
  - Bulk Actions: Hapus Terpilih, Pulihkan Terpilih, Hapus Permanen Terpilih.

### 2. Category Resource (`App\Filament\Resources\Categories\CategoryResource`)
- Single-page modal resource (`ManageCategories`) yang memudahkan administrator mengelola data master kategori resmi.
- Table menampilkan nama kategori, slug, jumlah artikel terkait (badge counter), dan waktu pembuatan.

---

## F. UI/UX & Custom Styling

1. **Branding Panel Provider**:
   - Dikonfigurasi di `app/Providers/Filament/AdminPanelProvider.php`.
   - Brand Name: `Gizera CMS`.
   - Brand Logo: Menggunakan logo resmi Gizera dari `public/images/gizera-logo.png`.
   - Favicon: Diselaraskan dengan logo Gizera.
   - Primary Color Palette: Skala 50–950 disetel menggunakan warna Gizera `#0752ff`.
2. **Custom Blade View Styling**:
   - File: `resources/views/filament/custom-styling.blade.php`.
   - Memuat font Google **Golos Text** dan **Inter**.
   - Memberikan styling sudut melengkung kartu (border radius 14px), tombol dengan radius halus, input field yang terstruktur rapi, dan background panel bernuansa Gizera Deep Navy pada mode gelap.
3. **Bahasa Antarmuka**:
   - Seluruh label antarmuka form, tabel, filter, tombol aksi, dan pesan notifikasi menggunakan **Bahasa Indonesia**.

---

## G. Testing & Verifikasi

Pengujian dilakukan menggunakan **Pest 5** dan **PHPStan**:

### 1. Test Suite Pest
Command:
```bash
vendor/bin/pest
```

Hasil Aktual:
```json
{"tool":"pest","result":"passed","tests":18,"passed":18,"assertions":60,"duration_ms":1425}
```

Rincian cakupan pengujian:
- Relasi `Category` hasMany `Article` dan `Article` belongsTo `Category` (Passed).
- Nilai bawaan author `Tim Gizera` dan status `draft` (Passed).
- Filter scope artikel (`published`, `scheduled`, `draft`, `archived`) (Passed).
- Mekanisme soft delete dan pemulihan (restore) artikel (Passed).
- Keunikan slug yang menolak duplikasi bahkan saat record sebelumnya telah dihapus secara lunak (Passed).
- Sanitasi HTML pencegah XSS dari tag script, iframe, dan event handler berbahaya (Passed).
- Akses kontrol admin terhadap halaman daftar, tambah, dan edit artikel (Passed).
- Akses kontrol halaman kategori (Passed).
- Livewire form pembuatan artikel dengan field valid (Passed).
- Livewire validasi penolakan saat field wajib dikosongkan (Passed).
- Livewire pembaruan artikel (Passed).
- Health check API `GET /api/v1/health` (Passed).

### 2. Static Analysis PHPStan
Command:
```bash
vendor/bin/phpstan analyse
```

Hasil Aktual:
```json
{"tool":"phpstan","result":"passed","errors":0}
```

### 3. Code Style Pint
Command:
```bash
vendor/bin/pint --format agent
```

Hasil Aktual:
```json
{"tool":"pint","result":"passed"}
```

---

## H. File Changes

### File Baru:
1. `database/migrations/2026_11_10_034950_create_categories_table.php`
2. `database/migrations/2026_11_10_034956_create_articles_table.php`
3. `app/Models/Category.php`
4. `app/Models/Article.php`
5. `database/factories/CategoryFactory.php`
6. `database/factories/ArticleFactory.php`
7. `database/seeders/CategorySeeder.php`
8. `app/Filament/Resources/Articles/ArticleResource.php`
9. `app/Filament/Resources/Articles/Pages/ListArticles.php`
10. `app/Filament/Resources/Articles/Pages/CreateArticle.php`
11. `app/Filament/Resources/Articles/Pages/EditArticle.php`
12. `app/Filament/Resources/Articles/Schemas/ArticleForm.php`
13. `app/Filament/Resources/Articles/Tables/ArticlesTable.php`
14. `app/Filament/Resources/Categories/CategoryResource.php`
15. `app/Filament/Resources/Categories/Pages/ManageCategories.php`
16. `public/images/gizera-logo.png`
17. `resources/views/filament/custom-styling.blade.php`
18. `tests/Feature/ArticleTest.php`
19. `tests/Feature/FilamentArticleResourceTest.php`
20. `docs/day-8-crud-artikel.md`

### File Dimodifikasi:
1. `app/Models/User.php` (Implementasi `FilamentUser` dan method `canAccessPanel()` untuk akses autentikasi admin panel yang aman di seluruh lingkungan).
2. `app/Providers/Filament/AdminPanelProvider.php` (Penerapan branding Gizera, logo, favicon, font, palet warna primer, dan custom CSS render hook).
3. `database/seeders/DatabaseSeeder.php` (Memanggil `CategorySeeder` untuk inisialisasi master data).
4. `config/sanctum.php` (Penyesuaian type safe string casting untuk PHPStan).
5. `tests/Feature/ExampleTest.php` (Verifikasi endpoint health check API).

---

## I. Kendala

Tidak ada kendala pemblokir (*blocking issues*). Seluruh kebutuhan Day 8 berhasil diselesaikan sesuai spesifikasi PRD v1.0, arsitektur database, dan aturan pengerjaan.

---

## J. Status Implementasi

**Status**: **Completed**

Seluruh kriteria penerimaan pada Definition of Done Day 8 telah terpenuhi 100%.

---

## K. Next Steps

Rekomendasi pekerjaan untuk tahap selanjutnya sesuai roadmap backend Gizera:
1. **Day 9 — API Publik Artikel Wawasan**:
   - Membangun API Resource dan endpoint publik `GET /api/v1/articles` (dengan pagination, filter kategori, dan pencarian).
   - Membangun endpoint `GET /api/v1/articles/{slug}` untuk detail artikel yang hanya mengembalikan konten yang sudah dipublikasikan (`status = published` dan `published_at <= now()`).
2. **Implementasi Scheduled Publishing Worker**:
   - Menyiapkan command scheduler Laravel (`schedule:run`) untuk secara otomatis mengupdate status artikel dari `scheduled` menjadi `published` ketika waktu `published_at` tercapai.
3. **Persiapan CRUD Studi Kasus (Case Studies)**:
   - Menyiapkan arsitektur migration dan model untuk modul Studi Kasus sesuai rencana sprint berikutnya.

