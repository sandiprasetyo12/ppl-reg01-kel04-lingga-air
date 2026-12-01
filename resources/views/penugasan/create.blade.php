@extends('layouts.dashboard')

@section('title', 'Disposisi Armada Penyalur - LinggaAir')
@section('page-title', 'Disposisi Armada Penyalur')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">PBI-013 &middot; Penugasan Penyalur</span>
            <h1 class="text-xl font-bold text-slate-900 mt-0.5">Disposisi Armada, Jadwal &amp; Volume Air</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pilih permohonan yang telah Disetujui, tentukan mitra penyalur siap beroperasi, jadwal distribusi, dan volume air.</p>
        </div>
        <a href="{{ route('penugasan.index') }}" class="px-3.5 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold">Gagal menyimpan penugasan:</div>
            <ul class="list-disc pl-4 m-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($permohonanList->isEmpty())
        <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center space-y-3">
            <div class="text-2xl">📋</div>
            <h2 class="text-sm font-bold text-slate-800 m-0">Tidak Ada Permohonan Siap Ditugaskan</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Saat ini belum ada permohonan berstatus <strong>Disetujui</strong> yang belum memiliki penugasan penyalur.
            </p>
            <a href="{{ route('penugasan.index') }}" class="inline-block px-4 py-2 bg-[#00629B] text-white text-xs font-bold rounded-xl">
                Kembali ke Daftar Penugasan
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('penugasan.store') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-2xs space-y-5">
            @csrf

            {{-- 1. Pilih Permohonan Disetujui --}}
            <div>
                <label for="permohonan_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Permohonan Desa (Hanya Status Disetujui) <span class="text-rose-500">*</span>
                </label>
                <select name="permohonan_id" id="permohonan_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                    @foreach($permohonanList as $perm)
                        <option value="{{ $perm->id }}" @selected(old('permohonan_id', $selectedPermohonan?->id) == $perm->id)>
                            {{ $perm->nomor_tiket }} — {{ $perm->desa->nama_desa ?? '-' }} (Kec. {{ $perm->desa->kecamatan ?? '-' }}) | Skor: {{ number_format($perm->skor_ahp_saw, 2) }} | Estimasi: {{ number_format($perm->kebutuhan_tangki * 5000, 0, ',', '.') }} L
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 2. Pilih Mitra Penyalur Aktif --}}
            <div>
                <label for="penyalur_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Mitra Penyalur Siap Beroperasi (PMI / PAM) <span class="text-rose-500">*</span>
                </label>
                @if($penyalurList->isEmpty())
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                        Belum ada mitra penyalur berstatus <strong>aktif</strong> di sistem.
                    </div>
                @else
                    <select name="penyalur_id" id="penyalur_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                        <option value="">-- Pilih Mitra Penyalur --</option>
                        @foreach($penyalurList as $penyalur)
                            <option value="{{ $penyalur->id }}" @selected(old('penyalur_id') == $penyalur->id)>
                                {{ $penyalur->nama_penyalur }} — Kapasitas {{ number_format($penyalur->kapasitas_tangki_liter, 0, ',', '.') }} L ({{ $penyalur->tugas_aktif_count }} tugas aktif)
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            {{-- 3. Tanggal & Jam Distribusi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_distribusi" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Tanggal Distribusi <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="tanggal_distribusi" id="tanggal_distribusi" required min="{{ date('Y-m-d') }}" value="{{ old('tanggal_distribusi', date('Y-m-d')) }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                </div>
                <div>
                    <label for="jam_distribusi" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Jam Distribusi (WIB) <span class="text-rose-500">*</span>
                    </label>
                    <input type="time" name="jam_distribusi" id="jam_distribusi" required value="{{ old('jam_distribusi', '08:00') }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                </div>
            </div>

            {{-- 4. Volume Air --}}
            <div>
                <label for="volume_air_liter" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Alokasi Volume Air (Liter) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="volume_air_liter" id="volume_air_liter" required min="1000" step="500" value="{{ old('volume_air_liter', ($selectedPermohonan?->kebutuhan_tangki ?? 1) * 5000) }}" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                <p class="text-[11px] text-slate-500 mt-1 mb-0">Standar 1 tangki BPBD/PMI = 5.000 liter.</p>
            </div>

            {{-- 5. Catatan Admin --}}
            <div>
                <label for="catatan_admin" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Instruksi / Catatan Lapangan untuk Penyalur (Opsional)
                </label>
                <textarea name="catatan_admin" id="catatan_admin" rows="3" placeholder="Contoh: Prioritaskan pengisian tandon komunal Dusun 2 terlebih dahulu." class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">{{ old('catatan_admin') }}</textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('penugasan.index') }}" class="px-4 py-2.5 border border-slate-300 text-slate-700 text-xs font-bold rounded-xl">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition">
                    Simpan &amp; Jadwalkan Penugasan →
                </button>
            </div>
        </form>
    @endif

</div>
@endsection
