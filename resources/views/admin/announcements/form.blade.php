@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('page_title', $item->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.announcements.update', $item) : route('admin.announcements.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 max-w-3xl">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Pengumuman</label>
        <input type="text" name="title" value="{{ old('title', $item->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Prioritas</label>
        <select name="priority" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            @foreach ($priorities as $p)
                <option value="{{ $p }}" @selected(old('priority', $item->priority) === $p)>{{ ucfirst($p) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pengumuman</label>
        <textarea name="content" rows="6" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $item->content) }}</textarea>
    </div>
    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published ?? true))>
        Terbitkan ke halaman publik
    </label>
    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold cursor-pointer">Simpan</button>
        <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
