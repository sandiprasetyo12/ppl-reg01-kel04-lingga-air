@extends('layouts.desa')

@section('title', 'Feedback Penyaluran | Lingga Air')

@section('content')
@php
    $initialTab = session('tab') ?? ($activeTab ?? 'perlu');
    $failedPenugasanId = $errors->any() ? old('penugasan_id') : null;
@endphp

<div class="space-y-6 pb-16 md:pb-6">
    {{-- Header --}}
    <header class="flex flex-col gap-2 border-b border-[#EAECF0] pb-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="eyebrow">LAYANAN DESA · FITUR 10</div>
            <h1>Feedback Penyaluran</h1>
            <p class="intro">Nilai kualitas air dan ketepatan waktu setelah bantuan diterima desa.</p>
        </div>
        <span class="inline-flex items-center gap-2 self-start rounded-full border border-[#BAE3F5] bg-[#EBF5FB] px-3 py-1.5 text-xs font-semibold text-[#00629B] sm:self-auto">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Desa {{ $desa->nama_desa }}
        </span>
    </header>

    {{-- Flash & Error Alerts --}}
    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i>{{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <div class="flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Tab Navigation --}}
    <div class="border-b border-[#EAECF0]">
        <nav class="-mb-px flex gap-6" aria-label="Tab Feedback Penyaluran" role="tablist">
            <button
                type="button"
                id="tab-btn-perlu"
                role="tab"
                aria-selected="{{ $initialTab === 'perlu' ? 'true' : 'false' }}"
                aria-controls="tab-panel-perlu"
                data-tab-target="perlu"
                class="inline-flex items-center gap-2 border-b-2 px-1 py-3 text-xs font-semibold transition-colors sm:text-sm {{ $initialTab === 'perlu' ? 'border-[#00629B] text-[#00629B]' : 'border-transparent text-[#667085] hover:border-[#D0D5DD] hover:text-[#344054]' }}"
            >
                <i class="fa-regular fa-star" aria-hidden="true"></i>
                <span>Perlu Feedback</span>
            </button>

            <button
                type="button"
                id="tab-btn-riwayat"
                role="tab"
                aria-selected="{{ $initialTab === 'riwayat' ? 'true' : 'false' }}"
                aria-controls="tab-panel-riwayat"
                data-tab-target="riwayat"
                class="inline-flex items-center gap-2 border-b-2 px-1 py-3 text-xs font-semibold transition-colors sm:text-sm {{ $initialTab === 'riwayat' ? 'border-[#00629B] text-[#00629B]' : 'border-transparent text-[#667085] hover:border-[#D0D5DD] hover:text-[#344054]' }}"
            >
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                <span>Riwayat ({{ $riwayatCount }})</span>
            </button>
        </nav>
    </div>

    {{-- Tab 1: Perlu Feedback (PBI-028) --}}
    <section
        id="tab-panel-perlu"
        role="tabpanel"
        aria-labelledby="tab-btn-perlu"
        class="space-y-3 {{ $initialTab === 'perlu' ? '' : 'hidden' }}"
    >
        @forelse ($penugasans as $penugasan)
            @php
                $nomorTiket = $penugasan->permohonan?->nomor_tiket;
                $waktuDiterima = $nomorTiket ? ($confirmedDates[$nomorTiket] ?? null) : null;
                $tanggalDiterimaLabel = $waktuDiterima
                    ? \Carbon\Carbon::parse($waktuDiterima)->translatedFormat('d M Y, H:i')
                    : ($penugasan->tanggal_distribusi?->translatedFormat('d M Y') ?? 'Tanggal tidak tersedia');
                $sudahFeedback = (bool) $penugasan->feedback;
                $namaPenyalur = $penugasan->penyalur?->nama_penyalur ?? 'Penyalur tidak tersedia';
            @endphp

            <article class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs transition-shadow hover:shadow-sm sm:p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan->kode_penugasan }}</span>
                            @if ($sudahFeedback)
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                    <i class="fa-solid fa-circle-check text-[10px]" aria-hidden="true"></i>
                                    Sudah diberi feedback
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">
                                    <i class="fa-regular fa-clock text-[10px]" aria-hidden="true"></i>
                                    Menunggu feedback
                                </span>
                            @endif
                        </div>

                        <h2 class="text-sm font-bold text-[#101828]">{{ $namaPenyalur }}</h2>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#667085]">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar-check text-[#98A2B3]" aria-hidden="true"></i>
                                Diterima: <strong class="font-medium text-[#344054]">{{ $tanggalDiterimaLabel }}</strong>
                            </span>

                            @if ($penugasan->volume_air_liter)
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-droplet text-[#00629B]" aria-hidden="true"></i>
                                    Volume: <strong class="font-medium text-[#344054]">{{ number_format($penugasan->volume_air_liter, 0, ',', '.') }} Liter</strong>
                                </span>
                            @endif

                            @if ($nomorTiket)
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-ticket text-[#98A2B3]" aria-hidden="true"></i>
                                    Tiket: <strong class="font-medium text-[#344054]">{{ $nomorTiket }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if ($sudahFeedback)
                            <button
                                type="button"
                                disabled
                                aria-disabled="true"
                                class="inline-flex min-h-9 cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-[#EAECF0] bg-[#F2F4F7] px-3.5 text-xs font-semibold text-[#98A2B3]"
                            >
                                <i class="fa-solid fa-check text-[11px]" aria-hidden="true"></i>
                                Beri Feedback
                            </button>
                        @else
                            <button
                                type="button"
                                data-open-feedback-modal
                                data-penugasan-id="{{ $penugasan->id }}"
                                data-action="{{ route('desa.feedback.store', $penugasan) }}"
                                data-kode="{{ $penugasan->kode_penugasan }}"
                                data-penyalur="{{ $namaPenyalur }}"
                                data-tanggal="{{ $tanggalDiterimaLabel }}"
                                data-volume="{{ $penugasan->volume_air_liter ? number_format($penugasan->volume_air_liter, 0, ',', '.') . ' Liter' : '' }}"
                                class="inline-flex min-h-9 items-center justify-center gap-2 rounded-lg bg-[#00629B] px-3.5 text-xs font-semibold text-white transition hover:bg-[#004F7D] active:bg-[#003B5C]"
                            >
                                <i class="fa-solid fa-star text-[11px]" aria-hidden="true"></i>
                                Beri Feedback
                            </button>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-[#D0D5DD] bg-white px-5 py-12 text-center">
                <div class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#EBF5FB] text-[#00629B]">
                    <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                </div>
                <p class="mt-3 text-sm font-semibold text-[#101828]">Belum ada bantuan yang perlu dinilai.</p>
                <p class="mx-auto mt-1 max-w-md text-xs leading-5 text-[#667085]">Penyaluran yang sudah selesai dan penerimaan airnya telah dikonfirmasi akan muncul di sini.</p>
            </div>
        @endforelse

        @if ($penugasans->hasPages())
            <div class="pt-2">{{ $penugasans->appends(['tab' => 'perlu'])->links('components.pagination') }}</div>
        @endif
    </section>

    {{-- Tab 2: Riwayat Feedback (PBI-029) --}}
    <section
        id="tab-panel-riwayat"
        role="tabpanel"
        aria-labelledby="tab-btn-riwayat"
        class="space-y-3 {{ $initialTab === 'riwayat' ? '' : 'hidden' }}"
    >
        @forelse ($feedbacks as $feedback)
            @php
                $penugasan = $feedback->penugasan;
                $namaPenyalur = $penugasan?->penyalur?->nama_penyalur ?? 'Penyalur tidak tersedia';
            @endphp

            <article class="rounded-xl border border-[#EAECF0] bg-white p-4 shadow-xs sm:p-5">
                <div class="flex flex-col gap-3 border-b border-[#F2F4F7] pb-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-[#00629B]">{{ $penugasan?->kode_penugasan ?? 'Penugasan' }}</span>
                            @if ($penugasan?->permohonan?->nomor_tiket)
                                <span class="text-xs text-[#667085]">· Tiket {{ $penugasan->permohonan->nomor_tiket }}</span>
                            @endif
                        </div>
                        <h2 class="mt-1 text-sm font-bold text-[#101828]">{{ $namaPenyalur }}</h2>
                    </div>

                    <span class="inline-flex shrink-0 items-center gap-1.5 text-xs text-[#667085]">
                        <i class="fa-regular fa-clock text-[#98A2B3]" aria-hidden="true"></i>
                        {{ $feedback->created_at?->translatedFormat('d M Y, H:i') ?? '—' }}
                    </span>
                </div>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="flex items-center justify-between rounded-lg border border-[#F2F4F7] bg-[#F8FAFC] px-3 py-2">
                        <span class="text-xs font-medium text-[#475467]">Kualitas Air</span>
                        <div class="flex items-center gap-1" aria-label="Kualitas air {{ $feedback->rating_kualitas_air }} dari 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star text-xs {{ $i <= $feedback->rating_kualitas_air ? 'text-amber-400' : 'text-[#D0D5DD]' }}" aria-hidden="true"></i>
                            @endfor
                            <span class="ml-1.5 text-xs font-bold text-[#101828]">{{ $feedback->rating_kualitas_air }}/5</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between rounded-lg border border-[#F2F4F7] bg-[#F8FAFC] px-3 py-2">
                        <span class="text-xs font-medium text-[#475467]">Ketepatan Waktu</span>
                        <div class="flex items-center gap-1" aria-label="Ketepatan waktu {{ $feedback->rating_ketepatan_waktu }} dari 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star text-xs {{ $i <= $feedback->rating_ketepatan_waktu ? 'text-amber-400' : 'text-[#D0D5DD]' }}" aria-hidden="true"></i>
                            @endfor
                            <span class="ml-1.5 text-xs font-bold text-[#101828]">{{ $feedback->rating_ketepatan_waktu }}/5</span>
                        </div>
                    </div>
                </div>

                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-[#344054]">{{ $feedback->ulasan ?: 'Tidak ada catatan tambahan.' }}</p>

                @if ($feedback->tanggapan_admin)
                    <div class="mt-4 rounded-lg border border-[#BAE3F5] bg-[#EBF5FB] p-3.5">
                        <p class="text-xs font-bold text-[#005180]">
                            Tanggapan Admin BPBD · {{ $feedback->waktu_tanggapan?->translatedFormat('d M Y, H:i') }}
                        </p>
                        <p class="mt-1 whitespace-pre-line text-xs leading-5 text-[#344054]">{{ $feedback->tanggapan_admin }}</p>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-[#D0D5DD] bg-white px-5 py-12 text-center">
                <div class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#F2F4F7] text-[#667085]">
                    <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                </div>
                <p class="mt-3 text-sm font-semibold text-[#101828]">Desa Anda belum pernah mengirim feedback.</p>
                <p class="mx-auto mt-1 max-w-md text-xs leading-5 text-[#667085]">Masukan yang sudah dikirim akan tercatat di halaman ini.</p>
            </div>
        @endforelse

        @if ($feedbacks->hasPages())
            <div class="pt-2">{{ $feedbacks->appends(['tab' => 'riwayat'])->links('components.pagination') }}</div>
        @endif
    </section>
</div>

{{-- Modal Beri Feedback --}}
<div
    id="feedback-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-[#101828]/50 p-4 backdrop-blur-[1px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="feedback-modal-title"
>
    <div class="relative w-full max-w-lg rounded-2xl border border-[#EAECF0] bg-white shadow-xl">
        <div class="flex items-start justify-between gap-3 border-b border-[#EAECF0] px-5 py-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]" id="modal-kode-penugasan">Penugasan</p>
                <h2 id="feedback-modal-title" class="mt-0.5 text-base font-bold text-[#101828]">Beri Feedback Penyaluran</h2>
                <p class="mt-0.5 text-xs text-[#667085]" id="modal-meta-penyalur"></p>
            </div>
            <button
                type="button"
                id="feedback-modal-close"
                aria-label="Tutup modal"
                class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-[#667085] hover:bg-[#F2F4F7] hover:text-[#101828]"
            >
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <form id="feedback-modal-form" method="POST" action="" class="space-y-5 p-5">
            @csrf
            <input type="hidden" name="penugasan_id" id="modal-penugasan-id" value="{{ old('penugasan_id') }}">

            @if ($errors->has('feedback'))
                <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-medium text-rose-800">
                    <i class="fa-solid fa-circle-exclamation mr-1.5" aria-hidden="true"></i>{{ $errors->first('feedback') }}
                </div>
            @endif

            {{-- Rating Kualitas Air --}}
            <fieldset>
                <legend class="text-xs font-bold text-[#101828]">Kualitas Air <span class="text-rose-600">*</span></legend>
                <p class="mt-0.5 text-[11px] text-[#667085]">Bagaimana kebersihan dan kelayakan air yang diterima desa?</p>
                <div class="mt-2.5 flex items-center gap-1.5" data-star-group="rating_kualitas_air">
                    <input type="hidden" name="rating_kualitas_air" id="input-rating_kualitas_air" value="{{ old('rating_kualitas_air') }}" required>
                    @for ($star = 1; $star <= 5; $star++)
                        <button
                            type="button"
                            data-star-value="{{ $star }}"
                            aria-label="Kualitas air {{ $star }} bintang"
                            class="star-btn grid h-10 w-10 place-items-center rounded-lg border border-[#D0D5DD] bg-white text-lg text-[#D0D5DD] transition hover:border-amber-300 hover:bg-amber-50"
                        >
                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                        </button>
                    @endfor
                    <span class="ml-2 text-xs font-semibold text-[#475467]" id="label-rating_kualitas_air">Pilih rating</span>
                </div>
                @error('rating_kualitas_air')
                    <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Rating Ketepatan Waktu --}}
            <fieldset>
                <legend class="text-xs font-bold text-[#101828]">Ketepatan Waktu <span class="text-rose-600">*</span></legend>
                <p class="mt-0.5 text-[11px] text-[#667085]">Seberapa tepat waktu kedatangan armada penyalur?</p>
                <div class="mt-2.5 flex items-center gap-1.5" data-star-group="rating_ketepatan_waktu">
                    <input type="hidden" name="rating_ketepatan_waktu" id="input-rating_ketepatan_waktu" value="{{ old('rating_ketepatan_waktu') }}" required>
                    @for ($star = 1; $star <= 5; $star++)
                        <button
                            type="button"
                            data-star-value="{{ $star }}"
                            aria-label="Ketepatan waktu {{ $star }} bintang"
                            class="star-btn grid h-10 w-10 place-items-center rounded-lg border border-[#D0D5DD] bg-white text-lg text-[#D0D5DD] transition hover:border-amber-300 hover:bg-amber-50"
                        >
                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                        </button>
                    @endfor
                    <span class="ml-2 text-xs font-semibold text-[#475467]" id="label-rating_ketepatan_waktu">Pilih rating</span>
                </div>
                @error('rating_ketepatan_waktu')
                    <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Ulasan --}}
            <div>
                <label for="modal-ulasan" class="text-xs font-bold text-[#101828]">
                    Ulasan <span class="font-normal text-[#667085]">(opsional)</span>
                </label>
                <textarea
                    id="modal-ulasan"
                    name="ulasan"
                    rows="3"
                    maxlength="500"
                    placeholder="Tulis catatan atau pengalaman penyaluran di sini..."
                    class="mt-1.5"
                >{{ old('ulasan') }}</textarea>
                @error('ulasan')
                    <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-[#EAECF0] pt-4 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    id="feedback-modal-cancel"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#D0D5DD] px-4 text-xs font-semibold text-[#344054] hover:bg-[#F8FAFC]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-[#00629B] px-4 text-xs font-semibold text-white transition hover:bg-[#004F7D] active:bg-[#003B5C]"
                >
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    Kirim Feedback
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Tab Switching
        const tabButtons = document.querySelectorAll('[data-tab-target]');
        const tabPanels = {
            perlu: document.getElementById('tab-panel-perlu'),
            riwayat: document.getElementById('tab-panel-riwayat'),
        };

        function switchTab(target) {
            tabButtons.forEach((btn) => {
                const isActive = btn.dataset.tabTarget === target;
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                btn.className = 'inline-flex items-center gap-2 border-b-2 px-1 py-3 text-xs font-semibold transition-colors sm:text-sm ' +
                    (isActive
                        ? 'border-[#00629B] text-[#00629B]'
                        : 'border-transparent text-[#667085] hover:border-[#D0D5DD] hover:text-[#344054]');
            });

            Object.entries(tabPanels).forEach(([key, panel]) => {
                if (panel) {
                    panel.classList.toggle('hidden', key !== target);
                }
            });

            const url = new URL(window.location.href);
            url.searchParams.set('tab', target);
            window.history.replaceState({}, '', url);
        }

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => switchTab(btn.dataset.tabTarget));
        });

        // 2. Modal Handling
        const modal = document.getElementById('feedback-modal');
        const modalForm = document.getElementById('feedback-modal-form');
        const modalPenugasanId = document.getElementById('modal-penugasan-id');
        const modalKode = document.getElementById('modal-kode-penugasan');
        const modalMeta = document.getElementById('modal-meta-penyalur');
        const closeBtn = document.getElementById('feedback-modal-close');
        const cancelBtn = document.getElementById('feedback-modal-cancel');

        function openModal(triggerBtn) {
            if (!modal || !modalForm || !triggerBtn) return;

            modalForm.action = triggerBtn.dataset.action;
            modalPenugasanId.value = triggerBtn.dataset.penugasanId;
            modalKode.textContent = triggerBtn.dataset.kode || 'Penugasan';

            const parts = [triggerBtn.dataset.penyalur, triggerBtn.dataset.tanggal, triggerBtn.dataset.volume].filter(Boolean);
            modalMeta.textContent = parts.join(' · ');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('[data-open-feedback-modal]').forEach((btn) => {
            btn.addEventListener('click', () => openModal(btn));
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // 3. Interactive Star Rating (1-5)
        document.querySelectorAll('[data-star-group]').forEach((group) => {
            const fieldName = group.dataset.starGroup;
            const hiddenInput = document.getElementById('input-' + fieldName);
            const labelEl = document.getElementById('label-' + fieldName);
            const starButtons = group.querySelectorAll('.star-btn');

            function paintStars(value) {
                const num = parseInt(value, 10) || 0;
                starButtons.forEach((btn) => {
                    const btnVal = parseInt(btn.dataset.starValue, 10);
                    const active = btnVal <= num;
                    btn.classList.toggle('text-amber-400', active);
                    btn.classList.toggle('border-amber-300', active);
                    btn.classList.toggle('bg-amber-50', active);
                    btn.classList.toggle('text-[#D0D5DD]', !active);
                    btn.classList.toggle('border-[#D0D5DD]', !active);
                    btn.classList.toggle('bg-white', !active);
                });
                if (labelEl) {
                    labelEl.textContent = num > 0 ? num + ' / 5' : 'Pilih rating';
                }
            }

            paintStars(hiddenInput ? hiddenInput.value : 0);

            starButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = btn.dataset.starValue;
                    if (hiddenInput) hiddenInput.value = val;
                    paintStars(val);
                });
            });
        });

        // 4. Re-open modal if validation failed on a specific penugasan
        const failedPenugasanId = @json($failedPenugasanId);
        if (failedPenugasanId) {
            const triggerBtn = document.querySelector(`[data-open-feedback-modal][data-penugasan-id="${failedPenugasanId}"]`);
            if (triggerBtn) {
                openModal(triggerBtn);
            }
        }
    });
</script>
@endsection
