@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas')
@section('header', 'Manajemen Fasilitas Kampus')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama fasilitas..." class="sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#0D9488]">
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold">+ Tambah Fasilitas</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#E6F4F1] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Nama Fasilitas</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($facilities as $facility)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 font-semibold text-[#0B3A47]">{{ $facility->name }}</td>
                            <td class="px-4 py-3.5">{{ $facility->category }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $facility->location ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $facility->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-[#0F766E] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada fasilitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $facilities->links() }}</div>
</div>
@endsection
