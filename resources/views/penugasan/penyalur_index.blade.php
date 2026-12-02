@extends('layouts.dashboard')

@section('title', 'Tugas Penyaluran Armada - LinggaAir')
@section('page-title', 'Daftar Tugas Penyaluran')

@section('content')
<div class="space-y-5">

    {{-- Header responsif untuk smartphone --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-200">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#00629B]">Mitra Penyalur &middot; {{ $penyalur->nama_penyalur ?? 'Armada' }}</span>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 mt-0.5">Daftar Tugas Penyaluran Air</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui status perjalanan secara berurutan dan unggah foto bukti penuangan air (BAST).</p>
        </div>

        <form method="GET" action="{{ route('penyalur.penugasan.index') }}" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-[#00629B]">
                <option value="">Semua Status</option>
                @foreach(['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    @if(!$penyalur)
        <div class="bg-white p-6 rounded-2xl border border-amber-200 text-xs text-amber-800">
            Profil lembaga penyalur belum terhubung ke akun ini.
        </div>
    @elseif($penugasanList->isEmpty())
        <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-xs text-slate-500">
            Belum ada tugas penyaluran air yang didisposisikan untuk <strong>{{ $penyalur->nama_penyalur }}</strong>.
        </div>
    @else
        {{-- Card layout mobile-first agar mudah diakses dari ponsel pintar --}}
        <div class="{{ $penugasanList->count() === 1 ? 'grid grid-cols-1 max-w-3xl mx-auto gap-5' : 'grid grid-cols-1 lg:grid-cols-2 gap-5' }}">
            @foreach($penugasanList as $tugas)
                @php
                    $desa = $tugas->permohonan->desa ?? null;
                    $nextStatus = $tugas->nextAllowedStatus();
                    $steps = ['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'];
                    $currentIdx = array_search($tugas->status, $steps, true);
                    $currentIdx = $currentIdx === false ? 0 : $currentIdx;
                    $badgeClass = match($tugas->status) {
                        'Dijadwalkan' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'Dalam Perjalanan' => 'bg-sky-50 text-sky-800 border-sky-200',
                        'Tiba di Lokasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                        'Selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                    <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <span class="font-mono font-bold text-xs text-[#00629B]">{{ $tugas->kode_penugasan }}</span>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5 mb-0">
                                Desa {{ $desa->nama_desa ?? '-' }}
                            </h2>
                            <span class="text-[11px] text-slate-500">Kec. {{ $desa->kecamatan ?? '-' }} &middot; Tiket {{ $tugas->permohonan->nomor_tiket ?? '-' }}</span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border shrink-0 {{ $badgeClass }}">
                            {{ $tugas->status }}
                        </span>
                    </div>

                    {{-- Mini Stepper Progres --}}
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach($steps as $idx => $stepLabel)
                            @php $done = $idx <= $currentIdx; @endphp
                            <div class="text-center">
                                <div class="h-1.5 rounded-full mb-1.5 {{ $done ? ($tugas->status === 'Selesai' ? 'bg-emerald-500' : 'bg-[#00629B]') : 'bg-slate-200' }}"></div>
                                <span class="block text-[10px] leading-tight {{ $done ? 'font-bold text-slate-800' : 'text-slate-400' }}">{{ $stepLabel }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Info Jadwal, Volume, Titik Drop, Kontak PJ --}}
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 space-y-2 text-xs">
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">Jadwal Distribusi:</span>
                            <span class="font-bold text-slate-800 text-right">{{ $tugas->tanggal_distribusi->translatedFormat('d M Y') }}, {{ $tugas->jam_distribusi }} WIB</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">Volume Air:</span>
                            <span class="font-bold text-[#00629B]">{{ number_format($tugas->volume_air_liter, 0, ',', '.') }} Liter</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">Titik Drop Air:</span>
                            <span class="font-semibold text-slate-800 text-right">{{ $desa->lokasi_drop_point ?? 'Halaman Balai Desa ' . ($desa->nama_desa ?? '') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">Kontak PJ Desa:</span>
                            <span class="font-bold text-slate-800 text-right">
                                {{ $desa->nama_pj ?? '-' }}
                                @if(!empty($desa->no_wa))
                                    &middot; <a href="tel:{{ $desa->no_wa }}" class="text-[#00629B] underline">{{ $desa->no_wa }}</a>
                                @endif
                            </span>
                        </div>
                        @if($tugas->armada_nopol || $tugas->nama_driver)
                            <div class="flex justify-between gap-2">
                                <span class="text-slate-500">Armada / Driver:</span>
                                <span class="font-bold text-slate-800 text-right">{{ $tugas->armada_nopol ?: '-' }} &middot; {{ $tugas->nama_driver ?: '-' }}</span>
                            </div>
                        @endif
                    </div>

                    @if($tugas->catatan_admin && trim($tugas->catatan_admin) !== '-')
                        <div class="text-xs bg-sky-50 border border-sky-200 text-sky-900 rounded-xl p-3">
                            <strong>Instruksi BPBD:</strong> {{ $tugas->catatan_admin }}
                        </div>
                    @endif

                    {{-- Update Status & Unggah Foto BAST (PBI-015) --}}
                    @if($nextStatus)
                        <form method="POST" action="{{ route('penyalur.penugasan.update-status', $tugas->id) }}" enctype="multipart/form-data" class="space-y-3 pt-2 border-t border-slate-100">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $nextStatus }}">

                            @if($nextStatus === 'Dalam Perjalanan')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">
                                            No. Polisi Armada <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" name="armada_nopol" required maxlength="20" value="{{ old('armada_nopol', $tugas->armada_nopol) }}" placeholder="Contoh: R 1234 AB" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">
                                            Nama Driver <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" name="nama_driver" required maxlength="100" value="{{ old('nama_driver', $tugas->nama_driver) }}" placeholder="Contoh: Slamet Riyadi" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]">
                                    </div>
                                </div>
                            @endif

                            @if($nextStatus === 'Selesai')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Foto Bukti Penuangan Air / BAST (JPG/PNG, maks 5MB) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="file" name="foto_bukti" accept="image/png,image/jpeg,image/jpg" required oninvalid="this.setCustomValidity('Unggah bukti penuangan air')" onchange="this.setCustomValidity('')" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-bold file:bg-slate-50">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Catatan Kendala Lapangan (Opsional)
                                    </label>
                                    <textarea name="catatan_kendala" rows="2" placeholder="Contoh: Jalan menuju tandon sempat sempit namun penyaluran lancar." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:border-[#00629B]"></textarea>
                                </div>
                            @endif

                            <button type="submit" class="w-full py-2.5 px-4 bg-[#00629B] hover:bg-[#004F7D] text-white text-xs font-bold rounded-xl transition">
                                @if($nextStatus === 'Dalam Perjalanan')
                                    Mulai Perjalanan (Dalam Perjalanan) →
                                @elseif($nextStatus === 'Tiba di Lokasi')
                                    Konfirmasi Tiba di Lokasi →
                                @else
                                    Unggah BAST &amp; Selesaikan Tugas
                                @endif
                            </button>
                        </form>
                    @else
                        <div class="pt-3 border-t border-slate-100 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-emerald-700">
                                    ✓ Penyaluran Selesai ({{ $tugas->buktiPenyaluran->count() }} bukti BAST)
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-[10px] font-bold text-slate-600">
                                    🔒 Terkunci (Tidak Dapat Diubah)
                                </span>
                            </div>

                            @foreach($tugas->buktiPenyaluran as $bukti)
                                <div class="grid grid-cols-1 sm:grid-cols-12 rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                                    <div class="sm:col-span-5 bg-slate-200">
                                        <img src="{{ asset('storage/' . $bukti->path_foto) }}" alt="Bukti BAST {{ $tugas->kode_penugasan }}" class="w-full h-36 sm:h-full object-cover">
                                    </div>
                                    <div class="sm:col-span-7 p-3.5 bg-white text-xs flex flex-col justify-between space-y-2">
                                        <div class="space-y-1">
                                            <div class="font-bold text-slate-900 truncate">{{ $bukti->nama_file ?? 'Foto Bukti BAST' }}</div>
                                            <div class="text-[11px] text-slate-500">Diunggah: {{ $bukti->waktu_unggah?->translatedFormat('d M Y, H:i') }} WIB</div>
                                            @if($bukti->catatan_kendala)
                                                <div class="mt-1.5 p-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
                                                    <strong>Catatan:</strong> {{ $bukti->catatan_kendala }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ asset('storage/' . $bukti->path_foto) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-bold transition">
                                                <span>Lihat Foto Penuh ↗</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $penugasanList->links() }}
        </div>
    @endif

</div>
@endsection
