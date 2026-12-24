@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')
@section('header', 'Manajemen Pengumuman Akademik')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul pengumuman..." class="sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#3B6E9C]">
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#1E3A5F] hover:bg-[#022448] text-white text-sm font-semibold">+ Buat Pengumuman</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#F0F4F8] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Judul</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Prioritas</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($announcements as $ann)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#022448]">{{ $ann->title }}</div>
                                <div class="text-xs text-slate-500">Berlaku s.d. {{ $ann->valid_until ? $ann->valid_until->format('d/m/Y') : '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5">{{ $ann->category }}</td>
                            <td class="px-4 py-3.5">
                                @if($ann->is_important)
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-800">Penting</span>
                                @else
                                    <span class="text-xs text-slate-500">Normal</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $ann->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $ann->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.announcements.edit', $ann) }}" class="text-[#2D628F] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $ann) }}" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $announcements->links() }}</div>
</div>
@endsection
