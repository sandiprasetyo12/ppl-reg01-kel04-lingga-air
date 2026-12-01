<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\KeputusanPermohonan;
use App\Models\Pengajuan;
use App\Models\Penyalur;
use App\Models\Penyaluran;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DesaTrackingPengajuanTest extends TestCase
{
    use RefreshDatabase;

    private function createDesaUser(string $username = 'desa_test_1', string $kodeDesa = '33.03.10.2001'): array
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
            'nama_desa' => ucwords(str_replace('_', ' ', $username)),
            'kecamatan' => 'Karangreja',
            'jumlah_kk_total' => 500,
            'jumlah_jiwa_total' => 2000,
            'jumlah_balita' => 50,
            'jumlah_lansia' => 70,
            'jumlah_disabilitas' => 10,
            'latitude' => -7.2845100,
            'longitude' => 109.4321000,
            'titik_drop_air' => 'Tandon Utama Balai Desa',
            'nama_pj_darurat' => 'Budi Santoso',
            'no_wa_darurat' => '081234567899',
        ]);

        return [$user, $desa];
    }

    private function createPengajuan(Desa $desa, string $status = 'Diajukan', string $nomorTiket = 'LA-20261129-001'): Pengajuan
    {
        return Pengajuan::create([
            'nomor_tiket' => $nomorTiket,
            'kode_desa' => $desa->kode_desa,
            'status' => $status,
            'jumlah_kk' => 150,
            'hari_tanpa_air' => 14,
            'jarak_sumber_air' => 2500,
            'alasan_pengajuan' => 'Mata air desa mengering akibat musim kemarau panjang.',
            'lokasi_pengantaran' => $desa->titik_drop_air,
            'latitude' => $desa->latitude,
            'longitude' => $desa->longitude,
            'tanggal_pengajuan' => now(),
        ]);
    }

    /**
     * PBI-019 AC 1: Desa dapat melihat linimasa pelacakan tiket miliknya
     */
    public function test_desa_can_view_tracking_timeline_of_their_own_ticket(): void
    {
        [$user, $desa] = $this->createDesaUser('tracker');
        $pengajuan = $this->createPengajuan($desa, 'Diajukan', 'LA-20261129-019');

        $response = $this->actingAs($user)->get(route('pengajuan.lacak'));

        $response->assertStatus(200);
        $response->assertSee('LA-20261129-019');
        $response->assertSee('Desa Tracker');
        $response->assertSee('Pengajuan Terkirim');
        $response->assertSee('Tahap 1');
    }

    /**
     * PBI-019 AC 2: Setiap transisi status memuat catatan telaah verifikator BPBD dan stempel waktu
     */
    public function test_tracking_displays_bpbd_audit_trail_notes_and_timestamp(): void
    {
        [$user, $desa] = $this->createDesaUser('desa_audit');
        $pengajuan = $this->createPengajuan($desa, 'Disetujui', 'LA-20261129-020');

        $bpbdUser = User::create([
            'username' => 'verifikator_bpbd',
            'password' => 'password123',
            'role' => 'bpbd',
            'phone' => '081299999999',
        ]);

        $permohonan = Permohonan::create([
            'nomor_tiket' => $pengajuan->nomor_tiket,
            'kode_desa' => $desa->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 150,
            'hari_tanpa_air' => 14,
            'jarak_sumber_air' => 2500,
            'jiwa_rentan' => 130,
            'kebutuhan_tangki' => 3,
            'alasan_permohonan' => $pengajuan->alasan_pengajuan,
            'skor_ahp_saw' => 88.50,
            'status_kelayakan' => 'Kritis',
        ]);

        KeputusanPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $bpbdUser->id,
            'status_keputusan' => 'Disetujui',
            'volume_air_disetujui' => 15000,
            'catatan_alasan' => 'Kondisi krisis air sangat mendesak. Alokasi 3 armada tangki segera diberangkatkan.',
        ]);

        $response = $this->actingAs($user)->get(route('pengajuan.lacak', ['id' => $pengajuan->id]));

        $response->assertStatus(200);
        $response->assertSee('Catatan Resmi Verifikator BPBD Purbalingga (Audit Trail)');
        $response->assertSee('Kondisi krisis air sangat mendesak. Alokasi 3 armada tangki segera diberangkatkan.');
        $response->assertSee('15.000 Liter');
    }

    /**
     * PBI-020 AC 1 & 2: Pada tiket berstatus Revisi, formulir tanggapan terbuka dan tiket kembali ke antrean
     */
    public function test_desa_can_submit_revision_response_and_ticket_returns_to_bpbd_queue(): void
    {
        Storage::fake('public');

        [$user, $desa] = $this->createDesaUser('desa_revisi');
        $pengajuan = $this->createPengajuan($desa, 'Revisi', 'LA-20261129-021');

        $permohonan = Permohonan::create([
            'nomor_tiket' => $pengajuan->nomor_tiket,
            'kode_desa' => $desa->kode_desa,
            'status' => 'Revisi',
            'kk_terdampak' => 150,
            'hari_tanpa_air' => 14,
            'jarak_sumber_air' => 2500,
            'jiwa_rentan' => 130,
            'kebutuhan_tangki' => 3,
            'alasan_permohonan' => $pengajuan->alasan_pengajuan,
            'skor_ahp_saw' => 75.00,
            'status_kelayakan' => 'Waspada',
        ]);

        KeputusanPermohonan::create([
            'permohonan_id' => $permohonan->id,
            'status_keputusan' => 'Revisi',
            'catatan_alasan' => 'Mohon lampirkan ulang surat pengantar kades bertanda tangan basah.',
        ]);

        // Cek bahwa form revisi tampil di halaman
        $viewResponse = $this->actingAs($user)->get(route('pengajuan.lacak', ['id' => $pengajuan->id]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Permohonan Memerlukan Tanggapan Revisi (PBI-020)');

        // Submit tanggapan revisi
        $suratFile = UploadedFile::fake()->create('surat_perbaikan.pdf', 300, 'application/pdf');

        $postResponse = $this->actingAs($user)->post(route('pengajuan.tanggapi-revisi', $pengajuan->id), [
            'catatan_tanggapan' => 'Berikut kami lampirkan surat pengantar bertanda tangan basah terbaru.',
            'surat_kepala_desa' => $suratFile,
        ]);

        $postResponse->assertRedirect(route('pengajuan.lacak', ['id' => $pengajuan->id]));
        $postResponse->assertSessionHas('success');

        // Status tiket kembali ke 'Diajukan' tanpa ubah nomor tiket
        $pengajuan->refresh();
        $this->assertEquals('Diajukan', $pengajuan->status);
        $this->assertEquals('LA-20261129-021', $pengajuan->nomor_tiket);
        $this->assertEquals('Berikut kami lampirkan surat pengantar bertanda tangan basah terbaru.', $pengajuan->catatan_revisi_desa);
        $this->assertNotNull($pengajuan->waktu_revisi_desa);

        // Status permohonan antrean BPBD kembali ke 'Menunggu Verifikasi'
        $permohonan->refresh();
        $this->assertEquals('Menunggu Verifikasi', $permohonan->status);
    }

    /**
     * Otorisasi: Desa lain tidak dapat menanggapi revisi tiket milik desa berbeda
     */
    public function test_other_desa_cannot_submit_revision_for_different_village_ticket(): void
    {
        [$ownerUser, $ownerDesa] = $this->createDesaUser('owner_desa', '33.03.10.2001');
        [$otherUser, $otherDesa] = $this->createDesaUser('other_desa', '33.03.10.2002');

        $pengajuan = $this->createPengajuan($ownerDesa, 'Revisi', 'LA-20261129-022');

        $response = $this->actingAs($otherUser)->post(route('pengajuan.tanggapi-revisi', $pengajuan->id), [
            'catatan_tanggapan' => 'Mencoba meretas pengajuan desa lain',
        ]);

        $response->assertStatus(403);
    }

    /**
     * PBI-021 AC 2: Tombol konfirmasi penerimaan hanya dapat diakses setelah penyalur mengunggah foto bukti
     */
    public function test_confirmation_button_is_gated_when_mitra_has_not_uploaded_proof_photo(): void
    {
        [$user, $desa] = $this->createDesaUser('desa_gated');
        $pengajuan = $this->createPengajuan($desa, 'Dijadwalkan', 'LA-20261129-023');

        Penyaluran::ensureTableExists();

        // Penyaluran ada, tetapi foto_bukti masih null (belum dituangkan)
        $penyaluran = Penyaluran::create([
            'kode_penyaluran' => 'DIST-20261129-001',
            'nomor_tiket' => $pengajuan->nomor_tiket,
            'kode_desa' => $desa->kode_desa,
            'tanggal_penyaluran' => now()->toDateString(),
            'volume_air_liter' => 5000,
            'jumlah_tangki' => 1,
            'status' => 'Dalam Pengiriman',
            'foto_bukti' => null,
        ]);

        // Halaman menunjukkan tombol terkunci
        $viewResponse = $this->actingAs($user)->get(route('pengajuan.lacak', ['id' => $pengajuan->id]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Konfirmasi Penerimaan Belum Terbuka (Terkunci)');

        // Request POST ditolak jika dipaksa tanpa foto bukti
        $postResponse = $this->actingAs($user)->post(route('pengajuan.konfirmasi', $pengajuan->id), [
            'konfirmasi_volume' => 'sesuai',
        ]);

        $postResponse->assertSessionHasErrors('konfirmasi');
        $pengajuan->refresh();
        $this->assertEquals('Dijadwalkan', $pengajuan->status);
    }

    /**
     * PBI-021 AC 1 & 2: Desa dapat memilih opsi konfirmasi (sesuai/kurang) dan status tiket menjadi Selesai
     */
    public function test_desa_can_confirm_delivery_when_mitra_has_uploaded_proof_photo(): void
    {
        [$user, $desa] = $this->createDesaUser('desa_selesai');
        $pengajuan = $this->createPengajuan($desa, 'Dijadwalkan', 'LA-20261129-024');

        Penyaluran::ensureTableExists();

        $penyaluran = Penyaluran::create([
            'kode_penyaluran' => 'DIST-20261129-002',
            'nomor_tiket' => $pengajuan->nomor_tiket,
            'kode_desa' => $desa->kode_desa,
            'tanggal_penyaluran' => now()->toDateString(),
            'volume_air_liter' => 5000,
            'jumlah_tangki' => 1,
            'status' => 'Dalam Pengiriman',
            'foto_bukti' => 'penyaluran/bukti_tuang_air_01.jpg',
            'nama_driver' => 'Joko Supriyanto',
            'armada_nopol' => 'R 8492 BC',
        ]);

        // Halaman menunjukkan foto bukti dan form konfirmasi terbuka
        $viewResponse = $this->actingAs($user)->get(route('pengajuan.lacak', ['id' => $pengajuan->id]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Mitra Penyalur Telah Mengunggah Bukti Penuangan Air');
        $viewResponse->assertSee('Volume Air Sesuai');
        $viewResponse->assertSee('Volume Air Kurang');

        // Submit konfirmasi: volume air sesuai kuota
        $postResponse = $this->actingAs($user)->post(route('pengajuan.konfirmasi', $pengajuan->id), [
            'konfirmasi_volume' => 'sesuai',
            'catatan_konfirmasi' => 'Air jernih dan tandon warga telah terisi penuh.',
            'nama_penerima' => 'Budi Santoso (Kadus 1)',
        ]);

        $postResponse->assertRedirect(route('pengajuan.lacak', ['id' => $pengajuan->id]));
        $postResponse->assertSessionHas('success');

        // Status tiket berubah menjadi Selesai
        $pengajuan->refresh();
        $this->assertEquals('Selesai', $pengajuan->status);
        $this->assertEquals('sesuai', $pengajuan->konfirmasi_volume);
        $this->assertEquals('Air jernih dan tandon warga telah terisi penuh.', $pengajuan->catatan_konfirmasi_desa);
        $this->assertNotNull($pengajuan->waktu_konfirmasi_desa);

        // Status penyaluran berubah menjadi Terkirim
        $penyaluran->refresh();
        $this->assertEquals('Terkirim', $penyaluran->status);
        $this->assertEquals('Budi Santoso (Kadus 1)', $penyaluran->nama_penerima);
    }
}
