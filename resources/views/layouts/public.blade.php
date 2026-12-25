<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — {{ $globalInstitution->institution_name }}</title>
    <meta name="description" content="@yield('meta_description', $globalInstitution->tagline)">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4FAFA] text-slate-900 antialiased flex flex-col min-h-screen overflow-x-hidden">
    {{-- Top Institutional Info Bar --}}
    <div class="bg-[#0B3A47] text-slate-200 text-xs border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-teal-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $globalInstitution->phone }}</span>
                </span>
                <span class="hidden sm:inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-teal-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>{{ $globalInstitution->email }}</span>
                </span>
            </div>
            <div class="text-slate-300 hidden md:block">
                Layanan Akademik: Senin – Jumat, 08.00 – 16.00 WITA
            </div>
        </div>
    </div>

    {{-- Sticky Main Navbar --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-3">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-[#0F4C5C] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="leading-tight min-w-0">
                        <div class="font-bold text-[#0B3A47] text-sm sm:text-base tracking-tight truncate">STIKES Cakrawala Medika</div>
                        <div class="text-[11px] text-slate-500 font-medium truncate">Sekolah Tinggi Ilmu Kesehatan</div>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
                            ['label' => 'Program Studi', 'route' => 'programs.index', 'active' => request()->routeIs('programs.*')],
                            ['label' => 'Lahan Praktik', 'route' => 'practice-sites.index', 'active' => request()->routeIs('practice-sites.*')],
                            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
                            ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
                            ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[#0F4C5C] text-white' : 'text-slate-700 hover:bg-slate-100 hover:text-[#0F4C5C]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Desktop Action --}}
                <div class="hidden lg:flex items-center gap-2 shrink-0">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold bg-[#0D9488] text-white hover:bg-[#0F766E] transition">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold border border-[#0F4C5C] text-[#0F4C5C] hover:bg-[#0F4C5C] hover:text-white transition">
                            Masuk Admin
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-slate-200 text-[#0F4C5C] hover:bg-slate-100 transition shrink-0">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden border-t border-slate-200 bg-white">
            <div class="px-4 py-3 space-y-1">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-3 rounded-lg text-sm font-medium {{ $item['active'] ? 'bg-[#0F4C5C] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-2 border-t border-slate-200">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-3 rounded-lg text-sm font-semibold bg-[#0D9488] text-white">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 rounded-lg text-sm font-semibold bg-[#0F4C5C] text-white">
                            Masuk Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Institutional Footer --}}
    <footer class="bg-[#0B3A47] text-slate-200 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-[#0D9488] text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-bold text-white text-base">STIKES Cakrawala Medika</div>
                            <div class="text-xs text-slate-300">Unggul • Humanis • Klinis</div>
                        </div>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        {{ $globalInstitution->tagline }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Tautan Akademik</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('profile') }}" class="hover:text-white transition">Profil & Visi-Misi</a></li>
                        <li><a href="{{ route('programs.index') }}" class="hover:text-white transition">Program Studi</a></li>
                        <li><a href="{{ route('practice-sites.index') }}" class="hover:text-white transition">Info Lahan Praktik Klinik</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-white transition">Fasilitas Laboratorium</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Informasi & Berita</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Berita Kampus</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-white transition">Pengumuman Akademik</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Portal Pengelola (Admin)</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Kontak Kampus</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li class="leading-relaxed">{{ $globalInstitution->address }}</li>
                        <li>Telp: {{ $globalInstitution->phone }}</li>
                        <li>Email: {{ $globalInstitution->email }}</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $globalInstitution->institution_name }}. Seluruh hak cipta dilindungi.</p>
                <p>Portal Resmi Pendidikan Tinggi Kesehatan</p>
            </div>
        </div>
    </footer>
</body>
</html>
