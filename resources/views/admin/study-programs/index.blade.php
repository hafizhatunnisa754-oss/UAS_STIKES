@extends('layouts.admin')

@section('title', 'Manajemen Program Studi')
@section('header', 'Manajemen Program Studi (Khusus Admin)')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama program studi..." class="sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#0D9488]">
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold">+ Tambah Prodi</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#E6F4F1] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Program Studi</th>
                        <th class="px-4 py-3 text-left font-semibold">Jenjang & Gelar</th>
                        <th class="px-4 py-3 text-left font-semibold">Akreditasi</th>
                        <th class="px-4 py-3 text-left font-semibold">Lahan Praktik</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($studyPrograms as $program)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#0B3A47]">{{ $program->name }}</div>
                                <div class="text-xs text-slate-500">/{{ $program->slug }}</div>
                            </td>
                            <td class="px-4 py-3.5">{{ $program->degree }} ({{ $program->graduate_title }})</td>
                            <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700">{{ $program->accreditation }}</span></td>
                            <td class="px-4 py-3.5 font-semibold text-[#0F4C5C]">{{ $program->practice_sites_count }} mitra</td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-[#0F766E] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini? Lahan praktik terkait juga akan terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $studyPrograms->links() }}</div>
</div>
@endsection
