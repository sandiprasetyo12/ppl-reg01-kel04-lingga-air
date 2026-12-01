@extends('layouts.dashboard')

@section('title', 'Penugasan Penyalur - LinggaAir')
@section('page-title', 'Penugasan Penyalur (F-05)')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-200">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">BPBD Kabupaten Purbalingga &middot; F-05</span>
            <h1 class="text-xl font-bold text-slate-900 mt-0.5">Disposisi &amp; Penugasan Penyalur</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola disposisi armada PMI/PAM, jadwal distribusi, volume air, dan pantau bukti penuangan air (BAST).</p>
        </div>

        <a href="{{ route('penugasan.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition shadow-xs">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Penugasan Baru</span>
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase block">Siap Ditugaskan</span>
            <span class="text-2xl font-extrabold text-[#00629B] mt-1 block">{{ $ringkasan['siap_ditugaskan'] }}</span>
            <span class="text-[11px] text-slate-400">Tiket disetujui belum dijadwalkan</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase block">Dijadwalkan</span>
            <span class="text-2xl font-extrabold text-amber-600 mt-1 block">{{ $ringkasan['dijadwalkan'] }}</span>
            <span class="text-[11px] text-slate-400">Menunggu armada berangkat</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase block">Dalam Pengiriman</span>
            <span class="text-2xl font-extrabold text-sky-600 mt-1 block">{{ $ringkasan['dalam_perjalanan'] }}</span>
            <span class="text-[11px] text-slate-400">Dalam perjalanan / tiba di lokasi</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase block">Selesai (BAST)</span>
            <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $ringkasan['selesai'] }}</span>
            <span class="text-[11px] text-slate-400">Penyaluran tuntas terverifikasi</span>
        </div>
    </div>

    {{-- Bagian 1: Permohonan Disetujui Siap Disposisi --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800 m-0">Antrean Permohonan Disetujui ({{ $siapDitugaskan->count() }})</h2>
                <p class="text-[11px] text-slate-500 mt-0.5 mb-0">Permohonan yang telah lolos verifikasi F-04 dan siap didisposisikan ke armada PMI/PAM.</p>
            </div>
        </div>

        @if($siapDitugaskan->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500">
                Belum ada permohonan berstatus <strong>Disetujui</strong> yang menunggu penugasan armada.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Tiket</th>
                            <th class="py-3 px-4">Desa Tujuan</th>
                            <th class="py-3 px-4">Skor AHP-SAW</th>
                            <th class="py-3 px-4">Kebutuhan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($siapDitugaskan as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-mono font-bold text-[#00629B]">{{ $item->nomor_tiket }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-800">{{ $item->desa->nama_desa ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">Kec. {{ $item->desa->kecamatan ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-700">{{ number_format($item->skor_ahp_saw, 2) }}</td>
                                <td class="py-3 px-4">
                                    <span class="font-bold text-slate-800">{{ $item->kebutuhan_tangki }} Tangki</span>
                                    <span class="text-slate-500">({{ number_format($item->kebutuhan_tangki * 5000, 0, ',', '.') }} L)</span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('penugasan.create', $item->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-lg transition">
                                        <span>Tugaskan Armada</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Bagian 2: Daftar Penugasan Distribusi --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-800 m-0">Daftar Penugasan Distribusi</h2>
                <p class="text-[11px] text-slate-500 mt-0.5 mb-0">Pantau status perjalanan armada dan bukti BAST penyaluran.</p>
            </div>

            <form method="GET" action="{{ route('penugasan.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / tiket / desa / penyalur..." class="px-3 py-1.5 text-xs border border-slate-300 rounded-lg focus:outline-none focus:border-[#00629B]">
                <select name="status" class="px-3 py-1.5 text-xs border border-slate-300 rounded-lg focus:outline-none focus:border-[#00629B]">
                    <option value="">Semua Status</option>
                    @foreach(['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-lg">Filter</button>
            </form>
        </div>

        @if($penugasanList->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500">
                Belum ada riwayat penugasan distribusi.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Kode / Tiket</th>
                            <th class="py-3 px-4">Desa Tujuan</th>
                            <th class="py-3 px-4">Mitra Penyalur</th>
                            <th class="py-3 px-4">Jadwal</th>
                            <th class="py-3 px-4">Volume</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($penugasanList as $tugas)
                            @php
                                $badgeClass = match($tugas->status) {
                                    'Dijadwalkan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'Dalam Perjalanan' => 'bg-sky-50 text-sky-800 border-sky-200',
                                    'Tiba di Lokasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                    'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4">
                                    <div class="font-mono font-bold text-[#00629B]">{{ $tugas->kode_penugasan }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono">{{ $tugas->permohonan->nomor_tiket ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-800">{{ $tugas->permohonan->desa->nama_desa ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">Kec. {{ $tugas->permohonan->desa->kecamatan ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-700">{{ $tugas->penyalur->nama_penyalur ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800">{{ $tugas->tanggal_distribusi->translatedFormat('d M Y') }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $tugas->jam_distribusi }} WIB</div>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-800">{{ number_format($tugas->volume_air_liter, 0, ',', '.') }} L</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                        {{ $tugas->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('penugasan.show', $tugas->id) }}" class="px-3 py-1.5 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-lg font-semibold text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $penugasanList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
