@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Portal STIH Nusantara')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-semibold uppercase text-gold-600">Layanan Bantuan Hukum</div>
        <div class="text-3xl font-serif font-bold text-navy-900 mt-2">{{ $stats['legal_services'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-semibold uppercase text-gold-600">Artikel Hukum</div>
        <div class="text-3xl font-serif font-bold text-navy-900 mt-2">{{ $stats['legal_articles'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-semibold uppercase text-slate-500">Berita & Pengumuman</div>
        <div class="text-3xl font-serif font-bold text-navy-900 mt-2">{{ $stats['news'] + $stats['announcements'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-semibold uppercase text-slate-500">Prodi / Fasilitas / User</div>
        <div class="text-3xl font-serif font-bold text-navy-900 mt-2">{{ $stats['study_programs'] }} / {{ $stats['facilities'] }} / {{ $stats['users'] }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Layanan Bantuan Hukum Terbaru</h2>
            <a href="{{ route('admin.legal-services.create') }}" class="text-xs font-semibold text-gold-600 hover:underline">+ Tambah</a>
        </div>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($recentServices as $srv)
                <li class="py-2.5 flex items-center justify-between gap-2">
                    <span class="truncate font-medium text-slate-700">{{ $srv->title }}</span>
                    <span class="px-2 py-0.5 rounded text-xs {{ $srv->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $srv->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </li>
            @empty
                <li class="py-2 text-slate-500">Belum ada data.</li>
            @endforelse
        </ul>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-navy-900">Artikel Hukum Terbaru</h2>
            <a href="{{ route('admin.legal-articles.create') }}" class="text-xs font-semibold text-gold-600 hover:underline">+ Tambah</a>
        </div>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($recentArticles as $art)
                <li class="py-2.5 flex items-center justify-between gap-2">
                    <span class="truncate font-medium text-slate-700">{{ $art->title }}</span>
                    <span class="text-xs text-slate-500 shrink-0">{{ $art->legal_field }}</span>
                </li>
            @empty
                <li class="py-2 text-slate-500">Belum ada data.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
