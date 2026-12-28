@extends('layouts.dashboard')

@section('title', 'Laporan Rekap Penyaluran Air Bersih - Lingga Air | BPBD Purbalingga')
@section('page-title', 'Laporan Penyaluran')

@section('page-header')
    <x-page-header
        title="Rekap Penyaluran Air Bersih"
        subtitle="Monitoring serah terima dan distribusi armada air bersih ke seluruh desa"
    >
        <a
            href="{{ route('laporan.export', array_merge(request()->query(), ['format' => 'excel'])) }}"
            class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 rounded-lg border border-[#A6F4C5] bg-[#ECFDF3] hover:bg-[#D1FADF] text-[#027A48] text-sm font-semibold transition shadow-xs"
            title="Unduh berkas Excel sesuai filter aktif"
        >
            <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
            <span>Ekspor Excel</span>
        </a>
        <a
            href="{{ route('laporan.export', array_merge(request()->query(), ['format' => 'pdf'])) }}"
            class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 rounded-lg bg-[#00629B] hover:bg-[#004F7D] text-white text-sm font-semibold transition shadow-xs"
            title="Unduh Laporan Resmi PDF"
        >
            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
            <span>Ekspor PDF</span>
        </a>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-5">

            <!-- 1. KPI SUMMARY CARDS (EVALUASI PEMERATAAN PENYALURAN) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                <!-- Card 1: Total Volume Terkirim -->
                <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Total Air Disalurkan</p>
                        <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                            {{ number_format($ringkasan['total_volume_liter'] ?? 0, 0, ',', '.') }}
                            <span class="text-[10px] font-normal text-[#667085]">Liter</span>
                        </h3>
                        <p class="text-[9.5px] text-[#027A48] font-medium mt-0.5">
                            <i class="fa-solid fa-check-circle"></i> Status Terkirim Valid
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                </div>

                <!-- Card 2: Total Ritase Armada Tangki -->
                <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Ritase Tangki</p>
                        <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                            {{ number_format($ringkasan['total_tangki'] ?? 0, 0, ',', '.') }}
                            <span class="text-[10px] font-normal text-[#667085]">Tangki</span>
                        </h3>
                        <p class="text-[9.5px] text-[#475467] font-medium mt-0.5">
                            Kapasitas @ 5.000 Liter
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#FFFAEB] border border-[#FEDF89] text-[#B54708] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                </div>

                <!-- Card 3: Total Desa Terlayani -->
                <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Desa Dijangkau</p>
                        <h3 class="text-base sm:text-lg font-bold text-[#101828] mt-0.5">
                            {{ $ringkasan['total_desa'] ?? 0 }}
                            <span class="text-[10px] font-normal text-[#667085]">Desa</span>
                        </h3>
                        <p class="text-[9.5px] text-[#00629B] font-medium mt-0.5">
                            Pemerataan kekeringan
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                </div>

                <!-- Card 4: Status Selesai vs Proses -->
                <div class="bg-white border border-[#E4E7EC] p-3 rounded-xl shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-[9.5px] font-bold text-[#667085] uppercase tracking-wider">Progres Penyaluran</p>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <span class="text-base sm:text-lg font-bold text-[#027A48]">{{ $ringkasan['total_selesai'] ?? 0 }}</span>
                            <span class="text-[10px] text-[#667085]">Selesai</span>
                            <span class="text-[10px] text-[#667085]">&bull;</span>
                            <span class="text-[12px] font-bold text-[#B54708]">{{ $ringkasan['total_proses'] ?? 0 }}</span>
                            <span class="text-[10px] text-[#667085]">Proses</span>
                        </div>
                        <p class="text-[9.5px] text-[#667085] mt-0.5">
                            Kendala: <span class="font-bold text-[#B42318]">{{ $ringkasan['total_kendala'] ?? 0 }}</span> titik
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-[#ECFDF3] border border-[#A6F4C5] text-[#027A48] flex items-center justify-center text-sm">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                </div>
            </div>

            <!-- 2. TOOLBAR FILTER MULTI-KRITERIA (PBI-022 - Pola 3: 42px) -->
            <div class="bg-white border border-[#E4E7EC] rounded-xl p-4 sm:p-5 shadow-xs">
                <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#EAECF0]">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-filter text-[#00629B] text-sm" aria-hidden="true"></i>
                        <h2 class="text-sm font-semibold text-[#101828]">Filter Evaluasi Rekapitulasi</h2>
                    </div>
                    @if(request()->hasAny(['start_date', 'end_date', 'kecamatan', 'penyalur_id', 'status']))
                        <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-[#667085] hover:text-[#B42318] inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i> Reset Filter
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div>
                        <label for="laporan-start-date" class="block text-xs font-semibold text-[#344054] mb-1.5">Tanggal Mulai</label>
                        <input
                            id="laporan-start-date"
                            type="date"
                            name="start_date"
                            value="{{ request('start_date') }}"
                            class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#101828]"
                        >
                    </div>

                    <div>
                        <label for="laporan-end-date" class="block text-xs font-semibold text-[#344054] mb-1.5">Tanggal Selesai</label>
                        <input
                            id="laporan-end-date"
                            type="date"
                            name="end_date"
                            value="{{ request('end_date') }}"
                            class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#101828]"
                        >
                    </div>

                    <div>
                        <label for="laporan-kecamatan" class="block text-xs font-semibold text-[#344054] mb-1.5">Kecamatan</label>
                        <select
                            id="laporan-kecamatan"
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

                    <div>
                        <label for="laporan-penyalur" class="block text-xs font-semibold text-[#344054] mb-1.5">Mitra Penyalur</label>
                        <select
                            id="laporan-penyalur"
                            name="penyalur_id"
                            class="w-full h-[42px] px-3 text-sm border border-[#D0D5DD] rounded-lg focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 bg-white text-[#344054]"
                        >
                            <option value="">Semua Mitra</option>
                            @foreach($penyalurList as $p)
                                <option value="{{ $p->id }}" {{ request('penyalur_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_penyalur }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <div class="flex-1">
                            <label for="laporan-status" class="block text-xs font-semibold text-[#344054] mb-1.5">Status</label>
                            <select
                                id="laporan-status"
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
                            <span>Cari</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. TABEL REKAP PENYALURAN (PBI-022) -->
            <div class="bg-white border border-[#E4E7EC] rounded-xl shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-[#EAECF0] flex flex-wrap items-center justify-between gap-2 bg-white">
                    <div>
                        <h2 class="text-base font-semibold text-[#101828]">Data Riwayat Penyaluran Air Bersih</h2>
                        <p class="text-xs text-[#667085] mt-0.5">Menampilkan seluruh catatan operasional penyaluran bantuan air bersih ke desa</p>
                    </div>
                    <span class="text-xs font-semibold text-[#00629B] bg-[#EBF5FB] border border-[#BAE3F5] px-3 py-1 rounded-lg">
                        Total Data: <strong class="text-[#00629B]">{{ $penyaluran->total() }}</strong> baris
                    </span>
                </div>

                @if($penyaluran->isEmpty())
                    <!-- EMPTY STATE -->
                    <div class="p-8 text-center flex flex-col items-center justify-center">
                        <div class="w-10 h-10 rounded-lg bg-[#EBF5FB] border border-[#BAE3F5] text-[#00629B] flex items-center justify-center text-lg mb-2">
                            <i class="fa-solid fa-inbox"></i>
                        </div>
                        <h3 class="text-xs font-bold text-[#101828]">Data penyaluran tidak tersedia</h3>
                        <p class="text-[10px] text-[#667085] max-w-md mt-0.5 mb-3">
                            Tidak ditemukan data penyaluran air bersih yang sesuai dengan kriteria filter yang Anda pilih. Silakan sesuaikan periode tanggal atau reset filter Anda.
                        </p>
                        @if(request()->hasAny(['start_date', 'end_date', 'kecamatan', 'penyalur_id', 'status']))
                            <x-button variant="primary" :href="route('laporan.index')">
                                <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i>
                                <span>Reset Semua Filter</span>
                            </x-button>
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[13px]">
                            <thead>
                                <tr class="bg-[#F8FAFC] border-b border-[#EAECF0] text-[#475467] font-semibold uppercase tracking-wider text-[11px]">
                                    <th class="py-3 px-2.5 text-center w-9">No</th>
                                    <th class="py-3 px-3">Kode &amp; Tanggal</th>
                                    <th class="py-3 px-3">Wilayah</th>
                                    <th class="py-3 px-3">Mitra &amp; Armada</th>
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
                                                    <i class="fa-solid fa-map-pin text-[#00629B] text-[10px] shrink-0" aria-hidden="true"></i>
                                                    <span class="truncate max-w-[160px]" title="{{ $item->titik_serah_terima }}">{{ $item->titik_serah_terima }}</span>
                                                </div>
                                            @endif
                                        </td>

                                        <td class="py-3 px-3">
                                            <div class="font-semibold text-[#101828] leading-snug">
                                                {{ $item->penyalur->nama_penyalur ?? 'BPBD Purbalingga' }}
                                            </div>
                                            <div class="text-xs text-[#475467] flex flex-wrap items-center gap-1.5 mt-1">
                                                <span class="font-mono bg-[#EBF5FB] text-[#00629B] px-1.5 py-0.5 rounded text-[11px]">
                                                    {{ $item->armada_nopol ?? 'Tangki Resmi' }}
                                                </span>
                                                @if($item->nama_driver)
                                                    <span class="text-[11px] text-[#667085]">{{ $item->nama_driver }}</span>
                                                @endif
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
                                                    <i class="fa-solid fa-image text-[11px]" aria-hidden="true"></i> Foto BAST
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

                    <!-- Pagination Links (PBI-022) -->
                    <div class="border-t border-[#EAECF0] bg-[#F8FAFC]">
                        {{ $penyaluran->links('components.pagination') }}
                    </div>
                @endif
            </div>
</div>
@endsection
