@extends('layouts.public')

@section('title', 'Fasilitas Kampus')

@section('content')
<section class="bg-[#1E3A5F] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs uppercase tracking-wider text-sky-200 font-semibold">Sarana & Prasarana</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold mt-2">Fasilitas Kampus & Laboratorium</h1>
        <p class="text-slate-200 mt-2 max-w-2xl text-sm sm:text-base">Lingkungan belajar kesehatan modern yang mendukung simulasi klinis dan riset mahasiswa sebelum terjun ke lahan praktik.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <form method="GET" action="{{ route('facilities.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama fasilitas atau laboratorium..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">
        <select name="kategori" class="sm:w-52 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-[#3B6E9C]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#1E3A5F] text-white text-sm font-semibold hover:bg-[#022448] transition cursor-pointer">Cari</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($facilities as $facility)
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="h-44 bg-gradient-to-br from-[#1E3A5F] to-[#475569] overflow-hidden">
                        @if($facility->image_url)
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-white/85 text-xs font-semibold uppercase tracking-wider">
                                {{ $facility->category }}
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-semibold text-[#3B6E9C]">{{ $facility->category }}</span>
                        <h2 class="text-lg font-bold text-[#022448] mt-1">{{ $facility->name }}</h2>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $facility->description }}</p>
                        <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                            @if($facility->location)
                                <span class="px-2 py-1 rounded bg-[#F0F4F8]">{{ $facility->location }}</span>
                            @endif
                            @if($facility->capacity)
                                <span class="px-2 py-1 rounded bg-[#F0F4F8]">Kapasitas {{ $facility->capacity }} orang</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="px-5 pb-5">
                    <a href="{{ route('facilities.show', $facility->slug) }}" class="text-sm font-semibold text-[#2D628F] hover:text-[#022448]">Lihat Detail &rarr;</a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
                Tidak ada fasilitas yang ditemukan.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $facilities->links() }}</div>
</section>
@endsection
