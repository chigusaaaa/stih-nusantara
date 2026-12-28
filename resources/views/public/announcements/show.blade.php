@extends('layouts.public')

@section('title', $item->title . ' — STIH Nusantara')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">&larr; Kembali ke Pengumuman</a>
    <div class="mt-4 flex items-center gap-3 text-xs">
        <span class="px-2.5 py-0.5 rounded font-semibold uppercase {{ $item->priority === 'darurat' ? 'bg-red-100 text-red-800' : ($item->priority === 'penting' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
            {{ $item->priority }}
        </span>
        <span class="text-slate-500">{{ optional($item->published_at)->format('d F Y') }}</span>
    </div>
    <h1 class="mt-3 text-2xl sm:text-4xl font-bold text-navy-900">{{ $item->title }}</h1>
    <div class="mt-6 bg-white rounded-xl border border-slate-200 p-6 sm:p-8 text-slate-700 leading-relaxed whitespace-pre-line">
        {{ $item->content }}
    </div>
</article>
@endsection
