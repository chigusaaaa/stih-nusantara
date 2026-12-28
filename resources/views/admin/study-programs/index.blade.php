@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('page_title', 'Program Studi (Admin Only)')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <p class="text-sm text-slate-600">Kelola daftar program studi hukum dan akreditasi STIH Nusantara.</p>
    <a href="{{ route('admin.study-programs.create') }}" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold">+ Tambah Program Studi</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Program Studi</th>
                <th class="px-4 py-3">Jenjang</th>
                <th class="px-4 py-3">Akreditasi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-navy-900">{{ $item->name }}</td>
                    <td class="px-4 py-3">{{ $item->degree }}</td>
                    <td class="px-4 py-3">{{ $item->accreditation }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('admin.study-programs.edit', $item) }}" class="text-navy-900 hover:text-gold-600 font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold cursor-pointer">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data program studi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
