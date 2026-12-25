@extends('layouts.admin')

@section('title', 'Edit Program Studi')
@section('header', 'Edit Program Studi')

@section('content')
<form method="POST" action="{{ route('admin.study-programs.update', $studyProgram) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 max-w-4xl space-y-6">
    @csrf
    @method('PUT')
    @include('admin.study-programs._form')
    <div class="flex items-center gap-3 pt-4 border-t border-slate-200">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0F4C5C] text-white text-sm font-semibold cursor-pointer">Simpan Perubahan</button>
        <a href="{{ route('admin.study-programs.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold">Batal</a>
    </div>
</form>
@endsection
