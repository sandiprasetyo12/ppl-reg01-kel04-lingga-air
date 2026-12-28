@props([
    'hideSuccess' => false,
    'showValidation' => true,
])

<div class="space-y-2.5">
    @if (!$hideSuccess && session('success'))
        <div role="status" class="flex items-start justify-between gap-3 rounded-xl border border-[#A6F4C5] bg-[#ECFDF3] px-4 py-3 text-sm font-medium text-[#027A48] shadow-xs" data-flash-alert>
            <div class="flex items-start gap-2.5 min-w-0">
                <i class="fa-solid fa-circle-check mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" aria-label="Tutup notifikasi berhasil" onclick="this.closest('[data-flash-alert]').remove()" class="shrink-0 rounded-md px-1.5 py-0.5 text-[#027A48] hover:bg-[#D1FADF]">
                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="flex items-start justify-between gap-3 rounded-xl border border-[#FECDCA] bg-[#FEF3F2] px-4 py-3 text-sm font-medium text-[#B42318] shadow-xs" data-flash-alert>
            <div class="flex items-start gap-2.5 min-w-0">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" aria-label="Tutup notifikasi gagal" onclick="this.closest('[data-flash-alert]').remove()" class="shrink-0 rounded-md px-1.5 py-0.5 text-[#B42318] hover:bg-[#FEE4E2]">
                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    @if (session('info'))
        <div role="status" class="flex items-start justify-between gap-3 rounded-xl border border-[#BAE3F5] bg-[#EBF5FB] px-4 py-3 text-sm font-medium text-[#00629B] shadow-xs" data-flash-alert>
            <div class="flex items-start gap-2.5 min-w-0">
                <i class="fa-solid fa-circle-info mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>{{ session('info') }}</span>
            </div>
            <button type="button" aria-label="Tutup notifikasi informasi" onclick="this.closest('[data-flash-alert]').remove()" class="shrink-0 rounded-md px-1.5 py-0.5 text-[#00629B] hover:bg-[#D6ECFA]">
                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    @if ($showValidation && isset($errors) && $errors->any())
        <div role="alert" class="flex items-start justify-between gap-3 rounded-xl border border-[#FECDCA] bg-[#FEF3F2] px-4 py-3 text-sm text-[#B42318] shadow-xs" data-flash-alert>
            <div class="min-w-0 space-y-1">
                <p class="font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                    <span>Mohon periksa kembali isian formulir:</span>
                </p>
                <ul class="list-disc pl-5 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" aria-label="Tutup ringkasan kesalahan" onclick="this.closest('[data-flash-alert]').remove()" class="shrink-0 rounded-md px-1.5 py-0.5 text-[#B42318] hover:bg-[#FEE4E2]">
                <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
            </button>
        </div>
    @endif
</div>
