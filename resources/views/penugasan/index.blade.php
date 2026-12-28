@extends('layouts.dashboard')

@section('title', 'Penugasan Penyalur - LinggaAir')
@section('page-title', 'Penugasan Penyalur')

@section('page-header')
    <x-page-header
        title="Disposisi & Penugasan Penyalur"
        subtitle="Kelola disposisi armada PMI/PAM, jadwal distribusi, volume air, dan pantau bukti penuangan air (BAST)."
    >
        <x-button variant="primary" :href="route('penugasan.create')">
            <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
            <span>Buat Penugasan Baru</span>
        </x-button>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Ringkasan Metrik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <x-stat-card title="Siap Ditugaskan" :value="$ringkasan['siap_ditugaskan']" description="Tiket disetujui belum dijadwalkan" icon="fa-file-circle-check" />
        <x-stat-card title="Dijadwalkan" :value="$ringkasan['dijadwalkan']" description="Menunggu armada berangkat" icon="fa-calendar-check" tone="amber" />
        <x-stat-card title="Dalam Pengiriman" :value="$ringkasan['dalam_perjalanan']" description="Dalam perjalanan / tiba di lokasi" icon="fa-truck" />
        <x-stat-card title="Selesai (BAST)" :value="$ringkasan['selesai']" description="Penyaluran tuntas terverifikasi" icon="fa-circle-check" tone="green" />
    </div>

    {{-- Bagian 1: Permohonan Disetujui Siap Disposisi --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800 m-0">Antrean Permohonan Disetujui ({{ $siapDitugaskan->count() }})</h2>
                <p class="text-xs text-[#667085] mt-0.5 mb-0">Permohonan yang telah lolos verifikasi dan siap didisposisikan ke armada PMI/PAM.</p>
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
                <label for="penugasan-search" class="sr-only">Cari penugasan</label>
                <input id="penugasan-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, tiket, desa..." class="h-[40px] w-full sm:w-56 px-3 text-sm border border-[#D0D5DD] rounded-lg bg-white text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20">
                <label for="penugasan-status" class="sr-only">Filter status penugasan</label>
                <select id="penugasan-status" name="status" class="h-[40px] min-w-[175px] px-3 text-sm border border-[#D0D5DD] rounded-lg bg-white text-[#344054] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20">
                    <option value="">Semua Status</option>
                    @foreach(['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="h-[40px] px-4 bg-[#00629B] hover:bg-[#004F7D] text-white text-sm font-semibold rounded-lg transition shadow-xs">Filter</button>
            </form>
        </div>

        @if($penugasanList->isEmpty())
            <div class="p-8 text-center text-sm text-[#667085]">
                Belum ada riwayat penugasan distribusi.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-[#F8FAFC] text-[#475467] text-[11px] uppercase font-semibold tracking-wider border-b border-[#EAECF0]">
                        <tr>
                            <th class="py-3 px-3">Kode / Tiket</th>
                            <th class="py-3 px-3">Desa Tujuan</th>
                            <th class="py-3 px-3">Mitra Penyalur</th>
                            <th class="py-3 px-3">Jadwal</th>
                            <th class="py-3 px-3 text-right">Volume</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECF0]">
                        @foreach($penugasanList as $tugas)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <div class="font-mono text-xs font-semibold text-[#00629B]">{{ $tugas->kode_penugasan }}</div>
                                    <div class="text-xs text-[#667085] font-mono mt-0.5">{{ $tugas->permohonan->nomor_tiket ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-[#101828]">{{ $tugas->permohonan->desa->nama_desa ?? '-' }}</div>
                                    <div class="text-xs text-[#667085] mt-0.5">Kec. {{ $tugas->permohonan->desa->kecamatan ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3 font-medium text-[#344054]">{{ $tugas->penyalur->nama_penyalur ?? '-' }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <div class="font-medium text-[#101828]">{{ $tugas->tanggal_distribusi->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-[#667085] mt-0.5">{{ $tugas->jam_distribusi }} WIB</div>
                                </td>
                                <td class="py-3 px-3 text-right font-bold text-[#101828] whitespace-nowrap">{{ number_format($tugas->volume_air_liter, 0, ',', '.') }} L</td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <x-status-badge :status="$tugas->status" />
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <a href="{{ route('penugasan.show', $tugas->id) }}" class="inline-flex items-center min-h-[34px] px-3 border border-[#D0D5DD] bg-white hover:bg-[#F2F4F7] text-[#344054] rounded-lg font-semibold text-xs transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-[#EAECF0] bg-[#F8FAFC]">
                {{ $penugasanList->links('components.pagination') }}
            </div>
        @endif
    </div>
</div>
@endsection
