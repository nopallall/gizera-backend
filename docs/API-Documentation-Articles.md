# Dokumentasi Public REST API — Artikel Wawasan & Kategori
## Proyek: Rebuild Web Gizera (Day 9)
**Versi API**: `v1`  
**Base URL**: `http://localhost:8000/api/v1` (sesuaikan dengan host environment produksi)  
**Header Wajib**:  
`Accept: application/json`

---

## 1. Ikhtisar Arsitektur & Keamanan

Public REST API Gizera dirancang untuk dikonsumsi langsung oleh aplikasi frontend (Vue 3 SPA/SSG) tanpa memerlukan autentikasi token (Sanctum) untuk pembaca umum.

### Aturan Ketat Publikasi Konten:
- Hanya artikel berstatus **`published`** dengan tanggal publikasi yang sudah tercapai (`published_at <= NOW()`) yang dapat diakses oleh publik.
- Artikel berstatus **`draft`**, **`scheduled`**, **`archived`**, serta record yang telah di-**soft delete** (`deleted_at IS NOT NULL`) **tidak akan pernah muncul** pada endpoint daftar maupun detail artikel.
- Upaya mengakses slug artikel privat/draft menghasilkan respons standar **HTTP 404 Not Found**.
- Konten artikel telah melalui sanitasi ketat untuk mensterilkan tag `<script>`, `<iframe>`, `<object>`, event handler inline berbahaya (`onload`, `onclick`, `onerror`), dan protokol berbahaya (`javascript:`, `vbscript:`, `data:text/html`).

---

## 2. Format Response Standar

Semua respons API menggunakan struktur envelope JSON yang konsisten:

### Respons Sukses (Collection):
```json
{
  "success": true,
  "message": "Articles retrieved successfully",
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 48
  }
}
```

### Respons Sukses (Single Resource):
```json
{
  "success": true,
  "message": "Article retrieved successfully",
  "data": { ... }
}
```

### Respons Error (404 Not Found):
```json
{
  "success": false,
  "message": "Article not found"
}
```

### Respons Validasi (422 Unprocessable Content):
```json
{
  "message": "Parameter per_page tidak boleh lebih dari 50 item.",
  "errors": {
    "per_page": [
      "Parameter per_page tidak boleh lebih dari 50 item."
    ]
  }
}
```

---

## 3. Daftar Endpoint

| Method | Endpoint | Deskripsi | Autentikasi |
|---|---|---|---|
| `GET` | `/api/v1/health` | Health check integritas API | Publik |
| `GET` | `/api/v1/articles` | Daftar artikel wawasan terpublikasi | Publik |
| `GET` | `/api/v1/articles/{slug}` | Detail lengkap artikel wawasan berdasarkan slug | Publik |
| `GET` | `/api/v1/categories` | Daftar kategori artikel wawasan | Publik |

---

## 4. Rincian Endpoint

### Endpoint 1: Daftar Artikel Wawasan
Mengambil daftar artikel wawasan publik dengan paginasi, pencarian judul, filter taksonomi kategori, dan pengurutan tanggal publikasi.

- **URL**: `/api/v1/articles`
- **Method**: `GET`
- **Query Parameters**:

| Parameter | Tipe | Default | Validasi / Batasan | Deskripsi |
|---|---|---|---|---|
| `page` | integer | `1` | `min:1` | Nomor halaman paginasi |
| `per_page` | integer | `10` | `min:1, max:50` | Jumlah data per halaman (maksimal 50) |
| `search` | string | `null` | `max:100` | Kata kunci pencarian berdasarkan judul artikel |
| `category` | string | `null` | `max:100` | Filter kategori berdasarkan `slug` atau nama kategori |
| `sort` | string | `latest` | `in:latest,oldest` | `latest` (rilis terbaru) atau `oldest` (rilis terlama) |

#### Contoh Request:
```bash
GET /api/v1/articles?page=1&per_page=10&sort=latest
GET /api/v1/articles?search=transformasi&category=teknologi
```

#### Contoh Respons (200 OK):
```json
{
  "success": true,
  "message": "Articles retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Transformasi Digital untuk Meningkatkan Efisiensi Bisnis",
      "slug": "transformasi-digital-untuk-meningkatkan-efisiensi-bisnis",
      "excerpt": "Panduan langkah demi langkah implementasi teknologi digital dalam proses operasional bisnis modern.",
      "author_name": "Tim Gizera",
      "thumbnail": "http://localhost:8000/storage/articles/thumbnails/1fP5btelKiWn5G8Gb3wpqRWYC2TUZ0bm29SRE3Rm.jpg",
      "published_at": "2026-11-10T14:30:00.000000Z",
      "category": {
        "id": 1,
        "name": "Teknologi",
        "slug": "teknologi"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 10,
    "total": 1
  }
}
```

---

### Endpoint 2: Detail Artikel Wawasan
Mengambil konten lengkap artikel wawasan berdasarkan `slug` URL unik.

- **URL**: `/api/v1/articles/{slug}`
- **Method**: `GET`
- **URL Parameters**:
  - `slug` (string, required): Slug URL unik artikel (contoh: `transformasi-digital-untuk-meningkatkan-efisiensi-bisnis`).

#### Contoh Request:
```bash
GET /api/v1/articles/transformasi-digital-untuk-meningkatkan-efisiensi-bisnis
```

#### Contoh Respons (200 OK):
```json
{
  "success": true,
  "message": "Article retrieved successfully",
  "data": {
    "id": 1,
    "title": "Transformasi Digital untuk Meningkatkan Efisiensi Bisnis",
    "slug": "transformasi-digital-untuk-meningkatkan-efisiensi-bisnis",
    "excerpt": "Panduan langkah demi langkah implementasi teknologi digital dalam proses operasional bisnis modern.",
    "content": "<h2>Pendahuluan</h2><p>Transformasi digital bukan sekadar tren teknologi melainkan kebutuhan strategis...</p>",
    "author_name": "Tim Gizera",
    "thumbnail": "http://localhost:8000/storage/articles/thumbnails/1fP5btelKiWn5G8Gb3wpqRWYC2TUZ0bm29SRE3Rm.jpg",
    "published_at": "2026-11-10T14:30:00.000000Z",
    "seo_title": "Panduan Transformasi Digital Perusahaan | Gizera",
    "seo_description": "Pelajari strategi transformasi digital untuk meningkatkan produktivitas dan efisiensi operasional bisnis Anda.",
    "category": {
      "id": 1,
      "name": "Teknologi",
      "slug": "teknologi"
    }
  }
}
```

#### Respons Jika Tidak Ditemukan (404 Not Found):
```json
{
  "success": false,
  "message": "Article not found"
}
```

---

### Endpoint 3: Daftar Kategori Artikel
Mengambil daftar seluruh kategori artikel master data yang tersedia untuk pengelompokan menu atau filter frontend.

- **URL**: `/api/v1/categories`
- **Method**: `GET`
- **Query Parameters**:
  - `type` (string, optional): Klasifikasi kategori (default: `article`).

#### Contoh Request:
```bash
GET /api/v1/categories?type=article
```

#### Contoh Respons (200 OK):
```json
{
  "success": true,
  "message": "Categories retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Bisnis & Manajemen",
      "slug": "bisnis-manajemen",
      "type": "article"
    },
    {
      "id": 2,
      "name": "Teknologi",
      "slug": "teknologi",
      "type": "article"
    }
  ]
}
```

---

## 5. Resolusi URL Thumbnail & Penanganan Fallback

1. **Format URL Thumbnail**:
   - Jika artikel memiliki gambar yang diunggah, properti `thumbnail` berisi URL absolut lengkap:
     `http://localhost:8000/storage/articles/thumbnails/{filename}.jpg`
   - Jika artikel tidak memiliki thumbnail, properti bernilai `null`.
2. **Fallback Placeholder di Frontend**:
   - Frontend Vue disarankan menyediakan aset fallback lokal atau menggunakan placeholder resmi Gizera dari backend (`/images/article-placeholder.svg`):
   ```javascript
   const getThumbnail = (url) => url || '/images/article-placeholder.svg';
   ```

---

## 6. Contoh Integrasi Frontend Vue 3

### A. Layanan API dengan Axios (`src/services/articleApi.js`)

```javascript
import axios from 'axios';

const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
  headers: {
    'Accept': 'application/json',
  },
  timeout: 10000,
});

export const articleApi = {
  /**
   * Mengambil daftar artikel terpublikasi dengan filter & paginasi
   */
  async getArticles({ page = 1, perPage = 10, search = '', category = '', sort = 'latest' } = {}) {
    const params = {
      page,
      per_page: perPage,
      sort,
    };
    if (search) params.search = search;
    if (category) params.category = category;

    const response = await apiClient.get('/articles', { params });
    return response.data;
  },

  /**
   * Mengambil detail artikel berdasarkan slug unik
   */
  async getArticleBySlug(slug) {
    const response = await apiClient.get(`/articles/${encodeURIComponent(slug)}`);
    return response.data;
  },

  /**
   * Mengambil daftar kategori artikel
   */
  async getCategories(type = 'article') {
    const response = await apiClient.get('/categories', { params: { type } });
    return response.data;
  },
};
```

### B. Komponen Vue 3 (`src/views/ArticlesView.vue`)

```vue
<template>
  <div class="articles-container max-w-6xl mx-auto px-4 py-8">
    <!-- Header Section -->
    <header class="mb-8">
      <h1 class="text-3xl font-bold text-[#00121c] dark:text-white">Wawasan Gizera</h1>
      <p class="text-slate-500 mt-2">Daftar artikel teknologi, bisnis, dan transformasi digital terkini.</p>
    </header>

    <!-- Filters & Search Bar -->
    <div class="flex flex-col md:flex-row gap-4 mb-8">
      <input
        v-model="filters.search"
        @input="debounceSearch"
        type="search"
        placeholder="Cari judul artikel..."
        class="border border-slate-200 rounded-lg px-4 py-2 w-full md:w-80 focus:border-[#0752ff] outline-none"
      />

      <select
        v-model="filters.category"
        @change="fetchArticles"
        class="border border-slate-200 rounded-lg px-4 py-2 bg-white"
      >
        <option value="">Semua Kategori</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.slug">
          {{ cat.name }}
        </option>
      </select>

      <select
        v-model="filters.sort"
        @change="fetchArticles"
        class="border border-slate-200 rounded-lg px-4 py-2 bg-white"
      >
        <option value="latest">Terbaru</option>
        <option value="oldest">Terlama</option>
      </select>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-12 text-slate-400">
      Memuat artikel wawasan...
    </div>

    <!-- Article Cards Grid -->
    <div v-else-if="articles.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <article
        v-for="article in articles"
        :key="article.id"
        class="border border-slate-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition bg-white flex flex-col"
      >
        <img
          :src="article.thumbnail || '/images/article-placeholder.svg'"
          :alt="article.title"
          class="w-full h-48 object-cover bg-slate-100"
          loading="lazy"
        />
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <span class="inline-block bg-blue-50 text-[#0752ff] text-xs font-semibold px-2.5 py-1 rounded-full mb-3">
              {{ article.category?.name || 'Umum' }}
            </span>
            <h2 class="text-lg font-bold text-[#00121c] line-clamp-2 hover:text-[#0752ff]">
              <router-link :to="`/articles/${article.slug}`">
                {{ article.title }}
              </router-link>
            </h2>
            <p class="text-slate-600 text-sm mt-2 line-clamp-3">
              {{ article.excerpt }}
            </p>
          </div>
          <div class="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between text-xs text-slate-400">
            <span>{{ article.author_name }}</span>
            <span>{{ formatDate(article.published_at) }}</span>
          </div>
        </div>
      </article>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-16 bg-slate-50 rounded-xl">
      <p class="text-slate-500 font-medium">Belum ada artikel wawasan yang cocok dengan pencarian.</p>
    </div>

    <!-- Pagination -->
    <div v-if="meta.last_page > 1" class="flex justify-center items-center gap-2 mt-10">
      <button
        :disabled="meta.current_page <= 1"
        @click="changePage(meta.current_page - 1)"
        class="px-4 py-2 border rounded-md disabled:opacity-40"
      >
        Sebelumnya
      </button>
      <span class="text-sm text-slate-500">
        Halaman {{ meta.current_page }} dari {{ meta.last_page }}
      </span>
      <button
        :disabled="meta.current_page >= meta.last_page"
        @click="changePage(meta.current_page + 1)"
        class="px-4 py-2 border rounded-md disabled:opacity-40"
      >
        Berikutnya
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { articleApi } from '@/services/articleApi';

const articles = ref([]);
const categories = ref([]);
const loading = ref(false);
const meta = reactive({ current_page: 1, last_page: 1, total: 0 });

const filters = reactive({
  search: '',
  category: '',
  sort: 'latest',
  page: 1,
  perPage: 9,
});

let debounceTimer = null;
const debounceSearch = () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    filters.page = 1;
    fetchArticles();
  }, 350);
};

const fetchCategories = async () => {
  try {
    const res = await articleApi.getCategories();
    categories.value = res.data;
  } catch (err) {
    console.error('Gagal mengambil kategori:', err);
  }
};

const fetchArticles = async () => {
  loading.value = true;
  try {
    const res = await articleApi.getArticles(filters);
    articles.value = res.data;
    Object.assign(meta, res.meta);
  } catch (err) {
    console.error('Gagal mengambil daftar artikel:', err);
  } finally {
    loading.value = false;
  }
};

const changePage = (newPage) => {
  filters.page = newPage;
  fetchArticles();
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
};

onMounted(() => {
  fetchCategories();
  fetchArticles();
});
</script>
```

---

## 7. Status Kode HTTP & Kode Error

| Status Code | Kondisi | Contoh Keterangan |
|---|---|---|
| `200 OK` | Permintaan berhasil diproses | Daftar atau detail artikel berhasil diambil |
| `404 Not Found` | Data tidak ditemukan | Slug artikel tidak terdaftar, draft, atau diarsipkan |
| `422 Unprocessable Content` | Validasi parameter gagal | Nilai `per_page > 50` atau `sort` bukan `latest`/`oldest` |
| `500 Internal Server Error` | Gangguan pada sistem server | Kesalahan konfigurasi database atau server |

