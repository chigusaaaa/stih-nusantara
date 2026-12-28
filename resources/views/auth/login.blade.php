@extends('layouts.public')

@section('title', 'Masuk Panel Admin — STIH Nusantara')

@section('content')
<section class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 mx-auto rounded-lg bg-navy-900 text-amber-300 font-serif font-bold text-xl flex items-center justify-center mb-3">SN</div>
            <h1 class="text-2xl font-bold text-navy-900">Masuk Panel Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Portal Institusi STIH Nusantara</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Institusi</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-900 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-900 focus:outline-none">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat sesi saya
            </label>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</section>
@endsection
