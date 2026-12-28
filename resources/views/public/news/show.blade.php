@extends('layouts.public')

@section('title', $item->title . ' — STIH Nusantara')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('news.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">&larr; Kembali ke Berita</a>
    <div class="mt-4 text-xs text-slate-500">{{ optional($item->published_at)->format('d F Y') }}</div>
    <h1 class="mt-2 text-2xl sm:text-4xl font-bold text-navy-900 leading-tight">{{ $item->title }}</h1>
    <p class="mt-3 text-base text-slate-600">{{ $item->excerpt }}</p>

    @if ($item->thumbnail_url)
        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="mt-6 w-full max-h-96 object-cover rounded-xl border border-slate-200">
    @endif

    <div class="mt-8 bg-white rounded-xl border border-slate-200 p-6 sm:p-8 text-slate-700 leading-relaxed whitespace-pre-line">
        {{ $item->content }}
    </div>

    @if ($related->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-bold text-navy-900 mb-4">Berita Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($related as $rel)
                    <a href="{{ route('news.show', $rel->slug) }}" class="block bg-white rounded-lg border border-slate-200 p-4 hover:border-gold-500">
                        <div class="text-xs text-slate-500">{{ optional($rel->published_at)->format('d M Y') }}</div>
                        <div class="font-bold text-sm text-navy-900 mt-1">{{ $rel->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
