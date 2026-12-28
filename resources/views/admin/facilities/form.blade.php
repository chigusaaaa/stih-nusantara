@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('page_title', $item->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.facilities.update', $item) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 max-w-3xl">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Fasilitas</label>
        <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
            <input type="text" name="category" value="{{ old('category', $item->category) }}" placeholder="Laboratorium Praktik" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $item->location) }}" placeholder="Gedung Utama Lt. 2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $item->description) }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Gambar (Opsional, maks 2MB)</label>
        <input type="file" name="image" accept="image/*" class="text-sm">
    </div>
    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold cursor-pointer">Simpan</button>
        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
