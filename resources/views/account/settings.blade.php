@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun - LinggaAir')
@section('page-title', 'Pengaturan Akun')

@section('content')
@php
    $dashboardRoute = auth()->user()?->isBpbd()
        ? route('admin.dashboard')
        : (auth()->user()?->isPenyalur() ? route('penyalur.dashboard') : route('desa.dashboard'));
@endphp
<div class="max-w-2xl mx-auto space-y-6">

    <div class="pb-3 border-b border-slate-200 flex items-center justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Keamanan &amp; Kredensial</span>
            <h1 class="text-xl font-bold text-slate-900 mt-0.5">Pengaturan Akun</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kontak akun dan pembaruan kata sandi Anda.</p>
        </div>
        <a href="{{ $dashboardRoute }}" class="px-3.5 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if(session('info'))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
            {{ session('info') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('account.settings.update') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="username" class="block text-xs font-bold text-slate-700 mb-1.5">
                Username <span class="text-slate-400 font-normal">(Terkunci)</span>
            </label>
            <div class="relative">
                <input type="text" id="username" value="{{ $user->username }}" disabled class="w-full px-3.5 py-2.5 pr-9 text-xs border border-slate-200 bg-slate-50 text-slate-500 rounded-xl cursor-not-allowed">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs" title="Username terkunci">🔒</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1 mb-0">Username mengikuti pendaftaran awal dan tidak dapat diubah.</p>
        </div>

        <div>
            <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5">
                No. Telepon Akun <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="phone" id="phone" required value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-4">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 m-0">Ubah Kata Sandi (Opsional)</h2>
                <p class="text-[11px] text-slate-400 mt-0.5 mb-0">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>
            </div>

            <div>
                <label for="current_password" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kata Sandi Saat Ini
                </label>
                <input type="password" name="current_password" id="current_password" autocomplete="new-password" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input type="password" name="password" id="password" autocomplete="new-password" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex justify-end">
            <button type="submit" class="px-5 py-2.5 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition">
                Simpan Pengaturan Akun
            </button>
        </div>
    </form>

</div>
@endsection
