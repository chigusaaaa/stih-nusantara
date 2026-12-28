# Prompt Backend — Portal STIH Nusantara (Tugas 9)

Prompt berikut digunakan pada **OpenCode** untuk membangun skema database, autentikasi, otorisasi role, seluruh CRUD admin termasuk modul khusus, dan automated feature test berdasarkan `docs/PRD.md`.

---

## Prompt yang Digunakan

> Baca `docs/PRD.md` dan `AGENTS.md`. Bangun seluruh backend **Portal STIH Nusantara** di Laravel 13 dengan rincian berikut:
>
> 1. **Migrations & Models (7 Tabel, kompatibel MySQL & PostgreSQL):**
>    - Update `users` dengan kolom `role` (`string`, default `'editor'`, nilai `'admin'` atau `'editor'`).
>    - Buat tabel dan model Eloquent:
>      - `news` (dengan `slug` unique, relasi `user`, scope `published`)
>      - `announcements` (dengan `slug` unique, `priority`, relasi `user`, scope `published`)
>      - `study_programs` (dengan `slug` unique, `degree`, `accreditation`, `career_prospects`)
>      - `facilities` (dengan `slug` unique, `category`, `location`)
>      - `legal_services` *(Modul Khusus)* (dengan `slug` unique, `category`, `summary`, `description`, `requirements`, `schedule`, `contact_info`, `image`, `is_active`, relasi `user`)
>      - `legal_articles` *(Modul Khusus)* (dengan `slug` unique, `author_name`, `legal_field`, `summary`, `content`, `reference_law`, `thumbnail`, `is_published`, `published_at`, relasi `user`)
>    - Gunakan trait `HasUniqueSlug` agar setiap konten publik otomatis menghasilkan slug unik dan aman terhadap judul duplikat.
>
> 2. **Autentikasi & Role-Based Access Control:**
>    - Login & Logout berbasis session Laravel (`AuthController`).
>    - Daftarkan middleware alias `'role' => EnsureUserHasRole::class` di `bootstrap/app.php`.
>    - Lindungi grup rute `/admin` dengan middleware `auth`.
>    - Rute `news`, `announcements`, `legal-services`, `legal-articles` dapat diakses `role:admin,editor`.
>    - Rute `study-programs`, `facilities`, dan `users` (Manajemen Pengguna) khusus `role:admin` sehingga `editor` mendapatkan HTTP **403 Forbidden**.
>
> 3. **CRUD Admin, Validasi Server & Abstraksi Storage:**
>    - Bangun controller resource CRUD untuk semua modul dengan validasi server lengkap (termasuk validasi unggahan gambar maks 2 MB) dan paginasi.
>    - Buat helper `App\Support\MediaStorage` yang membaca `config('filesystems.media_disk')` (`public` untuk lokal, `supabase` untuk produksi) agar perpindahan ke Supabase Storage cukup lewat `.env`.
>    - Sediakan `DatabaseSeeder` dengan akun default Admin, Editor, serta data awal realistis untuk semua tabel.
>
> 4. **Feature Tests (`tests/Feature/`):**
>    - Tulis minimal 5 feature test (buat 7 file test):
>      1. `PublicPagesTest`: seluruh halaman publik dan detail slug return 200.
>      2. `AuthenticationTest`: login/logout dan proteksi guest.
>      3. `RoleAuthorizationTest`: membuktikan `editor` ditolak dengan status **403** saat mengakses manajemen pengguna (`/admin/users`), prodi, dan fasilitas, sedangkan `admin` mendapat 200.
>      4. `LegalServiceCrudTest`: CRUD modul khusus `legal_services`, validasi server, dan slug unik duplikat.
>      5. `LegalArticleCrudTest`: CRUD modul khusus `legal_articles` dan tampil di publik.
>      6. `NewsAndAnnouncementCrudTest`: CRUD berita & pengumuman serta paginasi publik.
>      7. `UserManagementTest`: admin mengelola pengguna dan proteksi hapus akun sendiri.
>
> Jalankan `php artisan test` dan pastikan seluruh test lulus 100%.
