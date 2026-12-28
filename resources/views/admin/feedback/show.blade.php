@extends('layouts.dashboard')

@section('title', 'Detail Feedback - LinggaAir')
@section('page-title', 'Detail Feedback')

@section('page-header')
    <x-page-header
        title="Detail Feedback Penyaluran"
        subtitle="Tinjau rating, ulasan perangkat desa, dan berikan tindak lanjut resmi BPBD."
    >
        <x-button variant="secondary" :href="route('admin.feedback.index')">
            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
            <span>Kembali</span>
        </x-button>
    </x-page-header>
@endsection

@section('content')
@php($penugasan = $feedback->penugasan)
@php($desa = $penugasan?->permohonan?->desa)
<div class="max-w-4xl space-y-5">

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="rounded-xl border border-[#EAECF0] bg-white p-5 shadow-xs sm:p-6">
        <div class="flex flex-col gap-3 border-b border-[#EAECF0] pb-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan?->kode_penugasan }} · Tiket {{ $penugasan?->permohonan?->nomor_tiket ?? '—' }}</p>
                <h2 class="mt-1 text-lg font-bold text-[#101828]">{{ $desa?->nama_desa ? 'Desa ' . $desa->nama_desa : 'Feedback Penyaluran' }}</h2>
                <p class="mt-1 text-xs text-[#667085]">{{ $desa?->kecamatan ?? '—' }} · Dikirim {{ $feedback->created_at?->translatedFormat('d M Y, H:i') }}</p>
            </div>
            <span class="inline-flex self-start rounded-full border px-2.5 py-1 text-[11px] font-semibold {{ $feedback->tanggapan_admin ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">{{ $feedback->tanggapan_admin ? 'Sudah ditanggapi' : 'Perlu ditinjau' }}</span>
        </div>

        <div class="grid grid-cols-1 gap-3 py-4 sm:grid-cols-2">
            <div class="rounded-lg border border-[#EAECF0] bg-[#F8FAFC] p-4"><p class="text-xs text-[#667085]">Kualitas dan kebersihan air</p><p class="mt-2 text-lg font-bold text-amber-700">{{ $feedback->rating_kualitas_air }} <span class="text-sm font-medium">/ 5 <i class="fa-solid fa-star text-amber-500"></i></span></p></div>
            <div class="rounded-lg border border-[#EAECF0] bg-[#F8FAFC] p-4"><p class="text-xs text-[#667085]">Ketepatan waktu penyaluran</p><p class="mt-2 text-lg font-bold text-amber-700">{{ $feedback->rating_ketepatan_waktu }} <span class="text-sm font-medium">/ 5 <i class="fa-solid fa-star text-amber-500"></i></span></p></div>
        </div>

        <div class="space-y-2 text-xs">
            <p class="text-[#667085]">Penyalur <strong class="text-[#344054]">{{ $penugasan?->penyalur?->nama_penyalur ?? '—' }}</strong> · Armada <strong class="text-[#344054]">{{ $penugasan?->armada_nopol ?? '—' }}</strong></p>
            <p class="text-[#667085]">Jadwal <strong class="text-[#344054]">{{ $penugasan?->tanggal_distribusi?->translatedFormat('d M Y') ?? '—' }} · {{ $penugasan?->jam_distribusi ?? '—' }} WIB</strong></p>
        </div>
        <div class="mt-4 rounded-lg border border-[#EAECF0] p-4">
            <h3 class="text-xs font-bold text-[#344054]">Ulasan desa</h3>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#475467]">{{ $feedback->ulasan ?: 'Desa tidak menambahkan catatan.' }}</p>
        </div>

        @if ($penugasan?->buktiPenyaluran?->first())
            <a href="{{ Storage::disk('public')->url($penugasan->buktiPenyaluran->first()->path_foto) }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-[#00629B] hover:underline"><i class="fa-regular fa-image"></i>Lihat foto bukti serah terima</a>
        @endif
    </section>

    <section class="rounded-xl border border-[#EAECF0] bg-white p-5 shadow-xs sm:p-6">
        <div class="mb-4"><h2 class="text-sm font-bold text-[#101828]">Tanggapan Admin BPBD</h2><p class="mt-1 text-xs text-[#667085]">Tanggapan dapat diperbarui jika perlu tindak lanjut tambahan.</p></div>
        @if ($feedback->tanggapan_admin)
            <div class="mb-4 rounded-lg border border-[#BAE3F5] bg-[#EBF5FB] p-3.5">
                <p class="text-xs font-semibold text-[#005180]">Ditanggapi {{ $feedback->waktu_tanggapan?->translatedFormat('d M Y, H:i') }} oleh {{ $feedback->admin?->username ?? 'Admin BPBD' }}</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#344054]">{{ $feedback->tanggapan_admin }}</p>
            </div>
        @endif
        <form action="{{ route('admin.feedback.respond', $feedback) }}" method="POST" class="space-y-3">
            @csrf
            @method('PATCH')
            <div>
                <label for="tanggapan_admin" class="mb-1 block text-xs font-semibold text-[#344054]">{{ $feedback->tanggapan_admin ? 'Perbarui tanggapan' : 'Tulis tanggapan' }}</label>
                <textarea id="tanggapan_admin" name="tanggapan_admin" rows="4" maxlength="2000" required class="w-full rounded-lg border border-[#D0D5DD] p-3 text-sm text-[#344054] focus:border-[#00629B] focus:ring-1 focus:ring-[#00629B]" placeholder="Tuliskan tindak lanjut atau informasi untuk desa...">{{ old('tanggapan_admin', $feedback->tanggapan_admin) }}</textarea>
                @error('tanggapan_admin')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end">
                <button type="submit" class="inline-flex min-h-9 items-center gap-2 rounded-lg bg-[#00629B] px-4 text-xs font-semibold text-white hover:bg-[#004F7D]"><i class="fa-solid fa-reply"></i>{{ $feedback->tanggapan_admin ? 'Simpan Perubahan' : 'Kirim Tanggapan' }}</button>
            </div>
        </form>
    </section>
</div>
@endsection
