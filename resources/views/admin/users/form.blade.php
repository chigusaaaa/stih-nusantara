@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $item->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<form method="POST" action="{{ $item->exists ? route('admin.users.update', $item) : route('admin.users.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5 max-w-2xl">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $item->email) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Peran (Role)</label>
        <select name="role" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <option value="editor" @selected(old('role', $item->role) === 'editor')>Editor (Konten Berita, Pengumuman, LBH, Artikel Hukum)</option>
            <option value="admin" @selected(old('role', $item->role) === 'admin')>Admin (Akses Penuh Semua Modul & Pengguna)</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi {{ $item->exists ? '(Kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="password" {{ $item->exists ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" {{ $item->exists ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold cursor-pointer">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
