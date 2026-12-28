@extends('layouts.public')

@section('title', 'Profil & Visi Misi — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Profil & Visi Misi</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base max-w-2xl">Mengenal jati diri, arah strategis, dan komitmen Sekolah Tinggi Ilmu Hukum Nusantara.</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-navy-900">Sambutan Ketua STIH Nusantara</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">
            Selamat datang di portal resmi Sekolah Tinggi Ilmu Hukum Nusantara. Sejak berdiri, STIH Nusantara mendedikasikan diri pada pengembangan ilmu hukum yang adaptif terhadap perkembangan masyarakat, teknologi digital, dan tantangan penegakan keadilan.
        </p>
        <p class="mt-3 text-slate-600 leading-relaxed">
            Melalui sinergi perkuliahan, laboratorium peradilan semu, publikasi artikel hukum, serta Klinik Lembaga Bantuan Hukum (LBH) yang melayani masyarakat secara pro bono, kami menyiapkan lulusan yang kompeten secara akademik sekaligus peka terhadap nilai kemanusiaan.
        </p>
        <div class="mt-5 font-semibold text-navy-900">Prof. Dr. H. Ahmad Fauzi, S.H., M.H. — Ketua STIH Nusantara</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-navy-900 text-white rounded-xl p-6 sm:p-8">
            <h2 class="text-xl font-bold text-amber-300">Visi</h2>
            <p class="mt-3 text-sm sm:text-base text-slate-200 leading-relaxed">
                Menjadi perguruan tinggi ilmu hukum yang unggul dalam pendidikan klinis hukum, riset konstitusi, dan pelayanan bantuan hukum bagi masyarakat pada tahun 2030.
            </p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
            <h2 class="text-xl font-bold text-navy-900">Misi</h2>
            <ul class="mt-3 space-y-2 text-sm text-slate-600 list-disc pl-5">
                <li>Menyelenggarakan pendidikan tinggi hukum yang profesional, kritis, dan beretika.</li>
                <li>Menghasilkan penelitian serta artikel hukum yang relevan bagi pembaruan regulasi nasional.</li>
                <li>Memberikan layanan bantuan hukum pro bono dan penyuluhan hukum kepada masyarakat luas.</li>
                <li>Menjalin kemitraan aktif dengan lembaga peradilan, organisasi advokat, dan instansi pemerintah.</li>
            </ul>
        </div>
    </div>
</section>
@endsection
