<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — STIH Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-navy-900 text-slate-100 flex flex-col transition-transform duration-200 shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-700/60">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded bg-gold-500 text-navy-950 font-serif font-bold flex items-center justify-center">SN</span>
                    <span class="font-serif font-bold text-base">Admin STIH</span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white">✕</button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Dashboard</a>

                <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Modul Khusus Hukum</div>
                <a href="{{ route('admin.legal-services.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.legal-services.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Layanan Bantuan Hukum</a>
                <a href="{{ route('admin.legal-articles.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.legal-articles.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Artikel Hukum</a>

                <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Konten Portal</div>
                <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.news.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Berita</a>
                <a href="{{ route('admin.announcements.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.announcements.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Pengumuman</a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Khusus Administrator</div>
                    <a href="{{ route('admin.study-programs.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.study-programs.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Program Studi</a>
                    <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.facilities.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Fasilitas</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.users.*') ? 'bg-navy-800 text-amber-300 font-semibold' : 'hover:bg-navy-800/70' }}">Manajemen Pengguna</a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-700/60 text-xs space-y-2">
                <a href="{{ route('home') }}" class="block text-center py-2 px-3 rounded bg-navy-800 hover:bg-slate-700 text-slate-200">Lihat Portal Publik</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 px-3 rounded bg-red-700 hover:bg-red-600 text-white font-medium cursor-pointer">Keluar</button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md border border-slate-200 text-slate-700">☰</button>
                    <h1 class="font-serif font-bold text-lg text-navy-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden sm:inline text-sm text-slate-600">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ auth()->user()->isAdmin() ? 'bg-navy-900 text-amber-300' : 'bg-amber-100 text-amber-900' }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-900 px-4 py-3 text-sm">
                        <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
