<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\FeedbackPenyaluran;
use App\Models\Pengajuan;
use App\Models\PenugasanDistribusi;
use App\Models\Penyalur;
use App\Models\Permohonan;
use App\Models\RiwayatCekKelayakan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesaDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createDesaUser(string $kodeDesa = '33.03.05.2001', string $namaDesa = 'Bandingan', string $username = 'desa_dash'): array
    {
        $user = User::create([
            'username' => $username,
            'password' => 'password123',
            'role' => 'desa',
            'phone' => '081234567890',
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

        RiwayatCekKelayakan::create([
            'kode_desa' => $desa->kode_desa,
            'jumlah_kk_total' => 400,
            'jumlah_jiwa_total' => 1500,
            'jumlah_balita' => 20,
            'jumlah_lansia' => 30,
            'jumlah_disabilitas' => 5,
            'kk_terdampak' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_meter' => 1500,
            'c1' => 0.3,
            'c2' => 0.7,
            'c3' => 0.75,
            'c4' => 0.1,
            'bobot_c1' => 0.4,
            'bobot_c2' => 0.3,
            'bobot_c3' => 0.2,
            'bobot_c4' => 0.1,
            'rasio_konsistensi' => 0.05,
            'skor' => 82.0,
            'status' => 'Kritis',
        ]);

        return [$user, $desa];
    }

    private function createPenyalur(): Penyalur
    {
        $user = User::create([
            'username' => 'penyalur_' . uniqid(),
            'password' => 'password123',
            'role' => 'penyalur',
            'phone' => '081299998888',
        ]);

        return Penyalur::create([
            'user_id' => $user->id,
            'nama_penyalur' => 'PDAM Tirta Perwira',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '081299998888',
            'status' => 'aktif',
        ]);
    }

    public function test_top_row_shows_ajukan_bantuan_and_empty_feedback_card_when_no_pengajuan(): void
    {
        [$user] = $this->createDesaUser();

        $res = $this->actingAs($user)->get(route('desa.dashboard'));
        $res->assertOk();
        $res->assertSee('data-status-cta-state="ajukan_bantuan"', false);
        $res->assertSee('Ajukan Bantuan');
        $res->assertSee('Cek Ulang Kelayakan');
        $res->assertSee('data-card-feedback-state="kosong"', false);
        $res->assertSee('Belum ada penyaluran yang perlu dinilai');
        $res->assertSee('Lihat semua feedback');
    }

    public function test_top_row_shows_lihat_status_when_pengajuan_in_progress(): void
    {
        [$user, $desa] = $this->createDesaUser();

        Pengajuan::create([
            'nomor_tiket' => 'LA-20261204-001',
            'kode_desa' => $desa->kode_desa,
            'status' => 'Diajukan',
            'jumlah_kk' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'alasan_pengajuan' => 'Kekeringan sumur warga',
            'tanggal_pengajuan' => now(),
        ]);

        $res = $this->actingAs($user)->get(route('desa.dashboard'));
        $res->assertOk();
        $res->assertSee('data-status-cta-state="lihat_status"', false);
        $res->assertSee('Lihat Status Pengajuan');
        $res->assertSee('data-card-feedback-state="kosong"', false);
        $res->assertSee('#LA-20261204-001');
    }

    public function test_card_3_shows_konfirmasi_penerimaan_when_penyaluran_selesai_and_unconfirmed(): void
    {
        [$user, $desa] = $this->createDesaUser();
        $penyalur = $this->createPenyalur();

        Pengajuan::create([
            'nomor_tiket' => 'LA-20261204-002',
            'kode_desa' => $desa->kode_desa,
            'status' => 'Disetujui',
            'jumlah_kk' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'alasan_pengajuan' => 'Kekeringan sumur warga',
            'tanggal_pengajuan' => now(),
            'waktu_konfirmasi_desa' => null,
        ]);

        $permohonan = Permohonan::create([
            'nomor_tiket' => 'LA-20261204-002',
            'kode_desa' => $desa->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'jiwa_rentan' => 55,
            'kebutuhan_tangki' => 2,
            'skor_ahp_saw' => 82.0,
            'status_kelayakan' => 'Kritis',
        ]);

        PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-20261204-002',
            'permohonan_id' => $permohonan->id,
            'penyalur_id' => $penyalur->id,
            'tanggal_distribusi' => now()->toDateString(),
            'jam_distribusi' => '10:00',
            'volume_air_liter' => 5000,
            'status' => 'Selesai',
        ]);

        $res = $this->actingAs($user)->get(route('desa.dashboard'));
        $res->assertOk();
        $res->assertSee('data-status-cta-state="lihat_detail"', false);
        $res->assertSee('Lihat Detail Pengajuan');
        $res->assertSee('data-card-feedback-state="konfirmasi_penerimaan"', false);
        $res->assertSee('Bantuan sudah disalurkan. Konfirmasi penerimaan.');
        $res->assertSee('Konfirmasi Penerimaan');
    }

    public function test_card_3_shows_beri_feedback_and_lihat_feedback_states(): void
    {
        [$user, $desa] = $this->createDesaUser();
        $penyalur = $this->createPenyalur();

        Pengajuan::create([
            'nomor_tiket' => 'LA-20261204-003',
            'kode_desa' => $desa->kode_desa,
            'status' => 'Selesai',
            'jumlah_kk' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'alasan_pengajuan' => 'Kekeringan sumur warga',
            'tanggal_pengajuan' => now(),
            'waktu_konfirmasi_desa' => now(),
            'konfirmasi_volume' => 'sesuai',
        ]);

        $permohonan = Permohonan::create([
            'nomor_tiket' => 'LA-20261204-003',
            'kode_desa' => $desa->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1500,
            'jiwa_rentan' => 55,
            'kebutuhan_tangki' => 2,
            'skor_ahp_saw' => 82.0,
            'status_kelayakan' => 'Kritis',
        ]);

        $penugasan = PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-20261204-003',
            'permohonan_id' => $permohonan->id,
            'penyalur_id' => $penyalur->id,
            'tanggal_distribusi' => now()->toDateString(),
            'jam_distribusi' => '10:00',
            'volume_air_liter' => 5000,
            'status' => 'Selesai',
        ]);

        // Confirmed, no feedback yet
        $resBefore = $this->actingAs($user)->get(route('desa.dashboard'));
        $resBefore->assertOk();
        $resBefore->assertSee('data-status-cta-state="lihat_detail"', false);
        $resBefore->assertSee('data-card-feedback-state="beri_feedback"', false);
        $resBefore->assertSee('Nilai kualitas air dan ketepatan waktu penyaluran.');
        $resBefore->assertSee('Beri Feedback');

        // Submit feedback
        FeedbackPenyaluran::create([
            'penugasan_distribusi_id' => $penugasan->id,
            'pemohon_id' => $user->id,
            'rating_kualitas_air' => 5,
            'rating_ketepatan_waktu' => 5,
            'ulasan' => 'Sangat baik.',
        ]);

        // Feedback already sent
        $resAfter = $this->actingAs($user)->get(route('desa.dashboard'));
        $resAfter->assertOk();
        $resAfter->assertSee('data-status-cta-state="lihat_detail"', false);
        $resAfter->assertSee('data-card-feedback-state="lihat_feedback"', false);
        $resAfter->assertSee('Terima kasih, feedback sudah dikirim.');
        $resAfter->assertSee('Lihat Feedback Saya');
    }
}
