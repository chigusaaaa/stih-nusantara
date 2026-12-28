# Panduan Eksekusi Akhir: Stitch, Lokal, Supabase, dan Vercel

Panduan ini merangkum langkah-langkah yang perlu dijalankan langsung dengan akun pribadi untuk menyelesaikan **Tugas 3–6, 7, 10, 11, dan 12** beserta tangkapan layar yang diminta di soal UAS.

---

## 1. Setup Lokal di PC (Windows 11 / Laragon) — Tugas 7, 8, 9

1. Buka terminal (PowerShell / Laragon Terminal) di folder proyek:
   ```powershell
   cd "C:\Users\kokomi\Documents\Tugas-Tugas-Coolyeah\UAS-WEB-3E-STIH-Nusantara"
   ```
2. Pastikan PHP >= 8.3, Composer, Node.js, dan MySQL aktif (di Laragon klik **Start All**).
3. Jalankan skrip setup otomatis:
   ```powershell
   .\setup.ps1
   ```
   Atau jalankan manual:
   ```powershell
   composer install
   npm install
   npm run build
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL lokal bernama `stih_nusantara` (via HeidiSQL / phpMyAdmin / CLI MySQL), sesuaikan `DB_*` di `.env`, lalu jalankan:
   ```powershell
   php artisan storage:link
   php artisan migrate --seed
   php artisan test
   ```
5. Jalankan server lokal untuk cek tampilan 360 px dan 1366 px:
   ```powershell
   php artisan serve
   ```
   - **Akun Admin default:** `admin@stih-nusantara.ac.id` / `AdminStih#2026`
   - **Akun Editor default:** `editor@stih-nusantara.ac.id` / `EditorStih#2026`
6. Ambil bukti Tugas 7–9:
   - Screenshot `opencode --version` (Tugas 7).
   - Screenshot tampilan desktop `1366 px` dan mobile `360 px` di Chrome DevTools (Tugas 8).
   - Screenshot output `php artisan test` yang semua hijau/PASS (Tugas 9).

---

## 2. Google Stitch & MCP Antigravity — Tugas 3, 4, 5, 6

1. **Tugas 3:** Buat akun di Google Stitch, buat proyek baru bernama `Portal STIH Nusantara`, lalu ambil **screenshot halaman proyek**.
2. **Tugas 4:** Salin prompt dari `docs/prompt-desain.md` (Versi 1) ke Stitch. Setelah hasil keluar, jalankan **Prompt Revisi 1** lalu **Prompt Revisi 2**. Ambil **screenshot semua halaman** dan isi tabel Log Revisi di `docs/prompt-desain.md`.
3. **Tugas 5:** Buat **API Key Stitch** di pengaturan akun Stitch. Ambil **screenshot dengan API key disamarkan (blur/sensor)**. Jangan pernah simpan API key di repo GitHub!
4. **Tugas 6:** Hubungkan **MCP Stitch** ke **Antigravity IDE**, jalankan perintah daftar proyek Stitch, lalu ekspor hasil desain ke folder `design/` di proyek ini. Ambil **screenshot hasil perintah daftar proyek Stitch dan isi folder `design/`**.

---

## 3. Supabase (PostgreSQL + Storage + Nonaktifkan Data API) — Tugas 10 & 11

1. **Tugas 10:**
   - Daftar/masuk ke dashboard Supabase dan buat proyek baru (`stih-nusantara-db`, region Singapore `ap-southeast-1`).
   - **WAJIB — Nonaktifkan Data API:** Masuk ke **Project Settings -> Data API**, lalu matikan toggle **Enable Data API** (PostgREST). Ambil **screenshot dashboard Supabase dan status Data API nonaktif**.
2. **Buat Bucket Storage:**
   - Masuk ke **Storage -> New Bucket**, buat bucket bernama `portal-media` dengan akses **Public bucket** aktif.
   - Masuk ke **Storage -> Settings -> S3 Access Keys**, buat access key baru (simpan `Access Key ID` dan `Secret Access Key`).
3. **Tugas 11 — Migrasi ke PostgreSQL & Storage:**
   - Ambil kredensial PostgreSQL dari **Connect -> Transaction Pooler / Direct Connection**.
   - Update `.env` lokal sementara untuk mengarah ke Supabase PostgreSQL & Storage:
     ```env
     DB_CONNECTION=pgsql
     DB_HOST=<pooler-host-supabase>
     DB_PORT=6543
     DB_DATABASE=postgres
     DB_USERNAME=postgres.<project-ref>
     DB_PASSWORD=<password-supabase>
     DB_SSLMODE=require

     MEDIA_DISK=supabase
     SUPABASE_S3_KEY=<s3-access-key-id>
     SUPABASE_S3_SECRET=<s3-secret-access-key>
     SUPABASE_S3_REGION=ap-southeast-1
     SUPABASE_S3_BUCKET=portal-media
     SUPABASE_S3_ENDPOINT=<endpoint-s3-supabase>
     SUPABASE_S3_URL=<public-url-bucket-portal-media>
     ```
   - Jalankan migrasi dan seed ke PostgreSQL Supabase:
     ```powershell
     php artisan migrate:fresh --seed
     ```
   - Uji unggah 1 gambar berita atau layanan bantuan hukum lewat admin panel lokal agar masuk ke bucket `portal-media`.
   - Ambil **screenshot Table Editor Supabase** (memperlihatkan 7 tabel terisi) dan **screenshot hasil terminal `php artisan migrate --seed`**.

---

## 4. Push ke GitHub & Deploy ke Vercel — Tugas 12

1. **Inisialisasi Git & Push ke GitHub:**
   ```powershell
   git init
   git add .
   git status   # PASTIKAN .env TIDAK IKUT TER-STAGE!
   git commit -m "feat: portal STIH Nusantara (Project 9 UAS Web)"
   git branch -M main
   git remote add origin <URL-repo-GitHub-kamu>
   git push -u origin main
   ```
2. **Deploy ke Vercel:**
   - Masuk ke dashboard Vercel -> **Add New Project** -> Import repositori GitHub proyek ini.
   - Tambahkan seluruh **Environment Variables** di Vercel Project Settings:
     - `APP_NAME="STIH Nusantara"`
     - `APP_ENV=production`
     - `APP_DEBUG=false`
     - `APP_KEY=<hasil php artisan key:generate --show>`
     - `APP_URL=<URL-domain-Vercel-kamu>`
     - `SESSION_DRIVER=cookie` (atau `database`)
     - `CACHE_STORE=array`
     - `LOG_CHANNEL=stderr`
     - Semua variabel `DB_*` (Supabase PostgreSQL) dan `MEDIA_DISK=supabase` + `SUPABASE_S3_*`.
   - Klik **Deploy**.
3. **Verifikasi Online:**
   - Buka URL Vercel di browser dan uji: Beranda, Berita, Pengumuman, Layanan Bantuan Hukum, Artikel Hukum, Login Admin, CRUD modul khusus, dan uji Login Editor ditolak 403 di `/admin/users`.
   - Catat URL Vercel, tautan GitHub, dan kirim akun admin uji secara terpisah ke dosen penguji sesuai ketentuan Tugas 12.
