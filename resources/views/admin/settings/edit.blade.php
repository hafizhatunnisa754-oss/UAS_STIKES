@extends('layouts.admin')

@section('title', 'Profil & Visi-Misi Institusi')
@section('header', 'Pengaturan Profil, Sambutan & Visi-Misi (Khusus Admin)')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 max-w-4xl space-y-5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Institusi *</label>
            <input type="text" name="institution_name" value="{{ old('institution_name', $setting->institution_name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Tagline Portal *</label>
            <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Ketua STIKES *</label>
            <input type="text" name="chairperson_name" value="{{ old('chairperson_name', $setting->chairperson_name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan Pimpinan *</label>
            <input type="text" name="chairperson_title" value="{{ old('chairperson_title', $setting->chairperson_title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Sambutan Ketua STIKES *</label>
            <textarea name="chairperson_message" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('chairperson_message', $setting->chairperson_message) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Foto Ketua STIKES (Opsional)</label>
            <input type="file" name="chairperson_photo_file" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#0F4C5C] file:font-semibold">
            @if($setting->chairperson_photo_url)
                <img src="{{ $setting->chairperson_photo_url }}" alt="Ketua" class="mt-3 h-28 rounded-lg border border-slate-200 object-cover">
            @endif
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Visi Institusi *</label>
            <textarea name="vision" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('vision', $setting->vision) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Misi Institusi (satu poin per baris) *</label>
            <textarea name="mission" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('mission', $setting->mission) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Sejarah Singkat *</label>
            <textarea name="history" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('history', $setting->history) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Kampus *</label>
            <textarea name="address" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('address', $setting->address) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Telepon *</label>
            <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email Resmi *</label>
            <input type="email" name="email" value="{{ old('email', $setting->email) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
    </div>

    <div class="pt-4 border-t border-slate-200">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0F4C5C] hover:bg-[#0B3A47] text-white text-sm font-semibold cursor-pointer">Simpan Pengaturan</button>
    </div>
</form>
@endsection
