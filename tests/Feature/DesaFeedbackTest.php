<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\FeedbackPenyaluran;
use App\Models\Pengajuan;
use App\Models\PenugasanDistribusi;
use App\Models\Penyalur;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesaFeedbackTest extends TestCase
{
    use RefreshDatabase;

    private function createDesaUser(string $kodeDesa, string $namaDesa, string $username): array
    {
        $user = User::create([
            'username' => $username,
            'password' => 'password123',
            'role' => 'desa',
            'phone' => '08123456789',
        ]);

        $desa = Desa::create([
            'kode_desa' => $kodeDesa,
            'user_id' => $user->id,
            'nama_desa' => $namaDesa,
            'kecamatan' => 'Kejobong',
            'jumlah_kk_total' => 400,
            'jumlah_jiwa_total' => 1500,
            'jumlah_balita' => 20,
            'jumlah_lansia' => 30,
            'jumlah_disabilitas' => 5,
        ]);

        return [$user, $desa];
    }

    private function createPenyalur(string $nama = 'PDAM Tirta Perwira'): Penyalur
    {
        $user = User::create([
            'username' => 'penyalur_' . uniqid(),
            'password' => 'password123',
            'role' => 'penyalur',
            'phone' => '081299998888',
        ]);

        return Penyalur::create([
            'user_id' => $user->id,
            'nama_penyalur' => $nama,
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '081299998888',
            'status' => 'aktif',
        ]);
    }

    private function createConfirmedPenugasan(
        Desa $desa,
        Penyalur $penyalur,
        string $tiket,
        string $kodePenugasan,
        bool $confirmed = true,
        int $volume = 5000
    ): PenugasanDistribusi {
        Pengajuan::create([
            'nomor_tiket' => $tiket,
            'kode_desa' => $desa->kode_desa,
            'status' => 'Selesai',
            'jumlah_kk' => 50,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'alasan_pengajuan' => 'Kekeringan musiman',
            'lokasi_pengantaran' => 'Balai Desa ' . $desa->nama_desa,
            'tanggal_pengajuan' => now()->subDays(2),
            'waktu_konfirmasi_desa' => $confirmed ? now()->subHour() : null,
            'konfirmasi_volume' => $confirmed ? 'sesuai' : null,
        ]);

        $permohonan = Permohonan::create([
            'nomor_tiket' => $tiket,
            'kode_desa' => $desa->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 50,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'jiwa_rentan' => 10,
            'kebutuhan_tangki' => 1,
            'skor_ahp_saw' => 85.00,
            'status_kelayakan' => 'Kritis',
        ]);

        return PenugasanDistribusi::create([
            'kode_penugasan' => $kodePenugasan,
            'permohonan_id' => $permohonan->id,
            'penyalur_id' => $penyalur->id,
            'tanggal_distribusi' => now()->toDateString(),
            'jam_distribusi' => '09:00',
            'volume_air_liter' => $volume,
            'status' => 'Selesai',
        ]);
    }

    public function test_desa_feedback_page_removes_stat_cards_and_shows_tabs_and_empty_states(): void
    {
        [$user, $desa] = $this->createDesaUser('33.03.05.2001', 'Bandingan', 'desa_bandingan');

        $response = $this->actingAs($user)->get(route('desa.feedback.index'));

        $response->assertOk();
        $response->assertSee('LAYANAN DESA · FITUR 10');
        $response->assertSee('Feedback Penyaluran');
        $response->assertSee('Desa Bandingan');
        $response->assertSee('Perlu Feedback');
        $response->assertSee('Riwayat (0)');
        $response->assertSee('Belum ada bantuan yang perlu dinilai.');
        $response->assertSee('Desa Anda belum pernah mengirim feedback.');

        // 3 stat cards must not be rendered on desa page
        $response->assertDontSee('Total feedback');
        $response->assertDontSee('Rata-rata kualitas air');
        $response->assertDontSee('Rata-rata ketepatan waktu');
        $response->assertDontSee("\u{FFFD}");
        $response->assertDontSee('— / 5');
    }

    public function test_confirmed_penugasan_appears_in_perlu_feedback_and_can_be_submitted(): void
    {
        [$user, $desa] = $this->createDesaUser('33.03.05.2001', 'Bandingan', 'desa_bandingan_2');
        $penyalur = $this->createPenyalur('PMI Purbalingga');

        $confirmed = $this->createConfirmedPenugasan($desa, $penyalur, 'TKT-202612-001', 'PNG-20261204-001', true, 6000);
        $this->createConfirmedPenugasan($desa, $penyalur, 'TKT-202612-002', 'PNG-20261204-002', false, 5000);

        $indexRes = $this->actingAs($user)->get(route('desa.feedback.index'));
        $indexRes->assertOk();
        $indexRes->assertSee('PNG-20261204-001');
        $indexRes->assertSee('PMI Purbalingga');
        $indexRes->assertSee('6.000 Liter');
        $indexRes->assertDontSee('PNG-20261204-002');

        $storeRes = $this->actingAs($user)->post(route('desa.feedback.store', $confirmed), [
            'rating_kualitas_air' => 5,
            'rating_ketepatan_waktu' => 4,
            'ulasan' => 'Air bersih dan pengiriman tepat waktu.',
        ]);

        $storeRes->assertRedirect(route('desa.feedback.index', ['tab' => 'riwayat']));

        $this->assertDatabaseHas('feedback_penyaluran', [
            'penugasan_distribusi_id' => $confirmed->id,
            'rating_kualitas_air' => 5,
            'rating_ketepatan_waktu' => 4,
            'ulasan' => 'Air bersih dan pengiriman tepat waktu.',
        ]);

        $afterRes = $this->actingAs($user)->get(route('desa.feedback.index'));
        $afterRes->assertOk();
        $afterRes->assertSee('Riwayat (1)');
        $afterRes->assertSee('Sudah diberi feedback');
        $afterRes->assertSee('Air bersih dan pengiriman tepat waktu.');
    }

    public function test_duplicate_feedback_is_rejected(): void
    {
        [$user, $desa] = $this->createDesaUser('33.03.05.2001', 'Bandingan', 'desa_bandingan_3');
        $penyalur = $this->createPenyalur();
        $penugasan = $this->createConfirmedPenugasan($desa, $penyalur, 'TKT-202612-003', 'PNG-20261204-003', true);

        FeedbackPenyaluran::create([
            'penugasan_distribusi_id' => $penugasan->id,
            'pemohon_id' => $user->id,
            'rating_kualitas_air' => 4,
            'rating_ketepatan_waktu' => 4,
            'ulasan' => 'Sudah dinilai sebelumnya.',
        ]);

        $response = $this->actingAs($user)->post(route('desa.feedback.store', $penugasan), [
            'rating_kualitas_air' => 5,
            'rating_ketepatan_waktu' => 5,
            'ulasan' => 'Mencoba kirim ganda.',
        ]);

        $response->assertSessionHasErrors('feedback');
        $this->assertSame(1, FeedbackPenyaluran::where('penugasan_distribusi_id', $penugasan->id)->count());
    }

    public function test_validation_and_authorization_rules_are_enforced(): void
    {
        [$userA, $desaA] = $this->createDesaUser('33.03.05.2001', 'Bandingan', 'desa_a');
        [$userB, $desaB] = $this->createDesaUser('33.03.05.2002', 'Kejobong', 'desa_b');
        $penyalur = $this->createPenyalur();

        $penugasanA = $this->createConfirmedPenugasan($desaA, $penyalur, 'TKT-202612-010', 'PNG-20261204-010', true);
        $penugasanB = $this->createConfirmedPenugasan($desaB, $penyalur, 'TKT-202612-011', 'PNG-20261204-011', true);
        $unconfirmedA = $this->createConfirmedPenugasan($desaA, $penyalur, 'TKT-202612-012', 'PNG-20261204-012', false);

        FeedbackPenyaluran::create([
            'penugasan_distribusi_id' => $penugasanB->id,
            'pemohon_id' => $userB->id,
            'rating_kualitas_air' => 3,
            'rating_ketepatan_waktu' => 3,
            'ulasan' => 'Feedback rahasia desa B',
        ]);

        // Invalid ratings
        $invalidRes = $this->actingAs($userA)->post(route('desa.feedback.store', $penugasanA), [
            'rating_kualitas_air' => 6,
            'rating_ketepatan_waktu' => 0,
        ]);
        $invalidRes->assertSessionHasErrors(['rating_kualitas_air', 'rating_ketepatan_waktu']);

        // Cannot submit feedback for another desa's penugasan
        $this->actingAs($userA)
            ->post(route('desa.feedback.store', $penugasanB), [
                'rating_kualitas_air' => 5,
                'rating_ketepatan_waktu' => 5,
            ])
            ->assertNotFound();

        // Cannot submit feedback for unconfirmed penugasan
        $this->actingAs($userA)
            ->post(route('desa.feedback.store', $unconfirmedA), [
                'rating_kualitas_air' => 5,
                'rating_ketepatan_waktu' => 5,
            ])
            ->assertStatus(422);

        // Riwayat for desa A does not include desa B's feedback
        $historyRes = $this->actingAs($userA)->get(route('desa.feedback.index', ['tab' => 'riwayat']));
        $historyRes->assertOk();
        $historyRes->assertSee('Riwayat (0)');
        $historyRes->assertDontSee('Feedback rahasia desa B');
    }
}
