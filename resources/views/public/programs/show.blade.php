@extends('layouts.public')

@section('title', $program->name)

@section('content')
<section class="bg-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('programs.index') }}" class="text-xs text-teal-200 hover:text-white">&larr; Kembali ke Program Studi</a>
        <div class="flex flex-wrap items-center gap-2 mt-4">
            <span class="px-2.5 py-1 rounded bg-white/15 text-xs font-bold">{{ $program->degree }}</span>
            <span class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-200 text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
            <span class="px-2.5 py-1 rounded bg-white/10 text-xs">Gelar: {{ $program->graduate_title }}</span>
            <span class="px-2.5 py-1 rounded bg-white/10 text-xs">{{ $program->duration_semesters }} Semester</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-3">{{ $program->name }}</h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-xl font-bold text-[#0B3A47]">Deskripsi & Kompetensi Lulusan</h2>
        <div class="mt-4 space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
            @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $program->description) as $p)
                <p>{{ trim($p) }}</p>
            @endforeach
        </div>
    </div>

    <div>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Jejaring Kemitraan Prodi</span>
                <h2 class="text-2xl font-bold text-[#0B3A47] mt-1">Lahan Praktik Klinik — {{ $program->name }}</h2>
            </div>
            <a href="{{ route('practice-sites.index', ['prodi' => $program->slug]) }}" class="text-sm font-semibold text-[#0F766E] hover:text-[#0B3A47]">
                Filter di Direktori Lahan Praktik &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($practiceSites as $site)
                <article class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                            <span class="font-semibold text-[#0F766E]">{{ $site->facility_type }}</span>
                            <span>{{ $site->city }}</span>
                        </div>
                        <h3 class="font-bold text-base text-[#0B3A47]">{{ $site->name }}</h3>
                        <p class="mt-2 text-xs text-slate-600 line-clamp-3">{{ $site->description }}</p>
                        <div class="mt-3 text-xs text-slate-600">
                            <strong>Kuota:</strong> {{ $site->student_capacity }} mahasiswa / rotasi
                        </div>
                    </div>
                    <a href="{{ route('practice-sites.show', $site->slug) }}" class="mt-4 inline-block text-sm font-semibold text-[#0F4C5C] hover:text-[#0D9488]">
                        Lihat Detail &rarr;
                    </a>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    Belum ada lahan praktik terdaftar untuk program studi ini.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $practiceSites->links() }}
        </div>
    </div>
</section>
@endsection
