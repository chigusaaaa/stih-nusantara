# Product Requirements Document (PRD)
## Portal Institusi Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)

- **Mata Kuliah:** Praktik Web (UAS Berbasis Project)
- **Mahasiswa:** Hazwan Fahmi Ghailan
- **NIM:** C030325124
- **Program Studi / Kelas:** D3 Teknik Informatika / Kelas 3E Axioo — Politeknik Negeri Banjarmasin
- **Nomor Project:** 9 — Sekolah Tinggi Hukum
- **Modul Khusus:** Layanan Bantuan Hukum dan Artikel Hukum (`legal_services`, `legal_articles`)
- **Stack Teknologi:** Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel (deployment)

---

## 1. Latar Belakang dan Tujuan

Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara) membutuhkan portal web institusi resmi yang menyajikan informasi akademik, profil kampus, berita, pengumuman, program studi, dan fasilitas secara terstruktur bagi calon mahasiswa, sivitas akademika, serta masyarakat umum. Sebagai institusi pendidikan tinggi hukum, portal ini dilengkapi modul unggulan **Layanan Bantuan Hukum (LBH)** dan **Artikel Hukum** untuk menjembatani pengabdian masyarakat di bidang hukum serta publikasi kajian ilmiah hukum.

### Tujuan Utama
1. Menyediakan halaman publik yang informatif, responsif di perangkat mobile (360 px) maupun desktop (1366 px), dan mudah dinavigasi.
2. Menyediakan panel admin berbasis peran (*Role-Based Access Control*) untuk pengelolaan konten portal dan modul khusus secara aman.
3. Mendukung migrasi basis data dari MySQL lokal ke PostgreSQL di Supabase serta penyimpanan unggahan gambar di Supabase Storage (dengan Data API dinonaktifkan).
4. Siap dipublikasikan secara daring melalui Vercel dan terdokumentasi di repositori GitHub tanpa membocorkan kredensial.

---

## 2. Profil Pengguna dan Hak Akses (RBAC)

Sistem memiliki dua peran terautentikasi serta pengunjung publik (tanpa login):

| Modul / Fitur | Publik (Guest) | Editor (`editor`) | Admin (`admin`) |
|---|---|---|---|
| Halaman Publik (Beranda, Profil, Prodi, Fasilitas, Berita, Pengumuman, LBH, Artikel Hukum) | Lihat & Cari | Lihat & Cari | Lihat & Cari |
| Dashboard Admin | Ditolak (Redirect Login) | Akses | Akses |
| CRUD Berita (`news`) | Tidak | Penuh | Penuh |
| CRUD Pengumuman (`announcements`) | Tidak | Penuh | Penuh |
| CRUD Layanan Bantuan Hukum (`legal_services`) | Tidak | Penuh | Penuh |
| CRUD Artikel Hukum (`legal_articles`) | Tidak | Penuh | Penuh |
| CRUD Program Studi (`study_programs`) | Tidak | Ditolak (403) | Penuh |
| CRUD Fasilitas (`facilities`) | Tidak | Ditolak (403) | Penuh |
| Manajemen Pengguna (`users`) | Tidak | **Ditolak (403)** | Penuh |

---

## 3. Fitur Publik

1. **Beranda (`/`)**:
   - **Hero Section**: Judul institusi, tagline, ajakan aksi (*CTA*) ke Layanan Bantuan Hukum dan Program Studi, serta statistik ringkas institusi.
   - **Sambutan Ketua STIH Nusantara**: Pesan resmi pimpinan kampus beserta nama dan jabatan.
   - **Visi dan Misi**: Ringkasan visi institusi dan poin misi utama.
   - **Berita Terbaru**: 3 berita terbit terbaru dengan tautan ke arsip berita.
   - **Pengumuman Terbaru**: Daftar pengumuman terbaru dengan indikator prioritas dan tanggal.
   - **Sorotan Program Studi & Fasilitas**: Ringkasan prodi hukum dan fasilitas unggulan (Ruang Peradilan Semu, Perpustakaan Hukum, Klinik LBH).
   - **Sorotan Modul Khusus**: Cuplikan Layanan Bantuan Hukum aktif dan Artikel Hukum terbaru.
   - **Footer**: Alamat kampus, kontak, tautan cepat, dan jam layanan LBH.
2. **Profil & Visi-Misi (`/profil`)**: Sejarah singkat, visi, misi, nilai dasar, dan sambutan lengkap Ketua STIH Nusantara.
3. **Program Studi (`/program-studi`)**: Daftar program studi (S1 Ilmu Hukum, S2 Magister Hukum, dll.) beserta jenjang, akreditasi, deskripsi, dan prospek karier.
4. **Fasilitas (`/fasilitas`)**: Katalog fasilitas kampus dengan kategori dan lokasi.
5. **Berita (`/berita` & `/berita/{slug}`)**: Daftar berita berpaginasi, fitur pencarian kata kunci, dan halaman detail berbasis slug unik.
6. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**: Daftar pengumuman berpaginasi, indikator prioritas (`umum`, `penting`, `darurat`), dan halaman detail berbasis slug unik.
7. **Modul Khusus — Layanan Bantuan Hukum (`/layanan-bantuan-hukum` & `/layanan-bantuan-hukum/{slug}`)**:
   - Katalog layanan bantuan hukum aktif (Konsultasi Hukum Gratis, Pendampingan Litigasi, Mediasi Non-Litigasi, Penyuluhan Hukum, Bantuan Hukum Perempuan & Anak).
   - Filter berdasarkan kategori layanan (`litigasi`, `non-litigasi`, `konsultasi`, `penyuluhan`) dan pencarian kata kunci.
   - Halaman detail menampilkan ringkasan, uraian layanan, persyaratan pemohon, jadwal layanan, dan kontak resmi LBH.
8. **Modul Khusus — Artikel Hukum (`/artikel-hukum` & `/artikel-hukum/{slug}`)**:
   - Katalog kajian dan artikel hukum dari dosen/praktisi berpaginasi.
   - Filter bidang hukum (`Hukum Pidana`, `Hukum Perdata`, `Hukum Tata Negara`, `Hukum Bisnis`, `Hukum Siber`) dan pencarian.
   - Halaman detail menampilkan penulis, bidang hukum, dasar hukum/referensi peraturan, isi artikel, dan tanggal terbit.

---

## 4. Fitur Admin

1. **Autentikasi (`/login`, `/logout`)**: Login berbasis sesi Laravel dengan proteksi CSRF dan validasi kredensial.
2. **Dashboard (`/admin/dashboard`)**: Ringkasan metrik jumlah berita, pengumuman, layanan bantuan hukum, artikel hukum, program studi, fasilitas, dan pengguna (khusus admin).
3. **CRUD Berita (`/admin/news`)**: Tambah, ubah, hapus, unggah gambar thumbnail, toggle status terbit, slug unik otomatis.
4. **CRUD Pengumuman (`/admin/announcements`)**: Tambah, ubah, hapus, pilih prioritas, toggle status terbit, slug unik otomatis.
5. **CRUD Layanan Bantuan Hukum (`/admin/legal-services`)**: Tambah, ubah, hapus layanan LBH, kategori, syarat, jadwal, kontak, unggah gambar, toggle status aktif.
6. **CRUD Artikel Hukum (`/admin/legal-articles`)**: Tambah, ubah, hapus artikel hukum, bidang hukum, penulis, dasar hukum, unggah gambar, toggle status terbit.
7. **CRUD Program Studi (`/admin/study-programs`)** *(Admin Only)*: Tambah, ubah, hapus data prodi.
8. **CRUD Fasilitas (`/admin/facilities`)** *(Admin Only)*: Tambah, ubah, hapus data fasilitas.
9. **Manajemen Pengguna (`/admin/users`)** *(Admin Only)*: Tambah akun admin/editor baru, ubah nama/email/role/password, dan hapus pengguna (dengan proteksi agar admin tidak menghapus akunnya sendiri).

---

## 5. Rancangan Basis Data (7 Tabel Utama)

1. `users`: `id`, `name`, `email` (unique), `password`, `role` (`admin`|`editor`), `remember_token`, `timestamps`.
2. `news`: `id`, `title`, `slug` (unique), `excerpt`, `content`, `thumbnail` (nullable), `is_published` (boolean), `published_at` (timestamp nullable), `user_id` (FK -> `users`), `timestamps`.
3. `announcements`: `id`, `title`, `slug` (unique), `content`, `priority` (`umum`|`penting`|`darurat`), `is_published` (boolean), `published_at` (timestamp nullable), `user_id` (FK -> `users`), `timestamps`.
4. `study_programs`: `id`, `name`, `slug` (unique), `degree`, `accreditation`, `description`, `career_prospects`, `image` (nullable), `timestamps`.
5. `facilities`: `id`, `name`, `slug` (unique), `category`, `description`, `location`, `image` (nullable), `timestamps`.
6. `legal_services` *(Modul Khusus)*: `id`, `title`, `slug` (unique), `category` (`konsultasi`|`litigasi`|`non-litigasi`|`penyuluhan`), `summary`, `description`, `requirements`, `schedule`, `contact_info`, `image` (nullable), `is_active` (boolean), `user_id` (FK -> `users`), `timestamps`.
7. `legal_articles` *(Modul Khusus)*: `id`, `title`, `slug` (unique), `author_name`, `legal_field`, `summary`, `content`, `reference_law` (nullable), `thumbnail` (nullable), `is_published` (boolean), `published_at` (timestamp nullable), `user_id` (FK -> `users`), `timestamps`.

---

## 6. Persyaratan Non-Fungsional

- **Validasi Server**: Seluruh form CRUD memvalidasi input di sisi server (tipe data, panjang karakter, format gambar maks 2 MB, enum role/kategori).
- **Paginasi & Slug Unik**: Semua daftar konten publik memakai paginasi dan URL detail berbasis slug unik otomatis (jika judul sama, sistem menambahkan sufiks angka unik).
- **Responsivitas**: Tata letak teruji rapi tanpa *horizontal overflow* pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- **Penyimpanan Media**: Abstraksi disk (`config('filesystems.media_disk')`) agar mulus berpindah dari disk `public` (lokal) ke disk `supabase` (S3-compatible) di produksi.
- **Keamanan**: Proteksi CSRF, hashing password bcrypt, middleware otorisasi peran, file `.env` tidak pernah diunggah ke GitHub, dan Data API Supabase dinonaktifkan.

---

## 7. Kriteria Selesai (*Definition of Done*)

1. Seluruh halaman publik (termasuk Layanan Bantuan Hukum dan Artikel Hukum) dapat diakses tanpa login dan responsif di 360 px serta 1366 px.
2. Autentikasi dan pemisahan role (`admin` vs `editor`) berfungsi penuh, dengan `editor` menerima HTTP `403` saat mengakses `/admin/users`.
3. Seluruh CRUD (Berita, Pengumuman, Program Studi, Fasilitas, Layanan Bantuan Hukum, Artikel Hukum, Pengguna) berjalan dengan validasi server, slug unik, dan paginasi.
4. Minimal 5 *feature test* (tersedia 7 suite pengujian) lulus 100% saat menjalankan `php artisan test`.
5. Database berhasil dimigrasikan dan di-seed ke PostgreSQL Supabase, unggahan gambar tersimpan di Supabase Storage, dan Data API Supabase nonaktif.
6. Aplikasi ter-deploy di Vercel dan seluruh fitur publik maupun admin berjalan normal melalui URL publik.
