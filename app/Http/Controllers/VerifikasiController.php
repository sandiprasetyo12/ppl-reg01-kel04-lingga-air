<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\KeputusanPermohonan;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\CekKelayakanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    /**
     * PBI-010: Menampilkan antrean pengajuan terurut skor prioritas AHP-SAW (DESC)
     * Sinkron F-02 -> F-04: Hanya menampilkan permohonan yang lolos skrining kelayakan (Skor >= 30.00)
     */
    public function index(Request $request)
    {
        $ambangWaspada = CekKelayakanService::AMBANG_WASPADA;

        // Bersihkan data permohonan berstatus 'Aman' (< 30.00) jika masih tersisa dari seeding lama
        // Sesuai aturan PBI-005 AC 2: Status Aman dicegat di F-02 dan TIDAK BISA mengajukan ke F-03/F-04
        Permohonan::where('skor_ahp_saw', '<', $ambangWaspada)->delete();

        // -------------------------------------------------------------
        // SINKRONISASI OTOMATIS: F-03 (Pengajuan Desa) -> F-04 (Antrean Verifikasi BPBD)
        // -------------------------------------------------------------
        if (\Illuminate\Support\Facades\Schema::hasTable('pengajuan')) {
            $pengajuanMasuk = Pengajuan::with(['desa', 'riwayatKelayakan', 'fotoKondisi', 'suratKepalaDesa'])
                ->where('status', '!=', 'Draf')
                ->get();

            foreach ($pengajuanMasuk as $p) {
                $nomorTiket = $p->nomor_tiket ?: ('LA-' . date('Ymd') . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT));
                if (empty($p->nomor_tiket)) {
                    $p->update(['nomor_tiket' => $nomorTiket]);
                }

                $existing = Permohonan::where('nomor_tiket', $nomorTiket)->first();

                if (!$existing) {
                    $desa = $p->desa;
                    $riwayat = $p->riwayatKelayakan;
                    $skor = $riwayat ? (float)$riwayat->skor : 75.00;
                    $statusKelayakan = $riwayat ? ucfirst(strtolower($riwayat->status)) : 'Kritis';
                    $jiwaRentan = ($desa->jumlah_balita ?? 0) + ($desa->jumlah_lansia ?? 0) + ($desa->jumlah_disabilitas ?? 0);

                    Permohonan::create([
                        'nomor_tiket' => $nomorTiket,
                        'kode_desa' => $p->kode_desa,
                        'status' => match($p->status) {
                            'Disetujui' => 'Disetujui',
                            'Ditolak' => 'Ditolak',
                            'Revisi' => 'Revisi',
                            'Selesai' => 'Selesai',
                            default => 'Menunggu Verifikasi',
                        },
                        'kk_terdampak' => $p->jumlah_kk ?? ($riwayat->kk_terdampak ?? 100),
                        'hari_tanpa_air' => $p->hari_tanpa_air ?? ($riwayat->hari_tanpa_air ?? 5),
                        'jarak_sumber_air' => $p->jarak_sumber_air ?? ($riwayat->jarak_sumber_meter ?? 1000),
                        'jiwa_rentan' => $jiwaRentan,
                        'kebutuhan_tangki' => $p->estimasiTangki() ?? 2,
                        'alasan_permohonan' => $p->alasan_pengajuan ?? 'Permohonan bantuan air bersih darurat kekeringan.',
                        'skor_ahp_saw' => $skor,
                        'status_kelayakan' => $statusKelayakan,
                        'rincian_kriteria' => [
                            'c1_rasio_kk' => round((float) ($riwayat->c1 ?? 0.50) * 100, 1),
                            'c2_proporsi_rentan' => round((float) ($riwayat->c2 ?? 0.15) * 100, 1),
                            'c3_hari_tanpa_air' => round((float) ($riwayat->c3 ?? 0.70) * 100, 1),
                            'c4_jarak_sumber' => round((float) ($riwayat->c4 ?? 0.50) * 100, 1),
                        ],
                        'surat_kades' => $p->suratKepalaDesa?->path_file,
                        'foto_lapangan' => $p->fotoKondisi->first()?->path_file,
                    ]);
                } else {
                    $this->syncBerkasFromPengajuan($existing, $p);
                }
            }
        }

        // Query antrean pengajuan diurutkan dari skor AHP-SAW tertinggi ke terendah
        // Memastikan hanya permohonan yang berkategori KRITIS & WASPADA (Skor >= 30.00) yang tampil di antrean verifikasi BPBD
        $query = Permohonan::with('desa')->where('skor_ahp_saw', '>=', $ambangWaspada);

        // Filter status jika ada
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default menampilkan yang butuh tindakan verifikasi
            $query->whereIn('status', ['Menunggu Verifikasi', 'Revisi']);
        }

        // Filter pencarian nama desa / nomor tiket
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                  ->orWhereHas('desa', function ($qDesa) use ($search) {
                      $qDesa->where('nama_desa', 'like', "%{$search}%")
                            ->orWhere('kecamatan', 'like', "%{$search}%");
                  });
            });
        }

        // KUNCI PBI-010: Terurut otomatis dari skor prioritas tertinggi ke terendah
        $antrean = $query->orderBy('skor_ahp_saw', 'desc')->get();

        // Kartu ringkasan metrik verifikasi (hanya menghitung yang lolos skrining >= 30.00)
        $ringkasan = [
            'total_pengajuan' => Permohonan::where('skor_ahp_saw', '>=', $ambangWaspada)->count(),
            'menunggu_verifikasi' => Permohonan::where('skor_ahp_saw', '>=', $ambangWaspada)->where('status', 'Menunggu Verifikasi')->count(),
            'disetujui' => Permohonan::where('skor_ahp_saw', '>=', $ambangWaspada)->where('status', 'Disetujui')->count(),
            'perlu_tindak_lanjut' => Permohonan::where('skor_ahp_saw', '>=', $ambangWaspada)->whereIn('status', ['Revisi', 'Ditolak'])->count(),
        ];

        return view('verifikasi.index', compact('antrean', 'ringkasan'));
    }

    /**
     * PBI-010: Menampilkan detail lengkap data permohonan
     */
    public function show($id)
    {
        $permohonan = Permohonan::with(['desa', 'keputusanPermohonans.user', 'penugasans'])
            ->where('skor_ahp_saw', '>=', CekKelayakanService::AMBANG_WASPADA)
            ->findOrFail($id);

        $pengajuanTerkait = null;
        if (\Illuminate\Support\Facades\Schema::hasTable('pengajuan') && $permohonan->nomor_tiket) {
            $pengajuanTerkait = Pengajuan::with(['suratKepalaDesa', 'fotoKondisi'])
                ->where('nomor_tiket', $permohonan->nomor_tiket)
                ->first();

            if ($pengajuanTerkait) {
                $this->syncBerkasFromPengajuan($permohonan, $pengajuanTerkait);
            }
        }

        return view('verifikasi.show', compact('permohonan', 'pengajuanTerkait'));
    }

    /**
     * Sinkronkan berkas lampiran terbaru (termasuk hasil revisi susulan dari desa di F-07)
     * agar detail verifikasi BPBD selalu menampilkan surat & foto lapangan terkini.
     */
    private function syncBerkasFromPengajuan(Permohonan $permohonan, Pengajuan $pengajuan): void
    {
        $updates = [];

        $latestSurat = $pengajuan->suratKepalaDesa?->path_file;
        if ($latestSurat && $latestSurat !== $permohonan->surat_kades) {
            $updates['surat_kades'] = $latestSurat;
        }

        $latestFoto = $pengajuan->fotoKondisi->last()?->path_file;
        if ($latestFoto && $latestFoto !== $permohonan->foto_lapangan) {
            $updates['foto_lapangan'] = $latestFoto;
        }

        if ($updates !== []) {
            $permohonan->update($updates);
        }
    }

    /**
     * PBI-011 & PBI-012: Memproses keputusan verifikasi (Disetujui, Ditolak, atau Revisi)
     * Beserta pencatatan riwayat audit trail log
     */
    public function prosesKeputusan(Request $request, $id)
    {
        $permohonan = Permohonan::with('desa')->findOrFail($id);

        // Cegah keputusan ulang jika permohonan sudah diputuskan (Disetujui, Ditolak, atau Revisi)
        if ($permohonan->status !== 'Menunggu Verifikasi') {
            return redirect()
                ->route('verifikasi.show', $permohonan->id)
                ->with('error', "Permohonan {$permohonan->nomor_tiket} sudah berstatus {$permohonan->status} dan tidak dapat diputuskan ulang.");
        }

        // Validasi input
        $request->validate([
            'status_keputusan' => 'required|in:Disetujui,Ditolak,Revisi',
            'catatan_alasan' => 'required_if:status_keputusan,Ditolak,Revisi|nullable|string|min:5',
            'volume_air_disetujui' => 'nullable|numeric|min:0',
        ], [
            'status_keputusan.required' => 'Status keputusan verifikasi harus ditentukan.',
            'status_keputusan.in' => 'Status keputusan tidak valid.',
            'catatan_alasan.required_if' => 'Catatan alasan wajib diisi jika keputusan berupa Penolakan atau Permintaan Revisi berkas!',
            'catatan_alasan.min' => 'Catatan alasan minimal 5 karakter agar memberikan kejelasan bagi pihak pemohon.',
            'volume_air_disetujui.numeric' => 'Volume air yang disetujui harus berupa angka numerik (liter).',
        ]);

        // Verifikator BPBD (fallback jika belum login dengan session)
        $userId = auth()->id()
            ?? User::where('username', 'admin_bpbd')->value('id')
            ?? User::where('role', 'bpbd')->value('id')
            ?? User::first()?->id;

        // Tentukan volume air disetujui (default: jumlah tangki * 5.000 liter standar tangki BPBD Purbalingga)
        $volumeAir = null;
        if ($request->status_keputusan === 'Disetujui') {
            $volumeAir = $request->filled('volume_air_disetujui') 
                ? (int) $request->volume_air_disetujui 
                : ($permohonan->kebutuhan_tangki * 5000);
        }

        // Tentukan catatan alasan default jika persetujuan tidak mengisi catatan
        $catatanAlasan = $request->catatan_alasan;
        if (empty($catatanAlasan) && $request->status_keputusan === 'Disetujui') {
            $catatanAlasan = 'Permohonan telah memenuhi indikator prioritas kedaruratan air bersih dan disetujui untuk pengiriman armada tangki.';
        }

        // Transaksi Database: Memastikan integritas data permohonan dan log audit
        DB::transaction(function () use ($permohonan, $request, $userId, $volumeAir, $catatanAlasan) {
            // 1. Simpan riwayat keputusan ke tabel audit trail (keputusan_permohonans)
            KeputusanPermohonan::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => $userId,
                'status_keputusan' => $request->status_keputusan,
                'volume_air_disetujui' => $volumeAir,
                'catatan_alasan' => $catatanAlasan,
            ]);

            // 2. Perbarui status permohonan utama
            $permohonan->update([
                'status' => $request->status_keputusan,
            ]);

            // 3. Sinkronkan status balik ke tabel pengajuan milik F-03 (Desa)
            if (\Illuminate\Support\Facades\Schema::hasTable('pengajuan')) {
                Pengajuan::where('nomor_tiket', $permohonan->nomor_tiket)->update([
                    'status' => $request->status_keputusan,
                ]);
            }
        });

        // Pesan notifikasi sesuai jenis keputusan
        $pesanNotifikasi = match ($request->status_keputusan) {
            'Disetujui' => "Keputusan DISETUJUI untuk tiket {$permohonan->nomor_tiket} (Desa {$permohonan->desa->nama_desa}). Alokasi pasokan air: " . number_format($volumeAir) . " Liter.",
            'Ditolak' => "Keputusan DITOLAK untuk tiket {$permohonan->nomor_tiket} (Desa {$permohonan->desa->nama_desa}). Alasan penolakan telah tercatat pada log audit.",
            'Revisi' => "Permintaan REVISI BERKAS telah dikirim untuk tiket {$permohonan->nomor_tiket} (Desa {$permohonan->desa->nama_desa}).",
        };

        return redirect()->route('verifikasi.show', $permohonan->id)->with('success', $pesanNotifikasi);
    }
}
