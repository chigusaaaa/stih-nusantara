@extends('layouts.admin')

@section('title', 'Kelola Artikel Hukum')
@section('page_title', 'Artikel Hukum (Modul Khusus)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <p class="text-sm text-slate-600">Kelola publikasi kajian hukum, anotasi putusan, dan dasar peraturan.</p>
    <a href="{{ route('admin.legal-articles.create') }}" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold">+ Tambah Artikel Hukum</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Bidang Hukum</th>
                <th class="px-4 py-3">Penulis</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-navy-900">{{ $item->title }}</td>
                    <td class="px-4 py-3">{{ $item->legal_field }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $item->author_name }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $item->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $item->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('admin.legal-articles.edit', $item) }}" class="text-navy-900 hover:text-gold-600 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.legal-articles.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus artikel hukum ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada artikel hukum.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
