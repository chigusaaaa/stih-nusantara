@extends('layouts.public')

@section('title', 'Berita Kampus — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Berita Institusi</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base">Kabar terbaru kegiatan akademik, prestasi mahasiswa, dan pengabdian masyarakat.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="GET" action="{{ route('news.index') }}" class="mb-8 flex flex-col sm:flex-row gap-3 max-w-xl">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita..."
               class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-navy-900 focus:outline-none">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 cursor-pointer">Cari</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($news as $item)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                @if ($item->thumbnail_url)
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full h-44 object-cover">
                @endif
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs text-slate-500">{{ optional($item->published_at)->format('d M Y') }}</div>
                        <h2 class="text-lg font-bold text-navy-900 mt-1 leading-snug">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-gold-600">{{ $item->title }}</a>
                        </h2>
                        <p class="text-sm text-slate-600 mt-2">{{ $item->excerpt }}</p>
                    </div>
                    <a href="{{ route('news.show', $item->slug) }}" class="mt-4 inline-block text-sm font-semibold text-navy-900 hover:text-gold-600">Baca Selengkapnya &rarr;</a>
                </div>
            </article>
        @empty
            <p class="text-slate-500 col-span-3">Tidak ada berita yang ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $news->links() }}</div>
</section>
@endsection
