@extends('layouts.public')

@section('title', 'Layanan Bantuan Hukum — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Klinik LBH STIH Nusantara</span>
        <h1 class="text-3xl sm:text-4xl font-bold mt-1">Layanan Bantuan Hukum</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base max-w-2xl">
            Program pendampingan, konsultasi gratis, mediasi, dan penyuluhan hukum untuk memperluas akses keadilan bagi masyarakat.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Search & Category Filter (Responsive 360px wrap chips) --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 mb-8 space-y-4">
        <form method="GET" action="{{ route('legal-services.index') }}" class="flex flex-col sm:flex-row gap-3">
            @if ($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari layanan bantuan hukum..."
                   class="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-navy-900 focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 cursor-pointer">Cari Layanan</button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('legal-services.index', array_filter(['q' => $search])) }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $category === '' ? 'bg-navy-900 text-white border-navy-900' : 'bg-ivory text-slate-700 border-slate-300 hover:border-navy-900' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $key => $label)
                <a href="{{ route('legal-services.index', array_filter(['category' => $key, 'q' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $category === $key ? 'bg-navy-900 text-white border-navy-900' : 'bg-ivory text-slate-700 border-slate-300 hover:border-navy-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Grid Layanan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($services as $service)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-gold-500 transition">
                <div>
                    @if ($service->image_url)
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-44 object-cover">
                    @endif
                    <div class="p-6">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gold-100 text-gold-600">
                            {{ $service->category_label }}
                        </span>
                        <h2 class="mt-3 text-lg font-bold text-navy-900 leading-snug">
                            <a href="{{ route('legal-services.show', $service->slug) }}" class="hover:text-gold-600">{{ $service->title }}</a>
                        </h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $service->summary }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-3 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                    <div><strong class="text-slate-700">Jadwal:</strong> {{ $service->schedule }}</div>
                    <div><strong class="text-slate-700">Kontak:</strong> {{ $service->contact_info }}</div>
                    <a href="{{ route('legal-services.show', $service->slug) }}" class="inline-block pt-1 text-sm font-semibold text-navy-900 hover:text-gold-600">
                        Lihat Syarat & Detail &rarr;
                    </a>
                </div>
            </article>
        @empty
            <p class="text-slate-500 col-span-3">Tidak ada layanan bantuan hukum yang cocok dengan pencarian Anda.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $services->links() }}</div>
</section>
@endsection
