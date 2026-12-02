@extends('layouts.desa')

@section('title', 'Lacak Status Pengajuan | LinggaAir')

@section('content')
<div class="space-y-6 pb-16 md:pb-6">

    <!-- HEADER TITLE & INFO -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-[#EAECF0]">
        <div>
            <div class="eyebrow">Layanan Desa &middot; Monitoring Real-Time (F-07)</div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#101828] tracking-tight mt-0.5">
                Lacak Status Pengajuan Bantuan Air
            </h1>
            <p class="text-xs sm:text-sm text-[#475467] mt-1 max-w-2xl leading-relaxed">
                Pantau perkembangan verifikasi berkas oleh BPBD Kabupaten Purbalingga dan proses distribusi armada tangki air bersih ke desa Anda secara langsung.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
            <a href="{{ route('pengajuan.index') }}" class="h-9 px-3.5 bg-white border border-[#D0D5DD] hover:bg-[#F2F4F7] text-[#344054] text-xs font-semibold rounded-xl transition inline-flex items-center gap-2 shadow-xs">
                <svg class="w-4 h-4 text-[#667085] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Lihat Semua Riwayat &amp; Draf</span>
            </a>
            <a href="{{ route('pengajuan.create') }}" class="h-9 px-4 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1.5 shadow-xs">
                <svg class="w-3.5 h-3.5 text-current shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span>Buat Pengajuan Baru</span>
            </a>
        </div>
    </div>

    <!-- FLASH MESSAGES & NOTIFIKASI -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm flex items-start gap-3 shadow-xs">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
                <p class="font-bold text-emerald-950">Berhasil!</p>
                <p class="mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm flex items-start gap-3 shadow-xs">
            <i class="fa-solid fa-circle-exclamation text-rose-600 text-base mt-0.5 shrink-0" aria-hidden="true"></i>
            <div>
                <p class="font-bold text-rose-950">Perhatian:</p>
                <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-rose-800">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if ($selectedPengajuan)
        @php
            $status = $selectedPengajuan->status;
            // Tentukan step aktif (1 sampai 5)
            $step = match($status) {
                'Diajukan' => 1,
                'Dalam Telaah' => 2,
                'Revisi' => 2,
                'Ditolak' => 2,
                'Disetujui' => 3,
                'Dijadwalkan' => 3,
                'Dalam Pengiriman' => 4,
                'Selesai' => 5,
                default => 1,
            };

            $isRejected = ($status === 'Ditolak');
            $isRevision = ($status === 'Revisi');
            // Status Selesai ditetapkan saat penyalur merampungkan tugas; konfirmasi desa dicatat terpisah.
            $isDone = !is_null($selectedPengajuan->waktu_konfirmasi_desa);
        @endphp

        <!-- SWITCHER TIKET (JIKA ADA LEBIH DARI 1 TIKET) -->
        @if ($daftarTiket->count() > 1)
            <div class="bg-white border border-[#EAECF0] rounded-2xl p-3.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-[#344054]">Pilih Tiket untuk Dilacak:</span>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @foreach ($daftarTiket as $t)
                        <a 
                            href="{{ route('pengajuan.lacak', ['id' => $t->id]) }}" 
                            class="px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition flex items-center gap-1.5 {{ $selectedPengajuan->id === $t->id ? 'bg-[#00629B] text-white shadow-xs' : 'bg-[#F2F4F7] text-[#475467] hover:bg-[#E5E7EB]' }}"
                        >
                            <span>{{ $t->nomor_tiket }}</span>
                            <span class="text-[10px] opacity-80">({{ $t->status }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- KARTU STATUS UTAMA & TIMELINE TRACKING (PBI-019) -->
        <div class="bg-white border border-[#EAECF0] rounded-2xl p-6 sm:p-8 shadow-xs space-y-8">
            
            <!-- HEADER KARTU TIKET -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#EAECF0]">
                <div class="space-y-1">
                    <div class="flex items-center gap-3">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#101828] font-mono tracking-tight">
                            {{ $selectedPengajuan->nomor_tiket }}
                        </h2>
                        @php
                            $badge = match($status) {
                                'Diajukan' => 'status-waspada',
                                'Dalam Telaah' => 'status-waspada',
                                'Revisi' => 'status-waspada',
                                'Disetujui' => 'status-aman',
                                'Dijadwalkan' => 'status-aman',
                                'Selesai' => 'status-aman',
                                'Ditolak' => 'status-kritis',
                                default => 'status-draf',
                            };
                        @endphp
                        <span class="status-badge {{ $badge }} text-xs py-1 px-3">
                            {{ $status === 'Diajukan' ? 'Menunggu Verifikasi BPBD' : $status }}
                        </span>
                    </div>
                    <p class="text-xs text-[#667085]">
                        Desa {{ $desa->nama_desa }}, Kec. {{ $desa->kecamatan }} &middot; 
                        Diajukan pada: <span class="font-medium text-[#344054]">{{ $selectedPengajuan->tanggal_pengajuan ? $selectedPengajuan->tanggal_pengajuan->translatedFormat('d F Y, H:i') : $selectedPengajuan->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('pengajuan.show', $selectedPengajuan->id) }}" class="h-9 px-4 bg-white border border-[#EAECF0] hover:bg-[#F8FAFC] active:bg-[#EAECF0] text-[#344054] text-xs font-semibold rounded-xl transition inline-flex items-center gap-2 shadow-xs">
                        <svg class="w-4 h-4 text-[#667085]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Buka Detail Berkas</span>
                    </a>
                </div>
            </div>

            <!-- VISUAL 5-STEP TRACKER (PBI-019) -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#667085]">
                    Linimasa Progres Penanganan Bantuan Air (PBI-019)
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 relative">
                    
                    <!-- STEP 1: Pengajuan Masuk -->
                    <div class="p-4 rounded-xl border {{ $step >= 1 ? 'border-[#A6F4C5] bg-[#F6FEF9]' : 'border-[#EAECF0] bg-[#F8FAFC]' }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 rounded-full {{ $step >= 1 ? 'bg-[#027A48] text-white' : 'bg-[#E4E7EC] text-[#667085]' }} font-bold text-xs flex items-center justify-center">
                                ✓
                            </span>
                            <span class="text-[10px] font-bold text-[#027A48] uppercase tracking-wider">Tahap 1</span>
                        </div>
                        <h4 class="text-xs font-bold text-[#101828]">Pengajuan Terkirim</h4>
                        <p class="text-[11px] text-[#475467] leading-relaxed">
                            Berkas permohonan tercatat di antrean sistem BPBD.
                        </p>
                        <span class="text-[10px] text-[#667085] block pt-1 border-t border-[#EAECF0]">
                            {{ $selectedPengajuan->tanggal_pengajuan ? $selectedPengajuan->tanggal_pengajuan->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>

                    <!-- STEP 2: Verifikasi BPBD -->
                    <div class="p-4 rounded-xl border {{ $isRejected ? 'border-[#FECDCA] bg-[#FEF3F2]' : ($isRevision ? 'border-amber-300 bg-amber-50' : ($step >= 2 ? ($step > 2 ? 'border-[#A6F4C5] bg-[#F6FEF9]' : 'border-[#BAE3F5] bg-[#EBF5FB]') : 'border-[#EAECF0] bg-[#F8FAFC]')) }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 rounded-full {{ $isRejected ? 'bg-[#B42318] text-white' : ($isRevision ? 'bg-amber-600 text-white' : ($step > 2 ? 'bg-[#027A48] text-white' : ($step === 2 ? 'bg-[#00629B] text-white ring-4 ring-[#BAE3F5]' : 'bg-[#E4E7EC] text-[#667085]'))) }} font-bold text-xs flex items-center justify-center">
                                {{ $isRejected ? '✕' : ($isRevision ? '!' : ($step > 2 ? '✓' : '2')) }}
                            </span>
                            <span class="text-[10px] font-bold {{ $isRejected ? 'text-[#B42318]' : ($isRevision ? 'text-amber-800' : ($step >= 2 ? 'text-[#00629B]' : 'text-[#667085]')) }} uppercase tracking-wider">Tahap 2</span>
                        </div>
                        <h4 class="text-xs font-bold text-[#101828]">
                            {{ $isRejected ? 'Verifikasi Ditolak' : ($isRevision ? 'Perlu Revisi Berkas' : 'Verifikasi BPBD') }}
                        </h4>
                        <p class="text-[11px] text-[#475467] leading-relaxed">
                            @if ($isRejected)
                                Permohonan ditolak oleh BPBD. Periksa catatan alasan di bawah.
                            @elseif ($isRevision)
                                Petugas meminta perbaikan dokumen persyaratan.
                            @elseif ($step === 2)
                                Sedang ditelaah dan diverifikasi oleh verifikator BPBD.
                            @elseif ($step > 2)
                                Berkas telah diverifikasi dan disetujui BPBD.
                            @else
                                Menunggu giliran telaah petugas.
                            @endif
                        </p>
                        @if ($keputusanTerakhir)
                            <span class="text-[10px] text-[#667085] block pt-1 border-t border-[#EAECF0]">
                                Keputusan: {{ $keputusanTerakhir->created_at->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    </div>

                    <!-- STEP 3: Penugasan Penyalur -->
                    <div class="p-4 rounded-xl border {{ $step >= 3 ? ($step > 3 ? 'border-[#A6F4C5] bg-[#F6FEF9]' : 'border-[#BAE3F5] bg-[#EBF5FB]') : 'border-[#EAECF0] bg-[#F8FAFC]' }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 rounded-full {{ $step > 3 ? 'bg-[#027A48] text-white' : ($step === 3 ? 'bg-[#00629B] text-white ring-4 ring-[#BAE3F5]' : 'bg-[#E4E7EC] text-[#667085]') }} font-bold text-xs flex items-center justify-center">
                                {{ $step > 3 ? '✓' : '3' }}
                            </span>
                            <span class="text-[10px] font-bold {{ $step >= 3 ? 'text-[#00629B]' : 'text-[#667085]' }} uppercase tracking-wider">Tahap 3</span>
                        </div>
                        <h4 class="text-xs font-bold text-[#101828]">Penugasan Penyalur</h4>
                        <p class="text-[11px] text-[#475467] leading-relaxed">
                            @if ($penyaluran && $penyaluran->penyalur)
                                Didisposisikan ke {{ $penyaluran->penyalur->nama_lembaga }}.
                            @elseif ($step >= 3)
                                BPBD menjadwalkan alokasi armada tangki mitra.
                            @else
                                Menunggu persetujuan verifikasi.
                            @endif
                        </p>
                        @if ($penyaluran)
                            <span class="text-[10px] text-[#667085] block pt-1 border-t border-[#EAECF0]">
                                Jadwal: {{ $penyaluran->tanggal_penyaluran ? $penyaluran->tanggal_penyaluran->format('d/m/Y') : '-' }}
                            </span>
                        @endif
                    </div>

                    <!-- STEP 4: Distribusi Air -->
                    <div class="p-4 rounded-xl border {{ $step >= 4 ? ($step > 4 ? 'border-[#A6F4C5] bg-[#F6FEF9]' : 'border-[#BAE3F5] bg-[#EBF5FB]') : 'border-[#EAECF0] bg-[#F8FAFC]' }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 rounded-full {{ $step > 4 ? 'bg-[#027A48] text-white' : ($step === 4 ? 'bg-[#00629B] text-white ring-4 ring-[#BAE3F5]' : 'bg-[#E4E7EC] text-[#667085]') }} font-bold text-xs flex items-center justify-center">
                                {{ $step > 4 ? '✓' : '4' }}
                            </span>
                            <span class="text-[10px] font-bold {{ $step >= 4 ? 'text-[#00629B]' : 'text-[#667085]' }} uppercase tracking-wider">Tahap 4</span>
                        </div>
                        <h4 class="text-xs font-bold text-[#101828]">Distribusi ke Titik Drop</h4>
                        <p class="text-[11px] text-[#475467] leading-relaxed">
                            @if ($hasBuktiPenuangan)
                                Air telah dituangkan ke tandon warga oleh armada.
                            @elseif ($step >= 4)
                                Truk tangki dalam perjalanan menuju titik tandon desa.
                            @else
                                Tahapan logistik armada tangki.
                            @endif
                        </p>
                        @if ($penyaluran && $penyaluran->armada_nopol)
                            <span class="text-[10px] text-[#667085] block pt-1 border-t border-[#EAECF0]">
                                Nopol: {{ $penyaluran->armada_nopol }}
                            </span>
                        @endif
                    </div>

                    <!-- STEP 5: Selesai -->
                    <div class="p-4 rounded-xl border {{ $step === 5 ? 'border-[#A6F4C5] bg-[#F6FEF9]' : 'border-[#EAECF0] bg-[#F8FAFC]' }} space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 rounded-full {{ $step === 5 ? 'bg-[#027A48] text-white' : 'bg-[#E4E7EC] text-[#667085]' }} font-bold text-xs flex items-center justify-center">
                                {{ $step === 5 ? '✓' : '5' }}
                            </span>
                            <span class="text-[10px] font-bold {{ $step === 5 ? 'text-[#027A48]' : 'text-[#667085]' }} uppercase tracking-wider">Tahap 5</span>
                        </div>
                        <h4 class="text-xs font-bold text-[#101828]">Penyaluran Selesai</h4>
                        <p class="text-[11px] text-[#475467] leading-relaxed">
                            @if ($step === 5)
                                Penerimaan air telah dikonfirmasi tuntas oleh perangkat desa.
                            @else
                                Penutupan tiket bantuan air.
                            @endif
                        </p>
                        @if ($selectedPengajuan->waktu_konfirmasi_desa)
                            <span class="text-[10px] text-[#667085] block pt-1 border-t border-[#EAECF0]">
                                Selesai: {{ $selectedPengajuan->waktu_konfirmasi_desa->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    </div>

                </div>
            </div>

            <!-- AUDIT TRAIL: CATATAN RESMI TELAAH BPBD (PBI-019 AC 2) -->
            @if ($keputusanTerakhir)
                <div class="p-4 sm:p-5 rounded-2xl border {{ $isRejected ? 'border-rose-200 bg-rose-50/70' : ($isRevision ? 'border-amber-300 bg-amber-50/80' : 'border-sky-200 bg-sky-50/60') }} space-y-2">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider {{ $isRejected ? 'text-rose-900' : ($isRevision ? 'text-amber-950' : 'text-sky-950') }} flex items-center gap-1.5">
                            <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                            <span>Catatan Resmi Verifikator BPBD Purbalingga (Audit Trail)</span>
                        </span>
                        <span class="text-[11px] text-[#667085]">
                            {{ $keputusanTerakhir->created_at->translatedFormat('d F Y, H:i') }} WIB
                        </span>
                    </div>

                    <p class="text-xs sm:text-sm text-[#101828] font-medium leading-relaxed bg-white/80 p-3 rounded-xl border border-white/60">
                        "{{ $keputusanTerakhir->catatan_alasan }}"
                    </p>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-[#475467] pt-1">
                        <div>
                            <span>Petugas Verifikator: </span>
                            <strong class="text-[#101828]">{{ $keputusanTerakhir->user?->name ?? 'Admin BPBD Purbalingga' }}</strong>
                        </div>
                        @if ($keputusanTerakhir->volume_air_disetujui)
                            <div>
                                <span>Volume Air Disetujui: </span>
                                <strong class="text-[#00629B]">{{ number_format($keputusanTerakhir->volume_air_disetujui, 0, ',', '.') }} Liter</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- FORMULIR TANGGAPAN REVISI (PBI-020 AC 1 & 2) -->
            @if ($isRevision)
                <div class="p-5 sm:p-6 rounded-2xl border-2 border-amber-300 bg-amber-50/50 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm font-bold shrink-0">
                            !
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-amber-950">
                                Permohonan Memerlukan Tanggapan Revisi (PBI-020)
                            </h3>
                            <p class="text-xs text-amber-800 mt-0.5">
                                Silakan tanggapi catatan verifikator di atas dan unggah dokumen perbaikan susulan. Setelah dikirim, status permohonan akan otomatis kembali ke antrean verifikasi BPBD untuk ditelaah ulang.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('pengajuan.tanggapi-revisi', $selectedPengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-4 sm:p-5 rounded-xl border border-amber-200">
                        @csrf
                        <div>
                            <label for="catatan_tanggapan" class="block text-xs font-bold text-[#344054] mb-1">
                                Penjelasan Tanggapan &amp; Klarifikasi Revisi <span class="text-rose-500">*</span>
                            </label>
                            <textarea 
                                name="catatan_tanggapan" 
                                id="catatan_tanggapan" 
                                rows="3" 
                                required
                                class="w-full p-3 rounded-lg border border-[#D0D5DD] focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 outline-none text-xs text-[#101828] placeholder-[#98A2B3]"
                                placeholder="Contoh: Kami telah memperbarui surat pengantar bertanda tangan Kepala Desa dan melampirkan foto kondisi tandon RT 03..."
                            >{{ old('catatan_tanggapan') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="surat_kepala_desa" class="block text-xs font-bold text-[#344054] mb-1">
                                    Unggah Surat Kades Perbaikan (Opsional)
                                </label>
                                <input 
                                    type="file" 
                                    name="surat_kepala_desa" 
                                    id="surat_kepala_desa" 
                                    accept="application/pdf, image/png, image/jpeg, image/jpg"
                                    class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-bold file:bg-slate-50 hover:file:bg-slate-100"
                                >
                                <p class="text-[10px] text-[#667085] mt-1">Format PDF/JPG/PNG (Maks 5 MB).</p>
                            </div>

                            <div>
                                <label for="foto_lapangan" class="block text-xs font-bold text-[#344054] mb-1">
                                    Unggah Foto Kondisi Tambahan (Opsional)
                                </label>
                                <input 
                                    type="file" 
                                    name="foto_lapangan[]" 
                                    id="foto_lapangan" 
                                    multiple 
                                    accept="image/png, image/jpeg, image/jpg"
                                    class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-bold file:bg-slate-50 hover:file:bg-slate-100"
                                >
                                <p class="text-[10px] text-[#667085] mt-1">Maksimal 3 foto JPG/PNG (Maks 5 MB per foto).</p>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="h-10 px-5 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-2 shadow-xs">
                                <i class="fa-solid fa-paper-plane text-xs" aria-hidden="true"></i>
                                <span>Kirim Tanggapan Revisi ke Antrean BPBD</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- RIWAYAT TANGGAPAN REVISI SEBELUMNYA JIKA SUDAH PERNAH DIKIRIM -->
            @if ($selectedPengajuan->catatan_revisi_desa)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-1 text-xs">
                    <span class="font-bold text-[#344054] block">Tanggapan Revisi Terakhir oleh Desa:</span>
                    <p class="text-[#475467] leading-relaxed">"{{ $selectedPengajuan->catatan_revisi_desa }}"</p>
                    <span class="text-[10px] text-[#667085] block">
                        Dikirim pada: {{ $selectedPengajuan->waktu_revisi_desa ? $selectedPengajuan->waktu_revisi_desa->translatedFormat('d F Y, H:i') : '-' }} WIB
                    </span>
                </div>
            @endif

            <!-- PANEL KONFIRMASI PENERIMAAN AIR (PBI-021 AC 1 & 2) -->
            <div class="pt-6 border-t border-[#EAECF0] space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#667085] flex items-center gap-1.5">
                        <i class="fa-solid fa-truck-droplet text-[#00629B]" aria-hidden="true"></i>
                        <span>Konfirmasi Penerimaan Bantuan Air oleh Perangkat Desa (PBI-021)</span>
                    </h3>
                    @if ($isDone)
                        <span class="status-badge status-aman text-xs py-0.5 px-2.5">
                            ✓ Telah Dikonfirmasi Tuntas
                        </span>
                    @endif
                </div>

                @if ($isDone)
                    <!-- STATUS SELESAI -->
                    <div class="p-4 sm:p-5 rounded-2xl border border-emerald-200 bg-emerald-50/70 space-y-2">
                        <div class="flex items-center gap-2 text-emerald-950 font-bold text-xs sm:text-sm">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-base" aria-hidden="true"></i>
                            <span>Penerimaan Air Bersih Telah Dikonfirmasi Tuntas Selesai</span>
                        </div>
                        <p class="text-xs text-emerald-800 leading-relaxed">
                            Status volume yang dikonfirmasi: 
                            <strong class="uppercase text-emerald-950">Volume {{ $selectedPengajuan->konfirmasi_volume ?? 'Sesuai' }}</strong>.
                            @if ($selectedPengajuan->catatan_konfirmasi_desa)
                                <br>Catatan desa: "{{ $selectedPengajuan->catatan_konfirmasi_desa }}"
                            @endif
                        </p>
                        <span class="text-[11px] text-emerald-700 block">
                            Waktu konfirmasi: {{ $selectedPengajuan->waktu_konfirmasi_desa ? $selectedPengajuan->waktu_konfirmasi_desa->translatedFormat('d F Y, H:i') : '-' }} WIB
                        </span>
                    </div>

                @else
                    <!-- FORM / STATUS MENUNGGU BUKTI PENUANGAN -->
                    @if ($hasBuktiPenuangan)
                        <!-- Mitra SUDAH upload foto bukti penuangan: Form konfirmasi AKTIF -->
                        <div class="p-5 sm:p-6 rounded-2xl border border-sky-200 bg-sky-50/50 space-y-4">
                            <div class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#00629B] text-white flex items-center justify-center text-sm font-bold shrink-0">
                                    ✓
                                </span>
                                <div>
                                    <h4 class="text-sm font-bold text-[#101828]">
                                        Mitra Penyalur Telah Mengunggah Bukti Penuangan Air
                                    </h4>
                                    <p class="text-xs text-[#475467] mt-0.5">
                                        Armada telah tiba di lokasi drop point tandon desa. Silakan periksa volume air dan lakukan konfirmasi penerimaan di bawah ini.
                                    </p>
                                </div>
                            </div>

                            <!-- Foto Bukti Penuangan Penyalur -->
                            @if ($penyaluran && $penyaluran->foto_bukti)
                                <div class="bg-white p-3 rounded-xl border border-sky-200 inline-flex items-center gap-3">
                                    <img src="{{ Storage::url($penyaluran->foto_bukti) }}" alt="Bukti Penuangan Air" class="w-16 h-16 rounded-lg object-cover border border-[#EAECF0]">
                                    <div class="text-xs">
                                        <p class="font-bold text-[#101828]">Foto Berita Acara Penuangan Air (BAST)</p>
                                        <p class="text-[11px] text-[#667085] mt-0.5">Driver: {{ $penyaluran->nama_driver ?: '-' }} &middot; Nopol: {{ $penyaluran->armada_nopol ?: '-' }}</p>
                                        <a href="{{ Storage::url($penyaluran->foto_bukti) }}" target="_blank" class="text-[#00629B] font-bold hover:underline inline-flex items-center gap-1 mt-1 text-[11px]">
                                            <span>Buka Foto Penuh ↗</span>
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Form Konfirmasi Penerimaan -->
                            <form action="{{ route('pengajuan.konfirmasi', $selectedPengajuan->id) }}" method="POST" class="space-y-4 bg-white p-4 sm:p-5 rounded-xl border border-sky-200">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-[#344054] mb-2">
                                        Kesesuaian Volume Air yang Diterima <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <label class="flex items-center gap-3 p-3 rounded-xl border border-[#D0D5DD] hover:border-[#00629B] hover:bg-[#EBF5FB]/30 cursor-pointer transition">
                                            <input type="radio" name="konfirmasi_volume" value="sesuai" checked class="w-4 h-4 text-[#00629B] focus:ring-[#00629B]">
                                            <div class="text-xs">
                                                <strong class="text-[#101828] block">Volume Air Sesuai</strong>
                                                <span class="text-[#667085] text-[11px]">Kapasitas kuota terpenuhi 100% di tandon warga</span>
                                            </div>
                                        </label>

                                        <label class="flex items-center gap-3 p-3 rounded-xl border border-[#D0D5DD] hover:border-amber-500 hover:bg-amber-50/30 cursor-pointer transition">
                                            <input type="radio" name="konfirmasi_volume" value="kurang" class="w-4 h-4 text-[#00629B] focus:ring-[#00629B]">
                                            <div class="text-xs">
                                                <strong class="text-[#101828] block">Volume Air Kurang</strong>
                                                <span class="text-[#667085] text-[11px]">Kuantitas air kurang dari penetapan kuota tangki</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="nama_penerima" class="block text-xs font-bold text-[#344054] mb-1">
                                            Nama Perangkat Desa Penerima
                                        </label>
                                        <input 
                                            type="text" 
                                            name="nama_penerima" 
                                            id="nama_penerima" 
                                            value="{{ old('nama_penerima', $desa->nama_pj_darurat) }}" 
                                            class="w-full h-10 px-3.5 rounded-lg border border-[#D0D5DD] focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 outline-none text-xs text-[#101828]"
                                        >
                                    </div>

                                    <div>
                                        <label for="catatan_konfirmasi" class="block text-xs font-bold text-[#344054] mb-1">
                                            Catatan Tambahan Penerimaan (Opsional)
                                        </label>
                                        <input 
                                            type="text" 
                                            name="catatan_konfirmasi" 
                                            id="catatan_konfirmasi" 
                                            value="{{ old('catatan_konfirmasi') }}" 
                                            placeholder="Contoh: Air jernih, tandon RT 02 terisi penuh lancar." 
                                            class="w-full h-10 px-3.5 rounded-lg border border-[#D0D5DD] focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 outline-none text-xs text-[#101828]"
                                        >
                                    </div>
                                </div>

                                <div class="pt-2 flex justify-end">
                                    <button type="submit" class="h-10 px-5 bg-[#027A48] hover:bg-[#026038] text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-2 shadow-xs cursor-pointer">
                                        <i class="fa-solid fa-check text-xs" aria-hidden="true"></i>
                                        <span>Konfirmasi Penerimaan Air Selesai</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                    @else
                        <!-- Mitra BELUM upload bukti penuangan: Tombol TERKUNCI (PBI-021 AC 2) -->
                        <div class="p-4 sm:p-5 rounded-2xl border border-[#EAECF0] bg-[#F8FAFC] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#E4E7EC] text-[#667085] flex items-center justify-center text-sm shrink-0">
                                    🔒
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold text-[#344054]">
                                        Konfirmasi Penerimaan Belum Terbuka (Terkunci)
                                    </h4>
                                    <p class="text-xs text-[#667085] mt-0.5">
                                        Sesuai SOP, tombol konfirmasi penerimaan hanya dapat diakses setelah mitra penyalur (PMI/PAM) tiba di lokasi dan mengunggah foto bukti penuangan air (BAST).
                                    </p>
                                </div>
                            </div>

                            <button 
                                type="button" 
                                disabled 
                                title="Tombol konfirmasi penerimaan hanya dapat diakses setelah penyalur berhasil mengunggah foto bukti penuangan air"
                                class="h-10 px-5 bg-[#D0D5DD] text-[#667085] text-xs font-bold rounded-xl opacity-60 cursor-not-allowed shrink-0 inline-flex items-center gap-2"
                            >
                                <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
                                <span>Konfirmasi Penerimaan</span>
                            </button>
                        </div>
                    @endif
                @endif
            </div>

            <!-- DETAIL INFORMASI DROP AIR & LOGISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-[#EAECF0]">
                
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#EAECF0] space-y-1">
                    <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Kebutuhan &amp; Alokasi Air</span>
                    <p class="text-base font-bold text-[#101828] font-mono">
                        {{ number_format($selectedPengajuan->estimasiLiter(), 0, ',', '.') }} Liter
                    </p>
                    <span class="text-xs text-[#00629B] font-semibold block">
                        &plusmn; {{ $selectedPengajuan->estimasiTangki() }} Truk Tangki (Kapasitas 5.000 L)
                    </span>
                    <span class="text-[11px] text-[#667085] block">
                        Untuk {{ $selectedPengajuan->jumlah_kk }} KK ({{ $selectedPengajuan->hari_tanpa_air }} hari tanpa air)
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#EAECF0] space-y-1">
                    <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Titik Drop &amp; Koordinat</span>
                    <p class="text-sm font-semibold text-[#101828] line-clamp-2">
                        {{ $selectedPengajuan->lokasi_pengantaran ?: ($desa->titik_drop_air ?: 'Tandon Penampungan Utama Desa') }}
                    </p>
                    <span class="text-[11px] text-[#667085] block">
                        Jarak dari sumber air normal: {{ number_format($selectedPengajuan->jarak_sumber_air, 0, ',', '.') }} meter
                    </span>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#EAECF0] space-y-1">
                    <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wider block">Kontak Penanggung Jawab Desa</span>
                    <p class="text-sm font-semibold text-[#101828]">
                        {{ $desa->nama_pj_darurat ?: 'Perwakilan Desa ' . $desa->nama_desa }}
                    </p>
                    @if ($desa->no_wa_darurat)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $desa->no_wa_darurat) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-[#027A48] font-bold hover:underline">
                            <span>WhatsApp: {{ $desa->no_wa_darurat }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        </a>
                    @else
                        <span class="text-xs text-[#667085]">Nomor kontak belum dicantumkan</span>
                    @endif
                </div>

            </div>

        </div>

    @else
        <!-- EMPTY STATE: JIKA BELUM ADA PENGAJUAN -->
        <div class="bg-white border border-[#EAECF0] rounded-2xl p-8 sm:p-12 text-center max-w-xl mx-auto space-y-4 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-[#EBF5FB] text-[#00629B] border border-[#BAE3F5] flex items-center justify-center mx-auto text-2xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
            </div>
            
            <div class="space-y-1">
                <h2 class="text-lg font-bold text-[#101828]">Belum Ada Pengajuan Bantuan yang Berjalan</h2>
                <p class="text-xs sm:text-sm text-[#475467] leading-relaxed">
                    Desa Anda saat ini belum memiliki tiket permohonan bantuan air bersih yang sedang diproses oleh BPBD Kabupaten Purbalingga.
                </p>
            </div>

            <div class="pt-3 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('cek-kelayakan.index') }}" class="h-9 px-4 bg-white border border-[#D0D5DD] hover:bg-[#F2F4F7] text-[#344054] text-xs font-semibold rounded-xl transition inline-flex items-center gap-2 shadow-xs">
                    <svg class="w-3.5 h-3.5 text-current" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 3h.008v.008H8.25v-.008zm0 3h.008v.008H8.25v-.008zm3.75-6h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm3.75-6h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                    </svg>
                    <span>Cek Kelayakan Mandiri</span>
                </a>
                <a href="{{ route('pengajuan.create') }}" class="h-9 px-4 bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white text-xs font-bold rounded-xl transition inline-flex items-center gap-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5 text-current" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Ajukan Bantuan Air Sekarang</span>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
