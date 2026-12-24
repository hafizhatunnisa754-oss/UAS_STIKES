@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-[#2D628F] hover:text-[#022448]">&larr; Kembali ke Pengumuman</a>

    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
        @if($announcement->is_important)
            <span class="px-2.5 py-1 rounded bg-amber-100 text-amber-800 font-bold border border-amber-200">Pengumuman Penting</span>
        @endif
        <span class="px-2.5 py-1 rounded bg-[#1E3A5F] text-white font-semibold">{{ $announcement->category }}</span>
        <span class="text-slate-500">{{ optional($announcement->published_at)->translatedFormat('d F Y') }}</span>
        @if($announcement->valid_until)
            <span class="text-slate-500">&bull; Berlaku hingga {{ $announcement->valid_until->translatedFormat('d F Y') }}</span>
        @endif
    </div>

    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#022448] mt-3 leading-tight">{{ $announcement->title }}</h1>

    <div class="mt-6 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
        @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $announcement->content) as $p)
            <p>{{ trim($p) }}</p>
        @endforeach
    </div>

    @if($recentAnnouncements->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-lg font-bold text-[#022448] mb-4">Pengumuman Terbaru Lainnya</h2>
            <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
                @foreach($recentAnnouncements as $rec)
                    <a href="{{ route('announcements.show', $rec->slug) }}" class="block p-4 hover:bg-[#F6FAFE] transition">
                        <div class="text-xs text-[#2D628F] font-semibold">{{ $rec->category }}</div>
                        <div class="font-semibold text-sm text-[#022448] mt-0.5">{{ $rec->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
