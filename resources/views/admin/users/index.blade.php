@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna (Khusus Admin)')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2.5 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email pengguna..." class="sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-[#0D9488]">
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold">+ Tambah Pengguna</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#E6F4F1] text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Peran (Role)</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 font-semibold text-[#0B3A47]">{{ $user->name }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $user->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded text-xs font-semibold uppercase {{ $user->role === 'admin' ? 'bg-teal-100 text-[#0B3A47]' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-[#0F766E] font-semibold">Edit</a>
                                @if(auth()->id() !== $user->id)
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-semibold cursor-pointer">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>
</div>
@endsection
