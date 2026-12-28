@extends('layouts.public')

@section('title', $article->title . ' — Artikel Hukum STIH Nusantara')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('legal-articles.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">&larr; Kembali ke Artikel Hukum</a>

    <div class="mt-4 flex flex-wrap items-center gap-3 text-xs">
        <span class="px-2.5 py-1 rounded bg-navy-900 text-amber-300 font-semibold">{{ $article->legal_field }}</span>
        <span class="text-slate-500">{{ optional($article->published_at)->format('d F Y') }}</span>
        <span class="text-slate-500">&bull; Penulis: <strong class="text-slate-800">{{ $article->author_name }}</strong></span>
    </div>

    <h1 class="mt-3 text-2xl sm:text-4xl font-bold text-navy-900 leading-tight">{{ $article->title }}</h1>
    <p class="mt-3 text-base text-slate-600 leading-relaxed">{{ $article->summary }}</p>

    {{-- Kotak Dasar Hukum & Referensi Peraturan (Revisi 2 Stitch) --}}
    @if ($article->reference_law)
        <div class="mt-6 rounded-xl bg-gold-100/70 border-l-4 border-gold-500 p-4 sm:p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-gold-600">Dasar Hukum & Referensi Peraturan</div>
            <div class="mt-1 text-sm text-navy-900 font-medium">{{ $article->reference_law }}</div>
        </div>
    @endif

    @if ($article->thumbnail_url)
        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="mt-6 w-full max-h-96 object-cover rounded-xl border border-slate-200">
    @endif

    <div class="mt-8 bg-white rounded-xl border border-slate-200 p-6 sm:p-8 text-slate-700 leading-relaxed whitespace-pre-line">
        {{ $article->content }}
    </div>

    @if ($related->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-bold text-navy-900 mb-4">Artikel Hukum Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($related as $rel)
                    <a href="{{ route('legal-articles.show', $rel->slug) }}" class="block bg-white rounded-lg border border-slate-200 p-4 hover:border-gold-500">
                        <div class="text-xs text-gold-600 font-semibold">{{ $rel->legal_field }}</div>
                        <div class="font-bold text-sm text-navy-900 mt-1">{{ $rel->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
