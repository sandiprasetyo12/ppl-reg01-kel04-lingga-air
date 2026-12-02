@extends('layouts.dashboard')

@section('title', 'Feedback Penyaluran - LinggaAir')
@section('page-title', 'Feedback Penyaluran')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-2 border-b border-[#EAECF0] pb-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Fitur 10 · Evaluasi layanan</p>
            <h2 class="mt-1 text-xl font-bold text-[#101828]">Feedback Desa</h2>
            <p class="mt-1 max-w-2xl text-xs leading-5 text-[#667085]">Tinjau penilaian kualitas air dan ketepatan waktu penyaluran, lalu tindak lanjuti masukan desa.</p>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-3" aria-label="Ringkasan feedback">
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs"><p class="text-xs font-medium text-[#667085]">Total feedback</p><p class="mt-2 text-2xl font-bold text-[#101828]">{{ number_format((int) $summary->total, 0, ',', '.') }}</p></div>
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs"><p class="text-xs font-medium text-[#667085]">Rata-rata kualitas air</p><p class="mt-2 text-2xl font-bold text-[#101828]">{{ $summary->rata_kualitas_air === null ? '—' : number_format((float) $summary->rata_kualitas_air, 1, ',', '.') }} <span class="text-sm font-medium text-[#667085]">/ 5</span></p></div>
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs"><p class="text-xs font-medium text-[#667085]">Rata-rata ketepatan waktu</p><p class="mt-2 text-2xl font-bold text-[#101828]">{{ $summary->rata_ketepatan_waktu === null ? '—' : number_format((float) $summary->rata_ketepatan_waktu, 1, ',', '.') }} <span class="text-sm font-medium text-[#667085]">/ 5</span></p></div>
    </section>

    <section class="overflow-hidden rounded-xl border border-[#EAECF0] bg-white shadow-xs">
        <form action="{{ route('admin.feedback.index') }}" method="GET" class="flex flex-col gap-2 border-b border-[#EAECF0] p-4 sm:flex-row sm:items-center sm:justify-between">
            <div><h3 class="text-sm font-bold text-[#101828]">Semua feedback</h3><p class="mt-1 text-xs text-[#667085]">Cari berdasarkan desa, nomor tiket, atau kode penugasan.</p></div>
            <div class="flex gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari feedback..." class="h-9 min-w-0 rounded-lg border border-[#D0D5DD] px-3 text-xs sm:w-64">
                <button class="h-9 rounded-lg bg-[#00629B] px-3 text-xs font-semibold text-white hover:bg-[#004F7D]" type="submit">Cari</button>
            </div>
        </form>

        @if ($feedbacks->isEmpty())
            <div class="px-5 py-14 text-center">
                <div class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#F2F4F7] text-[#667085]"><i class="fa-regular fa-comment-dots"></i></div>
                <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum ada feedback</h3>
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
                                <h4 class="text-sm font-bold text-[#101828]">{{ $desa?->nama_desa ? 'Desa ' . $desa->nama_desa : 'Desa' }}</h4>
                                @if ($feedback->tanggapan_admin)
                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Sudah ditanggapi</span>
                                @else
                                    <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-800">Perlu ditinjau</span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-[#667085]">{{ $desa?->kecamatan ?? '—' }} · {{ $penugasan?->penyalur?->nama_penyalur ?? 'Penyalur' }} · Tiket {{ $penugasan?->permohonan?->nomor_tiket ?? '—' }}</p>
                            <p class="mt-2 line-clamp-2 text-xs text-[#475467]">{{ $feedback->ulasan ?: 'Tidak ada catatan tambahan.' }}</p>
                        </div>
                        <div class="flex shrink-0 items-center justify-between gap-3 sm:justify-end">
                            <div class="text-right text-[11px] font-semibold text-[#475467]"><div>Kualitas {{ $feedback->rating_kualitas_air }}/5</div><div>Waktu {{ $feedback->rating_ketepatan_waktu }}/5</div></div>
                            <a href="{{ route('admin.feedback.show', $feedback) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-[#D0D5DD] px-3 text-xs font-semibold text-[#344054] hover:bg-[#F8FAFC]">Detail <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                        </div>
                    </article>
                @endforeach
            </div>
            @if ($feedbacks->hasPages())<div class="border-t border-[#EAECF0] p-4">{{ $feedbacks->links() }}</div>@endif
        @endif
    </section>
</div>
@endsection
