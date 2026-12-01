@extends('layouts.dashboard')

@section('title', 'Detail Penugasan ' . $penugasan->kode_penugasan . ' - LinggaAir')
@section('page-title', 'Detail Penugasan Distribusi')

@section('content')
@php
    $desa = $penugasan->permohonan->desa ?? null;
    $permohonan = $penugasan->permohonan;
    $steps = ['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'];
    $currentStepIndex = array_search($penugasan->status, $steps, true);
    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;

    $badgeClass = match($penugasan->status) {
        'Dijadwalkan' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Dalam Perjalanan' => 'bg-sky-50 text-sky-800 border-sky-200',
        'Tiba di Lokasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<div class="space-y-5">

    {{-- Header --}}
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Detail Penugasan &middot; F-05</span>
            <div class="flex flex-wrap items-center gap-2.5 mt-0.5">
                <h1 class="text-xl font-bold text-slate-900 font-mono m-0">{{ $penugasan->kode_penugasan }}</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                    {{ $penugasan->status }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 mb-0">
                Tiket Permohonan: <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket ?? '-' }}</strong>
                &middot; Ditugaskan oleh: <strong class="text-slate-700">{{ $penugasan->admin->username ?? 'Admin BPBD' }}</strong>
            </p>
        </div>
        <a href="{{ route('penugasan.index') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl shrink-0">
            ← Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stepper Progres Penyaluran --}}
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-3">Progres Perjalanan Armada</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($steps as $idx => $stepLabel)
                @php
                    $isDone = $idx <= $currentStepIndex;
                    $isCurrent = $idx === $currentStepIndex;
                @endphp
                <div class="flex items-center gap-2.5 p-3 rounded-xl border {{ $isCurrent ? 'border-[#00629B] bg-[#EBF5FB]/60' : ($isDone ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50') }}">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0 {{ $isDone ? 'bg-[#00629B] text-white' : 'bg-slate-200 text-slate-500' }}">
                        {{ $idx + 1 }}
                    </span>
                    <span class="text-xs font-bold {{ $isDone ? 'text-slate-900' : 'text-slate-400' }}">{{ $stepLabel }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Grid Informasi Seimbang 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri: Desa Tujuan & Instruksi --}}
        <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 m-0 pb-2 border-b border-slate-100">Desa Tujuan &amp; Titik Drop</h2>
                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Desa Tujuan</span>
                        <span class="font-bold text-slate-900 text-right">{{ $desa->nama_desa ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Kecamatan</span>
                        <span class="font-semibold text-slate-700 text-right">{{ $desa->kecamatan ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Titik Drop Air</span>
                        <span class="font-semibold text-slate-700 text-right">{{ $desa->lokasi_drop_point ?? 'Halaman Balai Desa ' . ($desa->nama_desa ?? '') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Kontak PJ Desa</span>
                        <span class="font-bold text-slate-800 text-right">{{ $desa->nama_pj ?? '-' }} ({{ $desa->no_wa ?? '-' }})</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">KK Terdampak</span>
                        <span class="font-semibold text-slate-700 text-right">{{ $permohonan->kk_terdampak ?? '-' }} KK &middot; Skor {{ number_format($permohonan->skor_ahp_saw ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-xs">
                <span class="font-bold text-slate-500 uppercase tracking-wider text-[11px] block mb-1">Instruksi Admin BPBD</span>
                <p class="text-slate-700 bg-slate-50 border border-slate-100 rounded-xl p-3 m-0">
                    {{ ($penugasan->catatan_admin && trim($penugasan->catatan_admin) !== '-') ? $penugasan->catatan_admin : 'Tidak ada instruksi tambahan khusus.' }}
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Armada & Jadwal Distribusi --}}
        <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 m-0 pb-2 border-b border-slate-100">Armada &amp; Jadwal Distribusi</h2>
            <div class="space-y-2.5 text-xs">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Mitra Penyalur</span>
                    <span class="font-bold text-[#00629B] text-right">{{ $penugasan->penyalur->nama_penyalur ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Telepon Penyalur</span>
                    <span class="font-semibold text-slate-700 text-right">{{ $penugasan->penyalur->no_telepon ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Armada / Driver</span>
                    <span class="font-semibold text-slate-700 text-right">{{ $penugasan->armada_nopol ?: '-' }} / {{ $penugasan->nama_driver ?: '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Kapasitas Tangki</span>
                    <span class="font-semibold text-slate-700 text-right">{{ number_format($penugasan->penyalur->kapasitas_tangki_liter ?? 0, 0, ',', '.') }} Liter</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Tanggal Distribusi</span>
                    <span class="font-bold text-slate-800 text-right">{{ $penugasan->tanggal_distribusi->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Jam Distribusi</span>
                    <span class="font-bold text-slate-800 text-right">{{ $penugasan->jam_distribusi }} WIB</span>
                </div>
                <div class="flex justify-between gap-4 pt-2 border-t border-slate-100">
                    <span class="text-slate-500">Total Volume Dialokasikan</span>
                    <span class="font-extrabold text-sm text-[#00629B] text-right">{{ number_format($penugasan->volume_air_liter, 0, ',', '.') }} Liter</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Bukti Penyaluran (BAST) --}}
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 m-0">Bukti Penuangan Air (BAST) &amp; Catatan Kendala</h2>
            <span class="text-[11px] font-semibold text-slate-500">{{ $penugasan->buktiPenyaluran->count() }} berkas</span>
        </div>

        @if($penugasan->buktiPenyaluran->isEmpty())
            <div class="p-6 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500">
                Belum ada foto bukti penyaluran (BAST) yang diunggah oleh petugas armada.
            </div>
        @else
            <div class="space-y-4">
                @foreach($penugasan->buktiPenyaluran as $bukti)
                    <div class="grid grid-cols-1 md:grid-cols-12 border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                        <div class="md:col-span-5 bg-slate-900/5 flex items-center justify-center">
                            <img src="{{ asset('storage/' . $bukti->path_foto) }}" alt="Bukti BAST {{ $penugasan->kode_penugasan }}" class="w-full h-56 object-cover">
                        </div>
                        <div class="md:col-span-7 p-4 sm:p-5 text-xs flex flex-col justify-between space-y-3 bg-white">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-slate-900 truncate">{{ $bukti->nama_file ?? 'Foto Bukti BAST' }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold shrink-0">Terunggah</span>
                                </div>
                                <div class="text-slate-500 space-y-1">
                                    <div>Waktu Unggah: <strong class="text-slate-700">{{ $bukti->waktu_unggah?->translatedFormat('d M Y, H:i') }} WIB</strong></div>
                                    @if($bukti->ukuran_file)
                                        <div>Ukuran Berkas: <strong class="text-slate-700">{{ number_format($bukti->ukuran_file / 1024, 1) }} KB</strong></div>
                                    @endif
                                </div>
                            </div>

                            <div class="p-3 rounded-xl {{ $bukti->catatan_kendala ? 'bg-amber-50 border border-amber-200 text-amber-900' : 'bg-slate-50 border border-slate-200 text-slate-600' }}">
                                <strong class="block mb-0.5">Catatan Kendala Lapangan:</strong>
                                <span>{{ $bukti->catatan_kendala ?: 'Tidak ada kendala selama proses penyaluran.' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
