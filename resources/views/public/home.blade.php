@extends('layouts.public')

@section('title', 'STIH Nusantara — Portal Resmi Sekolah Tinggi Ilmu Hukum')

@section('content')
{{-- Hero Section --}}
<section class="bg-navy-900 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="max-w-3xl">
            <span class="inline-block px-3 py-1 rounded-full bg-gold-500/20 border border-gold-500/50 text-amber-300 text-xs font-semibold tracking-wide uppercase mb-4">
                Sekolah Tinggi Ilmu Hukum Nusantara
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-white">
                Menegakkan Nalar Hukum, Melahirkan Praktisi Berintegritas.
            </h1>
            <p class="mt-4 text-slate-200 text-base sm:text-lg leading-relaxed">
                Pusat pendidikan tinggi ilmu hukum, riset konstitusi, dan pengabdian masyarakat melalui Klinik Lembaga Bantuan Hukum (LBH) gratis bagi warga.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('legal-services.index') }}" class="px-5 py-3 rounded-lg bg-gold-500 hover:bg-gold-600 text-navy-950 font-semibold text-sm transition">
                    Layanan Bantuan Hukum
                </a>
                <a href="{{ route('study-programs.index') }}" class="px-5 py-3 rounded-lg border border-slate-400 hover:border-white text-white font-semibold text-sm transition">
                    Jelajahi Program Studi
                </a>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="mt-12 grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg bg-navy-800/80 border border-slate-700 p-4">
                <div class="text-2xl font-serif font-bold text-amber-300">Unggul</div>
                <div class="text-xs text-slate-300 mt-1">Akreditasi Prodi Ilmu Hukum</div>
            </div>
            <div class="rounded-lg bg-navy-800/80 border border-slate-700 p-4">
                <div class="text-2xl font-serif font-bold text-amber-300">{{ $legalServices->count() }}+</div>
                <div class="text-xs text-slate-300 mt-1">Program Layanan LBH Aktif</div>
            </div>
            <div class="rounded-lg bg-navy-800/80 border border-slate-700 p-4">
                <div class="text-2xl font-serif font-bold text-amber-300">25.000+</div>
                <div class="text-xs text-slate-300 mt-1">Koleksi Literatur & Yurisprudensi</div>
            </div>
            <div class="rounded-lg bg-navy-800/80 border border-slate-700 p-4">
                <div class="text-2xl font-serif font-bold text-amber-300">100%</div>
                <div class="text-xs text-slate-300 mt-1">Konsultasi LBH Bebas Biaya</div>
            </div>
        </div>
    </div>
</section>

{{-- Sambutan Ketua & Visi-Misi --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <span class="text-xs font-semibold uppercase tracking-wider text-gold-600">Sambutan Pimpinan</span>
        <h2 class="text-2xl font-bold text-navy-900 mt-1">Sambutan Ketua STIH Nusantara</h2>
        <p class="mt-4 text-slate-600 leading-relaxed text-sm sm:text-base">
            "Pendidikan hukum tidak cukup berhenti pada penguasaan pasal dan doktrin di ruang kuliah. Di STIH Nusantara, kami memadukan ketajaman analisis yuridis, simulasi peradilan semu, serta pengabdian nyata lewat Klinik Lembaga Bantuan Hukum agar setiap lulusan siap membela keadilan secara bermartabat."
        </p>
        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2">
            <div>
                <div class="font-semibold text-navy-900 text-sm">Prof. Dr. H. Ahmad Fauzi, S.H., M.H.</div>
                <div class="text-xs text-slate-500">Ketua Sekolah Tinggi Ilmu Hukum Nusantara</div>
            </div>
            <a href="{{ route('profile') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Selengkapnya &rarr;</a>
        </div>
    </div>

    <div class="lg:col-span-5 bg-navy-900 text-white rounded-xl p-6 sm:p-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Arah Institusi</span>
        <h2 class="text-2xl font-bold text-white mt-1">Visi & Misi</h2>
        <p class="mt-3 text-sm text-slate-200 leading-relaxed">
            <strong>Visi:</strong> Menjadi perguruan tinggi ilmu hukum yang unggul dalam pendidikan klinis hukum, riset konstitusi, dan pelayanan bantuan hukum bagi masyarakat pada tahun 2030.
        </p>
        <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
            <li>Menyelenggarakan pendidikan hukum berbasis praktik peradilan dan etika profesi.</li>
            <li>Mengembangkan publikasi artikel hukum responsif terhadap dinamika regulasi.</li>
            <li>Memperluas akses keadilan melalui layanan bantuan hukum pro bono.</li>
        </ul>
    </div>
</section>

{{-- Modul Khusus 1: Layanan Bantuan Hukum --}}
<section class="bg-white border-y border-slate-200 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-gold-600">Modul Unggulan LBH</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-navy-900 mt-1">Layanan Bantuan Hukum</h2>
            </div>
            <a href="{{ route('legal-services.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Lihat Semua Layanan &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($legalServices as $service)
                <article class="rounded-xl border border-slate-200 bg-ivory/60 p-6 flex flex-col justify-between hover:border-gold-500 transition">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gold-100 text-gold-600">
                            {{ $service->category_label }}
                        </span>
                        <h3 class="mt-3 text-lg font-bold text-navy-900">
                            <a href="{{ route('legal-services.show', $service->slug) }}" class="hover:text-gold-600">{{ $service->title }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $service->summary }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-200/80 text-xs text-slate-500 space-y-1">
                        <div><strong>Jadwal:</strong> {{ $service->schedule }}</div>
                        <a href="{{ route('legal-services.show', $service->slug) }}" class="inline-block mt-2 text-sm font-semibold text-navy-900 hover:text-gold-600">Syarat & Detail &rarr;</a>
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-500 col-span-3">Belum ada layanan bantuan hukum yang aktif.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Modul Khusus 2: Artikel Hukum --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gold-600">Kajian & Publikasi</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-navy-900 mt-1">Artikel Hukum Terbaru</h2>
        </div>
        <a href="{{ route('legal-articles.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Arsip Artikel Hukum &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($legalArticles as $article)
            <article class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-navy-900 bg-slate-100 px-2.5 py-0.5 rounded">{{ $article->legal_field }}</span>
                        <span class="text-slate-500">{{ optional($article->published_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="mt-3 text-lg font-bold text-navy-900 leading-snug">
                        <a href="{{ route('legal-articles.show', $article->slug) }}" class="hover:text-gold-600">{{ $article->title }}</a>
                    </h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $article->summary }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                    Penulis: <strong class="text-slate-700">{{ $article->author_name }}</strong>
                </div>
            </article>
        @empty
            <p class="text-sm text-slate-500 col-span-3">Belum ada artikel hukum yang diterbitkan.</p>
        @endforelse
    </div>
</section>

{{-- Berita & Pengumuman --}}
<section class="bg-white border-y border-slate-200 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-navy-900">Berita Kampus</h2>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Semua Berita &rarr;</a>
            </div>
            <div class="space-y-5">
                @foreach ($latestNews as $item)
                    <article class="p-5 rounded-xl border border-slate-200 hover:border-navy-900/30 transition bg-ivory/40">
                        <div class="text-xs text-slate-500">{{ optional($item->published_at)->format('d M Y') }}</div>
                        <h3 class="text-lg font-bold text-navy-900 mt-1">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-gold-600">{{ $item->title }}</a>
                        </h3>
                        <p class="text-sm text-slate-600 mt-2">{{ $item->excerpt }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-navy-900">Pengumuman</h2>
                <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Semua &rarr;</a>
            </div>
            <div class="space-y-4">
                @foreach ($latestAnnouncements as $ann)
                    <article class="p-4 rounded-xl border border-slate-200 bg-white">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded font-semibold uppercase {{ $ann->priority === 'darurat' ? 'bg-red-100 text-red-800' : ($ann->priority === 'penting' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
                                {{ $ann->priority }}
                            </span>
                            <span class="text-slate-500">{{ optional($ann->published_at)->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-bold text-sm text-navy-900 mt-2 leading-snug">
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-gold-600">{{ $ann->title }}</a>
                        </h3>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Program Studi & Fasilitas --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-navy-900">Program Studi</h2>
            <a href="{{ route('study-programs.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Detail Prodi &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($studyPrograms as $prodi)
                <div class="bg-white rounded-xl border border-slate-200 p-6">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-semibold text-navy-900">{{ $prodi->degree }}</span>
                        <span class="px-2 py-0.5 rounded bg-gold-100 text-gold-600 font-semibold">{{ $prodi->accreditation }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-navy-900">{{ $prodi->name }}</h3>
                    <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $prodi->description }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-navy-900">Fasilitas Kampus</h2>
            <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">Semua Fasilitas &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($facilities as $facility)
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <span class="text-xs font-semibold text-gold-600">{{ $facility->category }}</span>
                    <h3 class="font-bold text-navy-900 mt-1">{{ $facility->name }}</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
