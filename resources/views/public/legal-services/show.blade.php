@extends('layouts.public')

@section('title', $service->title . ' — Layanan Bantuan Hukum STIH Nusantara')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('legal-services.index') }}" class="text-sm font-semibold text-navy-900 hover:text-gold-600">&larr; Kembali ke Layanan Bantuan Hukum</a>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Main Description --}}
        <article class="lg:col-span-8 space-y-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-gold-100 text-gold-600">
                    {{ $service->category_label }}
                </span>
                <h1 class="mt-3 text-2xl sm:text-4xl font-bold text-navy-900 leading-tight">{{ $service->title }}</h1>
                <p class="mt-3 text-base text-slate-600 leading-relaxed">{{ $service->summary }}</p>
            </div>

            @if ($service->image_url)
                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full max-h-96 object-cover rounded-xl border border-slate-200">
            @endif

            <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-navy-900 mb-3">Uraian Layanan</h2>
                <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $service->description }}</div>
            </div>
        </article>

        {{-- Sticky Sidebar: Persyaratan, Jadwal & Kontak (Revisi 2 Stitch) --}}
        <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
            <div class="bg-white rounded-xl border-l-4 border-gold-500 border-y border-r border-slate-200 p-6">
                <h2 class="text-lg font-bold text-navy-900 mb-3">Persyaratan Pemohon</h2>
                <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $service->requirements }}</div>
            </div>

            <div class="bg-navy-900 text-white rounded-xl p-6 space-y-3">
                <h2 class="text-lg font-bold text-amber-300">Jadwal & Kontak LBH</h2>
                <div class="text-sm">
                    <div class="text-slate-400 text-xs uppercase">Jadwal Pelayanan</div>
                    <div class="mt-0.5 text-slate-100 font-medium">{{ $service->schedule }}</div>
                </div>
                <div class="text-sm">
                    <div class="text-slate-400 text-xs uppercase">Kontak Resmi</div>
                    <div class="mt-0.5 text-slate-100 font-medium">{{ $service->contact_info }}</div>
                </div>
            </div>

            @if ($others->isNotEmpty())
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <h3 class="text-sm font-bold text-navy-900 uppercase tracking-wider font-sans mb-3">Layanan Lainnya</h3>
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ route('legal-services.show', $other->slug) }}" class="text-slate-700 hover:text-gold-600 font-medium block">
                                    {{ $other->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
