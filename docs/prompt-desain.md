# Prompt Desain Google Stitch — Portal STIH Nusantara (Project 9)

Gunakan prompt di bawah ini secara berurutan di **Google Stitch** (Tugas 3 & 4), lalu lakukan minimal **2 kali revisi** dan dokumentasikan hasil revisi beserta tangkapan layarnya untuk Laporan Praktikum.

---

## Prompt Utama (Versi 1 — Desain Awal)

> Buatkan desain antarmuka web portal institusi perguruan tinggi hukum bernama **Sekolah Tinggi Ilmu Hukum Nusantara (STIH Nusantara)** dengan gaya editorial akademik modern yang berwibawa, bersih, dan mudah dibaca.
>
> **Palet Warna & Tipografi:**
> - Warna utama: Deep Navy (`#0F2137`) untuk header, footer, dan aksen otoritatif.
> - Warna aksen: Warm Brass Gold (`#B8860B`) untuk garis aksen, badge kategori, dan tombol CTA sekunder.
> - Latar belakang: Warm Ivory (`#FAF8F4`) dan putih bersih (`#FFFFFF`) untuk kartu konten.
> - Teks: Charcoal (`#1E293B`) dan Slate (`#475569`).
> - Tipografi: Font serif elegan (Merriweather / Playfair Display) untuk judul dan heading, dipadukan dengan font sans-serif bersih (Inter) untuk isi teks dan navigasi.
>
> **Halaman & Seksi yang Harus Dibuat (Desktop 1366px & Mobile 360px):**
> 1. **Beranda (Homepage):**
>    - Top bar & Navbar sticky dengan logo STIH Nusantara, menu (Beranda, Profil, Program Studi, Fasilitas, Berita, Pengumuman, Bantuan Hukum, Artikel Hukum), serta tombol "Masuk Admin".
>    - Hero section berlatar navy gelap dengan judul tegas, subjudul tentang pendidikan hukum unggul dan pengabdian keadilan, 2 tombol CTA ("Ajukan Bantuan Hukum" dan "Lihat Program Studi"), serta 4 kartu statistik ringkas (Akreditasi, Alumni, Layanan LBH, Jurnal & Artikel).
>    - Seksi Sambutan Ketua STIH Nusantara (layout 2 kolom: potret/monogram formal dan kutipan sambutan).
>    - Seksi Visi & Misi dalam tata letak kartu editorial yang rapi.
>    - Seksi Sorotan Modul Khusus: **Layanan Bantuan Hukum (LBH)** (3 kartu layanan aktif dengan badge kategori, jadwal, dan tombol detail) dan **Artikel Hukum Terbaru** (3 kartu kajian hukum dengan bidang hukum, penulis, dan referensi undang-undang).
>    - Seksi Berita Terbaru (grid 3 kolom dengan thumbnail dan tanggal) dan Pengumuman Terbaru (daftar bersih dengan badge prioritas).
>    - Seksi Program Studi & Fasilitas Kampus (Ruang Peradilan Semu, Perpustakaan Hukum, Klinik LBH).
>    - Footer informatif 4 kolom berisi alamat kampus, tautan cepat, jam layanan LBH, dan hak cipta.
> 2. **Halaman Modul Khusus — Layanan Bantuan Hukum (`/layanan-bantuan-hukum`):**
>    - Header halaman dengan banner ringkas, bar pencarian, dan filter kategori (`Semua`, `Konsultasi`, `Litigasi`, `Non-Litigasi`, `Penyuluhan`).
>    - Grid kartu layanan berisi judul, kategori, ringkasan, jadwal, dan tombol "Lihat Syarat & Detail".
> 3. **Halaman Modul Khusus — Artikel Hukum (`/artikel-hukum`):**
>    - Bar pencarian dan filter bidang hukum (`Pidana`, `Perdata`, `Tata Negara`, `Bisnis`, `Siber`).
>    - Daftar artikel dengan tampilan editorial, nama penulis, dasar hukum, tanggal terbit, dan paginasi.
> 4. **Panel Admin Dashboard (`/admin/dashboard`):**
>    - Sidebar navy di kiri dengan navigasi: Dashboard, Berita, Pengumuman, Layanan Bantuan Hukum, Artikel Hukum, Program Studi, Fasilitas, dan Manajemen Pengguna.
>    - Area konten dengan kartu ringkasan angka statistik dan tabel data terbaru beserta tombol aksi Edit/Hapus.

---

## Prompt Revisi 1 (Perbaikan Hierarki Visual & Keterbacaan Mobile 360px)

> Revisi desain sebelumnya dengan fokus pada keterbacaan dan tampilan mobile (360 px):
> 1. Perkecil padding vertikal di Hero section mobile agar tombol CTA utama ("Ajukan Bantuan Hukum") langsung terlihat *above the fold* tanpa perlu scroll jauh.
> 2. Ubah filter kategori pada halaman **Layanan Bantuan Hukum** dan **Artikel Hukum** menjadi bar horizontal yang rapi (atau *wrap chips*) agar tidak terpotong di layar 360 px.
> 3. Tingkatkan kontras badge kategori (`Litigasi`, `Non-Litigasi`, `Konsultasi`, `Darurat`) agar memenuhi standar aksesibilitas WCAG AA.

---

## Prompt Revisi 2 (Penguatan Modul Khusus & Konsistensi Panel Admin)

> Revisi kedua untuk memperkuat identitas modul khusus Sekolah Tinggi Hukum dan konsistensi panel admin:
> 1. Pada halaman detail **Layanan Bantuan Hukum**, pisahkan kotak "Persyaratan Pemohon" dan "Jadwal & Kontak LBH" ke dalam sidebar informasi (sticky di desktop, bertumpuk rapi di mobile) agar calon pemohon mudah memindai informasi penting.
> 2. Pada halaman detail **Artikel Hukum**, tambahkan kotak khusus "Dasar Hukum & Referensi Peraturan" di bagian atas isi artikel dengan aksen garis kiri warna emas (`#B8860B`).
> 3. Pada **Panel Admin**, tambahkan indikator badge peran pengguna (`Admin` / `Editor`) di header dan tombol hamburger menu untuk membuka sidebar pada layar mobile 360 px.

---

## Log Revisi

| Versi | Tanggal | Ringkasan Perubahan | Status |
|---|---|---|---|
| V1 | 28 Desember 2026 | Pembuatan desain awal seluruh halaman utama, modul LBH, artikel hukum, dan dashboard admin | Selesai |
| V2 (Revisi 1) | 28 Desember 2026 | Penyesuaian responsivitas mobile 360 px, posisi CTA *above the fold*, dan peningkatan kontras badge | Selesai |
| V3 (Revisi 2) | 28 Desember 2026 | Penambahan sidebar syarat/jadwal pada detail LBH, kotak dasar hukum pada artikel, serta indikator role di admin | Selesai |
