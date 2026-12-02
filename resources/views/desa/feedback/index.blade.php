@extends('layouts.desa')

@section('title', 'Feedback Penyaluran | Lingga Air')

@section('content')
<div class="space-y-6 pb-16 md:pb-6">
    <header class="flex flex-col gap-2 border-b border-[#EAECF0] pb-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="eyebrow">Layanan Desa · Fitur 10</div>
            <h1>Feedback Penyaluran</h1>
            <p class="intro">Nilai kualitas air dan ketepatan waktu setelah bantuan diterima desa.</p>
        </div>
        <span class="inline-flex items-center gap-2 self-start rounded-full border border-[#BAE3F5] bg-[#EBF5FB] px-3 py-1.5 text-xs font-semibold text-[#00629B] sm:self-auto">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Desa {{ $desa->nama_desa }}
        </span>
    </header>

    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-3" aria-label="Ringkasan feedback">
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-[#667085]">Feedback terkirim</p>
            <p class="mt-2 text-2xl font-bold text-[#101828]">{{ number_format((int) $summary->total, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-[#667085]">Rata-rata kualitas air</p>
            <p class="mt-2 text-2xl font-bold text-[#101828]">{{ $summary->rata_kualitas_air === null ? '—' : number_format((float) $summary->rata_kualitas_air, 1, ',', '.') }} <span class="text-sm font-medium text-[#667085]">/ 5</span></p>
        </div>
        <div class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs">
            <p class="text-xs font-medium text-[#667085]">Rata-rata ketepatan waktu</p>
            <p class="mt-2 text-2xl font-bold text-[#101828]">{{ $summary->rata_ketepatan_waktu === null ? '—' : number_format((float) $summary->rata_ketepatan_waktu, 1, ',', '.') }} <span class="text-sm font-medium text-[#667085]">/ 5</span></p>
        </div>
    </section>

    <section class="space-y-3">
        <div>
            <h2 class="text-base font-bold text-[#101828]">Penyaluran yang dapat dinilai</h2>
            <p class="mt-1 text-xs text-[#667085]">Form feedback tersedia setelah penyaluran selesai dan penerimaan air dikonfirmasi.</p>
        </div>
        @forelse ($penugasans as $penugasan)
            @php($lokasi = $penugasan->permohonan?->desa)
            <article class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs sm:p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan->kode_penugasan }}</span>
                            @if ($penugasan->feedback)
                                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Feedback terkirim</span>
                            @else
                                <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800">Belum dinilai</span>
                            @endif
                        </div>
                        <h3 class="mt-1 text-sm font-bold text-[#101828]">{{ $lokasi?->nama_desa ? 'Desa ' . $lokasi->nama_desa : 'Penyaluran bantuan air' }}</h3>
                        <p class="mt-1 text-xs text-[#667085]">Tiket {{ $penugasan->permohonan?->nomor_tiket ?? '—' }} · {{ $penugasan->tanggal_distribusi?->translatedFormat('d M Y') ?? 'Tanggal tidak tersedia' }} · {{ $penugasan->penyalur?->nama_penyalur ?? 'Penyalur tidak tersedia' }}</p>
                    </div>
                    @if ($penugasan->feedback)
                        <a href="#riwayat-feedback" class="inline-flex min-h-9 items-center justify-center gap-2 rounded-lg border border-[#D0D5DD] px-3 text-xs font-semibold text-[#344054] hover:bg-[#F8FAFC]">
                            Lihat riwayat <i class="fa-solid fa-arrow-down text-[10px]"></i>
                        </a>
                    @else
                        <a href="{{ route('desa.feedback.form', $penugasan) }}" class="inline-flex min-h-9 items-center justify-center gap-2 rounded-lg bg-[#00629B] px-3.5 text-xs font-semibold text-white hover:bg-[#004F7D]">
                            <i class="fa-solid fa-star text-[10px]"></i> Beri Feedback
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-[#D0D5DD] bg-white px-5 py-10 text-center">
                <div class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#EBF5FB] text-[#00629B]"><i class="fa-regular fa-comment-dots"></i></div>
                <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum ada penyaluran untuk dinilai</h3>
                <p class="mx-auto mt-1 max-w-md text-xs leading-5 text-[#667085]">Penyaluran yang sudah selesai dan dikonfirmasi akan muncul di sini.</p>
            </div>
        @endforelse
        @if ($penugasans->hasPages())
            <div>{{ $penugasans->links() }}</div>
        @endif
    </section>

    <section id="riwayat-feedback" class="space-y-3">
        <div>
            <h2 class="text-base font-bold text-[#101828]">Riwayat Feedback</h2>
            <p class="mt-1 text-xs text-[#667085]">Masukan yang sudah dikirim bersifat final dan dapat ditinjau BPBD.</p>
        </div>
        @forelse ($feedbacks as $feedback)
            @php($penugasan = $feedback->penugasan)
            <article class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs sm:p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan?->kode_penugasan ?? 'Penugasan' }} · Tiket {{ $penugasan?->permohonan?->nomor_tiket ?? '—' }}</p>
                        <p class="mt-1 text-xs text-[#667085]">{{ $penugasan?->penyalur?->nama_penyalur ?? 'Penyalur' }} · {{ $feedback->created_at?->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px] font-semibold">
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-800">Kualitas {{ $feedback->rating_kualitas_air }}/5</span>
                        <span class="rounded-full bg-sky-50 px-2.5 py-1 text-sky-800">Ketepatan {{ $feedback->rating_ketepatan_waktu }}/5</span>
                    </div>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-[#344054]">{{ $feedback->ulasan ?: 'Tidak ada catatan tambahan.' }}</p>
                @if ($feedback->tanggapan_admin)
                    <div class="mt-4 rounded-lg border border-[#BAE3F5] bg-[#EBF5FB] p-3.5">
                        <p class="text-xs font-bold text-[#005180]">Tanggapan Admin BPBD · {{ $feedback->waktu_tanggapan?->translatedFormat('d M Y, H:i') }}</p>
                        <p class="mt-1 whitespace-pre-line text-xs leading-5 text-[#344054]">{{ $feedback->tanggapan_admin }}</p>
                    </div>
                @else
                    <p class="mt-3 text-xs text-[#667085]"><i class="fa-regular fa-clock mr-1"></i>Menunggu tindak lanjut BPBD</p>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-[#EAECF0] bg-white px-5 py-8 text-center text-xs text-[#667085]">Feedback yang sudah dikirim akan tercatat di bagian ini.</div>
        @endforelse
        @if ($feedbacks->hasPages())
            <div>{{ $feedbacks->links() }}</div>
        @endif
    </section>
</div>
@endsection
