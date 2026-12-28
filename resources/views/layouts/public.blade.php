<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'STIH Nusantara — Sekolah Tinggi Ilmu Hukum Nusantara')</title>
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Sekolah Tinggi Ilmu Hukum Nusantara: Program Studi, Berita, Pengumuman, Layanan Bantuan Hukum, dan Artikel Hukum.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-ivory text-slate-800 antialiased">
    {{-- Top Institutional Strip --}}
    <div class="bg-navy-950 text-slate-200 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>Klinik LBH: Senin–Jumat, 09.00–15.00 WITA</span>
                <span class="hidden sm:inline text-slate-500">|</span>
                <span class="hidden sm:inline">Telp: (0511) 330-9100</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-amber-300 hover:text-amber-200 font-medium">Panel Admin ({{ auth()->user()->name }})</a>
                @else
                    <a href="{{ route('login') }}" class="text-amber-300 hover:text-amber-200 font-medium">Masuk Admin</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Main Navbar (Responsive 360px & 1366px with Alpine.js) --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-navy-900 text-white border-b border-amber-600/40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-md bg-gold-500 text-navy-950 font-serif font-bold text-lg flex items-center justify-center shrink-0">SN</span>
                    <div class="leading-tight truncate">
                        <div class="font-serif font-bold text-base sm:text-lg tracking-tight truncate">STIH Nusantara</div>
                        <div class="text-[11px] text-amber-200/90 hidden sm:block">Sekolah Tinggi Ilmu Hukum</div>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Beranda'],
                            ['route' => 'profile', 'label' => 'Profil'],
                            ['route' => 'study-programs.index', 'label' => 'Program Studi'],
                            ['route' => 'facilities.index', 'label' => 'Fasilitas'],
                            ['route' => 'news.index', 'label' => 'Berita'],
                            ['route' => 'announcements.index', 'label' => 'Pengumuman'],
                            ['route' => 'legal-services.index', 'label' => 'Bantuan Hukum'],
                            ['route' => 'legal-articles.index', 'label' => 'Artikel Hukum'],
                        ];
                    @endphp
                    @foreach ($navItems as $nav)
                        <a href="{{ route($nav['route']) }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs($nav['route']) || request()->routeIs(str_replace('.index', '.*', $nav['route'])) ? 'bg-navy-800 text-amber-300' : 'text-slate-100 hover:bg-navy-800/70 hover:text-white' }}">
                            {{ $nav['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Mobile Hamburger --}}
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-200 hover:bg-navy-800 focus:outline-none">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div x-show="mobileOpen" x-transition class="lg:hidden bg-navy-950 border-t border-slate-700/60">
            <nav class="px-4 py-3 space-y-1 text-sm">
                @foreach ($navItems as $nav)
                    <a href="{{ route($nav['route']) }}"
                       class="block px-3 py-2 rounded-md {{ request()->routeIs($nav['route']) ? 'bg-navy-800 text-amber-300 font-semibold' : 'text-slate-200 hover:bg-navy-800' }}">
                        {{ $nav['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-navy-950 text-slate-300 border-t-4 border-gold-500 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-8 rounded bg-gold-500 text-navy-950 font-serif font-bold flex items-center justify-center">SN</span>
                    <span class="font-serif text-lg font-bold text-white">STIH Nusantara</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Sekolah Tinggi Ilmu Hukum Nusantara berkomitmen mencetak sarjana dan magister hukum berintegritas serta menghadirkan akses keadilan melalui Klinik LBH kampus.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-3 font-sans">Navigasi Portal</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('profile') }}" class="hover:text-amber-300">Profil & Visi Misi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-amber-300">Program Studi</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-amber-300">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-amber-300">Berita Institusi</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-amber-300">Pengumuman Resmi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-3 font-sans">Layanan & Kajian Hukum</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('legal-services.index') }}" class="hover:text-amber-300">Katalog Layanan Bantuan Hukum</a></li>
                    <li><a href="{{ route('legal-services.index', ['category' => 'konsultasi']) }}" class="hover:text-amber-300">Konsultasi Hukum Gratis</a></li>
                    <li><a href="{{ route('legal-services.index', ['category' => 'litigasi']) }}" class="hover:text-amber-300">Pendampingan Litigasi Pro Bono</a></li>
                    <li><a href="{{ route('legal-articles.index') }}" class="hover:text-amber-300">Artikel & Kajian Hukum</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-3 font-sans">Kontak Kampus & LBH</h3>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>Jl. Brigjen H. Hasan Basry No. 45, Banjarmasin Utara, Kalimantan Selatan</li>
                    <li>Email: humas@stih-nusantara.ac.id</li>
                    <li>LBH: lbh@stih-nusantara.ac.id</li>
                    <li>Jam Layanan: Senin–Jumat, 08.00–16.00 WITA</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-400 px-4">
            &copy; {{ date('Y') }} Sekolah Tinggi Ilmu Hukum Nusantara. Portal Institusi Pendidikan Tinggi Hukum.
        </div>
    </footer>
</body>
</html>
