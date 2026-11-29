<?php

namespace App\Http\Controllers;

use App\Models\BerkasPengajuan;
use App\Models\Desa;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use App\Models\Permohonan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * PBI-019: Menampilkan linimasa status tiket permohonan secara real-time
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $desa = null;

        if ($user && $user->role === 'desa' && $user->desa) {
            $desa = $user->desa;
        }

        // Jika tidak ada user login atau akun desa, cari berdasarkan session atau default desa
        if (!$desa) {
            $sessionKode = session('active_desa_kode');
            if ($sessionKode) {
                $desa = Desa::where('kode_desa', $sessionKode)->first();
            }
        }

        if (!$desa) {
            $desa = Desa::where('nama_desa', 'like', '%Serang%')->first() ?: Desa::first();
        }

        // Ambil daftar seluruh tiket desa (bukan draf)
        $daftarTiket = collect();
        if ($desa) {
            $daftarTiket = Pengajuan::where('kode_desa', $desa->kode_desa)
                ->where('status', '!=', 'Draf')
                ->whereNotNull('nomor_tiket')
                ->latest()
                ->get();
        }

        // Tentukan tiket terpilih (prioritas: query param ?id, query param ?nomor_tiket, tiket aktif, atau tiket pertama)
        $selectedPengajuan = null;
        if ($request->filled('id')) {
            $selectedPengajuan = Pengajuan::where('kode_desa', $desa?->kode_desa)
                ->where('status', '!=', 'Draf')
                ->find($request->query('id'));
        }

        if (!$selectedPengajuan && $request->filled('nomor_tiket')) {
            $selectedPengajuan = Pengajuan::where('nomor_tiket', $request->query('nomor_tiket'))
                ->where('status', '!=', 'Draf')
                ->first();
            if ($selectedPengajuan && $selectedPengajuan->desa) {
                $desa = $selectedPengajuan->desa;
            }
        }

        if (!$selectedPengajuan && $desa) {
            $selectedPengajuan = $desa->activeTicket() ?: $daftarTiket->first();
        }

        // Eager load data relasi pendukung
        if ($selectedPengajuan) {
            $selectedPengajuan->load([
                'desa',
                'riwayatKelayakan',
                'berkas',
                'permohonan.keputusanPermohonans.user',
            ]);
        }

        // Data penyaluran mitra jika sudah ada disposisi tugas
        $penyaluran = null;
        $hasBuktiPenuangan = false;
        if ($selectedPengajuan && Schema::hasTable('penyalurans')) {
            $penyaluran = Penyaluran::where('nomor_tiket', $selectedPengajuan->nomor_tiket)
                ->with('penyalur')
                ->first();
            $hasBuktiPenuangan = $penyaluran && !empty($penyaluran->foto_bukti);
        }

        // Ambil keputusan telaah BPBD terakhir jika ada
        $keputusanTerakhir = null;
        if ($selectedPengajuan?->permohonan) {
            $keputusanTerakhir = $selectedPengajuan->permohonan->keputusanPermohonans->first();
        }

        return view('pengajuan.lacak', compact(
            'desa',
            'daftarTiket',
            'selectedPengajuan',
            'penyaluran',
            'hasBuktiPenuangan',
            'keputusanTerakhir'
        ));
    }

    /**
     * PBI-020: Menanggapi catatan revisi dan mengunggah berkas perbaikan susulan
     */
    public function tanggapiRevisi(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'desa' || $user->desa?->kode_desa !== $pengajuan->kode_desa) {
            abort(403, 'Anda tidak memiliki hak akses untuk menanggapi revisi tiket ini.');
        }

        if ($pengajuan->status !== 'Revisi') {
            return back()->withErrors([
                'revisi' => 'Tiket permohonan ini tidak sedang berstatus Revisi.',
            ]);
        }

        $validated = $request->validate([
            'catatan_tanggapan' => ['required', 'string', 'min:5', 'max:2000'],
            'surat_kepala_desa' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'foto_lapangan' => ['nullable', 'array', 'max:3'],
            'foto_lapangan.*' => ['file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'catatan_tanggapan.required' => 'Catatan tanggapan dan penjelasan perbaikan wajib diisi.',
            'catatan_tanggapan.min' => 'Catatan penjelasan perbaikan minimal 5 karakter.',
            'surat_kepala_desa.mimes' => 'Format surat pengantar harus berupa PDF, JPG, atau PNG.',
            'surat_kepala_desa.max' => 'Ukuran berkas surat maksimal 5 MB.',
            'foto_lapangan.*.mimes' => 'Foto bukti kondisi lapangan harus berformat JPG atau PNG.',
            'foto_lapangan.*.max' => 'Ukuran foto bukti maksimal 5 MB.',
        ]);

        // Simpan surat perbaikan susulan jika diunggah
        if ($request->hasFile('surat_kepala_desa')) {
            if ($pengajuan->suratKepalaDesa) {
                Storage::disk('public')->delete($pengajuan->suratKepalaDesa->path_file);
                $pengajuan->suratKepalaDesa->delete();
            }

            $surat = $request->file('surat_kepala_desa');
            $path = $surat->store('pengajuan/surat', 'public');
            BerkasPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'jenis_berkas' => 'surat_kepala_desa',
                'nama_file' => $surat->getClientOriginalName(),
                'path_file' => $path,
                'mime_type' => $surat->getMimeType() ?: 'application/pdf',
                'ukuran_file' => $surat->getSize(),
                'keterangan' => 'Surat Pengantar Perbaikan Susulan',
            ]);
        }

        // Simpan foto kondisi tambahan jika diunggah
        if ($request->hasFile('foto_lapangan')) {
            $currentCount = $pengajuan->fotoKondisi()->count();
            foreach ($request->file('foto_lapangan') as $foto) {
                if ($currentCount >= 3) break;
                $path = $foto->store('pengajuan/foto', 'public');
                BerkasPengajuan::create([
                    'pengajuan_id' => $pengajuan->id,
                    'jenis_berkas' => 'foto_kondisi',
                    'nama_file' => $foto->getClientOriginalName(),
                    'path_file' => $path,
                    'mime_type' => $foto->getMimeType() ?: 'image/jpeg',
                    'ukuran_file' => $foto->getSize(),
                    'keterangan' => 'Foto bukti kondisi lapangan susulan',
                ]);
                $currentCount++;
            }
        }

        // Kembalikan status tiket ke 'Diajukan' agar masuk kembali ke antrean verifikasi BPBD
        $pengajuan->update([
            'status' => 'Diajukan',
            'catatan_revisi_desa' => $validated['catatan_tanggapan'],
            'waktu_revisi_desa' => now(),
        ]);

        // Sinkronkan status permohonan verifikasi BPBD (F-04)
        if (Schema::hasTable('permohonans')) {
            Permohonan::where('nomor_tiket', $pengajuan->nomor_tiket)->update([
                'status' => 'Menunggu Verifikasi',
            ]);
        }

        return redirect()->route('pengajuan.lacak', ['id' => $pengajuan->id])
            ->with('success', 'Tanggapan revisi berhasil dikirimkan. Permohonan Anda telah masuk kembali ke antrean verifikasi BPBD.');
    }

    /**
     * PBI-021: Mengonfirmasi penerimaan bantuan air setelah armada tiba dan menuangkan air
     */
    public function konfirmasiPenerimaan(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'desa' || $user->desa?->kode_desa !== $pengajuan->kode_desa) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengonfirmasi penerimaan tiket ini.');
        }

        // Validasi ketersediaan foto bukti penuangan air oleh mitra penyalur (Acceptance Criteria 2)
        $penyaluran = null;
        if (Schema::hasTable('penyalurans')) {
            $penyaluran = Penyaluran::where('nomor_tiket', $pengajuan->nomor_tiket)->first();
        }

        if (!$penyaluran || empty($penyaluran->foto_bukti)) {
            return back()->withErrors([
                'konfirmasi' => 'Tombol konfirmasi penerimaan hanya dapat diakses setelah mitra penyalur berhasil mengunggah foto bukti penuangan air.',
            ]);
        }

        $validated = $request->validate([
            'konfirmasi_volume' => ['required', 'in:sesuai,kurang'],
            'catatan_konfirmasi' => ['nullable', 'string', 'max:1000'],
            'nama_penerima' => ['nullable', 'string', 'max:100'],
        ], [
            'konfirmasi_volume.required' => 'Silakan tentukan apakah volume air yang diterima sesuai atau kurang dari kuota.',
            'konfirmasi_volume.in' => 'Pilihan konfirmasi volume tidak valid.',
        ]);

        $namaPenerima = $validated['nama_penerima'] ?: ($user->desa->nama_pj_darurat ?: $user->name);

        // Update status tiket menjadi Selesai (Acceptance Criteria 1 & 2)
        $pengajuan->update([
            'status' => 'Selesai',
            'konfirmasi_volume' => $validated['konfirmasi_volume'],
            'catatan_konfirmasi_desa' => $validated['catatan_konfirmasi'] ?? null,
            'waktu_konfirmasi_desa' => now(),
        ]);

        // Update status penyaluran mitra
        if ($penyaluran) {
            $penyaluran->update([
                'status' => 'Terkirim',
                'nama_penerima' => $namaPenerima,
            ]);
        }

        // Sinkronkan status permohonan antrean verifikasi
        if (Schema::hasTable('permohonans')) {
            Permohonan::where('nomor_tiket', $pengajuan->nomor_tiket)->update([
                'status' => 'Selesai',
            ]);
        }

        return redirect()->route('pengajuan.lacak', ['id' => $pengajuan->id])
            ->with('success', 'Konfirmasi penerimaan bantuan air berhasil disimpan. Penyaluran telah tuntas selesai.');
    }
}
