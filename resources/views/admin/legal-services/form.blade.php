@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Layanan Bantuan Hukum' : 'Tambah Layanan Bantuan Hukum')
@section('page_title', $item->exists ? 'Edit Layanan Bantuan Hukum' : 'Tambah Layanan Bantuan Hukum')

@section('content')
<form method="POST"
      action="{{ $item->exists ? route('admin.legal-services.update', $item) : route('admin.legal-services.store') }}"
      enctype="multipart/form-data"
      class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 max-w-3xl">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Layanan</label>
        <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
            <select name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jadwal Pelayanan</label>
            <input type="text" name="schedule" value="{{ old('schedule', $item->schedule) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kontak Resmi LBH</label>
        <input type="text" name="contact_info" value="{{ old('contact_info', $item->contact_info) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Singkat</label>
        <textarea name="summary" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('summary', $item->summary) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Uraian Lengkap Layanan</label>
        <textarea name="description" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $item->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Persyaratan Pemohon</label>
        <textarea name="requirements" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('requirements', $item->requirements) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Ilustrasi (Opsional, maks 2MB)</label>
        <input type="file" name="image" accept="image/*" class="text-sm">
    </div>

    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
        Tampilkan di halaman publik (Aktif)
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold cursor-pointer">Simpan</button>
        <a href="{{ route('admin.legal-services.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
