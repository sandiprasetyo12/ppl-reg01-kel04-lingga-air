{{-- Navigasi bawah layar ponsel khusus Mitra Penyalur (3 tab besar 52px ramah satu tangan) --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 border-t border-[#EAECF0] bg-white shadow-sm" aria-label="Navigasi bawah mitra penyalur">
    <div class="grid grid-cols-3 items-stretch">
        <a
            href="{{ route('penyalur.dashboard') }}"
            class="flex min-h-[52px] flex-col items-center justify-center gap-1 px-2 py-1.5 text-center transition {{ request()->routeIs('penyalur.dashboard') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/70 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('penyalur.dashboard')) aria-current="page" @endif
        >
            <i class="fa-solid fa-table-cells-large text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Beranda</span>
        </a>

        <a
            href="{{ route('penyalur.penugasan.index') }}"
            class="flex min-h-[52px] flex-col items-center justify-center gap-1 px-2 py-1.5 text-center transition {{ request()->routeIs('penyalur.penugasan.*') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/70 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('penyalur.penugasan.*')) aria-current="page" @endif
        >
            <i class="fa-solid fa-truck-droplet text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Tugas</span>
        </a>

        <a
            href="{{ route('penyalur.laporan.index') }}"
            class="flex min-h-[52px] flex-col items-center justify-center gap-1 px-2 py-1.5 text-center transition {{ request()->routeIs('penyalur.laporan.*') ? 'border-t-2 border-[#00629B] bg-[#EBF5FB]/70 font-semibold text-[#00629B]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}"
            @if (request()->routeIs('penyalur.laporan.*')) aria-current="page" @endif
        >
            <i class="fa-solid fa-chart-column text-sm" aria-hidden="true"></i>
            <span class="text-[11px] leading-none">Laporan</span>
        </a>
    </div>
</nav>
