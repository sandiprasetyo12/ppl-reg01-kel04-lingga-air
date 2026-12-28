@extends('layouts.dashboard')

@section('title', 'Rekap Penyaluran Air - ' . ($penyalur->nama_penyalur ?? 'Mitra Penyalur') . ' | LinggaAir')
@section('page-title', 'Rekap Penyaluran Armada')

@section('page-header')
    <x-page-header
        title="Rekap Penyaluran Armada"
        subtitle="{{ $penyalur->nama_penyalur ?? 'Mitra Penyalur' }} · Kapasitas {{ number_format($penyalur->kapasitas_tangki_liter ?? 5000, 0, ',', '.') }} L · Kontak {{ $penyalur->no_telepon ?? '-' }}"
    >
        <a
            href="{{ route('penyalur.laporan.export', array_merge(request()->query(), ['format' => 'excel'])) }}"
            class="inline-flex items-center justify-center gap-2 min-h-[42px] px-4 text-sm font-semibold text-[#027A48] bg-[#ECFDF3] border border-[#A6F4C5] rounded-lg hover:bg-[#D1FADF] transition shadow-xs"
            title="Unduh laporan Excel armada Anda"
        >
            <i class="fa-solid fa-file-excel text-xs" aria-hidden="true"></i>
            <span>Ekspor Excel</span>
        </a>
        <a
            href="{{ route('penyalur.laporan.export', array_merge(request()->query(), ['format' => 'pdf'])) }}"
            class="inline-flex items-center justify-center gap-2 min-h-[42px] px-4 text-sm font-semibold text-white bg-[#00629B] hover:bg-[#004F7D] rounded-lg transition shadow-xs"
            title="Unduh Berkas PDF Resmi Penyaluran"
        >
            <i class="fa-solid fa-file-pdf text-xs" aria-hidden="true"></i>
            <span>Ekspor PDF</span>
        </a>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-5">

    <!-- 2. KPI SUMMARY CARDS KINERJA PENYALUR -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
        <!-- Volume Terkirim -->
        <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Total Air Disalurkan</p>
                <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                    {{ number_format($ringkasan['total_volume_liter'] ?? 0, 0, ',', '.') }}
                    <span class="text-[10px] font-normal text-[#667085]">Liter</span>
                </h3>
                @if(($ringkasan['total_volume_liter'] ?? 0) > 0)
                    <p class="text-[9.5px] text-[#027A48] font-medium mt-0.5">
                        <i class="fa-solid fa-check"></i> Sukses Terdistribusi
                    </p>
                @else
                    <p class="text-[9.5px] text-[#667085] font-medium mt-0.5">
                        Belum ada distribusi selesai
                    </p>
                @endif
            </div>
            <div class="w-8 h-8 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-sm">
                <i class="fa-solid fa-droplet"></i>
            </div>
        </div>

        <!-- Ritase Tangki -->
        <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Ritase Distribusi</p>
                <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                    {{ number_format($ringkasan['total_tangki'] ?? 0, 0, ',', '.') }}
                    <span class="text-[10px] font-normal text-[#667085]">Trip</span>
                </h3>
                <p class="text-[9.5px] text-[#475467] font-medium mt-0.5">
                    Total pengiriman tangki
                </p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-[#FFFAEB] border border-[#FEDF89] text-[#B54708] flex items-center justify-center text-sm">
                <i class="fa-solid fa-truck"></i>
            </div>
        </div>

        <!-- Desa Terlayani -->
        <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Desa Dijangkau</p>
                <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                    {{ $ringkasan['total_desa'] ?? 0 }}
                    <span class="text-[10px] font-normal text-[#667085]">Desa</span>
                </h3>
                <p class="text-[9.5px] text-[#00629B] font-medium mt-0.5">
                    Titik penerima bantuan
                </p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-sm">
                <i class="fa-solid fa-map-location-dot"></i>
            </div>
        </div>

        <!-- Status Distribusi -->
        <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Status Operasional</p>
                <div class="flex items-baseline gap-1.5 mt-0.5">
                    <span class="text-base sm:text-lg font-bold text-[#027A48]">{{ $ringkasan['total_selesai'] ?? 0 }}</span>
                    <span class="text-[10px] text-[#667085]">Tuntas</span>
                    <span class="text-[10px] text-[#667085]">&bull;</span>
                    <span class="text-[12px] font-bold text-[#B54708]">{{ $ringkasan['total_proses'] ?? 0 }}</span>
                    <span class="text-[10px] text-[#667085]">Jalan</span>
                </div>
                <p class="text-[9.5px] text-[#667085] mt-0.5">
                    Total catatan: <strong class="text-[#101828]">{{ $ringkasan['total_semua'] ?? 0 }}</strong>
                </p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-[#ECFDF3] border border-[#A6F4C5] text-[#027A48] flex items-center justify-center text-sm">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
        </div>
    </div>

    <!-- 3. FILTER REKAP PENYALUR (PBI-023 - Pola 3: 42px) -->
    <div class="bg-white border border-[#E4E7EC] rounded-xl p-4 sm:p-5 shadow-xs">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#EAECF0]">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-filter text-[#00629B] text-sm" aria-hidden="true"></i>
                <h2 class="text-sm font-semibold text-[#101828]">Filter Rekapitulasi Kerja</h2>
            </div>
            @if(request()->hasAny(['start_date', 'end_date', 'kecamatan', 'status']))
                <a href="{{ route('penyalur.laporan.index') }}" class="text-xs font-semibold text-[#667085] hover:text-[#B42318] inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i> Reset Filter
                </a>
            @endif
        </div>

        <form method="GET" action="{{ route('penyalur.laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label for="penyalur-start-date" class="block text-xs font-semibold text-[#344054] mb-1.5">Tanggal Mulai</label>
                <input
                    id="penyalur-start-date"
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                    class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#101828]"
                >
            </div>

            <div>
                <label for="penyalur-end-date" class="block text-xs font-semibold text-[#344054] mb-1.5">Tanggal Selesai</label>
                <input
                    id="penyalur-end-date"
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                    class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#101828]"
                >
            </div>

            <div>
                <label for="penyalur-kecamatan" class="block text-xs font-semibold text-[#344054] mb-1.5">Kecamatan Tujuan</label>
                <select
                    id="penyalur-kecamatan"
                    name="kecamatan"
                    class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#344054]"
                >
                    <option value="">Semua Kecamatan</option>
                    @foreach($kecamatanList as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>
                            Kec. {{ $kec }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label for="penyalur-status" class="block text-xs font-semibold text-[#344054] mb-1.5">Status Pengiriman</label>
                    <select
                        id="penyalur-status"
                        name="status"
                        class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#344054]"
                    >
                        <option value="">Semua Status</option>
                        @foreach($statusList as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button
                    type="submit"
                    class="h-[42px] px-4 bg-[#00629B] hover:bg-[#004F7D] text-white text-sm font-semibold rounded-lg transition inline-flex items-center justify-center gap-1.5 shrink-0 shadow-xs"
                >
                    <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 4. TABEL REKAP OPERASIONAL PENYALUR (PBI-023) -->
    <div class="bg-white border border-[#E4E7EC] rounded-xl shadow-xs overflow-hidden">
        <div class="p-3 border-b border-[#EAECF0] flex flex-wrap items-center justify-between gap-2 bg-white">
            <div>
                <h2 class="text-xs font-bold text-[#101828]">Riwayat Distribusi Air Bersih Armada</h2>
                <p class="text-[10px] text-[#667085] mt-0.5">Daftar penugasan dan serah terima air bersih oleh {{ $penyalur->nama_penyalur }}</p>
            </div>
            <span class="text-[10px] font-semibold text-[#00629B] bg-[#EBF5FB] border border-[#BAE3F5] px-2 py-0.5 rounded-md">
                Total Penyaluran: <strong class="text-[#00629B]">{{ $penyaluran->total() }}</strong> baris
            </span>
        </div>

        @if($penyaluran->isEmpty())
            <!-- EMPTY STATE -->
            <div class="p-8 text-center flex flex-col items-center justify-center">
                <div class="w-10 h-10 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-lg mb-2">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
                <h3 class="text-xs font-bold text-[#101828]">Data penyaluran tidak tersedia</h3>
                <p class="text-[10px] text-[#667085] max-w-md mt-0.5 mb-3">
                    Tidak ditemukan catatan penyaluran air armada Anda untuk filter yang dipilih. Silakan ubah filter periode atau reset pencarian.
                </p>
                @if(request()->hasAny(['start_date', 'end_date', 'kecamatan', 'status']))
                    <a href="{{ route('penyalur.laporan.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1 text-[11px] font-semibold text-white bg-[#00629B] hover:bg-[#004F7D] rounded-lg transition shadow-xs">
                        <i class="fa-solid fa-rotate-left text-[9px]"></i>
                        Reset Filter
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-[10.5px]">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#EAECF0] text-[#475467] font-semibold uppercase tracking-wider text-[11px]">
                            <th class="py-3 px-2.5 text-center w-9">No</th>
                            <th class="py-3 px-3">Kode &amp; Tanggal</th>
                            <th class="py-3 px-3">Wilayah</th>
                            <th class="py-3 px-3">Armada / Driver</th>
                            <th class="py-3 px-3 text-right">Volume</th>
                            <th class="py-3 px-3">Penerima &amp; Bukti</th>
                            <th class="py-3 px-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECF0] text-[13px]">
                        @foreach($penyaluran as $index => $item)
                            <tr class="hover:bg-[#F8FAFC] transition align-top">
                                <td class="py-3 px-2.5 text-center text-[#667085] font-medium">
                                    {{ $penyaluran->firstItem() + $index }}
                                </td>

                                <td class="py-3 px-3">
                                    <span class="text-[#00629B] block font-mono text-xs font-semibold whitespace-nowrap">{{ $item->kode_penyaluran }}</span>
                                    <span class="text-xs text-[#344054] font-medium block mt-0.5 whitespace-nowrap">
                                        {{ $item->tanggal_penyaluran ? \Carbon\Carbon::parse($item->tanggal_penyaluran)->translatedFormat('d M Y') : '-' }}
                                    </span>
                                    <span class="text-[11px] text-[#667085] block font-mono">
                                        {{ $item->nomor_tiket ?? '-' }}
                                    </span>
                                </td>

                                <td class="py-3 px-3">
                                    <div class="font-semibold text-[#101828]">
                                        Desa {{ $item->desa->nama_desa ?? 'Desa '.$item->kode_desa }}
                                    </div>
                                    <div class="text-xs text-[#475467] mt-0.5">
                                        Kec. {{ $item->desa->kecamatan ?? '-' }}
                                    </div>
                                    @if($item->titik_serah_terima)
                                        <div class="text-[11px] text-[#667085] mt-1 flex items-center gap-1">
                                            <i class="fa-solid fa-location-dot text-[#00629B] text-[10px] shrink-0" aria-hidden="true"></i>
                                            <span class="truncate max-w-[160px]" title="{{ $item->titik_serah_terima }}">{{ $item->titik_serah_terima }}</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-3 px-3">
                                    <div class="font-mono text-xs font-semibold text-[#101828]">
                                        {{ $item->armada_nopol ?? '-' }}
                                    </div>
                                    <div class="text-xs text-[#667085] mt-0.5">
                                        {{ $item->nama_driver ?? '-' }}
                                    </div>
                                </td>

                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <span class="font-bold text-[#101828] block">
                                        {{ number_format($item->volume_air_liter, 0, ',', '.') }} L
                                    </span>
                                    <span class="text-xs text-[#667085] block mt-0.5">
                                        {{ $item->jumlah_tangki }} Tangki
                                    </span>
                                </td>

                                <td class="py-3 px-3">
                                    <div class="font-medium text-[#101828]">
                                        {{ $item->nama_penerima ?? '-' }}
                                    </div>
                                    @if($item->no_telepon_penerima)
                                        <div class="text-xs text-[#667085] mt-0.5 whitespace-nowrap">
                                            <i class="fa-solid fa-phone text-[10px] text-[#00629B] mr-1" aria-hidden="true"></i>{{ $item->no_telepon_penerima }}
                                        </div>
                                    @endif
                                    @if($item->foto_bukti_url)
                                        <a href="{{ $item->foto_bukti_url }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-[#00629B] hover:underline mt-1">
                                            <i class="fa-solid fa-image text-[11px]" aria-hidden="true"></i> BAST Foto
                                        </a>
                                    @endif
                                </td>

                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    @if($item->status === 'Terkirim')
                                        <x-status-badge status="Disetujui" label="Terkirim" />
                                    @elseif($item->status === 'Dalam Pengiriman')
                                        <x-status-badge status="Menuju Lokasi" label="Pengiriman" />
                                    @elseif($item->status === 'Dijadwalkan')
                                        <x-status-badge status="Waspada" label="Dijadwalkan" />
                                    @else
                                        <x-status-badge status="Kritis" label="Kendala" />
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links (PBI-023) -->
            <div class="border-t border-[#EAECF0] bg-[#F8FAFC]">
                {{ $penyaluran->links('components.pagination') }}
            </div>
        @endif
    </div>

</div>
@endsection
