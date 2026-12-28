# Prompt Frontend — Portal STIH Nusantara (Tugas 8)

Prompt berikut digunakan pada **OpenCode** untuk membangun seluruh antarmuka publik dan tata letak responsif berdasarkan `docs/PRD.md` dan hasil ekspor desain di folder `design/`.

---

## Prompt yang Digunakan

> Baca `docs/PRD.md`, `AGENTS.md`, dan referensi desain di folder `design/`.
> Bangun seluruh tampilan frontend **Portal Institusi Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)** menggunakan **Laravel 13 Blade**, **Tailwind CSS v4**, dan **Alpine.js** dengan ketentuan:
>
> 1. **Layout Utama (`resources/views/layouts/public.blade.php`):**
>    - Palet warna editorial hukum: Deep Navy (`#0F2137`), Brass Gold (`#B8860B`), Warm Ivory (`#FAF8F4`), teks Slate/Charcoal berkontras tinggi.
>    - Navbar responsif dengan menu desktop lengkap dan drawer menu mobile berbasis Alpine.js (`x-data="{ open: false }"`) yang rapi pada lebar **360 px** dan **1366 px** tanpa horizontal overflow.
>    - Footer 4 kolom berisi identitas kampus, navigasi cepat, jam operasional Klinik LBH, dan tautan masuk admin.
>
> 2. **Halaman Publik Wajib:**
>    - `home.blade.php`: Hero + statistik, Sambutan Ketua STIH Nusantara, Visi & Misi, sorotan **Layanan Bantuan Hukum** & **Artikel Hukum**, Berita Terbaru, Pengumuman Terbaru, Program Studi, dan Fasilitas Kampus.
>    - `profile.blade.php`: Halaman Profil, Sambutan lengkap, dan Visi-Misi institusi.
>    - `study-programs.blade.php`: Daftar Program Studi dengan jenjang, akreditasi, dan prospek karier.
>    - `facilities.blade.php`: Katalog Fasilitas Kampus dengan kategori dan lokasi.
>    - `news/index.blade.php` & `news/show.blade.php`: Daftar berita dengan pencarian, paginasi, dan halaman detail berbasis slug.
>    - `announcements/index.blade.php` & `announcements/show.blade.php`: Daftar pengumuman dengan badge prioritas, paginasi, dan halaman detail berbasis slug.
>
> 3. **Halaman Modul Khusus Project 9:**
>    - `legal-services/index.blade.php` & `legal-services/show.blade.php`: Katalog Layanan Bantuan Hukum dengan pencarian, filter kategori (`konsultasi`, `litigasi`, `non-litigasi`, `penyuluhan`), paginasi, serta halaman detail dengan kotak terpisah untuk persyaratan pemohon, jadwal, dan kontak LBH.
>    - `legal-articles/index.blade.php` & `legal-articles/show.blade.php`: Katalog Artikel Hukum dengan pencarian, filter bidang hukum, paginasi, serta halaman detail yang menampilkan penulis, bidang hukum, dan kotak "Dasar Hukum / Referensi Peraturan".
>
> 4. **Layout & Halaman Panel Admin (`resources/views/layouts/admin.blade.php`):**
>    - Sidebar responsif dengan Alpine.js drawer untuk mobile 360 px.
>    - Menu sidebar otomatis menyesuaikan role (`admin` melihat semua menu termasuk Program Studi, Fasilitas, dan Manajemen Pengguna; `editor` melihat Dashboard, Berita, Pengumuman, Layanan Bantuan Hukum, dan Artikel Hukum).
>    - Tampilkan flash message sukses/error dan validasi field pada setiap form.
>
> Pastikan seluruh aset dikompilasi dengan Vite (`npm run build`) dan tidak ada teks terpotong atau overflow pada lebar 360 px maupun 1366 px.
