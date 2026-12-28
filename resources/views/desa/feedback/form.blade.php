@extends('layouts.desa')

@section('title', 'Beri Feedback Penyaluran | Lingga Air')

@section('content')
<div class="mx-auto max-w-3xl space-y-5 pb-16 md:pb-6">
    <a href="{{ route('desa.feedback.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#00629B] hover:underline"><i class="fa-solid fa-arrow-left"></i> Kembali ke Feedback</a>
    <header>
        <div class="eyebrow">Layanan Desa · Fitur 10</div>
        <h1>Beri Feedback Penyaluran</h1>
        <p class="intro">Masukan Anda membantu BPBD memantau kualitas layanan distribusi air.</p>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs sm:p-5">
        <div class="flex items-start gap-3">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#EBF5FB] text-[#00629B]"><i class="fa-solid fa-truck-droplet"></i></div>
            <div class="min-w-0 flex-1">
                <p class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan->kode_penugasan }}</p>
                <h2 class="mt-1 text-sm font-bold text-[#101828]">Desa {{ $desa->nama_desa }} <span class="font-normal text-[#667085]">· {{ $desa->kecamatan }}</span></h2>
                <div class="mt-3 grid grid-cols-1 gap-2 text-xs sm:grid-cols-2">
                    <p class="text-[#667085]">Nomor tiket <strong class="text-[#344054]">{{ $pengajuan->nomor_tiket }}</strong></p>
                    <p class="text-[#667085]">Tanggal tiba <strong class="text-[#344054]">{{ $penugasan->tanggal_distribusi?->translatedFormat('d M Y') }} · {{ $penugasan->jam_distribusi }} WIB</strong></p>
                    <p class="text-[#667085]">Penyalur <strong class="text-[#344054]">{{ $penugasan->penyalur?->nama_penyalur ?? '—' }}</strong></p>
                    <p class="text-[#667085]">Armada <strong class="text-[#344054]">{{ $penugasan->armada_nopol ?? '—' }}</strong></p>
                    <p class="text-[#667085]">Volume diterima <strong class="text-[#344054]">{{ $pengajuan->konfirmasi_volume === 'sesuai' ? 'Sesuai' : 'Kurang' }}</strong></p>
                </div>
                @if ($penugasan->buktiPenyaluran->first())
                    <a href="{{ Storage::disk('public')->url($penugasan->buktiPenyaluran->first()->path_foto) }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#00629B] hover:underline"><i class="fa-regular fa-image"></i> Lihat foto bukti serah terima</a>
                @endif
            </div>
        </div>
    </section>

    <form action="{{ route('desa.feedback.store', $penugasan) }}" method="POST" class="space-y-5 rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs sm:p-6" onsubmit="return confirm('Feedback yang sudah dikirim bersifat final. Kirim penilaian ini?')">
        @csrf
        @foreach ([
            'rating_kualitas_air' => ['Kualitas dan kebersihan air', 'Bagaimana kualitas air yang diterima desa?'],
            'rating_ketepatan_waktu' => ['Ketepatan waktu penyaluran', 'Seberapa sesuai waktu kedatangan armada dengan jadwal?'],
        ] as $field => [$label, $hint])
            <fieldset>
                <legend class="text-sm font-bold text-[#101828]">{{ $label }} <span class="text-rose-600">*</span></legend>
                <p class="mt-1 text-xs text-[#667085]">{{ $hint }}</p>
                <div class="mt-3 flex flex-wrap gap-2" role="radiogroup" aria-label="{{ $label }}">
                    @for ($rating = 1; $rating <= 5; $rating++)
                        <label class="mb-0 cursor-pointer">
                            <input class="peer sr-only" type="radio" name="{{ $field }}" value="{{ $rating }}" required {{ (string) old($field) === (string) $rating ? 'checked' : '' }}>
                            <span class="inline-flex min-w-12 items-center justify-center gap-1 rounded-lg border border-[#D0D5DD] px-3 py-2 text-sm font-semibold text-[#475467] transition peer-checked:border-amber-300 peer-checked:bg-amber-50 peer-checked:text-amber-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-[#00629B]">
                                <i class="fa-solid fa-star text-amber-500"></i>{{ $rating }}
                            </span>
                        </label>
                    @endfor
                </div>
                @error($field)<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
            </fieldset>
        @endforeach

        <div>
            <label for="ulasan" class="text-sm font-bold text-[#101828]">Ulasan atau catatan desa <span class="font-normal text-[#667085]">(opsional)</span></label>
            <p class="mb-2 mt-1 text-xs text-[#667085]">Ceritakan pengalaman penyaluran atau hal yang perlu ditindaklanjuti. Maksimal 500 karakter.</p>
            <textarea id="ulasan" name="ulasan" maxlength="500" rows="4" placeholder="Tulis ulasan Anda di sini...">{{ old('ulasan') }}</textarea>
            @error('ulasan')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-xs leading-5 text-amber-900">
            <i class="fa-solid fa-circle-info mr-1"></i>Feedback yang dikirim bersifat final. Ulasan akan diteruskan kepada Admin BPBD untuk evaluasi layanan.
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-[#EAECF0] pt-4 sm:flex-row sm:justify-end">
            <a href="{{ route('desa.feedback.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#D0D5DD] px-4 text-xs font-semibold text-[#344054] hover:bg-[#F8FAFC]">Batal</a>
            <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-[#00629B] px-4 text-xs font-semibold text-white hover:bg-[#004F7D]"><i class="fa-solid fa-paper-plane"></i>Kirim Feedback</button>
        </div>
    </form>
</div>
@endsection
