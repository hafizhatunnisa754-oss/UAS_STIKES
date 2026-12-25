@extends('layouts.public')

@section('title', $news->title)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('news.index') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#0B3A47]">&larr; Kembali ke Berita Kampus</a>

    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <span class="px-2.5 py-1 rounded bg-[#0F4C5C] text-white font-semibold">{{ $news->category }}</span>
        <span>{{ optional($news->published_at)->translatedFormat('d F Y') }}</span>
        <span>&bull; Oleh {{ $news->author?->name ?? 'Humas STIKES' }}</span>
    </div>

    <h1 class="text-2xl sm:text-4xl font-extrabold text-[#0B3A47] mt-3 leading-tight">{{ $news->title }}</h1>

    @if($news->image_url)
        <div class="mt-6 rounded-2xl overflow-hidden border border-slate-200 bg-white">
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full max-h-[460px] object-cover">
        </div>
    @endif

    <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-4 text-slate-700 leading-relaxed text-sm sm:text-base">
        @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $news->content) as $p)
            <p>{{ trim($p) }}</p>
        @endforeach
    </div>

    @if($relatedNews->isNotEmpty())
        <div class="mt-10">
            <h2 class="text-lg font-bold text-[#0B3A47] mb-4">Berita Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedNews as $rel)
                    <a href="{{ route('news.show', $rel->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-[#0D9488] transition">
                        <span class="text-xs font-semibold text-[#0D9488]">{{ $rel->category }}</span>
                        <div class="font-bold text-sm text-[#0B3A47] mt-1 line-clamp-2">{{ $rel->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
