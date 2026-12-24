@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Ringkasan Portal')

@section('content')
<div class="space-y-6">
    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lahan Praktik Klinik</div>
            <div class="text-3xl font-extrabold text-[#1E3A5F] mt-2">{{ $stats['practice_sites'] }}</div>
            <div class="text-xs text-emerald-700 mt-1">Total kuota {{ $stats['total_capacity'] }} mahasiswa</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Program Studi</div>
            <div class="text-3xl font-extrabold text-[#1E3A5F] mt-2">{{ $stats['study_programs'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Akademik, Vokasi & Profesi</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Berita & Pengumuman</div>
            <div class="text-3xl font-extrabold text-[#1E3A5F] mt-2">{{ $stats['news'] + $stats['announcements'] }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $stats['news'] }} berita &bull; {{ $stats['announcements'] }} pengumuman</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Fasilitas & Pengguna</div>
            <div class="text-3xl font-extrabold text-[#1E3A5F] mt-2">{{ $stats['facilities'] }}</div>
            <div class="text-xs text-slate-500 mt-1">Fasilitas kampus &bull; {{ $stats['users'] }} pengguna</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-[#022448] mb-3">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.practice-sites.create') }}" class="px-4 py-2 rounded-lg bg-[#1E3A5F] text-white text-sm font-semibold hover:bg-[#022448] transition">+ Tambah Lahan Praktik</a>
            <a href="{{ route('admin.news.create') }}" class="px-4 py-2 rounded-lg bg-[#3B6E9C] text-white text-sm font-semibold hover:bg-[#2D628F] transition">+ Tulis Berita</a>
            <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">+ Buat Pengumuman</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">Kelola Pengguna</a>
            @endif
        </div>
    </div>

    {{-- Recent Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-sm text-[#022448]">Lahan Praktik Klinik Terbaru</h2>
                <a href="{{ route('admin.practice-sites.index') }}" class="text-xs font-semibold text-[#2D628F]">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentPracticeSites as $site)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-[#022448] truncate">{{ $site->name }}</div>
                            <div class="text-xs text-slate-500">{{ $site->studyProgram?->name }} &bull; {{ $site->city }} &bull; Kuota {{ $site->student_capacity }}</div>
                        </div>
                        <a href="{{ route('admin.practice-sites.edit', $site) }}" class="text-xs font-semibold text-[#3B6E9C] shrink-0">Edit</a>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-sm text-[#022448]">Berita Kampus Terbaru</h2>
                <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-[#2D628F]">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentNews as $item)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-[#022448] truncate">{{ $item->title }}</div>
                            <div class="text-xs text-slate-500">{{ $item->category }} &bull; {{ ucfirst($item->status) }}</div>
                        </div>
                        <a href="{{ route('admin.news.edit', $item) }}" class="text-xs font-semibold text-[#3B6E9C] shrink-0">Edit</a>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
