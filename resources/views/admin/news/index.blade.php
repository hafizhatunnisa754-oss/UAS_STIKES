@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('header', 'Manajemen Berita Kampus')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-wrap gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..." class="sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#3B6E9C]">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white outline-none">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Filter</button>
        </form>
        <a href="{{ route('admin.news.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#1E3A5F] hover:bg-[#022448] text-white text-sm font-semibold">+ Tulis Berita</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#F0F4F8] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Judul</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Penulis</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($newsItems as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#022448]">{{ $item->title }}</div>
                                <div class="text-xs text-slate-500">/{{ $item->slug }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $item->category }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $item->author?->name }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.news.edit', $item) }}" class="text-[#2D628F] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $newsItems->links() }}</div>
</div>
@endsection
