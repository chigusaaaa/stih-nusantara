@extends('layouts.public')

@section('title', 'Artikel Hukum — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Publikasi & Kajian Ilmiah</span>
        <h1 class="text-3xl sm:text-4xl font-bold mt-1">Artikel Hukum</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base max-w-2xl">
            Kumpulan gagasan, anotasi putusan, dan analisis peraturan perundang-undangan oleh dosen serta praktisi STIH Nusantara.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 mb-8 space-y-4">
        <form method="GET" action="{{ route('legal-articles.index') }}" class="flex flex-col sm:flex-row gap-3">
            @if ($field !== '')
                <input type="hidden" name="field" value="{{ $field }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul artikel atau nama penulis..."
                   class="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-navy-900 focus:outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 cursor-pointer">Cari Artikel</button>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('legal-articles.index', array_filter(['q' => $search])) }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $field === '' ? 'bg-navy-900 text-white border-navy-900' : 'bg-ivory text-slate-700 border-slate-300 hover:border-navy-900' }}">
                Semua Bidang
            </a>
            @foreach ($fields as $f)
                <a href="{{ route('legal-articles.index', array_filter(['field' => $f, 'q' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $field === $f ? 'bg-navy-900 text-white border-navy-900' : 'bg-ivory text-slate-700 border-slate-300 hover:border-navy-900' }}">
                    {{ $f }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($articles as $article)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-gold-500 transition">
                <div>
                    @if ($article->thumbnail_url)
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-44 object-cover">
                    @endif
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded bg-slate-100 text-navy-900 font-semibold">{{ $article->legal_field }}</span>
                            <span class="text-slate-500">{{ optional($article->published_at)->format('d M Y') }}</span>
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-navy-900 leading-snug">
                            <a href="{{ route('legal-articles.show', $article->slug) }}" class="hover:text-gold-600">{{ $article->title }}</a>
                        </h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $article->summary }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-3 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between gap-2">
                    <span>{{ $article->author_name }}</span>
                    <a href="{{ route('legal-articles.show', $article->slug) }}" class="font-semibold text-navy-900 hover:text-gold-600 shrink-0">Baca &rarr;</a>
                </div>
            </article>
        @empty
            <p class="text-slate-500 col-span-3">Tidak ada artikel hukum yang ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $articles->links() }}</div>
</section>
@endsection
