@extends('layouts.public')

@section('title', 'Program Studi — STIH Nusantara')

@section('content')
<section class="bg-navy-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Program Studi</h1>
        <p class="mt-2 text-slate-300 text-sm sm:text-base max-w-2xl">Pilihan jenjang pendidikan hukum terakreditasi di STIH Nusantara.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($studyPrograms as $prodi)
            <article class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between">
                <div>
                    @if ($prodi->image_url)
                        <img src="{{ $prodi->image_url }}" alt="{{ $prodi->name }}" class="w-full h-44 object-cover rounded-lg mb-4">
                    @endif
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-navy-900">{{ $prodi->degree }}</span>
                        <span class="px-2.5 py-0.5 rounded bg-gold-100 text-gold-600 font-semibold">{{ $prodi->accreditation }}</span>
                    </div>
                    <h2 class="text-xl font-bold text-navy-900 mt-2">{{ $prodi->name }}</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $prodi->description }}</p>
                </div>
                @if ($prodi->career_prospects)
                    <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-slate-600">
                        <strong class="text-navy-900">Prospek Karier:</strong> {{ $prodi->career_prospects }}
                    </div>
                @endif
            </article>
        @empty
            <p class="text-slate-500 col-span-3">Belum ada data program studi.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $studyPrograms->links() }}</div>
</section>
@endsection
