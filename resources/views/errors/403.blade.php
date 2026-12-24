@extends('layouts.public')

@section('title', 'Akses Ditolak (403)')

@section('content')
<section class="max-w-2xl mx-auto px-4 py-20 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-100 text-red-700 font-bold text-2xl mb-4">
        403
    </div>
    <h1 class="text-2xl sm:text-3xl font-bold text-[#022448]">Akses Ditolak</h1>
    <p class="text-slate-600 mt-3 leading-relaxed">
        Maaf, akun Anda tidak memiliki hak akses untuk membuka halaman atau modul ini. Halaman tersebut khusus diperuntukkan bagi peran <strong>Administrator</strong>.
    </p>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-[#1E3A5F] text-white text-sm font-semibold hover:bg-[#022448] transition">
            Kembali ke Dashboard
        </a>
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition">
            Beranda Portal
        </a>
    </div>
</section>
@endsection
