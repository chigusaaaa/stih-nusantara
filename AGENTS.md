# AGENTS.md — Panduan Kerja Agen AI (Portal STIH Nusantara)

Dokumen ini menjadi acuan kerja untuk agen pengkodean (OpenCode, Antigravity IDE, dan asisten AI lainnya) saat membangun dan memelihara **Portal Institusi Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)** — Project 9 UAS Praktik Web.

## 1. Identitas Proyek dan Stack Wajib
- **Framework Backend:** Laravel 13 (PHP >= 8.3)
- **Templating & Frontend:** Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js
- **Database Lokal:** MySQL 8+ (pengujian otomatis menggunakan SQLite `:memory:`)
- **Database Produksi:** PostgreSQL (Supabase) dengan **Data API dinonaktifkan**
- **Storage Produksi:** Supabase Storage via driver S3 (`MEDIA_DISK=supabase`)
- **Deployment:** Vercel (`vercel.json` + `api/index.php`)

## 2. Sumber Kebenaran
- Spesifikasi fitur, hak akses, dan skema tabel mengacu pada `docs/PRD.md`.
- Referensi desain visual yang diekspor dari Google Stitch disimpan di folder `design/`.
- Seluruh riwayat prompt disimpan di `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md`.

## 3. Aturan Arsitektur dan Konvensi Kode
1. **Controller & Validasi:** Gunakan *Form Validation* di sisi server untuk semua operasi `store` dan `update`. Jangan pernah memercayai input klien tanpa validasi.
2. **Slug Unik:** Setiap model publik (`News`, `Announcement`, `StudyProgram`, `Facility`, `LegalService`, `LegalArticle`) wajib memakai slug unik yang dibangkitkan otomatis saat pembuatan/pembaruan dan menghindari tabrakan dengan sufiks angka.
3. **Otorisasi Role (RBAC):**
   - Middleware `role` (`App\Http\Middleware\EnsureUserHasRole`) memeriksa `auth()->user()->role`.
   - Role `admin`: akses penuh ke seluruh rute `/admin/*`.
   - Role `editor`: hanya diizinkan mengakses dashboard serta CRUD `news`, `announcements`, `legal-services`, dan `legal-articles`. Akses ke `/admin/users`, `/admin/study-programs`, dan `/admin/facilities` wajib mengembalikan HTTP **403 Forbidden**.
4. **Media & Storage:**
   - Gunakan helper `App\Support\MediaStorage` untuk menyimpan, menghapus, dan mengambil URL publik gambar agar mendukung perpindahan mulus antara disk `public` (lokal) dan `supabase` (produksi).
5. **Kompatibilitas MySQL & PostgreSQL:**
   - Hindari sintaks SQL spesifik vendor (seperti `ENUM` native MySQL yang rawan masalah migrasi lintas DBMS); gunakan `string` dengan validasi enum di aplikasi agar migrasi berjalan identik di MySQL, SQLite, dan PostgreSQL.
6. **Frontend Responsif:**
   - Pastikan seluruh halaman publik dan admin tampil rapi tanpa *horizontal scroll* pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).
   - Gunakan Alpine.js untuk interaksi ringan (menu navigasi mobile, konfirmasi hapus, filter responsif, toggle dropdown).

## 4. Aturan Keamanan (WAJIB)
- **DILARANG KERAS** mengunggah file `.env`, API key (Stitch, Supabase, Vercel), atau password produksi ke repositori GitHub.
- Selalu pastikan `.env` tercantum di `.gitignore`.
- Gunakan `.env.example` hanya dengan nilai placeholder.

## 5. Perintah Verifikasi Sebelum Commit
Jalankan perintah berikut setiap kali selesai mengubah kode:
```bash
php artisan test
npm run build
```
Semua test (minimal 5 feature test termasuk pembuktian `editor` ditolak `403` pada manajemen pengguna) wajib berstatus **PASS**.
