<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeedbackPenyaluran;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $feedbacks = FeedbackPenyaluran::query()
            ->with(['penugasan.permohonan.desa', 'penugasan.penyalur', 'admin'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('penugasan', fn ($q) => $q->where('kode_penugasan', 'like', "%{$search}%"))
                        ->orWhereHas('penugasan.permohonan', fn ($q) => $q->where('nomor_tiket', 'like', "%{$search}%"))
                        ->orWhereHas('penugasan.permohonan.desa', fn ($q) => $q->where('nama_desa', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $summary = FeedbackPenyaluran::query()
            ->selectRaw('COUNT(*) as total, AVG(rating_kualitas_air) as rata_kualitas_air, AVG(rating_ketepatan_waktu) as rata_ketepatan_waktu')
            ->first();

        return view('admin.feedback.index', compact('feedbacks', 'summary', 'search'));
    }

    public function show(FeedbackPenyaluran $feedback): View
    {
        $feedback->load(['penugasan.permohonan.desa', 'penugasan.penyalur', 'penugasan.buktiPenyaluran', 'pemohon', 'admin']);

        return view('admin.feedback.show', compact('feedback'));
    }

    public function respond(Request $request, FeedbackPenyaluran $feedback, NotificationService $notifications): RedirectResponse
    {
        $validated = $request->validate([
            'tanggapan_admin' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $feedback->update([
            'tanggapan_admin' => $validated['tanggapan_admin'],
            'ditanggapi_oleh' => $request->user()->id,
            'waktu_tanggapan' => now(),
        ]);
        $notifications->notifyFeedbackResponse($feedback->fresh());

        return redirect()->route('admin.feedback.show', $feedback)
            ->with('success', 'Tanggapan feedback berhasil disimpan.');
    }
}
