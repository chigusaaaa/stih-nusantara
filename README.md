# Portal Institusi Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)

Proyek Ujian Akhir Semester (UAS) Mata Kuliah **Praktik Web** — Semester III, D3 Teknik Informatika Kelas 3E, Politeknik Negeri Banjarmasin.

- **Nama Mahasiswa:** Hazwan Fahmi Ghailan
- **NIM:** C030325124
- **Nomor Project:** 9 — Sekolah Tinggi Hukum
- **Modul Khusus:** Layanan Bantuan Hukum (`legal_services`) & Artikel Hukum (`legal_articles`)
- **Stack:** Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel

## Fitur Utama
- **Halaman Publik:** Beranda (Hero, Sambutan Ketua, Visi-Misi, Sorotan LBH & Artikel Hukum, Berita, Pengumuman, Prodi, Fasilitas, Footer), Profil, Program Studi, Fasilitas, Berita, Pengumuman, **Layanan Bantuan Hukum** (filter kategori & pencarian), dan **Artikel Hukum** (filter bidang hukum, pencarian, kotak dasar hukum).
- **Panel Admin & RBAC:** Autentikasi login/logout dengan 2 role (`admin` akses penuh; `editor` akses Berita, Pengumuman, Layanan Bantuan Hukum, dan Artikel Hukum — ditolak `403` pada Manajemen Pengguna, Prodi, dan Fasilitas).
- **Pengujian Otomatis:** 7 suite *Feature Test* di `tests/Feature/` termasuk pembuktian `editor` ditolak `403` pada `/admin/users`.
- **Siap Produksi:** Kompatibel MySQL & PostgreSQL Supabase, abstraksi upload `MediaStorage` untuk Supabase Storage S3, serta `vercel.json` + `api/index.php` untuk Vercel.

## Struktur Dokumentasi
- `docs/PRD.md` — Product Requirements Document (Tugas 1)
- `AGENTS.md` — Panduan kerja agen pengkodean (Tugas 2)
- `docs/prompt-desain.md` — Prompt Google Stitch + log revisi 2x (Tugas 2 & 4)
- `docs/prompt-frontend.md` — Prompt frontend OpenCode (Tugas 8)
- `docs/prompt-backend.md` — Prompt backend OpenCode (Tugas 9)
- `docs/panduan-deploy-supabase-vercel.md` — Panduan setup lokal, Stitch/MCP, Supabase, dan Vercel
- `docs/script-video-demo.md` — Naskah video demo YouTube 5–8 menit & Q&A penguji
- `docs/laporan-template.html` — Template HTML Laporan Praktikum siap cetak PDF setelah tempel screenshot

## Menjalankan Secara Lokal
```powershell
.\setup.ps1
php artisan migrate --seed
php artisan test
php artisan serve
```
Akun default hasil seeder (ganti password sebelum produksi):
- **Admin:** `admin@stih-nusantara.ac.id` / `AdminStih#2026`
- **Editor:** `editor@stih-nusantara.ac.id` / `EditorStih#2026`
