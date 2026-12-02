<?php

namespace App\Http\Controllers;

use App\Models\FeedbackPenyaluran;
use App\Models\Pengajuan;
use App\Models\PenugasanDistribusi;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /** Riwayat feedback dan daftar penyaluran desa yang sudah dikonfirmasi. */
    public function index(Request $request): View
    {
        $desa = $request->user()->desa;
        abort_unless($desa, 403, 'Akun ini belum terhubung dengan profil desa.');

        $tiketTerkonfirmasi = Pengajuan::query()
            ->where('kode_desa', $desa->kode_desa)
            ->whereNotNull('waktu_konfirmasi_desa')
            ->pluck('nomor_tiket');

        $penugasans = PenugasanDistribusi::query()
            ->with(['permohonan.desa', 'penyalur', 'buktiPenyaluran', 'feedback'])
            ->where('status', 'Selesai')
            ->whereHas('permohonan', fn ($query) => $query->whereIn('nomor_tiket', $tiketTerkonfirmasi))
            ->latest()
            ->paginate(8, ['*'], 'penugasan_page');

        $feedbacks = FeedbackPenyaluran::query()
            ->with(['penugasan.permohonan.desa', 'penugasan.penyalur', 'admin'])
            ->whereHas('penugasan.permohonan', fn ($query) => $query->where('kode_desa', $desa->kode_desa))
            ->latest()
            ->paginate(8, ['*'], 'feedback_page');

        $summary = FeedbackPenyaluran::query()
            ->whereHas('penugasan.permohonan', fn ($query) => $query->where('kode_desa', $desa->kode_desa))
            ->selectRaw('COUNT(*) as total, AVG(rating_kualitas_air) as rata_kualitas_air, AVG(rating_ketepatan_waktu) as rata_ketepatan_waktu')
            ->first();

        return view('desa.feedback.index', [
            'desa' => $desa,
            'penugasans' => $penugasans,
            'feedbacks' => $feedbacks,
            'summary' => $summary,
        ]);
    }

    /** Tampilkan konteks penyaluran sebelum Pemohon mengisi penilaian. */
    public function form(Request $request, PenugasanDistribusi $penugasan): View|RedirectResponse
    {
        $desa = $request->user()->desa;
        abort_unless($desa, 403, 'Akun ini belum terhubung dengan profil desa.');

        $pengajuan = $this->ensureOwnedAndConfirmed($penugasan, $desa->kode_desa);
        if ($penugasan->feedback()->exists()) {
            return redirect()->route('desa.feedback.index')
                ->with('success', 'Feedback untuk penyaluran ini sudah pernah dikirim.');
        }

        $penugasan->load(['permohonan.desa', 'penyalur', 'buktiPenyaluran']);

        return view('desa.feedback.form', compact('desa', 'penugasan', 'pengajuan'));
    }

    /** Simpan satu feedback final untuk penugasan yang sudah dikonfirmasi. */
    public function store(Request $request, PenugasanDistribusi $penugasan): RedirectResponse
    {
        $desa = $request->user()->desa;
        abort_unless($desa, 403, 'Akun ini belum terhubung dengan profil desa.');

        $this->ensureOwnedAndConfirmed($penugasan, $desa->kode_desa);

        if ($penugasan->feedback()->exists()) {
            throw ValidationException::withMessages([
                'feedback' => 'Feedback untuk penyaluran ini sudah pernah dikirim.',
            ]);
        }

        $validated = $request->validate([
            'rating_kualitas_air' => ['required', 'integer', 'between:1,5'],
            'rating_ketepatan_waktu' => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $penugasan, $validated) {
                if ($penugasan->feedback()->exists()) {
                    throw ValidationException::withMessages([
                        'feedback' => 'Feedback untuk penyaluran ini sudah pernah dikirim.',
                    ]);
                }

                $penugasan->feedback()->create([
                    ...$validated,
                    'pemohon_id' => $request->user()->id,
                ]);
            });
        } catch (QueryException $exception) {
            if ($penugasan->feedback()->exists()) {
                throw ValidationException::withMessages([
                    'feedback' => 'Feedback untuk penyaluran ini sudah pernah dikirim.',
                ]);
            }

            throw $exception;
        }

        return redirect()->route('desa.feedback.index')
            ->with('success', 'Feedback penyaluran berhasil dikirim. Terima kasih atas masukan Anda.');
    }

    private function ensureOwnedAndConfirmed(PenugasanDistribusi $penugasan, string $kodeDesa): Pengajuan
    {
        $penugasan->loadMissing('permohonan');
        abort_unless($penugasan->permohonan?->kode_desa === $kodeDesa, 404);

        abort_unless($penugasan->status === 'Selesai', 422, 'Feedback hanya dapat diberikan setelah penyaluran selesai.');

        $pengajuan = Pengajuan::query()
            ->where('nomor_tiket', $penugasan->permohonan->nomor_tiket)
            ->where('kode_desa', $kodeDesa)
            ->whereNotNull('waktu_konfirmasi_desa')
            ->first();

        abort_unless($pengajuan, 422, 'Penerimaan air harus dikonfirmasi sebelum memberi feedback.');

        return $pengajuan;
    }
}
