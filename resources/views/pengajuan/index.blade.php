@extends('layouts.desa')

@section('title', 'Draf & Status Pengajuan | Lingga Air')

@section('content')
<div class="space-y-6">

    <!-- HEADER TITLE & TOP ACTIONS -->
    <x-page-header
        title="Draf & Status Pengajuan"
        subtitle="Kelola draf permohonan yang belum dikirim serta riwayat tiket bantuan air bersih Desa {{ $desa->nama_desa }}."
    >
        <x-slot:actions>
            <x-button variant="secondary" :href="route('cek-kelayakan.index')">
                <i class="fa-solid fa-calculator text-xs text-[#00629B]" aria-hidden="true"></i>
                <span>Cek Kelayakan Mandiri</span>
            </x-button>
            @if($latestEligibility?->isEligibleForSubmission())
                <x-button variant="primary" :href="route('pengajuan.create')">
                    <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                    <span>Buat Pengajuan Baru</span>
                </x-button>
            @else
                <x-button variant="primary" :href="route('cek-kelayakan.index')">
                    <span>Lakukan Cek Kelayakan</span>
                </x-button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <!-- SUMMARY METRICS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-stretch">
        
        <!-- Card 1: Draf Tersimpan -->
        <div class="card p-4 flex flex-col gap-2 h-full min-h-[124px]">
            <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#D0D5DD] flex items-center justify-center shrink-0 text-[#667085]">
                <i class="fa-solid fa-file-pen text-sm text-[#00629B]" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs font-semibold text-[#667085] uppercase tracking-wide block">Draf Tersimpan</span>
                <span class="text-xl font-bold text-[#101828] block" style="font-variant-numeric: tabular-nums;">
                    {{ $drafList->total() }}
                </span>
                <span class="text-xs text-[#667085]">Dapat diubah atau dihapus</span>
            </div>
        </div>

        <!-- Card 2: Tiket Aktif -->
        <div class="card p-4 flex flex-col gap-2 h-full min-h-[124px]">
            <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#D0D5DD] flex items-center justify-center shrink-0 text-[#667085]">
                <i class="fa-solid fa-ticket text-sm text-[#00629B]" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs font-semibold text-[#667085] uppercase tracking-wide block">Tiket Aktif</span>
                @if($hasActiveTicket)
                    <span class="text-xl font-bold text-[#B54708] block truncate font-mono">{{ $activeTicket->nomor_tiket }}</span>
                    <div class="flex items-center justify-between gap-2 mt-1">
                        <span class="text-xs text-[#667085]">{{ $activeTicket->status }}</span>
                        <a href="{{ route('pengajuan.lacak', ['id' => $activeTicket->id]) }}" class="text-xs font-bold text-[#00629B] hover:underline inline-flex items-center gap-1">
                            Lacak Tiket &rarr;
                        </a>
                    </div>
                @else
                    <span class="text-xl font-bold text-[#027A48] block">Tidak Ada Tiket Aktif</span>
                    <span class="text-xs text-[#667085]">Siap mengajukan baru</span>
                @endif
            </div>
        </div>

        <!-- Card 3: Riwayat Terkirim -->
        <div class="card p-4 flex flex-col gap-2 h-full min-h-[124px]">
            <div class="w-9 h-9 rounded-lg bg-[#F8FAFC] border border-[#D0D5DD] flex items-center justify-center shrink-0 text-[#667085]">
                <i class="fa-solid fa-hourglass-half text-sm text-[#00629B]" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs font-semibold text-[#667085] uppercase tracking-wide block">Dalam Antrean</span>
                <span class="text-xl font-bold text-[#101828] block" style="font-variant-numeric: tabular-nums;">
                    {{ $riwayatList->total() }}
                </span>
                <span class="text-xs text-[#667085]">Pengajuan yang telah dikirim</span>
            </div>
        </div>

    </div>

    <!-- SEKSI 1: TABEL DRAF PENGAJUAN (PBI-008) -->
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between" style="background: #fafcfe;">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <h2 class="text-base font-bold text-slate-800 m-0">Draf Pengajuan Belum Dikirim ({{ $drafList->total() }})</h2>
            </div>
            <span class="text-xs text-slate-500">Draf milik desa Anda yang masih dapat diubah atau dihapus</span>
        </div>

        @if($drafList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase tracking-wider font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-3">Draf ID / Tanggal</th>
                            <th class="py-3 px-3">Kebutuhan Air</th>
                            <th class="py-3 px-3">Kelayakan (AHP-SAW)</th>
                            <th class="py-3 px-3">Lampiran</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($drafList as $draf)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-3">
                                    <div class="font-bold text-slate-900 font-mono">#DRAF-{{ str_pad($draf->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $draf->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                                </td>

                                <td class="py-3.5 px-3">
                                    <div class="font-bold text-slate-900">{{ $draf->jumlah_kk }} KK Terdampak</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $draf->hari_tanpa_air }} hari tanpa air &middot; {{ number_format($draf->jarak_sumber_air, 0, ',', '.') }} m</div>
                                </td>

                                <td class="py-3.5 px-3">
                                    @if($draf->simulasi)
                                        <div class="flex items-center gap-1.5">
                                            @php
                                                $st = $draf->simulasi->status_kelayakan;
                                                $badgeClass = match(strtolower($st)) {
                                                    'kritis' => 'status-kritis',
                                                    'waspada' => 'status-waspada',
                                                    default => 'status-aman',
                                                };
                                            @endphp
                                            <span class="status-badge {{ $badgeClass }} text-xs py-0.5 px-2.5">
                                                {{ $st }}
                                            </span>
                                            <span class="font-bold text-slate-700 text-xs">{{ number_format($draf->simulasi->skor_ahp_saw, 1) }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-xs">-</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="inline-flex items-center gap-1 border border-slate-200 bg-slate-50 px-2 py-0.5 rounded text-slate-700">
                                            📷 {{ $draf->fotoKondisi->count() }} Foto
                                        </span>
                                        @if($draf->suratKepalaDesa)
                                            <span class="inline-flex items-center gap-1 border border-[#BAE3F5] bg-[#EBF5FB] px-2 py-0.5 rounded text-[#00629B]" title="Surat Kades terlampir">
                                                📄 Surat
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-3 text-center">
                                    <span class="status-badge status-draf text-xs">
                                        Draf
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <!-- Lihat Detail -->
                                        <a href="{{ route('pengajuan.show', $draf->id) }}" class="reset py-1.5 px-2.5 min-h-0 text-xs" title="Lihat Detail Draf">
                                            Lihat
                                        </a>

                                        <!-- Ubah Draf -->
                                        <a href="{{ route('pengajuan.edit', $draf->id) }}" class="reset py-1.5 px-2.5 min-h-0 text-xs" style="border-color: #f0d39a; color: #815000;" title="Ubah Isian Draf">
                                            Ubah
                                        </a>

                                        <!-- Hapus Draf dengan Konfirmasi -->
                                        <button type="button" onclick="confirmDeleteDraf({{ $draf->id }}, 'DRAF-{{ str_pad($draf->id, 4, '0', STR_PAD_LEFT) }}')" class="btn-danger py-1.5 px-2.5 min-h-0 text-xs" title="Hapus Draf">
                                            Hapus
                                        </button>

                                        <!-- Kirim Draf (PBI-009) -->
                                        <a href="{{ route('pengajuan.show', $draf->id) }}" class="submit py-1.5 px-3 min-h-0 text-xs font-bold">
                                            Kirim →
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 pt-3 pb-2 border-t border-slate-100">
                {{ $drafList->links('components.pagination') }}
            </div>
        @else
            <div class="px-4 py-5 text-center text-slate-500">
                <p class="text-sm font-bold text-slate-700">Belum ada draf pengajuan tersimpan</p>
                <p class="text-xs text-slate-500 mt-1">Mulai menyusun draf baru untuk mencatat kebutuhan air desa.</p>
            </div>
        @endif
    </div>

    <!-- SEKSI 2: RIWAYAT PENGAJUAN TERKIRIM (NON-DRAF) -->
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between" style="background: #fafcfe;">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full" style="background: #00629B;"></span>
                <h2 class="text-base font-bold text-slate-800 m-0">Riwayat Pengajuan Terkirim &amp; Tiket Aktif ({{ $riwayatList->total() }})</h2>
            </div>
            <span class="text-xs text-slate-500">Pengajuan yang sudah dikirim terkunci dan tidak dapat diubah</span>
        </div>

        @if($riwayatList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-slate-50 text-xs text-slate-600 uppercase tracking-wider font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-3">Nomor Tiket</th>
                            <th class="py-3 px-3">Waktu Dikirim</th>
                            <th class="py-3 px-3">Kebutuhan Air</th>
                            <th class="py-3 px-3">Estimasi Tangki</th>
                            <th class="py-3 px-3 text-center">Status Tiket</th>
                            <th class="py-3 pl-3 pr-5 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($riwayatList as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-3 font-mono font-bold text-sm" style="color: #00629B;">
                                    {{ $item->nomor_tiket }}
                                </td>
                                <td class="py-3.5 px-3 text-slate-600">
                                    {{ $item->tanggal_pengajuan ? $item->tanggal_pengajuan->translatedFormat('d M Y, H:i') : $item->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="font-bold text-slate-800">{{ $item->jumlah_kk }} KK</span>
                                    <span class="text-slate-500 text-xs block">({{ $item->hari_tanpa_air }} hari tanpa air)</span>
                                </td>
                                <td class="py-3.5 px-3 font-mono font-semibold text-slate-700">
                                    {{ number_format($item->estimasiLiter(), 0, ',', '.') }} L ({{ $item->estimasiTangki() }} Tangki)
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    @php
                                        $badge = match($item->status) {
                                            'Diajukan' => 'status-waspada',
                                            'Disetujui', 'Selesai' => 'status-aman',
                                            'Ditolak' => 'status-kritis',
                                            default => 'status-draf',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $badge }} text-xs">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-3 pr-5 text-right">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        <a href="{{ route('pengajuan.show', $item->id) }}" class="reset inline-flex items-center justify-end py-1.5 px-3 min-h-0 text-xs">
                                            Lihat
                                        </a>
                                        <a href="{{ route('pengajuan.lacak', ['id' => $item->id]) }}" class="submit inline-flex items-center justify-end py-1.5 px-3 min-h-0 text-xs font-bold" style="background: #00629B; color: #fff;">
                                            Lacak &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 pt-3 pb-2 border-t border-slate-100">
                {{ $riwayatList->links('components.pagination') }}
            </div>
        @else
            <div class="p-6 text-center text-slate-400 text-xs">
                Belum ada permohonan yang telah dikirim ke antrean BPBD.
            </div>
        @endif
    </div>

</div>

<!-- Modal Konfirmasi Hapus Draf -->
<div id="modalHapus" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus draf" class="fixed inset-0 z-[100] hidden bg-[#101828]/55 backdrop-blur-[2px] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden p-6 space-y-4">
        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center mx-auto text-xl font-bold">
            ⚠
        </div>

        <div class="text-center">
            <h3 class="text-lg font-bold text-slate-900">Hapus Draf Pengajuan?</h3>
            <p class="text-xs text-slate-500 mt-1">
                Apakah Anda yakin ingin menghapus <strong id="hapusDrafTitle" class="text-slate-800"></strong>? Tindakan ini tidak dapat dibatalkan dan semua foto lampiran akan dihapus.
            </p>
        </div>

        <form id="formHapusDraf" method="POST" action="">
            @csrf
            @method('DELETE')

            <div class="flex items-center gap-3 pt-2">
                <button type="button" onclick="closeHapusModal()" class="reset flex-1">
                    Batal
                </button>
                <button type="submit" class="btn-danger flex-1">
                    Ya, Hapus Draf
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function confirmDeleteDraf(id, title) {
        document.getElementById('hapusDrafTitle').innerText = title;
        document.getElementById('formHapusDraf').action = '/pengajuan/' + id;
        document.getElementById('modalHapus').classList.remove('hidden');
    }

    function closeHapusModal() {
        document.getElementById('modalHapus').classList.add('hidden');
    }
</script>
@endpush
@endsection

