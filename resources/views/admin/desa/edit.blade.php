@extends('layouts.dashboard')

@section('title', 'Edit Data Desa ' . $desa->nama_desa . ' - LinggaAir')
@section('page-title', 'Edit Data Desa')

@section('page-header')
    <x-page-header
        title="Edit Data: Desa {{ $desa->nama_desa }}"
        subtitle="Kecamatan {{ $desa->kecamatan }} · Kode Wilayah {{ $desa->kode_desa }}"
    >
        <x-button variant="secondary" :href="route('admin.desa.index')">
            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
            <span>Kembali</span>
        </x-button>
        <x-button variant="ghost" :href="route('admin.desa.show', $desa->kode_desa)">
            <i class="fa-solid fa-eye text-xs" aria-hidden="true"></i>
            <span>Lihat Detail</span>
        </x-button>
    </x-page-header>
@endsection

@section('content')
<div class="max-w-3xl space-y-5">
    <x-flash-alert :hide-success="true" :show-validation="true" />

    <!-- Pola 1: Form Tunggal Berbagian (max-w-3xl, 12px label, 42px input) -->
    <section class="bg-white border border-[#E4E7EC] rounded-xl p-5 sm:p-6 shadow-xs">
        <form action="{{ route('admin.desa.update', $desa->kode_desa) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Bagian 1: Data Kependudukan -->
            <div class="space-y-4">
                <div>
                    <h2 class="text-base font-semibold text-[#101828]">1. Data Kependudukan &amp; Kelompok Rentan</h2>
                    <p class="text-xs text-[#667085] mt-0.5">Digunakan sebagai acuan perhitungan rasio terdampak AHP-SAW.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jumlah_kk_total" class="block text-xs font-semibold text-[#344054] mb-1.5">
                            Jumlah KK Total
                        </label>
                        <input
                            id="jumlah_kk_total"
                            type="number"
                            min="0"
                            name="jumlah_kk_total"
                            value="{{ old('jumlah_kk_total', $desa->jumlah_kk_total) }}"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('jumlah_kk_total')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_jiwa_total" class="block text-xs font-semibold text-[#344054] mb-1.5">
                            Jumlah Jiwa Total
                        </label>
                        <input
                            id="jumlah_jiwa_total"
                            type="number"
                            min="0"
                            name="jumlah_jiwa_total"
                            value="{{ old('jumlah_jiwa_total', $desa->jumlah_jiwa_total) }}"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('jumlah_jiwa_total')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="p-4 bg-[#F8FAFC] border border-[#E4E7EC] rounded-xl space-y-3">
                    <h3 class="text-xs font-bold text-[#101828] uppercase tracking-wider">Kelompok Rentan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="jumlah_balita" class="block text-xs font-semibold text-[#344054] mb-1.5">Balita</label>
                            <input
                                id="jumlah_balita"
                                type="number"
                                min="0"
                                name="jumlah_balita"
                                value="{{ old('jumlah_balita', $desa->jumlah_balita) }}"
                                class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                            >
                            @error('jumlah_balita')
                                <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jumlah_lansia" class="block text-xs font-semibold text-[#344054] mb-1.5">Lansia</label>
                            <input
                                id="jumlah_lansia"
                                type="number"
                                min="0"
                                name="jumlah_lansia"
                                value="{{ old('jumlah_lansia', $desa->jumlah_lansia) }}"
                                class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                            >
                            @error('jumlah_lansia')
                                <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jumlah_disabilitas" class="block text-xs font-semibold text-[#344054] mb-1.5">Disabilitas</label>
                            <input
                                id="jumlah_disabilitas"
                                type="number"
                                min="0"
                                name="jumlah_disabilitas"
                                value="{{ old('jumlah_disabilitas', $desa->jumlah_disabilitas) }}"
                                class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                            >
                            @error('jumlah_disabilitas')
                                <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Kontak & Lokasi Drop Air -->
            <div class="pt-5 border-t border-[#EAECF0] space-y-4">
                <div>
                    <h2 class="text-base font-semibold text-[#101828]">2. Kontak Darurat &amp; Titik Drop Air</h2>
                    <p class="text-xs text-[#667085] mt-0.5">Informasi koordinasi untuk armada penyalur di lapangan.</p>
                </div>

                <div>
                    <label for="titik_drop_air" class="block text-xs font-semibold text-[#344054] mb-1.5">
                        Titik Drop Air Bersih
                    </label>
                    <input
                        id="titik_drop_air"
                        type="text"
                        name="titik_drop_air"
                        maxlength="50"
                        value="{{ old('titik_drop_air', $desa->titik_drop_air) }}"
                        placeholder="Contoh: Tandon Utama Balai Desa"
                        class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                    >
                    <p class="mt-1 text-xs text-[#667085]">Maksimal 50 karakter.</p>
                    @error('titik_drop_air')
                        <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_pj_darurat" class="block text-xs font-semibold text-[#344054] mb-1.5">
                            Nama Perwakilan Desa
                        </label>
                        <input
                            id="nama_pj_darurat"
                            type="text"
                            name="nama_pj_darurat"
                            maxlength="100"
                            value="{{ old('nama_pj_darurat', $desa->nama_pj_darurat) }}"
                            placeholder="Nama penanggung jawab"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('nama_pj_darurat')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_wa_darurat" class="block text-xs font-semibold text-[#344054] mb-1.5">
                            No. WhatsApp Perwakilan Desa
                        </label>
                        <input
                            id="no_wa_darurat"
                            type="tel"
                            name="no_wa_darurat"
                            maxlength="20"
                            value="{{ old('no_wa_darurat', $desa->no_wa_darurat) }}"
                            placeholder="Contoh: 0812xxxxxxxx"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm text-[#101828] placeholder-[#98A2B3] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('no_wa_darurat')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Koordinat GIS -->
            <div class="pt-5 border-t border-[#EAECF0] space-y-4">
                <div>
                    <h2 class="text-base font-semibold text-[#101828]">3. Koordinat Titik Tandon (GIS)</h2>
                    <p class="text-xs text-[#667085] mt-0.5">Rentang valid: Latitude -90 s.d. 90, Longitude -180 s.d. 180.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-xs font-semibold text-[#344054] mb-1.5">Latitude</label>
                        <input
                            id="latitude"
                            type="number"
                            step="any"
                            min="-90"
                            max="90"
                            name="latitude"
                            value="{{ old('latitude', $desa->latitude) }}"
                            placeholder="Contoh: -7.388611"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm font-mono text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('latitude')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="longitude" class="block text-xs font-semibold text-[#344054] mb-1.5">Longitude</label>
                        <input
                            id="longitude"
                            type="number"
                            step="any"
                            min="-180"
                            max="180"
                            name="longitude"
                            value="{{ old('longitude', $desa->longitude) }}"
                            placeholder="Contoh: 109.364167"
                            class="w-full h-[42px] px-3 bg-white border border-[#D0D5DD] rounded-lg text-sm font-mono text-[#101828] focus:outline-none focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20"
                        >
                        @error('longitude')
                            <p role="alert" class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Bar Terpisah Garis -->
            <div class="pt-5 border-t border-[#EAECF0] flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2.5">
                <x-button variant="secondary" :href="route('admin.desa.index')">
                    Batal
                </x-button>
                <x-button variant="primary" type="submit">
                    <i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i>
                    <span>Simpan Perubahan</span>
                </x-button>
            </div>
        </form>
    </section>
</div>
@endsection
