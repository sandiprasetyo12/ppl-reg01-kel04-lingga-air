@extends('layouts.dashboard')

@section('title', 'Dashboard Penyalur - LinggaAir')
@section('page-title', 'Dashboard Mitra Penyalur')

@section('page-header')
    <x-page-header
        title="Dashboard Mitra Penyalur"
        subtitle="Pantau ringkasan penugasan aktif, kapasitas armada, dan realisasi distribusi air bersih Anda."
    />
@endsection

@section('content')
@php
    $user = auth()->user();
    $penyalur = $user?->penyalur;
    $isAktif = ($penyalur->status ?? '') === 'aktif';

    $tugasList = $penyalur && \Illuminate\Support\Facades\Schema::hasTable('penugasan_distribusi')
        ? \App\Models\PenugasanDistribusi::with(['permohonan.desa'])
            ->where('penyalur_id', $penyalur->id)
            ->latest()
            ->get()
        : collect();

    $countDijadwalkan = $tugasList->where('status', 'Dijadwalkan')->count();
    $countBerjalan = $tugasList->whereIn('status', ['Dalam Perjalanan', 'Tiba di Lokasi'])->count();
    $countSelesai = $tugasList->where('status', 'Selesai')->count();
    $totalVolumeSelesai = (int) $tugasList->where('status', 'Selesai')->sum('volume_air_liter');
    $tugasAktif = $tugasList->whereIn('status', ['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi'])->take(4);
@endphp

<div class="space-y-5">
    @if ($penyalur)
        {{-- Header Profil Armada --}}
        <section class="bg-white border border-[#E4E7EC] rounded-2xl p-5 sm:p-6 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg sm:text-xl font-bold text-[#101828] m-0">
                        {{ $penyalur->nama_penyalur }}
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isAktif ? 'bg-[#ECFDF3] text-[#027A48] border border-[#A6F4C5]' : 'bg-[#FFFAEB] text-[#B54708] border border-[#FEDF89]' }}">
                        Status: {{ ucfirst((string) $penyalur->status) }}
                    </span>
                </div>
                <p class="text-xs text-[#475467] m-0">
                    Kontak Operasional: <span class="font-semibold text-[#101828]">{{ $penyalur->no_telepon }}</span>
                    &middot; Kapasitas Tangki: <span class="font-bold text-[#00629B]">{{ number_format((int) $penyalur->kapasitas_tangki_liter, 0, ',', '.') }} Liter</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('account.profile') }}" class="px-3.5 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition">
                    Edit Profil Armada
                </a>
                <a href="{{ route('penyalur.penugasan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition shadow-2xs">
                    <i class="fa-solid fa-truck-droplet"></i>
                    <span>Buka Tugas Penyaluran</span>
                </a>
            </div>
        </section>

        {{-- 4 Kartu Ringkasan Operasional --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white border border-[#E4E7EC] rounded-2xl p-4 shadow-2xs">
                <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Dijadwalkan</span>
                <span class="text-2xl font-extrabold text-amber-600 mt-1 block">{{ $countDijadwalkan }}</span>
                <span class="text-[11px] text-[#667085]">Siap berangkat ke lokasi</span>
            </div>
            <div class="bg-white border border-[#E4E7EC] rounded-2xl p-4 shadow-2xs">
                <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Dalam Proses</span>
                <span class="text-2xl font-extrabold text-sky-600 mt-1 block">{{ $countBerjalan }}</span>
                <span class="text-[11px] text-[#667085]">Perjalanan / tiba di lokasi</span>
            </div>
            <div class="bg-white border border-[#E4E7EC] rounded-2xl p-4 shadow-2xs">
                <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Tugas Selesai</span>
                <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $countSelesai }}</span>
                <span class="text-[11px] text-[#667085]">Bukti BAST terunggah</span>
            </div>
            <div class="bg-white border border-[#E4E7EC] rounded-2xl p-4 shadow-2xs">
                <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Air Tersalurkan</span>
                <span class="text-2xl font-extrabold text-[#00629B] mt-1 block">{{ number_format($totalVolumeSelesai, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">L</span></span>
                <span class="text-[11px] text-[#667085]">Akumulasi distribusi selesai</span>
            </div>
        </section>

        {{-- Konten Utama: Tugas Aktif (Kiri) & Akses Cepat + Alur Kerja (Kanan) --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Daftar Tugas Aktif Terbaru --}}
            <div class="lg:col-span-7 bg-white border border-[#E4E7EC] rounded-2xl overflow-hidden shadow-2xs">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 m-0">Tugas Penyaluran Aktif</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-0">Daftar penugasan dari BPBD yang perlu segera ditindaklanjuti.</p>
                    </div>
                    <a href="{{ route('penyalur.penugasan.index') }}" class="text-xs font-bold text-[#00629B] hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                @if($tugasAktif->isEmpty())
                    <div class="p-8 text-center text-xs text-slate-500 space-y-2">
                        <div class="text-2xl">🚛</div>
                        <p class="font-semibold text-slate-700 m-0">Tidak ada tugas aktif saat ini</p>
                        <p class="m-0">Tugas baru dari BPBD Purbalingga akan muncul otomatis di sini dan di menu Tugas Penyaluran.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($tugasAktif as $t)
                            @php
                                $desa = $t->permohonan->desa ?? null;
                                $badge = match($t->status) {
                                    'Dijadwalkan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'Dalam Perjalanan' => 'bg-sky-50 text-sky-800 border-sky-200',
                                    'Tiba di Lokasi' => 'bg-[#EBF5FB] text-[#00629B] border-[#BAE3F5]',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-bold text-xs text-[#00629B]">{{ $t->kode_penugasan }}</span>
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badge }}">{{ $t->status }}</span>
                                    </div>
                                    <div class="font-bold text-sm text-slate-900">Desa {{ $desa->nama_desa ?? '-' }} <span class="font-normal text-xs text-slate-500">(Kec. {{ $desa->kecamatan ?? '-' }})</span></div>
                                    <div class="text-[11px] text-slate-500">
                                        Jadwal: {{ $t->tanggal_distribusi->translatedFormat('d M Y') }}, {{ $t->jam_distribusi }} WIB &middot; <strong>{{ number_format($t->volume_air_liter, 0, ',', '.') }} L</strong>
                                    </div>
                                </div>
                                <a href="{{ route('penyalur.penugasan.index') }}" class="px-3.5 py-2 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl shrink-0 text-center transition">
                                    Update Progres →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Menu Utama & Alur Operasional --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white border border-[#E4E7EC] rounded-2xl p-5 shadow-2xs space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 m-0">Menu Cepat Armada</h3>
                    <div class="space-y-2.5 text-xs">
                        <a href="{{ route('penyalur.penugasan.index') }}" class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-[#00629B] hover:bg-[#EBF5FB]/50 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-[#EBF5FB] text-[#00629B] flex items-center justify-center"><i class="fa-solid fa-truck-droplet"></i></span>
                                <div>
                                    <div class="font-bold text-slate-900">Daftar Tugas Penyaluran</div>
                                    <div class="text-[11px] text-slate-500">Cek titik drop, kontak desa &amp; unggah BAST</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-400"></i>
                        </a>

                        <a href="{{ route('penyalur.laporan.index') }}" class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-[#00629B] hover:bg-[#EBF5FB]/50 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="fa-solid fa-chart-column"></i></span>
                                <div>
                                    <div class="font-bold text-slate-900">Laporan &amp; Ekspor Rekap</div>
                                    <div class="text-[11px] text-slate-500">Unduh laporan distribusi Excel atau PDF</div>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-400"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-2.5 text-xs">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 m-0">Alur Penyaluran Lapangan</h3>
                    <ol class="list-decimal pl-4 space-y-1.5 text-slate-600 m-0">
                        <li>Terima disposisi jadwal &amp; volume dari BPBD (<strong>Dijadwalkan</strong>).</li>
                        <li>Klik <strong>Mulai Perjalanan</strong> saat armada berangkat.</li>
                        <li>Klik <strong>Tiba di Lokasi</strong> setelah sampai di tandon desa.</li>
                        <li>Unggah <strong>Foto BAST</strong> penuangan air untuk menyelesaikan tugas.</li>
                    </ol>
                </div>
            </div>

        </section>
    @else
        <section class="bg-white border border-[#E4E7EC] rounded-2xl p-6 shadow-xs space-y-2">
            <h2 class="text-lg font-bold text-[#101828]">
                Halo, {{ $user?->username }}
            </h2>
            <p class="text-sm text-[#667085]">
                Profil mitra penyalur belum dilengkapi.
            </p>
        </section>
    @endif
</div>
@endsection
