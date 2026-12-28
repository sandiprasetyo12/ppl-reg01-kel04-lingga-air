@extends('layouts.dashboard')

@section('title', 'Feedback Penyaluran - LinggaAir')
@section('page-title', 'Feedback Penyaluran')

@section('page-header')
    <x-page-header
        title="Feedback Penyaluran"
        subtitle="Tinjau penilaian kualitas air dan ketepatan waktu penyaluran, lalu tindak lanjuti masukan desa."
    />
@endsection

@section('content')
<div class="space-y-5">
    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3" aria-label="Ringkasan feedback">
        <x-stat-card title="Total feedback" :value="number_format((int) $summary->total, 0, ',', '.')" icon="fa-comment-dots" />
        <x-stat-card title="Rata-rata kualitas air" :value="$summary->rata_kualitas_air === null ? '- / 5' : number_format((float) $summary->rata_kualitas_air, 1, ',', '.') . ' / 5'" icon="fa-droplet" />
        <x-stat-card title="Rata-rata ketepatan waktu" :value="$summary->rata_ketepatan_waktu === null ? '- / 5' : number_format((float) $summary->rata_ketepatan_waktu, 1, ',', '.') . ' / 5'" icon="fa-clock" tone="green" />
    </section>

    <section class="overflow-hidden rounded-xl border border-[#E4E7EC] bg-white shadow-xs">
        <form action="{{ route('admin.feedback.index') }}" method="GET" class="flex flex-col gap-3 border-b border-[#EAECF0] p-4 sm:p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-[#101828]">Semua Feedback</h2>
                <p class="mt-0.5 text-xs text-[#667085]">Cari berdasarkan desa, nomor tiket, atau kode penugasan.</p>
            </div>
            <div class="flex gap-2">
                <label for="feedback-search" class="sr-only">Cari feedback</label>
                <input id="feedback-search" type="search" name="search" value="{{ $search }}" placeholder="Cari feedback..." class="h-[42px] min-w-0 rounded-lg border border-[#D0D5DD] px-3 text-sm text-[#101828] sm:w-64 focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20">
                <x-button variant="primary" type="submit">Cari</x-button>
            </div>
        </form>

        @if ($feedbacks->isEmpty())
            <div class="px-5 py-14 text-center">
                <div class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#F2F4F7] text-[#667085]">
                    <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                </div>
                <h3 class="mt-3 text-sm font-semibold text-[#101828]">Belum ada feedback</h3>
                <p class="mt-1 text-xs text-[#667085]">Feedback yang dikirim desa akan tampil di halaman ini.</p>
            </div>
        @else
            <div class="divide-y divide-[#EAECF0]">
                @foreach ($feedbacks as $feedback)
                    @php($penugasan = $feedback->penugasan)
                    @php($desa = $penugasan?->permohonan?->desa)
                    <article class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-semibold text-[#101828]">{{ $desa?->nama_desa ? 'Desa ' . $desa->nama_desa : 'Desa' }}</h3>
                                @if ($feedback->tanggapan_admin)
                                    <x-status-badge status="Disetujui" label="Sudah ditanggapi" />
                                @else
                                    <x-status-badge status="Waspada" label="Perlu ditinjau" />
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-[#667085]">{{ $desa?->kecamatan ?? '-' }} &middot; {{ $penugasan?->penyalur?->nama_penyalur ?? 'Penyalur' }} &middot; Tiket {{ $penugasan?->permohonan?->nomor_tiket ?? '-' }}</p>
                            <p class="mt-2 line-clamp-2 text-sm text-[#475467]">{{ $feedback->ulasan ?: 'Tidak ada catatan tambahan.' }}</p>
                        </div>
                        <div class="flex shrink-0 items-center justify-between gap-3 sm:justify-end">
                            <div class="text-right text-xs font-semibold text-[#475467]">
                                <div>Kualitas {{ $feedback->rating_kualitas_air }}/5</div>
                                <div>Waktu {{ $feedback->rating_ketepatan_waktu }}/5</div>
                            </div>
                            <a href="{{ route('admin.feedback.show', $feedback) }}" class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border border-[#D0D5DD] bg-white px-3 text-xs font-semibold text-[#344054] hover:bg-[#F2F4F7] transition">
                                <span>Detail</span>
                                <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            @if ($feedbacks->hasPages())
                <div class="border-t border-[#EAECF0] bg-[#F8FAFC]">
                    {{ $feedbacks->links('components.pagination') }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
