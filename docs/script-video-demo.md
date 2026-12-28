# Script Video Simulasi YouTube (5–8 Menit) & Persiapan Tanya Jawab

- **Nama:** Hazwan Fahmi Ghailan (`C030325124`)
- **Project:** No. 9 — Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)
- **Target Durasi:** 6 menit 30 detik (masuk rentang wajib 5–8 menit)
- **Visibilitas YouTube:** Unlisted atau Public

---

## Pembagian Segmen Video

### 00:00 – 00:45 | Pembukaan & Pengenalan Project
- **Tampilan Layar:** Slide/README proyek + tampilan Beranda live di Vercel.
- **Narasi:**
  > "Halo, perkenalkan saya Hazwan Fahmi Ghailan dengan NIM C030325124 dari D3 Teknik Informatika Kelas 3E Politeknik Negeri Banjarmasin. Di video ini saya akan mendemokan proyek UAS Praktik Web, yaitu Project nomor 9: Portal Institusi Sekolah Tinggi Ilmu Hukum Nusantara atau STIH Nusantara. Aplikasi ini dibangun memakai Laravel 13, Blade, Tailwind CSS, Alpine.js, dengan database PostgreSQL dan Storage di Supabase, lalu di-deploy ke Vercel."

### 00:45 – 01:45 | Alur Kerja PRD, Google Stitch & MCP
- **Tampilan Layar:** Buka `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, dan folder `design/`.
- **Narasi:**
  > "Pengerjaan dimulai dari penyusunan PRD untuk memetakan fitur publik, hak akses admin dan editor, serta 7 tabel utama termasuk modul khusus. Dari PRD tersebut, saya menyusun `AGENTS.md` dan prompt desain untuk Google Stitch, melakukan dua kali revisi untuk responsivitas mobile 360 piksel dan tata letak modul khusus, lalu mengekspornya ke folder `design/` lewat MCP Stitch di Antigravity IDE."

### 01:45 – 03:15 | Demo Halaman Publik & Modul Khusus (Desktop 1366px & Mobile 360px)
- **Tampilan Layar:** URL live Vercel di browser. Klik menu satu per satu, lalu buka DevTools untuk menunjukkan lebar 360 px.
- **Narasi:**
  > "Di halaman publik yang dapat diakses tanpa login, terdapat hero section, sambutan Ketua STIH Nusantara, visi dan misi, berita, pengumuman, program studi, fasilitas, serta footer. Untuk modul khusus Project 9, pertama ada **Layanan Bantuan Hukum** dengan filter kategori seperti konsultasi, litigasi, non-litigasi, dan penyuluhan. Ketika dibuka detailnya lewat slug unik, tampil syarat pemohon, jadwal, dan kontak LBH. Kedua ada **Artikel Hukum** yang dilengkapi pencarian, filter bidang hukum, serta kotak dasar hukum dan referensi peraturan. Jika kita ubah viewport ke 360 piksel, navigasi otomatis berubah menjadi menu mobile berbasis Alpine.js dan seluruh kartu tertata rapi tanpa scroll samping."

### 03:15 – 04:45 | Demo Login, RBAC (Admin vs Editor 403), dan CRUD Modul Khusus
- **Tampilan Layar:** Masuk ke `/login`.
  1. Login sebagai **Admin** (`admin@stih-nusantara.ac.id`): tunjukkan Dashboard, buka menu **Layanan Bantuan Hukum**, tambah 1 layanan baru (beserta upload gambar jika sudah terhubung Supabase Storage), lihat hasilnya langsung muncul di halaman publik. Tunjukkan menu **Manajemen Pengguna**.
  2. Logout, lalu login sebagai **Editor** (`editor@stih-nusantara.ac.id`): tunjukkan sidebar editor tidak menampilkan Manajemen Pengguna. Ketik manual URL `/admin/users` di address bar -> tunjukkan halaman **403 Forbidden**.
- **Narasi:**
  > "Pada sisi backend, saya menerapkan dua role, yaitu admin dan editor. Admin memiliki akses penuh ke seluruh modul termasuk manajemen pengguna, program studi, dan fasilitas. Sekarang kita coba tambah satu data Layanan Bantuan Hukum dan hasilnya langsung tersimpan ke PostgreSQL Supabase dengan slug unik otomatis. Selanjutnya, jika saya login sebagai editor dan mencoba mengakses URL `/admin/users` secara langsung, middleware role langsung menolak dengan status 403 Forbidden."

### 04:45 – 05:45 | Bukti Automated Test (`php artisan test`) & Konfigurasi Supabase
- **Tampilan Layar:** Terminal menampilkan hasil `php artisan test`, lalu buka tab dashboard Supabase (Table Editor + Data API nonaktif + Storage).
- **Narasi:**
  > "Untuk memastikan validasi server, slug unik, CRUD, dan aturan otorisasi 403 berjalan konsisten, saya membuat 7 suite feature test dan semuanya lulus saat menjalankan `php artisan test`. Di sisi infrastruktur, seluruh 7 tabel berjalan di PostgreSQL Supabase, Data API sudah dinonaktifkan demi keamanan, dan unggahan gambar diarahkan ke Supabase Storage."

### 05:45 – 06:30 | Penutup & Repository GitHub
- **Tampilan Layar:** Halaman repo GitHub (tunjukkan `.env` tidak ada di repo, hanya `.env.example`).
- **Narasi:**
  > "Seluruh kode sumber, dokumentasi PRD, prompt, dan hasil desain sudah diunggah ke GitHub tanpa menyertakan file `.env` maupun API key. Sekian demo proyek UAS Praktik Web saya, terima kasih."

---

## Antisipasi Pertanyaan Dosen Penguji (Q&A)

1. **Bagaimana cara sistem mencegah `editor` mengakses Manajemen Pengguna?**
   - Menggunakan middleware kustom `EnsureUserHasRole` (`app/Http/Middleware/EnsureUserHasRole.php`) yang didaftarkan dengan alias `role` di `bootstrap/app.php`. Rute `/admin/users` dibungkus `middleware('role:admin')`; jika `$request->user()->role` tidak cocok, sistem memanggil `abort(403)`. Ini juga dibuktikan lewat `tests/Feature/RoleAuthorizationTest.php`.
2. **Bagaimana cara menangani slug unik jika ada dua berita atau layanan dengan judul sama?**
   - Menggunakan trait `App\Models\Concerns\HasUniqueSlug`. Saat `creating` atau `updating`, trait membuat slug dasar via `Str::slug($title)`, lalu mengecek ke database; jika sudah ada, ia menambahkan sufiks `-2`, `-3`, dst. sampai unik.
3. **Kenapa migrasi bisa berjalan mulus dari MySQL lokal ke PostgreSQL Supabase?**
   - Di migration saya menghindari tipe `ENUM` native MySQL dan memakai tipe `string` + validasi enum di Laravel, serta menghindari query SQL mentah khusus MySQL. Di `.env`, cukup ganti `DB_CONNECTION=pgsql` dan kredensial pooler Supabase.
4. **Bagaimana gambar dipindahkan dari lokal ke Supabase Storage tanpa mengubah controller?**
   - Semua upload lewat helper `App\Support\MediaStorage` yang membaca `config('filesystems.media_disk')`. Di lokal nilainya `public`, sedangkan di produksi cukup ubah `MEDIA_DISK=supabase` yang memakai driver `s3` ke endpoint S3 Supabase Storage.
5. **Mengapa Data API Supabase dinonaktifkan?**
   - Karena seluruh akses database sudah dikontrol penuh oleh backend Laravel melalui koneksi PostgreSQL server-side (dengan autentikasi, CSRF, dan middleware role), sehingga menonaktifkan Data API (PostgREST) menutup permukaan serangan akses langsung ke tabel dari publik.
