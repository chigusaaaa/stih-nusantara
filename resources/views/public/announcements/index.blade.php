@extends('layouts.public')

@section('title', 'Pengumuman Resmi — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Pengumuman Resmi</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base">Informasi akademik, jadwal layanan, dan pemberitahuan penting STIH Nusantara.</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-4">
    @forelse ($announcements as $ann)
        <article class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="px-2.5 py-0.5 rounded font-semibold uppercase {{ $ann->priority === 'darurat' ? 'bg-red-100 text-red-800' : ($ann->priority === 'penting' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
                    {{ $ann->priority }}
                </span>
                <span class="text-slate-500">{{ optional($ann->published_at)->format('d M Y') }}</span>
            </div>
            <h2 class="text-xl font-bold text-navy-900 mt-2">
                <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-gold-600">{{ $ann->title }}</a>
            </h2>
            <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $ann->content }}</p>
        </article>
    @empty
        <p class="text-slate-500">Belum ada pengumuman yang diterbitkan.</p>
    @endforelse
    <div class="pt-4">{{ $announcements->links() }}</div>
</section>
@endsection
