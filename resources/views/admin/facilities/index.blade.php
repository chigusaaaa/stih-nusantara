@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('page_title', 'Fasilitas Kampus (Admin Only)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <p class="text-sm text-slate-600">Kelola fasilitas laboratorium peradilan semu, perpustakaan, dan Klinik LBH.</p>
    <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold">+ Tambah Fasilitas</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Nama Fasilitas</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Lokasi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-navy-900">{{ $item->name }}</td>
                    <td class="px-4 py-3">{{ $item->category }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $item->location ?? '-' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('admin.facilities.edit', $item) }}" class="text-navy-900 hover:text-gold-600 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data fasilitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
