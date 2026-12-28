{{-- Navigasi bawah untuk layar ponsel. Menu yang jarang dipakai dikelompokkan dalam dropdown. --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 border-t border-[#EAECF0] bg-white px-1 py-1 shadow-sm" aria-label="Navigasi bawah ponsel">
    <div class="grid grid-cols-5 items-center">
        <a href="{{ route('desa.dashboard') }}" class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-lg py-1 text-center {{ request()->routeIs('desa.dashboard') ? 'font-bold text-[#00629B]' : 'text-[#667085]' }}" @if(request()->routeIs('desa.dashboard')) aria-current="page" @endif>
            <i class="fa-solid fa-house text-sm"></i><span class="text-[9px] leading-none">Beranda</span>
        </a>

        <details class="group relative" data-desa-nav-dropdown>
            <summary class="flex min-h-[48px] cursor-pointer list-none flex-col items-center justify-center gap-1 rounded-lg py-1 text-center {{ request()->routeIs('cek-kelayakan.*') || request()->routeIs('pengajuan.create') ? 'font-bold text-[#00629B]' : 'text-[#667085]' }}">
                <i class="fa-solid fa-droplet text-sm"></i><span class="text-[9px] leading-none">Layanan</span>
            </summary>
            <div class="absolute bottom-full left-1/2 mb-3 w-48 -translate-x-1/2 rounded-xl border border-[#EAECF0] bg-white p-1.5 shadow-xl">
                <a href="{{ route('cek-kelayakan.index') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-3 text-xs {{ request()->routeIs('cek-kelayakan.*') ? 'bg-[#EBF5FB] font-semibold text-[#00629B]' : 'text-[#344054]' }}"><i class="fa-solid fa-circle-check w-4 text-center"></i>Cek Kelayakan</a>
                <a href="{{ route('pengajuan.create') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-3 text-xs {{ request()->routeIs('pengajuan.create') ? 'bg-[#EBF5FB] font-semibold text-[#00629B]' : 'text-[#344054]' }}"><i class="fa-solid fa-file-circle-plus w-4 text-center"></i>Ajukan Bantuan</a>
            </div>
        </details>

        <a href="{{ route('pengajuan.index') }}" class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-lg py-1 text-center {{ request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.show') ? 'font-bold text-[#00629B]' : 'text-[#667085]' }}" @if(request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.show')) aria-current="page" @endif>
            <i class="fa-solid fa-file-lines text-sm"></i><span class="text-[9px] leading-none">Riwayat</span>
        </a>

        <a href="{{ route('desa.feedback.index') }}" class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-lg py-1 text-center {{ request()->routeIs('desa.feedback.*') ? 'font-bold text-[#00629B]' : 'text-[#667085]' }}" @if(request()->routeIs('desa.feedback.*')) aria-current="page" @endif>
            <i class="fa-regular fa-comment-dots text-sm"></i><span class="text-[9px] leading-none">Feedback</span>
        </a>

        <details class="group relative" data-desa-nav-dropdown>
            <summary class="flex min-h-[48px] cursor-pointer list-none flex-col items-center justify-center gap-1 rounded-lg py-1 text-center {{ request()->routeIs('pengajuan.lacak') ? 'font-bold text-[#00629B]' : 'text-[#667085]' }}">
                <i class="fa-solid fa-ellipsis text-sm"></i><span class="text-[9px] leading-none">Lainnya</span>
            </summary>
            <div class="absolute bottom-full right-0 mb-3 w-48 rounded-xl border border-[#EAECF0] bg-white p-1.5 shadow-xl">
                <a href="{{ route('pengajuan.lacak') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-3 text-xs {{ request()->routeIs('pengajuan.lacak') ? 'bg-[#EBF5FB] font-semibold text-[#00629B]' : 'text-[#344054]' }}"><i class="fa-solid fa-location-dot w-4 text-center"></i>Lacak Pengajuan</a>
            </div>
        </details>
    </div>
</nav>
