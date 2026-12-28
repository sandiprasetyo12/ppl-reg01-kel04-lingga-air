@extends('layouts.dashboard')

@section('title', 'Antrean Verifikasi Pengajuan - LinggaAir | BPBD Kabupaten Purbalingga')
@section('page-title', 'Verifikasi Pengajuan')

@section('page-header')
    <x-page-header
        title="Antrean Verifikasi Permohonan Air Bersih"
        subtitle="Penetapan prioritas bantuan air bersih darurat Kabupaten Purbalingga (Metode AHP-SAW)"
    >
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#EBF5FB] text-[#00629B] border border-[#BAE3F5]">
            <i class="fa-regular fa-calendar text-[#00629B]" aria-hidden="true"></i>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </span>
    </x-page-header>
@endsection

@section('content')
<div class="space-y-5">
            <!-- Metric Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                
                <!-- 1. Total Permohonan -->
                <x-stat-card title="Total Lolos Skrining" :value="number_format($ringkasan['total_pengajuan'])" description="Permohonan terdaftar" icon="fa-file-lines" />

                <!-- 2. Menunggu Verifikasi -->
                <x-stat-card title="Menunggu Verifikasi" :value="number_format($ringkasan['menunggu_verifikasi'])" description="Memerlukan telaah BPBD" icon="fa-clock-rotate-left" tone="amber" />

                <!-- 3. Disetujui -->
                <x-stat-card title="Disetujui" :value="number_format($ringkasan['disetujui'])" description="Siap alokasi armada" icon="fa-circle-check" tone="green" />

                <!-- 4. Perlu Tindak Lanjut -->
                <x-stat-card title="Perlu Tindak Lanjut" :value="number_format($ringkasan['perlu_tindak_lanjut'])" description="Revisi / Ditolak" icon="fa-triangle-exclamation" tone="red" />

            </div>

            <!-- Filter & Search Toolbar (Ukuran Ringkas & Presisi) -->
            <div class="bg-white p-3 rounded-xl border border-[#E4E7EC] shadow-xs">
                <form method="GET" action="{{ route('verifikasi.index') }}" class="flex flex-col md:flex-row items-center gap-2">
                    <div class="relative flex-1 w-full">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 pointer-events-none text-[#667085]">
                            <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                        </span>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari nama desa, kecamatan, atau nomor tiket..." 
                            class="w-full h-8 pl-7 pr-3 bg-white border border-[#D0D5DD] rounded-lg text-[11px] text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-1 focus:ring-[#00629B] transition"
                        >
                    </div>

                    <div class="flex items-center gap-1.5 w-full md:w-auto">
                        <select 
                            name="status" 
                            class="w-full md:w-auto h-8 px-2.5 bg-white border border-[#D0D5DD] rounded-lg text-[11px] text-[#344054] focus:outline-none focus:border-[#00629B] focus:ring-1 focus:ring-[#00629B] transition cursor-pointer"
                        >
                            <option value="">Semua Status Tindakan</option>
                            <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="Revisi" {{ request('status') == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>

                        <button 
                            type="submit" 
                            class="h-8 px-3 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] active:scale-[0.99] text-white rounded-lg text-[11px] font-semibold transition shrink-0 shadow-xs cursor-pointer flex items-center gap-1.5"
                        >
                            <i class="fa-solid fa-filter text-[9px]"></i>
                            <span>Filter</span>
                        </button>

                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('verifikasi.index') }}" class="h-8 px-2.5 text-[#667085] hover:text-[#101828] text-[11px] font-medium flex items-center gap-1 transition">
                                <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Banner Informasi Prioritas & Bobot Penilaian (Metode AHP-SAW) -->
            <div class="bg-white rounded-xl border border-[#E4E7EC] p-3 shadow-xs">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                    
                    <!-- Kiri: Kategori Status Kelayakan -->
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-[#101828] uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-scale-balanced text-[#00629B] text-[11px]"></i>
                            Kategori Prioritas:
                        </span>
                        <div class="flex flex-wrap items-center gap-1.5 text-[10px]">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FEF3F2] text-[#B42318] border border-[#FECDCA] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#B42318] animate-pulse"></span>
                                Prioritas 1: Kritis (&ge; 60.00)
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#FFFAEB] text-[#B54708] border border-[#FEDF89] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#B54708]"></span>
                                Prioritas 2: Waspada (30.00 - 59.99)
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#ECFDF3] text-[#027A48] border border-[#A6F4C5] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#027A48]"></span>
                                Prioritas 3: Aman (&lt; 30.00)
                            </span>
                        </div>
                    </div>

                    <!-- Kanan: Bobot Penilaian (AHP-SAW) -->
                    <div class="lg:border-l lg:border-[#EAECF0] lg:pl-4 space-y-1">
                        <span class="text-[10px] font-bold text-[#101828] uppercase tracking-wider block">
                            Bobot Kriteria Penilaian (AHP-SAW):
                        </span>
                        <div class="flex flex-wrap items-center gap-1 text-[10px]">
                            <span class="px-2 py-0.5 rounded-md bg-[#F8FAFC] text-[#344054] border border-[#E4E7EC] font-medium">
                                KK: <strong class="font-bold text-[#101828]">50,47%</strong>
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-[#F8FAFC] text-[#344054] border border-[#E4E7EC] font-medium">
                                Hari Tanpa Air: <strong class="font-bold text-[#101828]">30,26%</strong>
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-[#F8FAFC] text-[#344054] border border-[#E4E7EC] font-medium">
                                Jarak: <strong class="font-bold text-[#101828]">11,00%</strong>
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-[#F8FAFC] text-[#344054] border border-[#E4E7EC] font-medium">
                                Rentan: <strong class="font-bold text-[#101828]">8,26%</strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Ranked Queue Table (PBI-010: Antrean Berdasarkan Skor Prioritas AHP-SAW) -->
            <div class="bg-white rounded-xl border border-[#E4E7EC] shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-[#EAECF0] bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-[#101828] text-base">Daftar Antrean Permohonan Bantuan Air Bersih</h2>
                        <p class="text-xs text-[#667085] mt-0.5">Otomatis terurut berdasarkan skor prioritas AHP-SAW tertinggi (Prioritas #1 didahulukan)</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs text-[#00629B] bg-[#EBF5FB] border border-[#BAE3F5] px-3 py-1 rounded-lg font-semibold self-start sm:self-auto">
                        <i class="fa-solid fa-list-ol text-xs" aria-hidden="true"></i>
                        <span>Menampilkan <strong>{{ $antrean->count() }}</strong> permohonan</span>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px] text-[#101828]">
                        <thead class="bg-[#F8FAFC] border-b border-[#EAECF0] text-[#475467] text-[11px] uppercase font-semibold tracking-wider">
                            <tr>
                                <th class="px-2.5 py-3 text-center w-10">No</th>
                                <th class="px-3 py-3">Tiket &amp; Waktu</th>
                                <th class="px-3 py-3">Desa &amp; Kecamatan</th>
                                <th class="px-3 py-3 text-center">Parameter</th>
                                <th class="px-3 py-3 text-center">Skor &amp; Prioritas</th>
                                <th class="px-3 py-3 text-center">Status</th>
                                <th class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECF0] text-[13px]">
                            @forelse($antrean as $index => $item)
                                <tr class="hover:bg-[#F8FAFC] transition duration-150 {{ $index === 0 ? 'bg-[#EBF5FB]/30 hover:bg-[#EBF5FB]/50' : '' }}">
                                    <td class="px-2.5 py-3 text-center font-medium text-[#667085]">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-3 py-3">
                                        <span class="font-semibold text-[#101828] block font-mono text-xs whitespace-nowrap">{{ $item->nomor_tiket }}</span>
                                        <span class="text-xs text-[#667085] mt-0.5 flex items-center gap-1 whitespace-nowrap">
                                            <i class="fa-regular fa-clock text-[#00629B]" aria-hidden="true"></i>
                                            <span>{{ $item->created_at->format('d M Y, H:i') }}</span>
                                        </span>
                                    </td>

                                    <td class="px-3 py-3">
                                        <span class="font-semibold text-[#101828] block">Desa {{ $item->desa->nama_desa ?? '-' }}</span>
                                        <span class="text-xs text-[#667085] block">Kec. {{ $item->desa->kecamatan ?? '-' }}</span>
                                    </td>

                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 text-xs bg-[#F8FAFC] px-2 py-1 rounded-lg border border-[#E4E7EC]">
                                            <span title="Kepala Keluarga Terdampak"><i class="fa-solid fa-users text-[#00629B] mr-0.5" aria-hidden="true"></i><strong>{{ $item->kk_terdampak }}</strong> KK</span>
                                            <span class="text-[#D0D5DD]">|</span>
                                            <span title="Hari Tanpa Pasokan Air"><i class="fa-solid fa-sun text-[#B54708] mr-0.5" aria-hidden="true"></i><strong>{{ $item->hari_tanpa_air }}</strong> hr</span>
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <span class="text-sm font-bold {{ $item->skor_ahp_saw >= 60 ? 'text-[#B42318]' : ($item->skor_ahp_saw >= 30 ? 'text-[#B54708]' : 'text-[#027A48]') }}">
                                                {{ number_format($item->skor_ahp_saw, 2) }}
                                            </span>
                                            @if($item->skor_ahp_saw >= 60)
                                                <x-status-badge status="Kritis" />
                                            @elseif($item->skor_ahp_saw >= 30)
                                                <x-status-badge status="Waspada" />
                                            @else
                                                <x-status-badge status="Aman" />
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        @if($item->status == 'Menunggu Verifikasi')
                                            <x-status-badge status="Menunggu Verifikasi" label="Menunggu" />
                                        @elseif($item->status == 'Disetujui')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-[#ECFDF3] text-[#027A48] border border-[#A6F4C5]">
                                                Disetujui
                                            </span>
                                        @elseif($item->status == 'Revisi')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-[#FFFAEB] text-[#B54708] border border-[#FEDF89]">
                                                Revisi
                                            </span>
                                        @elseif($item->status == 'Selesai')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-[#EBF5FB] text-[#00629B] border border-[#BAE3F5]">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-[#FEF3F2] text-[#B42318] border border-[#FECDCA]">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tombol Aksi Detail -->
                                    <td class="px-2.5 py-2 text-center">
                                        <a 
                                            href="{{ route('verifikasi.show', $item->id) }}"
                                            class="inline-flex items-center justify-center gap-1.5 min-h-[36px] px-3 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white rounded-lg text-xs font-semibold transition shadow-xs"
                                            title="Telaah dokumen permohonan Desa {{ $item->desa->nama_desa ?? '' }}"
                                        >
                                            <span>Detail</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-[#667085]">
                                        <div class="w-10 h-10 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center text-base mx-auto mb-2">
                                            <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                        </div>
                                        <p class="font-semibold text-sm text-[#101828]">Tidak Ada Permohonan Dalam Antrean</p>
                                        <p class="text-xs text-[#667085] mt-1">Seluruh pengajuan bantuan air bersih telah selesai ditelaah oleh tim BPBD.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
</div>
@endsection
