<?php

namespace Tests\Feature;

use App\Models\BuktiPenyaluran;
use App\Models\Desa;
use App\Models\Pengajuan;
use App\Models\PenugasanDistribusi;
use App\Models\Penyalur;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenugasanPenyalurTest extends TestCase
{
    use RefreshDatabase;

    private User $adminBpbd;
    private User $userPenyalurA;
    private User $userPenyalurB;
    private User $userDesa;
    private Penyalur $penyalurA;
    private Penyalur $penyalurB;
    private Penyalur $penyalurNonaktif;
    private Desa $desa;
    private Permohonan $permohonanDisetujui;
    private Permohonan $permohonanMenunggu;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->adminBpbd = User::factory()->create([
            'role' => 'bpbd',
        ]);

        $this->userPenyalurA = User::factory()->create([
            'role' => 'penyalur',
        ]);
        $this->userPenyalurB = User::factory()->create([
            'role' => 'penyalur',
        ]);
        $userPenyalurC = User::factory()->create([
            'role' => 'penyalur',
        ]);

        $this->penyalurA = Penyalur::create([
            'user_id' => $this->userPenyalurA->id,
            'nama_penyalur' => 'PMI Purbalingga',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '08111111111',
            'status' => 'aktif',
        ]);

        $this->penyalurB = Penyalur::create([
            'user_id' => $this->userPenyalurB->id,
            'nama_penyalur' => 'PDAM Tirta Perwira',
            'kapasitas_tangki_liter' => 6000,
            'no_telepon' => '08222222222',
            'status' => 'aktif',
        ]);

        $this->penyalurNonaktif = Penyalur::create([
            'user_id' => $userPenyalurC->id,
            'nama_penyalur' => 'Armada Cadangan Nonaktif',
            'kapasitas_tangki_liter' => 4000,
            'no_telepon' => '08333333333',
            'status' => 'nonaktif',
        ]);

        $this->userDesa = User::factory()->create([
            'role' => 'desa',
        ]);

        $this->desa = Desa::create([
            'kode_desa' => '3303010001',
            'user_id' => $this->userDesa->id,
            'nama_desa' => 'Karanganyar',
            'kecamatan' => 'Karanganyar',
            'jumlah_kk_total' => 450,
            'jumlah_jiwa_total' => 1500,
            'jumlah_balita' => 50,
            'jumlah_lansia' => 60,
            'jumlah_disabilitas' => 5,
            'nama_pj' => 'Budi Santoso',
            'no_wa' => '081234567890',
            'lokasi_drop_point' => 'Halaman Balai Desa Karanganyar RT 01',
            'latitude' => -7.3100000,
            'longitude' => 109.4100000,
        ]);

        $this->permohonanDisetujui = Permohonan::create([
            'nomor_tiket' => 'LA-20261125-001',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 120,
            'hari_tanpa_air' => 7,
            'jarak_sumber_air' => 1500,
            'jiwa_rentan' => 115,
            'kebutuhan_tangki' => 2,
            'alasan_permohonan' => 'Kekeringan sumur warga.',
            'skor_ahp_saw' => 82.5,
            'status_kelayakan' => 'Kritis',
        ]);

        $this->permohonanMenunggu = Permohonan::create([
            'nomor_tiket' => 'LA-20261125-002',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Menunggu Verifikasi',
            'kk_terdampak' => 80,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1000,
            'jiwa_rentan' => 60,
            'kebutuhan_tangki' => 1,
            'alasan_permohonan' => 'Belum diverifikasi.',
            'skor_ahp_saw' => 64.0,
            'status_kelayakan' => 'Kritis',
        ]);

        Pengajuan::create([
            'nomor_tiket' => 'LA-20261125-001',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Disetujui',
            'jumlah_kk' => 120,
            'hari_tanpa_air' => 7,
            'jarak_sumber_air' => 1500,
            'alasan_pengajuan' => 'Kekeringan sumur warga.',
            'tanggal_pengajuan' => now(),
        ]);
    }

    /**
     * PBI-013: Admin BPBD dapat mendisposisikan armada, jadwal, dan volume air untuk tiket Disetujui
     * dan status tiket otomatis berubah menjadi Dijadwalkan.
     */
    public function test_pbi013_bpbd_dapat_menugaskan_penyalur_untuk_permohonan_disetujui(): void
    {
        $responseIndex = $this->actingAs($this->adminBpbd)->get(route('penugasan.index'));
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('LA-20261125-001');

        $responseCreate = $this->actingAs($this->adminBpbd)->get(route('penugasan.create', $this->permohonanDisetujui->id));
        $responseCreate->assertStatus(200);
        $responseCreate->assertSee('PMI Purbalingga');
        $responseCreate->assertDontSee('Armada Cadangan Nonaktif');

        $responseStore = $this->actingAs($this->adminBpbd)->post(route('penugasan.store'), [
            'permohonan_id' => $this->permohonanDisetujui->id,
            'penyalur_id' => $this->penyalurA->id,
            'tanggal_distribusi' => now()->addDay()->format('Y-m-d'),
            'jam_distribusi' => '09:30',
            'volume_air_liter' => 10000,
            'catatan_admin' => 'Prioritaskan tandon Dusun 1.',
        ]);

        $penugasan = PenugasanDistribusi::first();
        $this->assertNotNull($penugasan);
        $responseStore->assertRedirect(route('penugasan.show', $penugasan->id));

        $this->assertDatabaseHas('penugasan_distribusi', [
            'permohonan_id' => $this->permohonanDisetujui->id,
            'penyalur_id' => $this->penyalurA->id,
            'jam_distribusi' => '09:30',
            'volume_air_liter' => 10000,
            'status' => 'Dijadwalkan',
        ]);

        // Status tiket pengajuan otomatis berubah menjadi Dijadwalkan
        $this->assertDatabaseHas('pengajuan', [
            'nomor_tiket' => 'LA-20261125-001',
            'status' => 'Dijadwalkan',
        ]);
    }

    /**
     * PBI-013: Sistem menolak penugasan jika permohonan belum Disetujui atau penyalur nonaktif.
     */
    public function test_pbi013_sistem_menolak_penugasan_permohonan_belum_disetujui_atau_penyalur_nonaktif(): void
    {
        $resBelumDisetujui = $this->actingAs($this->adminBpbd)->post(route('penugasan.store'), [
            'permohonan_id' => $this->permohonanMenunggu->id,
            'penyalur_id' => $this->penyalurA->id,
            'tanggal_distribusi' => now()->format('Y-m-d'),
            'jam_distribusi' => '08:00',
            'volume_air_liter' => 5000,
        ]);
        $resBelumDisetujui->assertSessionHasErrors(['permohonan_id']);

        $resNonaktif = $this->actingAs($this->adminBpbd)->post(route('penugasan.store'), [
            'permohonan_id' => $this->permohonanDisetujui->id,
            'penyalur_id' => $this->penyalurNonaktif->id,
            'tanggal_distribusi' => now()->format('Y-m-d'),
            'jam_distribusi' => '08:00',
            'volume_air_liter' => 5000,
        ]);
        $resNonaktif->assertSessionHasErrors(['penyalur_id']);
        $this->assertDatabaseCount('penugasan_distribusi', 0);
    }

    /**
     * PBI-014: Penyalur hanya melihat daftar tugas milik lembaganya beserta titik drop & kontak PJ desa.
     */
    public function test_pbi014_penyalur_hanya_melihat_tugas_milik_lembaganya(): void
    {
        $tugasA = PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-20261125-001',
            'permohonan_id' => $this->permohonanDisetujui->id,
            'penyalur_id' => $this->penyalurA->id,
            'ditugaskan_oleh' => $this->adminBpbd->id,
            'tanggal_distribusi' => now()->format('Y-m-d'),
            'jam_distribusi' => '08:00',
            'volume_air_liter' => 5000,
            'status' => 'Dijadwalkan',
        ]);

        $tugasB = PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-20261125-002',
            'permohonan_id' => $this->permohonanMenunggu->id,
            'penyalur_id' => $this->penyalurB->id,
            'ditugaskan_oleh' => $this->adminBpbd->id,
            'tanggal_distribusi' => now()->format('Y-m-d'),
            'jam_distribusi' => '10:00',
            'volume_air_liter' => 6000,
            'status' => 'Dijadwalkan',
        ]);

        $resA = $this->actingAs($this->userPenyalurA)->get(route('penyalur.penugasan.index'));
        $resA->assertStatus(200);
        $resA->assertSee($tugasA->kode_penugasan);
        $resA->assertSee('Halaman Balai Desa Karanganyar RT 01');
        $resA->assertSee('Budi Santoso');
        $resA->assertSee('081234567890');
        $resA->assertDontSee($tugasB->kode_penugasan);
    }

    /**
     * PBI-015: Update status berurutan, validasi foto BAST wajib saat Selesai, dan pembatasan akses penyalur lain.
     */
    public function test_pbi015_update_status_berurutan_wajib_foto_bast_dan_otorisasi_penyalur(): void
    {
        $tugas = PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-20261125-001',
            'permohonan_id' => $this->permohonanDisetujui->id,
            'penyalur_id' => $this->penyalurA->id,
            'ditugaskan_oleh' => $this->adminBpbd->id,
            'tanggal_distribusi' => now()->format('Y-m-d'),
            'jam_distribusi' => '08:00',
            'volume_air_liter' => 5000,
            'status' => 'Dijadwalkan',
        ]);

        // 1. Penyalur B mencoba update tugas milik Penyalur A -> ditolak 403
        $resForbidden = $this->actingAs($this->userPenyalurB)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            ['status' => 'Dalam Perjalanan']
        );
        $resForbidden->assertStatus(403);

        // 2. Melompati urutan (Dijadwalkan langsung ke Selesai) -> ditolak
        $resSkip = $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            ['status' => 'Selesai']
        );
        $resSkip->assertSessionHasErrors(['status']);

        // 3. Perpindahan berurutan: Dijadwalkan -> Dalam Perjalanan (isi Nopol & Driver) -> Tiba di Lokasi
        $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            [
                'status' => 'Dalam Perjalanan',
                'armada_nopol' => 'R 1234 AB',
                'nama_driver' => 'Slamet Riyadi',
            ]
        )->assertRedirect(route('penyalur.penugasan.index'));
        $this->assertEquals('Dalam Perjalanan', $tugas->fresh()->status);
        $this->assertEquals('R 1234 AB', $tugas->fresh()->armada_nopol);
        $this->assertEquals('Slamet Riyadi', $tugas->fresh()->nama_driver);

        $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            ['status' => 'Tiba di Lokasi']
        )->assertRedirect(route('penyalur.penugasan.index'));
        $this->assertEquals('Tiba di Lokasi', $tugas->fresh()->status);

        // 4. Selesai tanpa foto BAST -> ditolak
        $resNoPhoto = $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            ['status' => 'Selesai']
        );
        $resNoPhoto->assertSessionHasErrors(['foto_bukti']);
        $this->assertEquals('Tiba di Lokasi', $tugas->fresh()->status);

        // 5. Selesai dengan berkas non-gambar (PDF) -> ditolak
        $resInvalidFile = $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            [
                'status' => 'Selesai',
                'foto_bukti' => UploadedFile::fake()->create('bast.pdf', 100, 'application/pdf'),
            ]
        );
        $resInvalidFile->assertSessionHasErrors(['foto_bukti']);

        // 6. Selesai dengan foto JPG valid + catatan kendala -> berhasil & status pengajuan jadi Selesai
        $resDone = $this->actingAs($this->userPenyalurA)->patch(
            route('penyalur.penugasan.update-status', $tugas->id),
            [
                'status' => 'Selesai',
                'foto_bukti' => UploadedFile::fake()->image('bast.jpg', 800, 600)->size(200),
                'catatan_kendala' => 'Akses jalan sempit namun tandon terisi penuh.',
            ]
        );
        $resDone->assertRedirect(route('penyalur.penugasan.index'));

        $this->assertEquals('Selesai', $tugas->fresh()->status);
        $this->assertDatabaseCount('bukti_penyaluran', 1);
        $bukti = BuktiPenyaluran::first();
        $this->assertEquals('Akses jalan sempit namun tandon terisi penuh.', $bukti->catatan_kendala);
        Storage::disk('public')->assertExists($bukti->path_foto);

        $this->assertDatabaseHas('pengajuan', [
            'nomor_tiket' => 'LA-20261125-001',
            'status' => 'Selesai',
        ]);

        // 7. Sinkron otomatis ke tabel penyalurans & Laporan Penyaluran (F-08)
        $this->assertDatabaseHas('penyalurans', [
            'kode_penyaluran' => $tugas->kode_penugasan,
            'status' => 'Terkirim',
            'volume_air_liter' => 5000,
            'armada_nopol' => 'R 1234 AB',
            'nama_driver' => 'Slamet Riyadi',
        ]);

        $resLaporan = $this->actingAs($this->userPenyalurA)->get(route('penyalur.laporan.index'));
        $resLaporan->assertStatus(200);
        $resLaporan->assertSee('5.000');

        // 8. Di halaman Tugas Penyaluran, bukti BAST bisa dilihat kembali (read-only) namun terkunci (tidak bisa diedit)
        $resTugasSelesai = $this->actingAs($this->userPenyalurA)->get(route('penyalur.penugasan.index'));
        $resTugasSelesai->assertStatus(200);
        $resTugasSelesai->assertSee('Terkunci (Tidak Dapat Diubah)');
        $resTugasSelesai->assertSee('Lihat Foto Penuh');
        $resTugasSelesai->assertDontSee('Unggah BAST &amp; Selesaikan Tugas', false);
    }
}
