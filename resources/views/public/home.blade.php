@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="relative bg-[#0B3A47] text-white overflow-hidden">
    <img src="{{ asset('images/portal/hero-campus.jpg') }}" alt="Kampus STIKES Cakrawala Medika" class="absolute inset-0 w-full h-full object-cover object-center opacity-35">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0B3A47]/95 via-[#0F4C5C]/88 to-[#0F766E]/75"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs sm:text-sm font-medium text-teal-100 mb-5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Portal Resmi Pendidikan Tinggi Kesehatan
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
                {{ $institution->tagline }}
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-200 leading-relaxed max-w-2xl">
                {{ $institution->institution_name }} menghadirkan pendidikan vokasi, sarjana, dan profesi kesehatan berstandar klinis dengan dukungan jaringan rumah sakit pendidikan, puskesmas, klinik, apotek, dan laboratorium mitra terakreditasi.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('programs.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg bg-white text-[#0B3A47] font-bold text-sm hover:bg-slate-100 transition shadow-sm">
                    Jelajahi Program Studi
                </a>
                <a href="{{ route('practice-sites.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg bg-[#0D9488] text-white border border-white/25 font-semibold text-sm hover:bg-[#0F766E] transition">
                    Lihat Info Lahan Praktik Klinik
                </a>
            </div>
        </div>

        {{-- 4 KPI Stats Cards --}}
        <div class="mt-12 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            <div class="rounded-xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5">
                <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['study_programs'] }}</div>
                <div class="text-xs sm:text-sm text-slate-200 mt-1">Program Studi Terakreditasi</div>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5">
                <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['practice_sites'] }}+</div>
                <div class="text-xs sm:text-sm text-slate-200 mt-1">Lahan Praktik Klinik Mitra</div>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5">
                <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['total_capacity'] }}</div>
                <div class="text-xs sm:text-sm text-slate-200 mt-1">Kuota Rotasi Mahasiswa</div>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur border border-white/15 p-4 sm:p-5">
                <div class="text-2xl sm:text-3xl font-extrabold text-white">96,4%</div>
                <div class="text-xs sm:text-sm text-slate-200 mt-1">Kelulusan Uji Kompetensi</div>
            </div>
        </div>
    </div>
</section>

{{-- Sambutan Ketua STIKES --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-18">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-4">
            @if($institution->chairperson_photo_url)
                <img src="{{ $institution->chairperson_photo_url }}" alt="{{ $institution->chairperson_name }}" class="w-full aspect-[4/5] object-cover rounded-xl border border-slate-200">
            @else
                <div class="w-full aspect-[4/5] rounded-xl bg-gradient-to-br from-[#0F4C5C] to-[#0D9488] flex flex-col items-center justify-center p-6 text-center text-white">
                    <div class="w-24 h-24 rounded-full bg-white/15 border-2 border-white/30 flex items-center justify-center text-3xl font-bold mb-4">
                        HW
                    </div>
                    <div class="font-bold text-base">{{ $institution->chairperson_name }}</div>
                    <div class="text-xs text-teal-100 mt-1">{{ $institution->chairperson_title }}</div>
                </div>
            @endif
        </div>
        <div class="lg:col-span-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Sambutan Pimpinan</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0B3A47] mt-2">{{ $institution->chairperson_name }}</h2>
            <p class="text-sm font-medium text-slate-500 mt-1">{{ $institution->chairperson_title }}</p>
            <div class="mt-4 text-slate-600 text-sm sm:text-base leading-relaxed space-y-3">
                @foreach(array_slice(preg_split('/\r\n\r\n|\n\n/', (string) $institution->chairperson_message), 0, 2) as $paragraph)
                    <p>{{ trim($paragraph) }}</p>
                @endforeach
            </div>
            <div class="mt-6">
                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold hover:bg-[#0B3A47] transition">
                    <span>Baca Profil & Visi-Misi Lengkap</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Program Studi Unggulan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Pendidikan Akademik & Vokasi</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0B3A47] mt-1">Program Studi Unggulan</h2>
        </div>
        <a href="{{ route('programs.index') }}" class="text-sm font-semibold text-[#0F766E] hover:text-[#0B3A47] inline-flex items-center gap-1">
            Lihat Semua Program Studi &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($studyPrograms as $program)
            <article class="bg-white rounded-xl border border-slate-200/90 overflow-hidden flex flex-col justify-between hover:border-[#0D9488] hover:shadow-md transition">
                <div>
                    <div class="h-40 bg-gradient-to-br from-[#0B3A47] to-[#0D9488] relative overflow-hidden">
                        @if($program->image_url)
                            <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-white/90 text-2xl font-extrabold">{{ $program->degree }}</div>
                        @endif
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-bold bg-[#0B3A47]/90 text-white">{{ $program->degree }}</span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-xs font-semibold {{ $program->accreditation === 'Unggul' ? 'bg-emerald-600 text-white' : 'bg-white/95 text-[#0B3A47]' }}">
                            Akreditasi {{ $program->accreditation }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#0B3A47]">{{ $program->name }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $program->summary }}</p>
                    </div>
                </div>
                <div class="px-6 pb-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <div>
                        <span class="font-semibold text-slate-700">Gelar: {{ $program->graduate_title }}</span>
                        <span class="mx-1.5">&bull;</span>
                        <span>{{ $program->practice_sites_count }} Lahan Praktik</span>
                    </div>
                    <a href="{{ route('programs.show', $program->slug) }}" class="font-semibold text-[#0F766E] hover:text-[#0B3A47]">Detail &rarr;</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Modul Khusus: Sorotan Info Lahan Praktik Klinik per Prodi --}}
<section class="bg-[#E0F2F1]/70 border-y border-slate-200/80 my-12 py-14" x-data="{ activeProdi: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#0F4C5C] text-white text-xs font-semibold uppercase tracking-wide">
                    Modul Khusus Institusi Kesehatan
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B3A47] mt-2">Info Lahan Praktik Klinik per Prodi</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-1 max-w-2xl">
                    Jaringan rumah sakit pendidikan, puskesmas, klinik, apotek, dan laboratorium kesehatan mitra resmi STIKES Cakrawala Medika.
                </p>
            </div>
            <a href="{{ route('practice-sites.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold hover:bg-[#0B3A47] transition shrink-0">
                Buka Direktori Lengkap
            </a>
        </div>

        {{-- Alpine.js Quick Filter Tabs --}}
        <div class="flex flex-wrap gap-2 mb-7">
            <button type="button" @click="activeProdi = 'all'"
                    :class="activeProdi === 'all' ? 'bg-[#0F4C5C] text-white border-[#0F4C5C]' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                    class="px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold border transition cursor-pointer">
                Semua Prodi
            </button>
            @foreach($studyPrograms as $program)
                <button type="button" @click="activeProdi = '{{ $program->id }}'"
                        :class="activeProdi === '{{ $program->id }}' ? 'bg-[#0F4C5C] text-white border-[#0F4C5C]' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold border transition cursor-pointer">
                    {{ $program->name }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($practiceSites as $site)
                <article x-show="activeProdi === 'all' || activeProdi === '{{ $site->study_program_id }}'"
                         class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="h-44 bg-gradient-to-br from-[#0F4C5C] to-[#0D9488] relative overflow-hidden">
                            @if($site->image_url)
                                <img src="{{ $site->image_url }}" alt="{{ $site->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-5 text-center text-white/90">
                                    <svg class="w-10 h-10 mb-2 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-teal-100">{{ $site->facility_type }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-semibold bg-[#0B3A47]/90 text-white">
                                {{ $site->studyProgram->name }}
                            </span>
                            <span class="absolute top-3 right-3 px-2 py-1 rounded-md text-[11px] font-semibold bg-emerald-600 text-white">
                                MoU Aktif
                            </span>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
                                <span class="font-semibold text-[#0F766E]">{{ $site->facility_type }}</span>
                                <span>{{ $site->city }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#0B3A47] leading-snug">{{ $site->name }}</h3>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $site->description }}</p>

                            <div class="mt-4 grid grid-cols-2 gap-2 text-xs bg-[#E6F4F1] rounded-lg p-3">
                                <div>
                                    <span class="text-slate-500 block">Kuota Rotasi</span>
                                    <span class="font-bold text-[#0B3A47]">{{ $site->student_capacity }} Mahasiswa</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Berlaku MoU</span>
                                    <span class="font-bold text-[#0B3A47]">{{ $site->mou_valid_until ? $site->mou_valid_until->format('Y') : 'Aktif' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 pb-5">
                        <a href="{{ route('practice-sites.show', $site->slug) }}" class="block w-full text-center py-2.5 rounded-lg border border-[#0F4C5C] text-[#0F4C5C] hover:bg-[#0F4C5C] hover:text-white text-sm font-semibold transition">
                            Lihat Detail Lahan Praktik
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Berita Kampus & Pengumuman Terbaru --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Berita Terbaru --}}
        <div class="lg:col-span-8">
            <div class="flex items-end justify-between gap-3 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Kabar Kampus</span>
                    <h2 class="text-2xl font-bold text-[#0B3A47] mt-1">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-[#0F766E] hover:text-[#0B3A47]">Semua Berita &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($latestNews as $item)
                    <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="h-36 bg-gradient-to-br from-[#0F766E] to-[#0F4C5C] overflow-hidden">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-white/80 text-xs font-semibold uppercase tracking-wider px-4 text-center">
                                        {{ $item->category }} • STIKES Cakrawala Medika
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mb-2">
                                    <span class="font-semibold text-[#0F766E]">{{ $item->category }}</span>
                                    <span>{{ optional($item->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="font-bold text-[#0B3A47] text-sm leading-snug line-clamp-2">{{ $item->title }}</h3>
                                <p class="mt-2 text-xs text-slate-600 line-clamp-3 leading-relaxed">{{ $item->excerpt }}</p>
                            </div>
                        </div>
                        <div class="px-4 pb-4">
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#0B3A47]">Baca Selengkapnya &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Pengumuman Akademik --}}
        <div class="lg:col-span-4">
            <div class="flex items-end justify-between gap-3 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Info Resmi</span>
                    <h2 class="text-2xl font-bold text-[#0B3A47] mt-1">Pengumuman</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-[#0F766E] hover:text-[#0B3A47]">Semua &rarr;</a>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
                @foreach($announcements as $ann)
                    <a href="{{ route('announcements.show', $ann->slug) }}" class="block p-4 hover:bg-[#F4FAFA] transition">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            @if($ann->is_important)
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Penting</span>
                            @endif
                            <span class="text-[11px] font-medium text-[#0F766E]">{{ $ann->category }}</span>
                            <span class="text-[11px] text-slate-400">&bull; {{ optional($ann->published_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-[#0B3A47] leading-snug">{{ $ann->title }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Fasilitas Kampus --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Sarana Pembelajaran</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0B3A47] mt-1">Fasilitas & Laboratorium Kampus</h2>
        </div>
        <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-[#0F766E] hover:text-[#0B3A47]">Lihat Semua Fasilitas &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($facilities as $facility)
            <a href="{{ route('facilities.show', $facility->slug) }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-[#0D9488] hover:shadow-md transition flex flex-col">
                <div class="h-36 bg-gradient-to-br from-[#0F4C5C] to-[#475569] overflow-hidden">
                    @if($facility->image_url)
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-white/85 text-xs font-semibold uppercase tracking-wider">
                            {{ $facility->category }}
                        </div>
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-[#0D9488]">{{ $facility->category }}</span>
                        <h3 class="font-bold text-sm text-[#0B3A47] mt-1 leading-snug">{{ $facility->name }}</h3>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">{{ $facility->location ?? 'Kampus Utama' }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
