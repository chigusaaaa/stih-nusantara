@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Artikel Hukum' : 'Tambah Artikel Hukum')
@section('page_title', $item->exists ? 'Edit Artikel Hukum' : 'Tambah Artikel Hukum')

@section('content')
<form method="POST"
      action="{{ $item->exists ? route('admin.legal-articles.update', $item) : route('admin.legal-articles.store') }}"
      enctype="multipart/form-data"
      class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 max-w-3xl">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Artikel Hukum</label>
        <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penulis</label>
            <input type="text" name="author_name" value="{{ old('author_name', $item->author_name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Bidang Hukum</label>
            <select name="legal_field" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @foreach ($fields as $f)
                    <option value="{{ $f }}" @selected(old('legal_field', $item->legal_field) === $f)>{{ $f }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Dasar Hukum / Referensi Peraturan (Opsional)</label>
        <input type="text" name="reference_law" value="{{ old('reference_law', $item->reference_law) }}" placeholder="Contoh: UU No. 27 Tahun 2022; Pasal 1320 KUHPerdata" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan / Abstrak</label>
        <textarea name="summary" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('summary', $item->summary) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Isi Artikel</label>
        <textarea name="content" rows="7" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $item->content) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Thumbnail (Opsional, maks 2MB)</label>
        <input type="file" name="thumbnail" accept="image/*" class="text-sm">
    </div>

    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published ?? true))>
        Terbitkan ke halaman publik
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold cursor-pointer">Simpan</button>
        <a href="{{ route('admin.legal-articles.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
