@extends('layouts.dashboard')

@section('title', 'Kelola Data Desa - LinggaAir')
@section('page-title', 'Master Data Desa & Kelurahan')

@section('page-header')
    <x-page-header
        title="Master Data Desa & Kelurahan"
        subtitle="Basis data demografi, titik drop air, dan status akun perwakilan desa Kabupaten Purbalingga"
    >
        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-[#00629B] bg-[#EBF5FB] border border-[#BAE3F5]">
            Total: <strong class="ml-1">{{ number_format($desas->total()) }}</strong>&nbsp;wilayah
        </span>
    </x-page-header>
@endsection

@section('content')
@php
    $hasActiveFilter = request()->filled('search') || request()->filled('kecamatan');
    $kecamatanCount = $kecamatans->count();
@endphp

<div class="space-y-5">
    <!-- Pola 3: Form Filter Ringkas di Atas Tabel -->
    <section aria-label="Pencarian dan filter desa" class="bg-white border border-[#E4E7EC] rounded-xl p-4 sm:p-5 shadow-xs">
        <form action="{{ route('admin.desa.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-4">
                <label for="search" class="block text-xs font-semibold text-[#344054] mb-1.5 whitespace-nowrap">
                    Cari Desa / Kode
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-[#667085]">
                        <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i>
                    </span>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama atau kode desa..."
                        class="w-full h-[42px] pl-9 pr-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                    >
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="kecamatan" class="block text-xs font-semibold text-[#344054] mb-1.5 whitespace-nowrap">
                    Kecamatan
                </label>
                <select
                    id="kecamatan"
                    name="kecamatan"
                    class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#344054] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                >
                    <option value="">Semua Kecamatan ({{ $kecamatanCount }})</option>
                    @foreach ($kecamatans as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>
                            Kec. {{ $kec }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="per_page" class="block text-xs font-semibold text-[#344054] mb-1.5 whitespace-nowrap">Per Halaman</label>
                <select id="per_page" name="per_page" class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#344054] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20">
                    @foreach ([10, 20, 50] as $size)
                        <option value="{{ $size }}" @selected((int) request('per_page', 20) === $size)>{{ $size }} data</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 h-[42px] inline-flex items-center justify-center gap-2 px-4 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white text-sm font-semibold rounded-lg transition shadow-xs"
                >
                    <i class="fa-solid fa-filter text-xs" aria-hidden="true"></i>
                    <span>Filter</span>
                </button>

                @if ($hasActiveFilter)
                    <a
                        href="{{ route('admin.desa.index') }}"
                        class="h-[42px] inline-flex items-center justify-center gap-1.5 px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm font-medium text-[#475467] hover:text-[#101828] hover:bg-[#F2F4F7] transition"
                        title="Reset filter"
                    >
                        <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i>
                        <span class="sr-only">Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Tabel Daftar Desa (6 Kolom Ramping & Pas di Layar Laptop) -->
    <section aria-label="Daftar wilayah desa dan kelurahan" class="bg-white border border-[#E4E7EC] rounded-xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead class="bg-[#F8FAFC] border-b border-[#EAECF0] text-[#475467] text-[11px] uppercase font-semibold tracking-wider">
                    <tr>
                        <th scope="col" class="py-3 px-2.5 text-center w-10">No</th>
                        <th scope="col" class="py-3 px-3 whitespace-nowrap">Kode Desa</th>
                        <th scope="col" class="py-3 px-3 whitespace-nowrap">Desa &amp; Kecamatan</th>
                        <th scope="col" class="py-3 px-3 whitespace-nowrap">Titik Drop Air</th>
                        <th scope="col" class="py-3 px-3 text-center whitespace-nowrap">Status Akun</th>
                        <th scope="col" class="py-3 px-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAECF0] text-[13px]">
                    @forelse ($desas as $index => $desa)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="py-3 px-2.5 text-center text-[#667085] font-medium">
                                {{ $desas->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-3 font-mono text-xs font-semibold text-[#00629B] whitespace-nowrap">
                                {{ $desa->kode_desa }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#101828]">Desa {{ $desa->nama_desa }}</div>
                                <div class="text-xs text-[#667085] mt-0.5">Kec. {{ $desa->kecamatan }}</div>
                            </td>
                            <td class="py-3 px-3 text-[#475467]">
                                @if ($desa->titik_drop_air)
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-location-dot text-[#00629B] text-xs shrink-0" aria-hidden="true"></i>
                                        <span class="truncate max-w-[200px]" title="{{ $desa->titik_drop_air }}">{{ $desa->titik_drop_air }}</span>
                                    </span>
                                @else
                                    <span class="text-[#98A2B3]">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                @if ($desa->user_id)
                                    <x-status-badge status="Aktif" label="Terdaftar" />
                                @else
                                    <x-status-badge status="Draf" label="Belum Ada Akun" />
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.desa.show', $desa->kode_desa) }}"
                                        class="min-h-[34px] px-2.5 bg-white border border-[#D0D5DD] rounded-lg text-xs font-semibold text-[#344054] hover:bg-[#F2F4F7] transition shadow-xs inline-flex items-center gap-1.5"
                                        title="Detail {{ $desa->nama_desa }}"
                                    >
                                        <i class="fa-solid fa-eye text-[11px] text-[#00629B]" aria-hidden="true"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a
                                        href="{{ route('admin.desa.edit', $desa->kode_desa) }}"
                                        class="min-h-[34px] px-2.5 bg-[#00629B] hover:bg-[#004F7D] text-white rounded-lg text-xs font-semibold transition shadow-xs inline-flex items-center gap-1.5"
                                        title="Edit {{ $desa->nama_desa }}"
                                    >
                                        <i class="fa-solid fa-pen text-[11px]" aria-hidden="true"></i>
                                        <span>Edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#667085]">
                                <div class="w-10 h-10 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center text-base mx-auto mb-2">
                                    <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                </div>
                                <p class="font-semibold text-sm text-[#101828]">Tidak Ada Data Desa</p>
                                <p class="text-xs text-[#667085] mt-1">
                                    @if ($hasActiveFilter)
                                        Tidak ada data yang cocok dengan filter pencarian.
                                        <a href="{{ route('admin.desa.index') }}" class="underline text-[#00629B] font-semibold ml-1">Reset filter</a>
                                    @else
                                        Belum ada data desa yang tersedia di basis data master.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-[#F8FAFC]">
            <x-pagination :paginator="$desas" />
            @unless ($desas->hasPages())
                <p class="px-4 py-3 text-xs text-[#667085]">Menampilkan {{ $desas->firstItem() ?? 0 }} sampai {{ $desas->lastItem() ?? 0 }} dari {{ number_format($desas->total(), 0, ',', '.') }} data</p>
            @endunless
        </div>
    </section>
</div>
@endsection
