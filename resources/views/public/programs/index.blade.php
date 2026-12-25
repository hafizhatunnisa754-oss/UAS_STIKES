@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
<section class="bg-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs uppercase tracking-wider text-teal-200 font-semibold">Akademik & Vokasi</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-2">Program Studi STIKES Cakrawala Medika</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">Pilihan program pendidikan tinggi kesehatan terakreditasi dengan kurikulum berbasis kompetensi klinis dan jejaring lahan praktik resmi.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($studyPrograms as $program)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="h-40 bg-gradient-to-br from-[#0B3A47] to-[#0D9488] relative overflow-hidden">
                        @if($program->image_url)
                            <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center text-white">
                                <span class="text-3xl font-extrabold tracking-tight">{{ $program->degree }}</span>
                                <span class="text-xs text-teal-100 mt-1">Gelar: {{ $program->graduate_title }}</span>
                            </div>
                        @endif
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md text-xs font-semibold bg-white/95 text-[#0B3A47]">
                            Akreditasi {{ $program->accreditation }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h2 class="text-lg font-bold text-[#0B3A47]">{{ $program->name }}</h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $program->summary }}</p>
                        <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="px-2.5 py-1 rounded bg-[#E6F4F1] font-medium">{{ $program->duration_semesters }} Semester</span>
                            <span class="px-2.5 py-1 rounded bg-[#E6F4F1] font-medium">{{ $program->practice_sites_count }} Lahan Praktik Mitra</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 flex gap-2">
                    <a href="{{ route('programs.show', $program->slug) }}" class="flex-1 text-center py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold hover:bg-[#0B3A47] transition">
                        Detail Prodi
                    </a>
                    <a href="{{ route('practice-sites.index', ['prodi' => $program->slug]) }}" class="px-3.5 py-2.5 rounded-lg border border-[#0D9488] text-[#0F766E] text-sm font-semibold hover:bg-teal-50 transition">
                        Lahan Praktik
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada data program studi yang tersedia.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $studyPrograms->links() }}
    </div>
</section>
@endsection
