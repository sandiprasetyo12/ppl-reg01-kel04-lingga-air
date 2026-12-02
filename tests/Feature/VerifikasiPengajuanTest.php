<?php

namespace Tests\Feature;

use App\Models\BerkasPengajuan;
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

class VerifikasiPengajuanTest extends TestCase
{
    use RefreshDatabase;

    private User $bpbdUser;
    private Desa $desa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bpbdUser = User::factory()->create([
            'username' => 'admin_bpbd_verif',
            'role' => 'bpbd',
        ]);

        $this->desa = Desa::create([
            'kode_desa' => '33.03.11.2005',
            'nama_desa' => 'Serang',
            'kecamatan' => 'Karangreja',
            'jumlah_kk_total' => 500,
            'jumlah_jiwa_total' => 1800,
            'jumlah_balita' => 50,
            'jumlah_lansia' => 60,
            'jumlah_disabilitas' => 5,
            'nama_pj' => 'Kepala Desa Serang',
            'no_wa' => '081234567890',
            'lokasi_drop_point' => 'Balai Desa Serang',
        ]);
    }

    private function createPermohonan(string $tiket = 'TKT-VERIF-001', string $status = 'Menunggu Verifikasi'): Permohonan
    {
        return Permohonan::create([
            'nomor_tiket' => $tiket,
            'kode_desa' => $this->desa->kode_desa,
            'status' => $status,
            'kk_terdampak' => 120,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1200,
            'jiwa_rentan' => 30,
            'kebutuhan_tangki' => 2,
            'alasan_permohonan' => 'Sumber air mengering akibat kemarau.',
            'skor_ahp_saw' => 75.50,
            'status_kelayakan' => 'Kritis',
        ]);
    }

    public function test_tombol_keputusan_tampil_saat_menunggu_verifikasi_dan_hilang_setelah_disetujui(): void
    {
        $permohonan = $this->createPermohonan();

        $before = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $before->assertOk();
        $before->assertSee('Setujui Permohonan Bantuan');
        $before->assertSee('Minta Perbaikan / Revisi Berkas');
        $before->assertSee('Tolak Permohonan');

        $this->actingAs($this->bpbdUser)->post(route('verifikasi.keputusan', $permohonan->id), [
            'status_keputusan' => 'Disetujui',
            'volume_air_disetujui' => 10000,
        ])->assertRedirect(route('verifikasi.show', $permohonan->id));

        $after = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $after->assertOk();
        $after->assertDontSee('Setujui Permohonan Bantuan');
        $after->assertDontSee('Minta Perbaikan / Revisi Berkas');
        $after->assertDontSee('Tolak Permohonan');
        $after->assertSee('Permohonan Telah Disetujui');

        // Keputusan ulang ditolak oleh controller
        $repeat = $this->actingAs($this->bpbdUser)->post(route('verifikasi.keputusan', $permohonan->id), [
            'status_keputusan' => 'Ditolak',
            'catatan_alasan' => 'Mencoba ubah keputusan menjadi ditolak.',
        ]);
        $repeat->assertRedirect(route('verifikasi.show', $permohonan->id));
        $repeat->assertSessionHas('error');
        $this->assertSame('Disetujui', $permohonan->fresh()->status);
        $this->assertSame(1, $permohonan->keputusanPermohonans()->count());
    }

    public function test_tombol_keputusan_hilang_setelah_revisi_dan_ditolak(): void
    {
        $revisi = $this->createPermohonan('TKT-VERIF-002');
        $this->actingAs($this->bpbdUser)->post(route('verifikasi.keputusan', $revisi->id), [
            'status_keputusan' => 'Revisi',
            'catatan_alasan' => 'Mohon unggah ulang surat kepala desa berstempel.',
        ])->assertRedirect(route('verifikasi.show', $revisi->id));

        $revisiView = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $revisi->id));
        $revisiView->assertOk();
        $revisiView->assertDontSee('Setujui Permohonan Bantuan');
        $revisiView->assertDontSee('Tolak Permohonan');
        $revisiView->assertSee('Menunggu Perbaikan Berkas Desa');

        $ditolak = $this->createPermohonan('TKT-VERIF-003');
        $this->actingAs($this->bpbdUser)->post(route('verifikasi.keputusan', $ditolak->id), [
            'status_keputusan' => 'Ditolak',
            'catatan_alasan' => 'Sumber air terdekat masih memadai untuk warga desa.',
        ])->assertRedirect(route('verifikasi.show', $ditolak->id));

        $ditolakView = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $ditolak->id));
        $ditolakView->assertOk();
        $ditolakView->assertDontSee('Setujui Permohonan Bantuan');
        $ditolakView->assertDontSee('Minta Perbaikan / Revisi Berkas');
        $ditolakView->assertSee('Permohonan Telah Ditolak');
    }

    public function test_url_foto_lapangan_dan_surat_kades_menggunakan_storage_url(): void
    {
        Storage::fake('public');

        $fotoPath = UploadedFile::fake()->image('kondisi.jpg')->store('pengajuan/foto', 'public');
        $suratPath = UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf')->store('pengajuan/surat', 'public');

        $permohonan = Permohonan::create([
            'nomor_tiket' => 'TKT-BERKAS-001',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Menunggu Verifikasi',
            'kk_terdampak' => 100,
            'hari_tanpa_air' => 4,
            'jarak_sumber_air' => 900,
            'jiwa_rentan' => 20,
            'kebutuhan_tangki' => 2,
            'alasan_permohonan' => 'Kekeringan.',
            'skor_ahp_saw' => 70.00,
            'status_kelayakan' => 'Kritis',
            'foto_lapangan' => $fotoPath,
            'surat_kades' => $suratPath,
        ]);

        $response = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $response->assertOk();
        $response->assertSee('/storage/' . $fotoPath, false);
        $response->assertSee('/storage/' . $suratPath, false);
        $response->assertDontSee('/verifikasi/pengajuan/foto/', false);
    }

    public function test_sinkronisasi_berkas_revisi_desa_status_selesai_dan_tautan_penugasan(): void
    {
        Storage::fake('public');

        $pengajuan = Pengajuan::create([
            'nomor_tiket' => 'TKT-FLOW-001',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Diajukan',
            'jumlah_kk' => 100,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1000,
            'alasan_pengajuan' => 'Kekeringan berat.',
            'catatan_revisi_desa' => 'Surat Kades berstempel basah dan foto terbaru sudah diunggah ulang.',
            'waktu_revisi_desa' => now(),
        ]);

        $newSurat = UploadedFile::fake()->create('surat_revisi.pdf', 100, 'application/pdf')->store('pengajuan/surat', 'public');
        $newFoto = UploadedFile::fake()->image('foto_revisi.jpg')->store('pengajuan/foto', 'public');

        BerkasPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'jenis_berkas' => 'surat_kepala_desa',
            'nama_file' => 'surat_revisi.pdf',
            'path_file' => $newSurat,
            'mime_type' => 'application/pdf',
            'ukuran_file' => 100,
        ]);
        BerkasPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'jenis_berkas' => 'foto_kondisi',
            'nama_file' => 'foto_revisi.jpg',
            'path_file' => $newFoto,
            'mime_type' => 'image/jpeg',
            'ukuran_file' => 100,
        ]);

        $permohonan = Permohonan::create([
            'nomor_tiket' => 'TKT-FLOW-001',
            'kode_desa' => $this->desa->kode_desa,
            'status' => 'Menunggu Verifikasi',
            'kk_terdampak' => 100,
            'hari_tanpa_air' => 5,
            'jarak_sumber_air' => 1000,
            'jiwa_rentan' => 20,
            'kebutuhan_tangki' => 2,
            'alasan_permohonan' => 'Kekeringan berat.',
            'skor_ahp_saw' => 75.00,
            'status_kelayakan' => 'Kritis',
            'surat_kades' => 'pengajuan/surat/surat_lama_terhapus.pdf',
            'foto_lapangan' => 'pengajuan/foto/foto_lama.jpg',
        ]);

        // 1. Detail F-04 otomatis menyinkronkan berkas revisi & menampilkan tanggapan desa
        $showRes = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $showRes->assertOk();
        $showRes->assertSee('/storage/' . $newSurat, false);
        $showRes->assertSee('/storage/' . $newFoto, false);
        $showRes->assertSee('Surat Kades berstempel basah dan foto terbaru sudah diunggah ulang.');

        // 2. Saat disetujui & sudah punya penugasan F-05, tautan mengarah ke penugasan.show
        $permohonan->update(['status' => 'Disetujui']);
        $userPenyalur = User::factory()->create(['role' => 'penyalur']);
        $penyalur = Penyalur::create([
            'user_id' => $userPenyalur->id,
            'nama_penyalur' => 'PMI Test',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '0811111111',
            'status' => 'aktif',
        ]);
        $tugas = PenugasanDistribusi::create([
            'kode_penugasan' => 'PNG-FLOW-001',
            'permohonan_id' => $permohonan->id,
            'penyalur_id' => $penyalur->id,
            'ditugaskan_oleh' => $this->bpbdUser->id,
            'tanggal_distribusi' => now()->toDateString(),
            'jam_distribusi' => '08:00',
            'volume_air_liter' => 5000,
            'status' => 'Dijadwalkan',
        ]);

        $assignedRes = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $assignedRes->assertOk();
        $assignedRes->assertSee('Lihat Penugasan Penyalur (PNG-FLOW-001)');
        $assignedRes->assertDontSee('Lanjut ke Penugasan Penyalur');

        // 3. Status Selesai tampil sebagai Selesai Disalurkan (bukan Ditolak)
        $permohonan->update(['status' => 'Selesai']);
        $doneShow = $this->actingAs($this->bpbdUser)->get(route('verifikasi.show', $permohonan->id));
        $doneShow->assertOk();
        $doneShow->assertSee('Selesai Disalurkan');
        $doneShow->assertSee('Penyaluran Bantuan Selesai');
        $doneShow->assertDontSee('Permohonan Telah Ditolak');
    }
}
