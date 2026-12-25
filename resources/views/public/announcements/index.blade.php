@extends('layouts.public')

@section('title', 'Pengumuman Akademik')

@section('content')
<section class="bg-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs uppercase tracking-wider text-teal-200 font-semibold">Informasi Resmi</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-2">Pengumuman Akademik & Klinik</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">Jadwal rotasi praktik klinik, ujian kompetensi, pengisian KRS, beasiswa, dan pengumuman resmi kampus.</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" action="{{ route('announcements.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pengumuman..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
        <select name="kategori" class="sm:w-52 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-[#0D9488]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold hover:bg-[#0B3A47] transition cursor-pointer">Cari</button>
    </form>

    <div class="space-y-4">
        @forelse($announcements as $ann)
            <article class="bg-white rounded-xl border {{ $ann->is_important ? 'border-amber-300' : 'border-slate-200' }} p-5 sm:p-6 hover:shadow-sm transition">
                <div class="flex flex-wrap items-center gap-2 text-xs mb-2">
                    @if($ann->is_important)
                        <span class="px-2.5 py-0.5 rounded font-bold bg-amber-100 text-amber-800 border border-amber-200">Penting</span>
                    @endif
                    <span class="px-2.5 py-0.5 rounded bg-[#E6F4F1] text-[#0F766E] font-semibold">{{ $ann->category }}</span>
                    <span class="text-slate-500">Terbit: {{ optional($ann->published_at)->translatedFormat('d M Y') }}</span>
                    @if($ann->valid_until)
                        <span class="text-slate-500">&bull; Berlaku s.d. {{ $ann->valid_until->translatedFormat('d M Y') }}</span>
                    @endif
                </div>
                <h2 class="text-lg font-bold text-[#0B3A47]">
                    <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-[#0D9488]">{{ $ann->title }}</a>
                </h2>
                <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $ann->content }}</p>
                <a href="{{ route('announcements.show', $ann->slug) }}" class="inline-block mt-3 text-xs font-semibold text-[#0F766E] hover:text-[#0B3A47]">
                    Baca Detail Pengumuman &rarr;
                </a>
            </article>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
                Tidak ada pengumuman yang tersedia.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $announcements->links() }}</div>
</section>
@endsection
