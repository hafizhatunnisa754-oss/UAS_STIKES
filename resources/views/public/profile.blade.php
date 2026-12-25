@extends('layouts.public')

@section('title', 'Profil & Visi-Misi')

@section('content')
<section class="bg-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs uppercase tracking-wider text-teal-200 font-semibold">Tentang Institusi</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-2">Profil, Sejarah & Visi-Misi</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">{{ $institution->institution_name }}</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    {{-- Sejarah & Ringkasan --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-xl sm:text-2xl font-bold text-[#0B3A47]">Sejarah Singkat</h2>
        <p class="mt-4 text-slate-600 leading-relaxed">{{ $institution->history }}</p>

        <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-xl bg-[#E6F4F1] p-4 border border-slate-200">
                <div class="text-2xl font-extrabold text-[#0F4C5C]">{{ $stats['study_programs'] }}</div>
                <div class="text-xs text-slate-600 mt-1">Program Studi</div>
            </div>
            <div class="rounded-xl bg-[#E6F4F1] p-4 border border-slate-200">
                <div class="text-2xl font-extrabold text-[#0F4C5C]">{{ $stats['practice_sites'] }}</div>
                <div class="text-xs text-slate-600 mt-1">Lahan Praktik Aktif</div>
            </div>
            <div class="rounded-xl bg-[#E6F4F1] p-4 border border-slate-200">
                <div class="text-2xl font-extrabold text-[#0F4C5C]">{{ $stats['facilities'] }}</div>
                <div class="text-xs text-slate-600 mt-1">Fasilitas Utama</div>
            </div>
            <div class="rounded-xl bg-[#E6F4F1] p-4 border border-slate-200">
                <div class="text-2xl font-extrabold text-[#0F4C5C]">{{ $stats['total_capacity'] }}</div>
                <div class="text-xs text-slate-600 mt-1">Total Kuota Klinik</div>
            </div>
        </div>
    </div>

    {{-- Visi & Misi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-[#0B3A47] text-white rounded-2xl p-6 sm:p-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">Visi Institusi</span>
            <h2 class="text-xl sm:text-2xl font-bold mt-2">Arah Masa Depan</h2>
            <p class="mt-4 text-slate-200 leading-relaxed text-sm sm:text-base">
                "{{ $institution->vision }}"
            </p>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Misi Institusi</span>
            <h2 class="text-xl sm:text-2xl font-bold text-[#0B3A47] mt-2">Komitmen Tridharma Kesehatan</h2>
            <ol class="mt-5 space-y-3">
                @foreach($institution->mission_list as $index => $missionItem)
                    <li class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-full bg-[#0F4C5C] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $index + 1 }}</span>
                        <span class="text-slate-700 text-sm sm:text-base leading-relaxed">{{ $missionItem }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Sambutan Lengkap Ketua --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @if($institution->chairperson_photo_url)
            <div class="lg:col-span-4">
                <img src="{{ $institution->chairperson_photo_url }}" alt="{{ $institution->chairperson_name }}" class="w-full aspect-[4/5] object-cover object-top rounded-xl border border-slate-200">
            </div>
        @endif
        <div class="{{ $institution->chairperson_photo_url ? 'lg:col-span-8' : 'lg:col-span-12' }}">
            <span class="text-xs font-bold uppercase tracking-wider text-[#0D9488]">Sambutan Ketua STIKES</span>
            <h2 class="text-xl sm:text-2xl font-bold text-[#0B3A47] mt-1">{{ $institution->chairperson_name }}</h2>
            <p class="text-sm text-slate-500">{{ $institution->chairperson_title }}</p>
            <div class="mt-4 space-y-4 text-slate-600 leading-relaxed text-sm sm:text-base">
                @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $institution->chairperson_message) as $paragraph)
                    <p>{{ trim($paragraph) }}</p>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
