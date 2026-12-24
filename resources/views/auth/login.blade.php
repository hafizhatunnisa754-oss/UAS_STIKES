@extends('layouts.guest')

@section('title', 'Masuk Panel Admin')

@section('content')
<div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 p-6 sm:p-8">
    <div class="text-center mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#1E3A5F] text-white mb-3 shadow-sm">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold text-[#022448]">Portal Pengelola STIKES</h1>
        <p class="text-sm text-slate-600 mt-1">STIKES Cakrawala Medika</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   placeholder="admin@stikescakrawalamedika.ac.id"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#3B6E9C] focus:ring-2 focus:ring-[#3B6E9C]/20 outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                   placeholder="••••••••"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#3B6E9C] focus:ring-2 focus:ring-[#3B6E9C]/20 outline-none">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#1E3A5F] focus:ring-[#3B6E9C]">
                <span>Ingat saya</span>
            </label>
            <a href="{{ route('home') }}" class="text-[#3B6E9C] hover:text-[#1E3A5F] font-medium">Kembali ke Beranda</a>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-[#1E3A5F] hover:bg-[#022448] text-white font-semibold text-sm transition cursor-pointer shadow-xs">
            Masuk ke Panel Admin
        </button>
    </form>
</div>
@endsection
