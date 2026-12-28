@extends('layouts.public')

@section('title', 'Fasilitas Kampus — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Fasilitas Kampus</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base max-w-2xl">Sarana penunjang pembelajaran klinis hukum, riset, dan layanan masyarakat.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($facilities as $facility)
            <article class="bg-white rounded-xl border border-slate-200 p-6">
                @if ($facility->image_url)
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-48 object-cover rounded-lg mb-4">
                @endif
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="px-2.5 py-0.5 rounded bg-gold-100 text-gold-600 font-semibold">{{ $facility->category }}</span>
                    @if ($facility->location)
                        <span class="text-slate-500">{{ $facility->location }}</span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-navy-900 mt-2">{{ $facility->name }}</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $facility->description }}</p>
            </article>
        @empty
            <p class="text-slate-500 col-span-2">Belum ada data fasilitas.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $facilities->links() }}</div>
</section>
@endsection
