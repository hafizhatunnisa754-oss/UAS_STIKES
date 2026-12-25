@extends('layouts.public')

@section('title', $facility->name)

@section('content')
<section class="bg-[#0F4C5C] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('facilities.index') }}" class="text-xs text-teal-200 hover:text-white">&larr; Kembali ke Daftar Fasilitas</a>
        <div class="mt-3 flex flex-wrap gap-2 text-xs">
            <span class="px-2.5 py-1 rounded bg-[#0D9488] font-semibold">{{ $facility->category }}</span>
            @if($facility->location)
                <span class="px-2.5 py-1 rounded bg-white/15">{{ $facility->location }}</span>
            @endif
            @if($facility->capacity)
                <span class="px-2.5 py-1 rounded bg-white/15">Kapasitas {{ $facility->capacity }} orang</span>
            @endif
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-3">{{ $facility->name }}</h1>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    @if($facility->image_url)
        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-white">
            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full max-h-[420px] object-cover">
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-lg font-bold text-[#0B3A47]">Deskripsi Fasilitas</h2>
        <div class="mt-3 text-slate-700 leading-relaxed space-y-3 text-sm sm:text-base">
            @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $facility->description) as $p)
                <p>{{ trim($p) }}</p>
            @endforeach
        </div>
    </div>

    @if($otherFacilities->isNotEmpty())
        <div>
            <h2 class="text-lg font-bold text-[#0B3A47] mb-4">Fasilitas Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($otherFacilities as $other)
                    <a href="{{ route('facilities.show', $other->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-[#0D9488] transition">
                        <span class="text-xs font-semibold text-[#0D9488]">{{ $other->category }}</span>
                        <div class="font-bold text-sm text-[#0B3A47] mt-1">{{ $other->name }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
