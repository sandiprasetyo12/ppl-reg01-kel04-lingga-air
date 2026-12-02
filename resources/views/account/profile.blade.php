@extends('layouts.dashboard')

@section('title', 'Profil Saya - LinggaAir')
@section('page-title', 'Profil Saya')

@section('content')
@php
    $dashboardRoute = auth()->user()?->isBpbd()
        ? route('admin.dashboard')
        : (auth()->user()?->isPenyalur() ? route('penyalur.dashboard') : route('desa.dashboard'));
@endphp
<div class="max-w-2xl mx-auto space-y-6">

    <div class="pb-3 border-b border-slate-200 flex items-center justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Akun Pengguna</span>
            <h1 class="text-xl font-bold text-slate-900 mt-0.5">Profil Saya</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola informasi profil operasional akun Anda.</p>
        </div>
        <a href="{{ $dashboardRoute }}" class="px-3.5 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('account.profile.update') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs space-y-5">
        @csrf
        @method('PUT')

        @if($user->isPenyalur() && $penyalur)
            <div>
                <label for="nama_penyalur" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Nama Lembaga / Mitra Penyalur <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_penyalur" id="nama_penyalur" required value="{{ old('nama_penyalur', $penyalur->nama_penyalur) }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
            </div>

            <div>
                <label for="kapasitas_tangki_liter" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kapasitas Tangki Armada (Liter) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="kapasitas_tangki_liter" id="kapasitas_tangki_liter" required min="100" value="{{ old('kapasitas_tangki_liter', $penyalur->kapasitas_tangki_liter) }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                <p class="text-[11px] text-slate-500 mt-1 mb-0">Kapasitas armada pengiriman (minimal 100 liter).</p>
            </div>

            <div>
                <label for="no_telepon" class="block text-xs font-bold text-slate-700 mb-1.5">
                    No. Telepon / WhatsApp Operasional <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="no_telepon" id="no_telepon" required value="{{ old('no_telepon', $penyalur->no_telepon) }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
            </div>

            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Status Kesiapan Armada
                </label>
                <select name="status" id="status" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                    <option value="aktif" @selected(old('status', $penyalur->status) === 'aktif')>Aktif (Siap Beroperasi)</option>
                    <option value="nonaktif" @selected(old('status', $penyalur->status) === 'nonaktif')>Nonaktif (Sedang Tidak Beroperasi)</option>
                </select>
            </div>
        @else
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Username</label>
                <input type="text" value="{{ $user->username }}" disabled class="w-full px-3.5 py-2.5 text-xs border border-slate-200 bg-slate-50 text-slate-500 rounded-xl">
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon / Kontak</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
            </div>
        @endif

        <div class="pt-3 border-t border-slate-100 flex justify-end">
            <button type="submit" class="px-5 py-2.5 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>

</div>
@endsection
