<?php

namespace App\Http\Controllers;

use App\Models\BuktiPenyaluran;
use App\Models\Pengajuan;
use App\Models\PenugasanDistribusi;
use App\Models\Penyalur;
use App\Models\Penyaluran;
use App\Models\Permohonan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PenugasanController extends Controller
{
    /**
     * PBI-013: Halaman utama Penugasan Penyalur (Admin BPBD)
     * Menampilkan permohonan berstatus Disetujui yang siap didisposisikan & daftar penugasan distribusi.
     */
    public function index(Request $request): View
    {
        $siapDitugaskan = Permohonan::with('desa')
            ->where('status', 'Disetujui')
            ->whereDoesntHave('penugasans')
            ->orderByDesc('skor_ahp_saw')
            ->get();

        $query = PenugasanDistribusi::with(['permohonan.desa', 'penyalur', 'admin', 'buktiPenyaluran'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_penugasan', 'like', "%{$search}%")
                    ->orWhereHas('permohonan', function ($qPerm) use ($search) {
                        $qPerm->where('nomor_tiket', 'like', "%{$search}%")
                            ->orWhereHas('desa', function ($qDesa) use ($search) {
                                $qDesa->where('nama_desa', 'like', "%{$search}%")
                                    ->orWhere('kecamatan', 'like', "%{$search}%");
                            });
                    })
                    ->orWhereHas('penyalur', function ($qPen) use ($search) {
                        $qPen->where('nama_penyalur', 'like', "%{$search}%");
                    });
            });
        }

        $penugasanList = $query->paginate(10)->withQueryString();

        $ringkasan = [
            'siap_ditugaskan' => $siapDitugaskan->count(),
            'dijadwalkan' => PenugasanDistribusi::where('status', 'Dijadwalkan')->count(),
            'dalam_perjalanan' => PenugasanDistribusi::whereIn('status', ['Dalam Perjalanan', 'Tiba di Lokasi'])->count(),
            'selesai' => PenugasanDistribusi::where('status', 'Selesai')->count(),
        ];

        return view('penugasan.index', compact('siapDitugaskan', 'penugasanList', 'ringkasan'));
    }

    /**
     * PBI-013: Form disposisi armada penyalur, tanggal/jam distribusi, dan volume air (Admin BPBD).
     */
    public function create(Request $request, ?int $permohonanId = null): View|RedirectResponse
    {
        $targetId = $permohonanId ?? $request->query('permohonan_id');

        $permohonanList = Permohonan::with('desa')
            ->where('status', 'Disetujui')
            ->whereDoesntHave('penugasans')
            ->orderByDesc('skor_ahp_saw')
            ->get();

        $selectedPermohonan = $targetId
            ? Permohonan::with('desa')->find($targetId)
            : $permohonanList->first();

        if ($selectedPermohonan && $selectedPermohonan->status !== 'Disetujui') {
            return redirect()->route('penugasan.index')
                ->with('error', 'Penugasan hanya dapat dibuat untuk permohonan yang telah Disetujui.');
        }

        $penyalurList = Penyalur::active()
            ->withCount(['penugasans as tugas_aktif_count' => function ($q) {
                $q->whereIn('status', ['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi']);
            }])
            ->orderBy('nama_penyalur')
            ->get();

        return view('penugasan.create', compact('permohonanList', 'selectedPermohonan', 'penyalurList'));
    }

    /**
     * PBI-013: Simpan disposisi penugasan distribusi & ubah status tiket menjadi Dijadwalkan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'permohonan_id' => ['required', 'integer', 'exists:permohonans,id'],
            'penyalur_id' => ['required', 'integer', 'exists:penyalurs,id'],
            'tanggal_distribusi' => ['required', 'date', 'after_or_equal:today'],
            'jam_distribusi' => ['required', 'date_format:H:i'],
            'volume_air_liter' => ['required', 'integer', 'min:1000', 'max:200000'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'permohonan_id.required' => 'Permohonan desa wajib dipilih.',
            'penyalur_id.required' => 'Mitra penyalur (PMI/PAM) wajib dipilih.',
            'tanggal_distribusi.required' => 'Tanggal distribusi wajib diisi.',
            'tanggal_distribusi.after_or_equal' => 'Tanggal distribusi tidak boleh sebelum hari ini.',
            'jam_distribusi.required' => 'Jam distribusi wajib diisi (format HH:MM).',
            'jam_distribusi.date_format' => 'Format jam distribusi harus HH:MM (contoh: 08:30).',
            'volume_air_liter.required' => 'Volume air wajib diisi.',
            'volume_air_liter.min' => 'Volume air minimal 1.000 liter.',
        ]);

        $permohonan = Permohonan::with('desa')->findOrFail($validated['permohonan_id']);
        if ($permohonan->status !== 'Disetujui') {
            return back()->withInput()->withErrors([
                'permohonan_id' => 'Penugasan ditolak: hanya permohonan berstatus Disetujui yang dapat didisposisikan.',
            ]);
        }

        if (PenugasanDistribusi::where('permohonan_id', $permohonan->id)->exists()) {
            return back()->withInput()->withErrors([
                'permohonan_id' => 'Permohonan ini sudah memiliki penugasan distribusi.',
            ]);
        }

        $penyalur = Penyalur::findOrFail($validated['penyalur_id']);
        if ($penyalur->status !== 'aktif') {
            return back()->withInput()->withErrors([
                'penyalur_id' => 'Mitra penyalur yang dipilih sedang tidak siap beroperasi.',
            ]);
        }

        $penugasan = DB::transaction(function () use ($validated, $permohonan, $penyalur) {
            $created = PenugasanDistribusi::create([
                'kode_penugasan' => PenugasanDistribusi::generateKodePenugasan(),
                'permohonan_id' => $permohonan->id,
                'penyalur_id' => $penyalur->id,
                'ditugaskan_oleh' => auth()->id(),
                'tanggal_distribusi' => $validated['tanggal_distribusi'],
                'jam_distribusi' => $validated['jam_distribusi'],
                'volume_air_liter' => (int) $validated['volume_air_liter'],
                'status' => 'Dijadwalkan',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            if (Schema::hasTable('pengajuan') && $permohonan->nomor_tiket) {
                Pengajuan::where('nomor_tiket', $permohonan->nomor_tiket)->update([
                    'status' => 'Dijadwalkan',
                ]);
            }

            Penyaluran::syncFromPenugasan($created);

            return $created;
        });

        return redirect()->route('penugasan.show', $penugasan->id)
            ->with('success', "Penugasan {$penugasan->kode_penugasan} berhasil didisposisikan ke {$penyalur->nama_penyalur}. Status tiket berubah menjadi Dijadwalkan.");
    }

    /**
     * Detail penugasan distribusi & bukti BAST (Admin BPBD).
     */
    public function show(int $id): View
    {
        $penugasan = PenugasanDistribusi::with([
            'permohonan.desa',
            'penyalur.user',
            'admin',
            'buktiPenyaluran',
        ])->findOrFail($id);

        return view('penugasan.show', compact('penugasan'));
    }

    /**
     * PBI-014: Daftar tugas penyaluran milik mitra penyalur (PMI/PAM) yang sedang login.
     */
    public function indexPenyalur(Request $request): View
    {
        $penyalur = Penyalur::where('user_id', auth()->id())->first();

        $penugasanList = $penyalur
            ? PenugasanDistribusi::with(['permohonan.desa', 'buktiPenyaluran'])
                ->where('penyalur_id', $penyalur->id)
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
                ->orderByRaw("CASE status WHEN 'Dijadwalkan' THEN 1 WHEN 'Dalam Perjalanan' THEN 2 WHEN 'Tiba di Lokasi' THEN 3 ELSE 4 END")
                ->orderBy('tanggal_distribusi')
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('penugasan.penyalur_index', compact('penyalur', 'penugasanList'));
    }

    /**
     * PBI-015: Mitra Penyalur (PMI/PAM) memperbarui status perjalanan secara berurutan
     * dan mengunggah foto bukti penuangan air (BAST) serta catatan kendala.
     */
    public function updateStatusPenyalur(Request $request, int $id): RedirectResponse
    {
        $penyalur = Penyalur::where('user_id', auth()->id())->firstOrFail();
        $penugasan = PenugasanDistribusi::with(['permohonan', 'buktiPenyaluran'])->findOrFail($id);

        if ((int) $penugasan->penyalur_id !== (int) $penyalur->id) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui penugasan milik lembaga lain.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Dalam Perjalanan,Tiba di Lokasi,Selesai'],
            'armada_nopol' => ['nullable', 'string', 'max:20'],
            'nama_driver' => ['nullable', 'string', 'max:100'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'catatan_kendala' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status perjalanan tidak valid.',
            'foto_bukti.mimes' => 'Foto bukti BAST harus berformat JPG, JPEG, atau PNG.',
            'foto_bukti.max' => 'Ukuran foto bukti BAST maksimal 5 MB.',
        ]);

        if (!$penugasan->canTransitionTo($validated['status'])) {
            $expected = $penugasan->nextAllowedStatus() ?? 'tidak ada perubahan lagi';
            return back()->withErrors([
                'status' => "Perpindahan status harus berurutan. Dari '{$penugasan->status}' hanya dapat berlanjut ke '{$expected}'.",
            ]);
        }

        $hasUploadedBefore = $penugasan->buktiPenyaluran->isNotEmpty();
        if ($validated['status'] === 'Selesai' && !$request->hasFile('foto_bukti') && !$hasUploadedBefore) {
            return back()->withInput()->withErrors([
                'foto_bukti' => 'Penyelesaian tugas ditolak: wajib mengunggah minimal 1 foto bukti penuangan air (BAST).',
            ]);
        }

        DB::transaction(function () use ($request, $penugasan, $validated) {
            if ($request->hasFile('foto_bukti')) {
                $file = $request->file('foto_bukti');
                $path = $file->store('penugasan/bast', 'public');

                BuktiPenyaluran::create([
                    'penugasan_distribusi_id' => $penugasan->id,
                    'path_foto' => $path,
                    'nama_file' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?: 'image/jpeg',
                    'ukuran_file' => $file->getSize(),
                    'catatan_kendala' => $validated['catatan_kendala'] ?? null,
                    'waktu_unggah' => Carbon::now(),
                ]);
            } elseif (!empty($validated['catatan_kendala']) && $penugasan->buktiPenyaluran->isNotEmpty()) {
                $penugasan->buktiPenyaluran->first()->update([
                    'catatan_kendala' => $validated['catatan_kendala'],
                ]);
            }

            $penugasan->update([
                'status' => $validated['status'],
                'armada_nopol' => $validated['armada_nopol'] ?? $penugasan->armada_nopol,
                'nama_driver' => $validated['nama_driver'] ?? $penugasan->nama_driver,
            ]);

            if (
                $validated['status'] === 'Selesai'
                && Schema::hasTable('pengajuan')
                && $penugasan->permohonan?->nomor_tiket
            ) {
                Pengajuan::where('nomor_tiket', $penugasan->permohonan->nomor_tiket)->update([
                    'status' => 'Selesai',
                ]);
            }

            Penyaluran::syncFromPenugasan($penugasan->fresh());
        });

        return redirect()->route('penyalur.penugasan.index')
            ->with('success', "Status tugas {$penugasan->kode_penugasan} berhasil diperbarui menjadi {$validated['status']}.");
    }
}

