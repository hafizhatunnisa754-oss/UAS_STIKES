@extends('layouts.public')

@section('title', $practiceSite->name)

@section('content')
<section class="bg-[#0F4C5C] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('practice-sites.index') }}" class="text-xs text-teal-200 hover:text-white">&larr; Kembali ke Direktori Lahan Praktik Klinik</a>
        <div class="flex flex-wrap items-center gap-2 mt-4">
            <span class="px-2.5 py-1 rounded bg-[#0D9488] text-xs font-semibold">{{ $practiceSite->studyProgram->name }}</span>
            <span class="px-2.5 py-1 rounded bg-white/15 text-xs font-semibold">{{ $practiceSite->facility_type }}</span>
            @if($practiceSite->accreditation_level)
                <span class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-200 text-xs font-semibold">{{ $practiceSite->accreditation_level }}</span>
            @endif
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-3">{{ $practiceSite->name }}</h1>
        <p class="text-slate-200 text-sm mt-2">{{ $practiceSite->city }} — {{ $practiceSite->address }}</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-6">
            @if($practiceSite->image_url)
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white">
                    <img src="{{ $practiceSite->image_url }}" alt="{{ $practiceSite->name }}" class="w-full max-h-[420px] object-cover">
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                <h2 class="text-xl font-bold text-[#0B3A47]">Profil Lahan Praktik Klinik</h2>
                <div class="mt-4 space-y-3 text-slate-700 leading-relaxed text-sm sm:text-base">
                    @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $practiceSite->description) as $p)
                        <p>{{ trim($p) }}</p>
                    @endforeach
                </div>

                @if(count($practiceSite->clinical_units_array) > 0)
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[#0D9488] mb-3">Unit / Ruangan Praktik Tersedia</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($practiceSite->clinical_units_array as $unit)
                                <span class="px-3 py-1.5 rounded-lg bg-[#E6F4F1] text-[#0B3A47] text-xs sm:text-sm font-semibold border border-slate-200">{{ $unit }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="text-base font-bold text-[#0B3A47] pb-3 border-b border-slate-100">Informasi Kemitraan & Rotasi</h2>
                <dl class="mt-4 space-y-3.5 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Program Studi Mitra</dt>
                        <dd class="font-semibold text-[#0B3A47]">
                            <a href="{{ route('programs.show', $practiceSite->studyProgram->slug) }}" class="hover:text-[#0D9488]">{{ $practiceSite->studyProgram->name }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Kuota Mahasiswa per Rotasi</dt>
                        <dd class="font-bold text-[#0F4C5C]">{{ $practiceSite->student_capacity }} Mahasiswa</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Nomor MoU</dt>
                        <dd class="font-medium text-slate-800 break-words">{{ $practiceSite->mou_number ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Masa Berlaku MoU</dt>
                        <dd class="font-medium text-emerald-700">{{ $practiceSite->mou_valid_until ? 'Aktif hingga '.$practiceSite->mou_valid_until->translatedFormat('d F Y') : 'Aktif' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Pembimbing Klinik / Narahubung</dt>
                        <dd class="font-medium text-slate-800">{{ $practiceSite->contact_person ?? 'Bagian Diklat Instansi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Alamat Lengkap</dt>
                        <dd class="text-slate-700">{{ $practiceSite->address }}, {{ $practiceSite->city }}</dd>
                    </div>
                </dl>
            </div>

            @if($relatedSites->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="text-base font-bold text-[#0B3A47] mb-4">Lahan Praktik Lainnya ({{ $practiceSite->studyProgram->name }})</h2>
                    <div class="space-y-3">
                        @foreach($relatedSites as $rel)
                            <a href="{{ route('practice-sites.show', $rel->slug) }}" class="block p-3 rounded-lg bg-[#F4FAFA] hover:bg-[#E0F2F1] border border-slate-200/80 transition">
                                <div class="font-semibold text-sm text-[#0B3A47]">{{ $rel->name }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $rel->facility_type }} &bull; {{ $rel->city }} &bull; Kuota {{ $rel->student_capacity }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
