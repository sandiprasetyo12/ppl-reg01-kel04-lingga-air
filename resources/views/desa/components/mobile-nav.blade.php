{{-- Navigasi bawah ponsel Perwakilan Desa: 5 tab datar identik dengan Topbar Desktop (11px, 48px tap target) --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 border-t border-[#EAECF0] bg-white shadow-sm" aria-label="Navigasi bawah ponsel">
    <div class="grid grid-cols-5 items-stretch">
        <a
            href="{{ route('desa.dashboard') }}"
            class="flex min-h-[50px] flex-col items-center justify-center gap-1 px-1 py-1.5 text-center transition {{ request()->routeIs('desa.dashboard') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/60 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('desa.dashboard')) aria-current="page" @endif
        >
            <i class="fa-solid fa-house text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Beranda</span>
        </a>

        <a
            href="{{ route('cek-kelayakan.index') }}"
            class="flex min-h-[50px] flex-col items-center justify-center gap-1 px-1 py-1.5 text-center transition {{ request()->routeIs('cek-kelayakan.*') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/60 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('cek-kelayakan.*')) aria-current="page" @endif
        >
            <i class="fa-solid fa-circle-check text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Kelayakan</span>
        </a>

        <a
            href="{{ route('pengajuan.index') }}"
            class="flex min-h-[50px] flex-col items-center justify-center gap-1 px-1 py-1.5 text-center transition {{ request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit') || request()->routeIs('pengajuan.show') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/60 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit') || request()->routeIs('pengajuan.show')) aria-current="page" @endif
        >
            <i class="fa-solid fa-file-lines text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Pengajuan</span>
        </a>

        <a
            href="{{ route('pengajuan.lacak') }}"
            class="flex min-h-[50px] flex-col items-center justify-center gap-1 px-1 py-1.5 text-center transition {{ request()->routeIs('pengajuan.lacak') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/60 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('pengajuan.lacak')) aria-current="page" @endif
        >
            <i class="fa-solid fa-location-dot text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Lacak</span>
        </a>

        <a
            href="{{ route('desa.feedback.index') }}"
            class="flex min-h-[50px] flex-col items-center justify-center gap-1 px-1 py-1.5 text-center transition {{ request()->routeIs('desa.feedback.*') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/60 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('desa.feedback.*')) aria-current="page" @endif
        >
            <i class="fa-regular fa-comment-dots text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Feedback</span>
        </a>
    </div>
</nav>
