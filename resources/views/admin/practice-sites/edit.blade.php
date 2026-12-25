@extends('layouts.admin')

@section('title', 'Edit Lahan Praktik Klinik')
@section('header', 'Edit Lahan Praktik Klinik')

@section('content')
<form method="POST" action="{{ route('admin.practice-sites.update', $practiceSite) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 max-w-4xl space-y-6">
    @csrf
    @method('PUT')
    @include('admin.practice-sites._form')
    <div class="flex items-center gap-3 pt-4 border-t border-slate-200">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold cursor-pointer">Simpan Perubahan</button>
        <a href="{{ route('admin.practice-sites.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
