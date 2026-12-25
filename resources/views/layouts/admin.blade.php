<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Panel Admin STIKES Cakrawala Medika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#E6F4F1] text-slate-900 antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#0F4C5C] text-slate-100 flex flex-col transition-transform duration-200 ease-in-out shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-md bg-[#0D9488] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="leading-tight min-w-0">
                        <div class="font-bold text-sm text-white truncate">STIKES Admin</div>
                        <div class="text-[11px] text-slate-300 truncate">Cakrawala Medika</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto">
                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-300/80">Konten Editorial</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.practice-sites.index') }}" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.practice-sites.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>Lahan Praktik Klinik</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-200 font-semibold">Khusus</span>
                        </a>
                        <a href="{{ route('admin.news.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.news.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>Berita Kampus</span>
                        </a>
                        <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>Pengumuman</span>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.facilities.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                            <span>Fasilitas Kampus</span>
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-300/80">Khusus Admin</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.study-programs.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Program Studi</span>
                            </a>
                            <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Profil & Visi-Misi</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-[#0D9488] text-white' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Manajemen Pengguna</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10 bg-[#0B3A47]/40">
                <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-slate-300 truncate">{{ auth()->user()->email }}</div>
                <span class="inline-block mt-2 px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wide {{ auth()->user()->isAdmin() ? 'bg-teal-500/20 text-teal-200' : 'bg-amber-500/20 text-amber-200' }}">
                    Role: {{ auth()->user()->role }}
                </span>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#0B3A47] truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('home') }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        Lihat Portal
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold bg-slate-800 text-white hover:bg-slate-900 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Flash Messages --}}
            <div class="px-4 sm:px-6 pt-4">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-4 flex items-center justify-between gap-3 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="text-emerald-700 font-bold">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-4 flex items-center justify-between gap-3 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="text-red-700 font-bold">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <div class="font-semibold mb-1">Periksa kembali data yang Anda masukkan:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Page Body --}}
            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
