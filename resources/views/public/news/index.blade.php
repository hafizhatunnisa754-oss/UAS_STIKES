@extends('layouts.public')

@section('title', 'Berita Kampus')

@section('content')
<section class="bg-[#0F4C5C] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs uppercase tracking-wider text-teal-200 font-semibold">Publikasi & Kegiatan</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-2">Berita Kampus</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">Informasi terkini seputar kegiatan akademik, kerja sama klinik, prestasi mahasiswa, dan pengabdian masyarakat.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" action="{{ route('news.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau topik berita..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
        <select name="kategori" class="sm:w-52 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-[#0D9488]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold hover:bg-[#0B3A47] transition cursor-pointer">Cari</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($newsItems as $item)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="h-44 bg-gradient-to-br from-[#0F766E] to-[#0F4C5C] overflow-hidden">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-white/80 text-xs font-semibold uppercase tracking-wider px-4 text-center">
                                {{ $item->category }} • STIKES Cakrawala Medika
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                            <span class="font-semibold text-[#0F766E]">{{ $item->category }}</span>
                            <span>{{ optional($item->published_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <h2 class="text-base font-bold text-[#0B3A47] leading-snug">{{ $item->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $item->excerpt }}</p>
                    </div>
                </div>
                <div class="px-5 pb-5 flex items-center justify-between text-xs text-slate-500">
                    <span>Oleh {{ $item->author?->name ?? 'Humas STIKES' }}</span>
                    <a href="{{ route('news.show', $item->slug) }}" class="font-semibold text-[#0F766E] hover:text-[#0B3A47]">Baca &rarr;</a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada berita yang sesuai pencarian.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $newsItems->links() }}</div>
</section>
@endsection
