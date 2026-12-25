@extends('layouts.public')

@section('title', 'Info Lahan Praktik Klinik per Prodi')

@section('content')
<section class="bg-gradient-to-r from-[#0B3A47] to-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block px-2.5 py-1 rounded bg-white/15 text-teal-100 text-xs font-semibold uppercase tracking-wider">
            Modul Khusus STIKES Cakrawala Medika
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-3">Info Lahan Praktik Klinik per Program Studi</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">
            Temukan informasi rumah sakit pendidikan, puskesmas, klinik, apotek, dan laboratorium mitra lengkap dengan kuota mahasiswa, unit klinis, dan status kerja sama (MoU).
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Filter & Search Panel --}}
    <form method="GET" action="{{ route('practice-sites.index') }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
            <div class="lg:col-span-4">
                <label for="q" class="block text-xs font-semibold text-slate-600 mb-1.5">Cari Nama Instansi / Kota / Unit Klinis</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: RSUD Ulin, Banjarmasin, ICU..."
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 outline-none">
            </div>

            <div class="lg:col-span-3">
                <label for="prodi" class="block text-xs font-semibold text-slate-600 mb-1.5">Program Studi</label>
                <select id="prodi" name="prodi" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:border-[#0D9488] outline-none">
                    <option value="">Semua Program Studi</option>
                    @foreach($studyPrograms as $program)
                        <option value="{{ $program->slug }}" @selected(request('prodi') === $program->slug || (string) request('prodi') === (string) $program->id)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="tipe" class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe Fasilitas</label>
                <select id="tipe" name="tipe" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:border-[#0D9488] outline-none">
                    <option value="">Semua Tipe Fasilitas</option>
                    @foreach($facilityTypes as $type)
                        <option value="{{ $type }}" @selected(request('tipe') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'prodi', 'tipe']))
                    <a href="{{ route('practice-sites.index') }}" class="py-2.5 px-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- Summary Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 text-sm text-slate-600">
        <div>
            Menampilkan <strong class="text-[#0B3A47]">{{ $totalFilteredSites }}</strong> lahan praktik klinik aktif
            dengan total kuota <strong class="text-[#0B3A47]">{{ $totalFilteredCapacity }}</strong> mahasiswa per rotasi.
        </div>
    </div>

    {{-- Practice Sites Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($practiceSites as $site)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-[#0D9488] hover:shadow-md transition">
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
                            Aktif
                        </span>
                    </div>

                    <div class="p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
                            <span class="font-semibold text-[#0F766E]">{{ $site->facility_type }} {{ $site->accreditation_level ? '• '.$site->accreditation_level : '' }}</span>
                            <span>{{ $site->city }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-[#0B3A47] leading-snug">{{ $site->name }}</h2>
                        <p class="mt-2 text-xs text-slate-500 line-clamp-2">{{ $site->address }}</p>

                        @if(count($site->clinical_units_array) > 0)
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach(array_slice($site->clinical_units_array, 0, 3) as $unit)
                                    <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-slate-700 text-[11px] font-medium border border-slate-200">{{ $unit }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-4 grid grid-cols-2 gap-2 text-xs bg-[#F4FAFA] border border-slate-200/80 rounded-lg p-3">
                            <div>
                                <span class="text-slate-500 block">Kuota Rotasi</span>
                                <span class="font-bold text-[#0B3A47]">{{ $site->student_capacity }} Mahasiswa</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Masa MoU</span>
                                <span class="font-bold text-[#0B3A47]">{{ $site->mou_valid_until ? 's.d. '.$site->mou_valid_until->format('M Y') : 'Aktif' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-5 pb-5">
                    <a href="{{ route('practice-sites.show', $site->slug) }}" class="block w-full text-center py-2.5 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold transition">
                        Lihat Detail Lahan Praktik
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-12 text-center">
                <p class="text-slate-700 font-semibold">Tidak ditemukan lahan praktik klinik yang sesuai filter.</p>
                <p class="text-sm text-slate-500 mt-1">Coba ubah kata kunci atau pilih program studi lainnya.</p>
                <a href="{{ route('practice-sites.index') }}" class="inline-block mt-4 px-4 py-2 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold">
                    Tampilkan Semua Lahan Praktik
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $practiceSites->links() }}
    </div>
</section>
@endsection
