@extends('layouts.admin')

@section('title', 'Manajemen Lahan Praktik Klinik')
@section('header', 'Manajemen Lahan Praktik Klinik (Modul Khusus)')

@section('content')
<div class="space-y-5">
    {{-- Toolbar Filter & Tambah --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.practice-sites.index') }}" class="flex flex-col sm:flex-row flex-wrap gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama RS/klinik, kota, MoU..."
                   class="sm:w-56 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#0D9488]">
            <select name="prodi" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white outline-none focus:border-[#0D9488]">
                <option value="">Semua Program Studi</option>
                @foreach($studyPrograms as $p)
                    <option value="{{ $p->id }}" @selected((string) request('prodi') === (string) $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
            <select name="tipe" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white outline-none focus:border-[#0D9488]">
                <option value="">Semua Tipe</option>
                @foreach($facilityTypes as $type)
                    <option value="{{ $type }}" @selected(request('tipe') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('admin.practice-sites.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold transition shrink-0">
            + Tambah Lahan Praktik
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#E6F4F1] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Nama Instansi</th>
                        <th class="px-4 py-3 text-left font-semibold">Program Studi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tipe & Kota</th>
                        <th class="px-4 py-3 text-left font-semibold">Kuota</th>
                        <th class="px-4 py-3 text-left font-semibold">Masa MoU</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($practiceSites as $site)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#0B3A47]">{{ $site->name }}</div>
                                <div class="text-xs text-slate-500">{{ $site->mou_number ?? 'Tanpa nomor MoU' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $site->studyProgram?->name }}</td>
                            <td class="px-4 py-3.5">
                                <div class="text-slate-800 font-medium">{{ $site->facility_type }}</div>
                                <div class="text-xs text-slate-500">{{ $site->city }}</div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-[#0F4C5C]">{{ $site->student_capacity }} mhs</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $site->mou_valid_until ? $site->mou_valid_until->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $site->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $site->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.practice-sites.edit', $site) }}" class="text-[#0F766E] hover:text-[#0B3A47] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.practice-sites.destroy', $site) }}" class="inline" onsubmit="return confirm('Hapus lahan praktik ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data lahan praktik klinik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $practiceSites->links() }}</div>
</div>
@endsection
