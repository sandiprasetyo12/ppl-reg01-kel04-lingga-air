@extends('layouts.desa')

@section('title', 'Beranda Desa - LinggaAir')
@section('page-title', 'Beranda')

@section('content')
<div class="space-y-5 pb-20 md:pb-6">

    <!-- 1. HEADER -->
    <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#EAECF0]">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-[#101828] tracking-tight">
                Portal Perwakilan Desa {{ $desa?->nama_desa ?? '' }}
            </h1>
            <p class="text-xs text-[#667085] mt-0.5">
                Kecamatan {{ $desa?->kecamatan ?? '-' }}, Kabupaten Purbalingga &middot; Kode Wilayah: <span class="font-mono text-[#344054] font-medium">{{ $desa?->kode_desa ?? '-' }}</span>
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start sm:self-auto px-2.5 py-1 rounded-md bg-white text-[#344054] text-xs font-medium border border-[#D0D5DD] shadow-2xs">
            <i class="fa-regular fa-calendar text-[#667085]" aria-hidden="true"></i>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </header>

    <!-- 2. BARIS ATAS: 2 KARTU SEJAJAR (Desktop 2fr 1fr | Mobile 1 kolom) -->
    <section class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-4 items-stretch" aria-label="Ringkasan Utama Desa">

        <!-- Kartu 1: Status Kebutuhan Air Bersih -->
        <div class="h-full">
            @include('desa.components.hero-status')
        </div>

        <!-- Kartu 2: Tindakan / Feedback -->
        <div class="h-full">
            @if ($ctaState === 'konfirmasi_penerimaan')
                <div data-card-feedback-state="konfirmasi_penerimaan" class="h-full flex flex-col justify-between gap-3 rounded-xl border border-[#FEDF89] bg-[#FFFAEB] p-4 shadow-xs">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#FEF0C7] text-[#B54708]" aria-hidden="true">
                                <i class="fa-solid fa-clipboard-check text-xs"></i>
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#B54708]">Perlu Tindakan</span>
                        </div>
                        <p class="text-xs font-medium text-[#7A2E0E] leading-relaxed">
                            Bantuan sudah disalurkan. Konfirmasi penerimaan.
                        </p>
                    </div>
                    <a
                        href="{{ $ctaUrl }}"
                        class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-[#00629B] px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-[#004F7D]"
                    >
                        <span>Konfirmasi Penerimaan</span>
                        <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                </div>
            @elseif ($ctaState === 'beri_feedback')
                <div data-card-feedback-state="beri_feedback" class="h-full flex flex-col justify-between gap-3 rounded-xl border border-[#BAE3F5] bg-[#EBF5FB] p-4 shadow-xs">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-[#00629B] border border-[#BAE3F5]" aria-hidden="true">
                                <i class="fa-solid fa-star text-xs"></i>
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Perlu Feedback</span>
                        </div>
                        <p class="text-xs font-medium text-[#004F7D] leading-relaxed">
                            Nilai kualitas air dan ketepatan waktu penyaluran.
                        </p>
                    </div>
                    <a
                        href="{{ $ctaUrl }}"
                        class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-[#00629B] px-3 text-xs font-semibold text-white shadow-xs transition hover:bg-[#004F7D]"
                    >
                        <span>Beri Feedback</span>
                        <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                </div>
            @elseif ($ctaState === 'lihat_feedback')
                <div data-card-feedback-state="lihat_feedback" class="h-full flex flex-col justify-between gap-3 rounded-xl border border-[#D0D5DD] bg-white p-4 shadow-xs">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#ECFDF3] text-[#027A48]" aria-hidden="true">
                                <i class="fa-solid fa-circle-check text-xs"></i>
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#667085]">Feedback Penyaluran</span>
                        </div>
                        <p class="text-xs font-medium text-[#344054] leading-relaxed">
                            Terima kasih, feedback sudah dikirim.
                        </p>
                    </div>
                    <a
                        href="{{ $ctaUrl }}"
                        class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-lg border border-[#D0D5DD] bg-white px-3 text-xs font-semibold text-[#344054] transition hover:bg-[#F2F4F7]"
                    >
                        <span>Lihat Feedback Saya</span>
                        <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <div data-card-feedback-state="kosong" class="h-full flex flex-col justify-between gap-3 rounded-xl border border-[#D0D5DD] bg-white p-4 shadow-xs">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-[#F2F4F7] text-[#667085]" aria-hidden="true">
                                <i class="fa-regular fa-comment-dots text-xs"></i>
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#667085]">Feedback Penyaluran</span>
                        </div>
                        <p class="text-xs text-[#667085] leading-relaxed">
                            Belum ada penyaluran yang perlu dinilai
                        </p>
                    </div>
                    <a
                        href="{{ route('desa.feedback.index') }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#00629B] hover:underline"
                    >
                        <span>Lihat semua feedback</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif
        </div>

    </section>

    <!-- 3. KARTU PENGAJUAN TERAKHIR (Gabungan dengan Stepper 5 Tahap) -->
    @include('desa.components.pengajuan-terakhir')

    <!-- 4. RINGKASAN WILAYAH DESA -->
    @include('desa.components.ringkasan-desa')

    <!-- 5. AKTIVITAS & NOTIFIKASI -->
    @include('desa.components.aktivitas-terbaru')

    <!-- FOOTER BERANDA DESA -->
    <footer class="pt-6 border-t border-[#EAECF0] text-center text-xs text-[#667085]">
        <p>&copy; {{ date('Y') }} LinggaAir &ndash; BPBD Kabupaten Purbalingga</p>
    </footer>

</div>

<!-- BOTTOM NAVIGATION (Hanya Tampil di Layar Ponsel / Mobile) -->
@include('desa.components.mobile-nav')
@endsection
