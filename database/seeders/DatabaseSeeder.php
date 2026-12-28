<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@stih-nusantara.ac.id'],
            [
                'name' => 'Administrator STIH Nusantara',
                'password' => Hash::make('AdminStih#2026'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@stih-nusantara.ac.id'],
            [
                'name' => 'Redaksi & Humas STIH',
                'password' => Hash::make('EditorStih#2026'),
                'role' => User::ROLE_EDITOR,
            ]
        );

        $programs = [
            [
                'name' => 'Ilmu Hukum',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Unggul (BAN-PT)',
                'description' => 'Program studi Sarjana Ilmu Hukum berfokus pada penguasaan hukum pidana, hukum perdata, hukum tata negara, dan praktik peradilan modern melalui kurikulum berbasis klinis hukum.',
                'career_prospects' => 'Advokat, Jaksa, Hakim, Legal Officer Korporasi, Notaris/PPAT, Diplomat, dan Peneliti Hukum.',
            ],
            [
                'name' => 'Magister Ilmu Hukum',
                'degree' => 'Magister (S2)',
                'accreditation' => 'Baik Sekali (BAN-PT)',
                'description' => 'Program pascasarjana dengan konsentrasi Hukum Bisnis, Hukum Pemerintahan Daerah, dan Sistem Peradilan Pidana untuk melahirkan akademisi serta praktisi hukum strategis.',
                'career_prospects' => 'Konsultan Hukum Senior, Akademisi/Dosen Hukum, Perancang Peraturan Perundang-undangan, dan Pimpinan Lembaga Hukum.',
            ],
            [
                'name' => 'Hukum Bisnis dan Teknologi',
                'degree' => 'Sarjana (S1)',
                'accreditation' => 'Baik Sekali (BAN-PT)',
                'description' => 'Program studi interdisipliner yang memadukan hukum kontrak, hukum korporasi, perlindungan data pribadi, dan regulasi transaksi elektronik.',
                'career_prospects' => 'Corporate Legal Counsel, Data Protection Officer (DPO), Compliance Specialist, dan Konsultan Hukum Fintech.',
            ],
        ];

        foreach ($programs as $item) {
            StudyProgram::updateOrCreate(['name' => $item['name']], $item);
        }

        $facilities = [
            [
                'name' => 'Ruang Peradilan Semu (Moot Court)',
                'category' => 'Laboratorium Praktik',
                'description' => 'Ruang simulasi persidangan berstandar pengadilan negeri lengkap dengan podium majelis hakim, meja penuntut umum, penasihat hukum, dan sistem perekaman audio-visual.',
                'location' => 'Gedung Utama Lantai 2',
            ],
            [
                'name' => 'Klinik Lembaga Bantuan Hukum (LBH) Kampus',
                'category' => 'Layanan Masyarakat',
                'description' => 'Pusat konsultasi dan pendampingan hukum gratis bagi masyarakat kurang mampu yang dikelola dosen advokat dan mahasiswa tingkat akhir.',
                'location' => 'Gedung Pengabdian Lantai 1',
            ],
            [
                'name' => 'Perpustakaan & Repositori Yurisprudensi',
                'category' => 'Akademik & Riset',
                'description' => 'Koleksi lebih dari 25.000 buku teks hukum, jurnal nasional dan internasional, himpunan peraturan perundang-undangan, serta akses pangkalan data putusan pengadilan.',
                'location' => 'Gedung Perpustakaan Lantai 1–3',
            ],
            [
                'name' => 'Auditorium Konstitusi',
                'category' => 'Ruang Publik',
                'description' => 'Aula berkapasitas 450 peserta untuk kuliah umum, seminar nasional hukum, debat konstitusi, dan sidang terbuka senat akademik.',
                'location' => 'Gedung Rektorat Sayap Timur',
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(['name' => $item['name']], $item);
        }

        $services = [
            [
                'title' => 'Konsultasi Hukum Gratis Masyarakat',
                'category' => 'konsultasi',
                'summary' => 'Layanan konsultasi tatap muka dan daring tanpa biaya bagi masyarakat umum mengenai persoalan hukum perdata, ketenagakerjaan, maupun keluarga.',
                'description' => "Klinik LBH STIH Nusantara menyediakan layanan konsultasi hukum cuma-cuma yang ditangani langsung oleh dosen praktisi hukum dan asisten paralegal terlatih.\n\nPemohon akan memperoleh analisis awal posisi hukum, opsi penyelesaian sengketa, serta rekomendasi langkah administratif maupun litigasi yang tepat.",
                'requirements' => "1. Fotokopi KTP atau identitas diri yang masih berlaku.\n2. Ringkasan kronologi permasalahan hukum.\n3. Dokumen pendukung terkait (kontrak, surat peringatan, atau berkas perkara jika ada).",
                'schedule' => 'Senin – Jumat, pukul 09.00 – 15.00 WITA',
                'contact_info' => 'lbh@stih-nusantara.ac.id | WhatsApp: 0811-5000-0909',
                'is_active' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pendampingan Litigasi Pro Bono',
                'category' => 'litigasi',
                'summary' => 'Pendampingan hukum di tingkat penyidikan hingga persidangan pengadilan bagi warga tidak mampu yang menghadapi perkara pidana atau perdata.',
                'description' => "Program pendampingan litigasi pro bono membantu penerima bantuan hukum sejak pemeriksaan di kepolisian, kejaksaan, hingga persidangan di pengadilan negeri.\n\nLayanan mencakup penyusunan surat kuasa, eksepsi, pledoi, gugatan, jawaban, hingga pendampingan pemeriksaan saksi.",
                'requirements' => "1. Surat Keterangan Tidak Mampu (SKTM) dari kelurahan/desa setempat.\n2. Fotokopi KTP dan Kartu Keluarga.\n3. Surat panggilan resmi atau berkas perkara dari aparat penegak hukum.",
                'schedule' => 'Senin – Kamis, pukul 08.30 – 14.00 WITA (Pendaftaran Berkas)',
                'contact_info' => 'litigasi.lbh@stih-nusantara.ac.id | Telp: (0511) 330-9100',
                'is_active' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Mediasi & Penyelesaian Sengketa Non-Litigasi',
                'category' => 'non-litigasi',
                'summary' => 'Fasilitasi mediasi, negosiasi, dan penyusunan akta perdamaian untuk sengketa pertanahan, utang-piutang, serta hubungan industrial.',
                'description' => "Penyelesaian sengketa di luar pengadilan menawarkan proses yang lebih cepat, berbiaya ringan, dan menjaga hubungan baik antar pihak.\n\nTim mediator bersertifikat STIH Nusantara memfasilitasi pertemuan para pihak secara netral dan membantu merumuskan kesepakatan perdamaian yang berkekuatan hukum.",
                'requirements' => "1. Surat permohonan mediasi yang ditandatangani pemohon.\n2. Identitas para pihak dan alamat korespondensi.\n3. Salinan perjanjian atau bukti transaksi yang disengketakan.",
                'schedule' => 'Selasa & Kamis, pukul 10.00 – 16.00 WITA (Berdasarkan Janji Temu)',
                'contact_info' => 'mediasi@stih-nusantara.ac.id | Gedung Pengabdian Lt. 1',
                'is_active' => true,
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Penyuluhan Hukum Desa & UMKM',
                'category' => 'penyuluhan',
                'summary' => 'Program edukasi hukum keliling tentang legalitas usaha, sertifikasi hak kekayaan intelektual, dan pencegahan tindak pidana siber bagi warga desa serta pelaku UMKM.',
                'description' => "Sebagai bagian dari Tri Dharma Perguruan Tinggi, STIH Nusantara membuka permohonan kegiatan penyuluhan hukum untuk kelurahan, sekolah, komunitas, dan asosiasi UMKM.\n\nMateri dapat disesuaikan dengan kebutuhan lokal, mulai dari perizinan usaha, perlindungan konsumen, hingga literasi hukum digital.",
                'requirements' => "1. Surat permohonan resmi dari perangkat desa, sekolah, atau pengurus komunitas.\n2. Rencana jadwal dan estimasi jumlah peserta minimal 25 orang.\n3. Topik hukum yang diusulkan.",
                'schedule' => 'Pengajuan minimal 14 hari sebelum pelaksanaan kegiatan',
                'contact_info' => 'pengabdian@stih-nusantara.ac.id | Telp: (0511) 330-9102',
                'is_active' => true,
                'user_id' => $editor->id,
            ],
        ];

        foreach ($services as $item) {
            LegalService::updateOrCreate(['title' => $item['title']], $item);
        }

        $articles = [
            [
                'title' => 'Perlindungan Data Pribadi Konsumen dalam Transaksi Perdagangan Elektronik',
                'author_name' => 'Dr. Hendra Wijaya, S.H., M.H.',
                'legal_field' => 'Hukum Siber & Data',
                'summary' => 'Analisis kewajiban pengendali data pribadi berdasarkan UU PDP dan mekanisme pemulihan hak konsumen saat terjadi kebocoran data.',
                'content' => "Pertumbuhan perdagangan elektronik menghadirkan risiko kebocoran data pribadi yang berdampak langsung pada keamanan finansial dan privasi konsumen.\n\nBerdasarkan Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi, pengendali data wajib menerapkan prinsip minimisasi data, meminta persetujuan eksplisit, serta menyampaikan pemberitahuan tertulis paling lambat 3x24 jam sejak kegagalan pelindungan data teridentifikasi.\n\nKonsumen yang dirugikan berhak mengajukan keberatan, penarikan persetujuan, hingga gugatan ganti rugi perdata apabila penyelenggara sistem elektronik terbukti lalai.",
                'reference_law' => 'UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi; UU ITE Perubahan Kedua',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Kedudukan Restorative Justice dalam Penyelesaian Perkara Pidana Ringan',
                'author_name' => 'Ratna Sari Dewi, S.H., LL.M.',
                'legal_field' => 'Hukum Pidana',
                'summary' => 'Tinjauan normatif dan implementatif pendekatan keadilan restoratif pada tahap penyidikan dan penuntutan untuk memulihkan kerugian korban.',
                'content' => "Pendekatan keadilan restoratif menggeser fokus pemidanaan dari sekadar pembalasan menuju pemulihan keadaan semula bagi korban, pelaku, dan masyarakat.\n\nSyarat objektif seperti tindak pidana pertama kali, ancaman pidana tidak melebihi batas ketentuan, serta kesepakatan perdamaian tanpa paksaan menjadi pilar penting agar mekanisme ini tidak disalahgunakan.\n\nKonsistensi koordinasi antar aparat penegak hukum diperlukan untuk menjaga kepastian hukum dan keadilan substantif.",
                'reference_law' => 'Peraturan Kejaksaan RI No. 15 Tahun 2020; Perpol No. 8 Tahun 2021',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Kekuatan Pembuktian Perjanjian Elektronik dalam Sengketa Wanprestasi',
                'author_name' => 'Prof. Dr. Bambang Kusuma, S.H., M.Hum.',
                'legal_field' => 'Hukum Perdata',
                'summary' => 'Syarat sah perjanjian elektronik menurut KUHPerdata dan UU ITE serta praktik penilaian hakim terhadap bukti percakapan digital.',
                'content' => "Transaksi bisnis modern semakin sering disepakati melalui dokumen elektronik, surel, maupun aplikasi pesan singkat.\n\nSelama memenuhi empat syarat sah perjanjian dalam Pasal 1320 KUHPerdata dan dapat diakses, ditampilkan, serta dijamin keutuhannya sesuai UU ITE, kontrak elektronik memiliki kekuatan pembuktian yang setara dengan akta di bawah tangan.\n\nPara pelaku usaha disarankan menggunakan tanda tangan elektronik tersertifikasi untuk meminimalkan sengketa keaslian dokumen di pengadilan.",
                'reference_law' => 'Pasal 1320 KUHPerdata; Pasal 5 dan Pasal 6 UU ITE',
                'is_published' => true,
                'published_at' => now()->subDays(9),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Asas-Asas Umum Pemerintahan yang Baik dalam Pengujian Keputusan Tata Usaha Negara',
                'author_name' => 'Dr. Nurul Hidayah, S.H., M.H.',
                'legal_field' => 'Hukum Administrasi Negara',
                'summary' => 'Peran AUPB sebagai batu uji hakim PTUN dalam menilai keabsahan keputusan pejabat publik dan mencegah penyalahgunaan wewenang.',
                'content' => "Asas-Asas Umum Pemerintahan yang Baik (AUPB) mencakup kepastian hukum, kemanfaatan, ketidakberpihakan, kecermatan, tidak menyalahgunakan kewenangan, keterbukaan, kepentingan umum, dan pelayanan yang baik.\n\nDalam praktik peradilan tata usaha negara, AUPB melengkapi norma tertulis sehingga warga negara tetap terlindungi dari keputusan administratif yang sewenang-wenang.",
                'reference_law' => 'UU No. 30 Tahun 2014 tentang Administrasi Pemerintahan; UU Peradilan Tata Usaha Negara',
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'user_id' => $editor->id,
            ],
        ];

        foreach ($articles as $item) {
            LegalArticle::updateOrCreate(['title' => $item['title']], $item);
        }

        $newsItems = [
            [
                'title' => 'Tim Peradilan Semu STIH Nusantara Raih Juara 1 Kompetisi Nasional 2026',
                'excerpt' => 'Delegasi mahasiswa S1 Ilmu Hukum meraih predikat berkas terbaik dan juara umum pada kompetisi peradilan semu pidana tingkat nasional.',
                'content' => "Delegasi mahasiswa STIH Nusantara berhasil meraih Juara 1 pada Kompetisi Peradilan Semu Tingkat Nasional 2026 setelah mengungguli 24 perguruan tinggi hukum dari seluruh Indonesia.\n\nSelain piala juara umum, tim juga membawa pulang penghargaan Berkas Penuntutan Terbaik dan Majelis Hakim Terbaik. Prestasi ini menjadi bukti kuat efektivitas pembelajaran berbasis praktik di Ruang Moot Court STIH Nusantara.",
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Klinik LBH STIH Nusantara Perluas Layanan Konsultasi Hukum Gratis untuk Pelaku UMKM',
                'excerpt' => 'Program pendampingan legalitas usaha dan konsultasi kontrak dibuka setiap hari kerja di Gedung Pengabdian Lantai 1.',
                'content' => "Klinik Lembaga Bantuan Hukum (LBH) STIH Nusantara resmi meluncurkan desk khusus konsultasi legalitas usaha bagi pelaku UMKM lokal.\n\nLayanan ini mencakup pendampingan pendaftaran merek, penyusunan perjanjian kerja sama kemitraan, serta konsultasi penyelesaian sengketa dagang secara non-litigasi tanpa dipungut biaya.",
                'is_published' => true,
                'published_at' => now()->subDays(4),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Kuliah Umum Hukum Siber: Tantangan Penegakan Hukum di Era Kecerdasan Buatan',
                'excerpt' => 'Lebih dari 350 mahasiswa dan praktisi hukum mengikuti kuliah umum bersama pakar hukum teknologi di Auditorium Konstitusi.',
                'content' => "STIH Nusantara menyelenggarakan kuliah umum bertajuk Tantangan Penegakan Hukum dan Perlindungan Hak Cipta di Era Kecerdasan Buatan.\n\nPara narasumber membahas urgensi pembaruan regulasi bukti elektronik, pertanggungjawaban hukum algoritma, serta etika profesi hukum dalam memanfaatkan teknologi digital.",
                'is_published' => true,
                'published_at' => now()->subDays(7),
                'user_id' => $editor->id,
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(['title' => $item['title']], $item);
        }

        $announcements = [
            [
                'title' => 'Jadwal Pendaftaran Penerimaan Mahasiswa Baru Gelombang I Tahun Akademik 2027/2028',
                'content' => "Pendaftaran mahasiswa baru Program Sarjana (S1) dan Magister (S2) STIH Nusantara Gelombang I dibuka mulai 5 Januari hingga 28 Februari 2027.\n\nCalon mahasiswa dapat menyiapkan ijazah/surat keterangan lulus, transkrip nilai, dan pas foto terbaru untuk proses seleksi berkas dan wawancara akademik.",
                'priority' => 'penting',
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pendaftaran Asisten Paralegal Klinik LBH Semester Genap 2026/2027',
                'content' => "Mahasiswa S1 Ilmu Hukum minimal semester V yang telah lulus mata kuliah Hukum Acara Pidana dan Hukum Acara Perdata dapat mendaftar sebagai Asisten Paralegal Klinik LBH.\n\nPendaftaran dibuka di Sekretariat LBH Gedung Pengabdian Lantai 1 hingga 15 Januari 2027.",
                'priority' => 'umum',
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Penyesuaian Jam Operasional Layanan Administrasi dan LBH Akhir Tahun',
                'content' => "Sehubungan dengan libur nasional akhir tahun, layanan tatap muka administrasi akademik dan Klinik LBH libur pada 31 Desember 2026 – 1 Januari 2027 dan kembali beroperasi normal pada 2 Januari 2027 pukul 08.00 WITA.",
                'priority' => 'darurat',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'user_id' => $admin->id,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
