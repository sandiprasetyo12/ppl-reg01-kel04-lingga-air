<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\PenugasanDistribusi;
use App\Models\Penyalur;
use App\Models\Penyaluran;
use App\Models\Permohonan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

class LaporanPenyaluranTest extends TestCase
{
    use RefreshDatabase;

    protected User $bpbdUser;
    protected User $pmiUser;
    protected Penyalur $penyalurPmi;
    protected User $pdamUser;
    protected Penyalur $penyalurPdam;
    protected Desa $desa1;
    protected Desa $desa2;

    protected function setUp(): void
    {
        parent::setUp();

        Penyaluran::ensureTableExists();

        // Setup BPBD User
        $this->bpbdUser = User::create([
            'username' => 'admin_bpbd_test',
            'password' => bcrypt('password'),
            'role' => 'bpbd',
            'phone' => '081234567890',
        ]);

        // Setup Penyalur 1: PMI
        $this->pmiUser = User::create([
            'username' => 'penyalur_pmi_test',
            'password' => bcrypt('password'),
            'role' => 'penyalur',
            'phone' => '081234567891',
        ]);
        $this->penyalurPmi = Penyalur::create([
            'user_id' => $this->pmiUser->id,
            'nama_penyalur' => 'PMI Purbalingga Test',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '0281-891001',
            'status' => 'aktif',
        ]);

        // Setup Penyalur 2: PDAM
        $this->pdamUser = User::create([
            'username' => 'penyalur_pdam_test',
            'password' => bcrypt('password'),
            'role' => 'penyalur',
            'phone' => '081234567892',
        ]);
        $this->penyalurPdam = Penyalur::create([
            'user_id' => $this->pdamUser->id,
            'nama_penyalur' => 'PDAM Purbalingga Test',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '0281-891002',
            'status' => 'aktif',
        ]);

        // Setup Desa
        $this->desa1 = Desa::firstOrCreate(
            ['kode_desa' => '33.03.11.2005'],
            [
                'nama_desa' => 'Serang',
                'kecamatan' => 'Karangreja',
            ]
        );
        $this->desa2 = Desa::firstOrCreate(
            ['kode_desa' => '33.03.04.2008'],
            [
                'nama_desa' => 'Selakambang',
                'kecamatan' => 'Kaligondang',
            ]
        );

        // Seed Deliveries
        Penyaluran::create([
            'kode_penyaluran' => 'TEST-PMI-001',
            'nomor_tiket' => 'TKT-TEST-001',
            'kode_desa' => $this->desa1->kode_desa,
            'penyalur_id' => $this->penyalurPmi->id,
            'tanggal_penyaluran' => Carbon::now()->subDays(2)->toDateString(),
            'volume_air_liter' => 5000,
            'jumlah_tangki' => 1,
            'status' => 'Terkirim',
            'titik_serah_terima' => 'Bak RT 01',
            'nama_penerima' => 'Pak Budi',
        ]);

        Penyaluran::create([
            'kode_penyaluran' => 'TEST-PDAM-001',
            'nomor_tiket' => 'TKT-TEST-002',
            'kode_desa' => $this->desa2->kode_desa,
            'penyalur_id' => $this->penyalurPdam->id,
            'tanggal_penyaluran' => Carbon::now()->subDays(1)->toDateString(),
            'volume_air_liter' => 10000,
            'jumlah_tangki' => 2,
            'status' => 'Terkirim',
            'titik_serah_terima' => 'Tandon RW 02',
            'nama_penerima' => 'Pak Joko',
        ]);
    }

    /**
     * PBI-022: BPBD dapat melihat rekapitulasi penyaluran dengan filter
     */
    public function test_bpbd_can_view_all_penyaluran_and_filter(): void
    {
        $response = $this->actingAs($this->bpbdUser)->get(route('laporan.index'));
        $response->assertStatus(200);
        $response->assertSee('TEST-PMI-001');
        $response->assertSee('TEST-PDAM-001');
        $response->assertSee('Rekap Penyaluran Air Bersih');

        // Filter by penyalur
        $filterResponse = $this->actingAs($this->bpbdUser)->get(route('laporan.index', [
            'penyalur_id' => $this->penyalurPmi->id,
        ]));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('TEST-PMI-001');
        $filterResponse->assertDontSee('TEST-PDAM-001');

        // Filter kosong menampilkan pesan data tidak tersedia (Acceptance Criteria 2)
        $emptyResponse = $this->actingAs($this->bpbdUser)->get(route('laporan.index', [
            'kecamatan' => 'KecamatanTidakAda',
        ]));
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Data penyaluran tidak tersedia');
    }

    /**
     * PBI-023: Penyalur hanya dapat melihat penyaluran miliknya dan menolak akses data mitra lain
     */
    public function test_penyalur_can_only_view_own_penyaluran_and_cannot_access_others(): void
    {
        // PMI Login
        $response = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.index'));
        $response->assertStatus(200);
        $response->assertSee('TEST-PMI-001');
        $response->assertDontSee('TEST-PDAM-001');

        // Uji manipulasi URL parameter ?penyalur_id= milik penyalur lain
        $manipulatedResponse = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.index', [
            'penyalur_id' => $this->penyalurPdam->id,
        ]));
        $manipulatedResponse->assertStatus(200);
        // Tetap hanya melihat data miliknya sendiri (PMI), data PDAM ditolak / tidak tampil!
        $manipulatedResponse->assertSee('TEST-PMI-001');
        $manipulatedResponse->assertDontSee('TEST-PDAM-001');

        // PDAM Login
        $responsePdam = $this->actingAs($this->pdamUser)->get(route('penyalur.laporan.index'));
        $responsePdam->assertStatus(200);
        $responsePdam->assertSee('TEST-PDAM-001');
        $responsePdam->assertDontSee('TEST-PMI-001');
    }

    /**
     * PBI-024: BPBD dan Penyalur dapat mengekspor laporan ke format Excel (.xlsx) dan PDF (.pdf)
     */
    public function test_export_excel_and_pdf(): void
    {
        // BPBD ekspor Excel (.xlsx asli via Maatwebsite Excel)
        $excelResponse = $this->actingAs($this->bpbdUser)->get(route('laporan.export', ['format' => 'excel']));
        $excelResponse->assertStatus(200);
        $excelResponse->assertHeader('Content-Disposition');
        $this->assertStringContainsString('attachment', $excelResponse->headers->get('Content-Disposition'));
        $this->assertStringContainsString('.xlsx', $excelResponse->headers->get('Content-Disposition'));
        $bpbdExcelText = $this->extractXlsxText($excelResponse->baseResponse);
        $this->assertStringContainsString('TEST-PMI-001', $bpbdExcelText);
        $this->assertStringContainsString('TEST-PDAM-001', $bpbdExcelText);

        // BPBD ekspor PDF (.pdf asli via DomPDF)
        $pdfResponse = $this->actingAs($this->bpbdUser)->get(route('laporan.export', ['format' => 'pdf']));
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $pdfResponse->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        // Pratinjau HTML PDF BPBD memuat judul resmi
        $pdfPreview = $this->actingAs($this->bpbdUser)->get(route('laporan.export', ['format' => 'pdf', 'preview' => 1]));
        $pdfPreview->assertStatus(200);
        $pdfPreview->assertSee('Laporan Rekapitulasi Penyaluran Bantuan Air Bersih Darurat');

        // Penyalur ekspor Excel (hanya miliknya)
        $penyalurExcel = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.export', ['format' => 'excel']));
        $penyalurExcel->assertStatus(200);
        $penyalurExcelText = $this->extractXlsxText($penyalurExcel->baseResponse);
        $this->assertStringContainsString('TEST-PMI-001', $penyalurExcelText);
        $this->assertStringNotContainsString('TEST-PDAM-001', $penyalurExcelText);

        // Penyalur ekspor PDF (binary valid + isolasi data pada konten PDF)
        $penyalurPdf = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.export', ['format' => 'pdf']));
        $penyalurPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $penyalurPdf->getContent());

        $penyalurPdfPreview = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.export', ['format' => 'pdf', 'preview' => 1]));
        $penyalurPdfPreview->assertStatus(200);
        $penyalurPdfPreview->assertSee('TEST-PMI-001');
        $penyalurPdfPreview->assertDontSee('TEST-PDAM-001');
    }

    /**
     * Foto BAST dari storage F-05 dirender dengan URL /storage/ dan URL eksternal tetap utuh,
     * serta export() otomatis menyinkronkan data F-05 terbaru.
     */
    public function test_bast_photo_url_and_export_sync_from_penugasan(): void
    {
        $synced = Penyaluran::create([
            'kode_penyaluran' => 'TEST-BAST-001',
            'nomor_tiket' => 'TKT-BAST-001',
            'kode_desa' => $this->desa1->kode_desa,
            'penyalur_id' => $this->penyalurPmi->id,
            'tanggal_penyaluran' => Carbon::now()->toDateString(),
            'volume_air_liter' => 5000,
            'jumlah_tangki' => 1,
            'status' => 'Terkirim',
            'foto_bukti' => 'penugasan/bast/sample-bast.jpg',
        ]);

        $external = Penyaluran::make([
            'foto_bukti' => 'https://example.com/bast.jpg',
        ]);

        $this->assertStringEndsWith('/storage/penugasan/bast/sample-bast.jpg', (string) $synced->foto_bukti_url);
        $this->assertSame('https://example.com/bast.jpg', $external->foto_bukti_url);

        $bpbdIndex = $this->actingAs($this->bpbdUser)->get(route('laporan.index'));
        $bpbdIndex->assertStatus(200);
        $bpbdIndex->assertSee('/storage/penugasan/bast/sample-bast.jpg', false);

        $penyalurIndex = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.index'));
        $penyalurIndex->assertStatus(200);
        $penyalurIndex->assertSee('/storage/penugasan/bast/sample-bast.jpg', false);

        // Pastikan endpoint export() menyinkronkan PenugasanDistribusi yang belum masuk penyalurans
        $permohonan = Permohonan::create([
            'nomor_tiket' => 'TKT-SYNC-999',
            'kode_desa' => $this->desa2->kode_desa,
            'status' => 'Disetujui',
            'kk_terdampak' => 50,
            'hari_tanpa_air' => 3,
            'jarak_sumber_air' => 800,
            'kebutuhan_tangki' => 1,
            'skor_ahp_saw' => 55.00,
        ]);

        PenugasanDistribusi::create([
            'kode_penugasan' => 'DIST-SYNC-999',
            'permohonan_id' => $permohonan->id,
            'penyalur_id' => $this->penyalurPmi->id,
            'ditugaskan_oleh' => $this->bpbdUser->id,
            'tanggal_distribusi' => Carbon::now()->toDateString(),
            'jam_distribusi' => '09:00',
            'volume_air_liter' => 5000,
            'status' => 'Dijadwalkan',
        ]);

        $exportResp = $this->actingAs($this->bpbdUser)->get(route('laporan.export', ['format' => 'excel']));
        $exportResp->assertStatus(200);
        $this->assertStringContainsString('DIST-SYNC-999', $this->extractXlsxText($exportResp->baseResponse));

        // Nama penerima yang sudah dikonfirmasi custom tidak tertimpa saat sync ulang
        Penyaluran::where('kode_penyaluran', 'DIST-SYNC-999')->update(['nama_penerima' => 'Ketua RT 02 Setempat']);
        Penyaluran::syncAllFromPenugasanDistribusi();
        $this->assertDatabaseHas('penyalurans', [
            'kode_penyaluran' => 'DIST-SYNC-999',
            'nama_penerima' => 'Ketua RT 02 Setempat',
        ]);
    }

    /**
     * Ekspor mengikuti filter aktif, isolasi parameter di route ekspor penyalur, dan otorisasi role.
     */
    public function test_filtered_export_export_isolation_and_role_authorization(): void
    {
        // Otorisasi antar-role
        $this->actingAs($this->pmiUser)->get(route('laporan.index'))->assertStatus(403);
        $this->actingAs($this->bpbdUser)->get(route('penyalur.laporan.index'))->assertStatus(403);

        // BPBD ekspor dengan filter kecamatan aktif (hanya Karangreja -> TEST-PMI-001)
        $filteredExcel = $this->actingAs($this->bpbdUser)->get(route('laporan.export', [
            'format' => 'excel',
            'kecamatan' => 'Karangreja',
        ]));
        $filteredExcel->assertStatus(200);
        $filteredExcelText = $this->extractXlsxText($filteredExcel->baseResponse);
        $this->assertStringContainsString('TEST-PMI-001', $filteredExcelText);
        $this->assertStringNotContainsString('TEST-PDAM-001', $filteredExcelText);

        $filteredPdfPreview = $this->actingAs($this->bpbdUser)->get(route('laporan.export', [
            'format' => 'pdf',
            'preview' => 1,
            'kecamatan' => 'Karangreja',
        ]));
        $filteredPdfPreview->assertStatus(200);
        $filteredPdfPreview->assertSee('TEST-PMI-001');
        $filteredPdfPreview->assertDontSee('TEST-PDAM-001');

        // Manipulasi ?penyalur_id= pada route ekspor penyalur tetap hanya mengekspor milik penyalur login
        $manipulatedExcel = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.export', [
            'format' => 'excel',
            'penyalur_id' => $this->penyalurPdam->id,
        ]));
        $manipulatedExcel->assertStatus(200);
        $manipulatedText = $this->extractXlsxText($manipulatedExcel->baseResponse);
        $this->assertStringContainsString('TEST-PMI-001', $manipulatedText);
        $this->assertStringNotContainsString('TEST-PDAM-001', $manipulatedText);

        $manipulatedPdf = $this->actingAs($this->pmiUser)->get(route('penyalur.laporan.export', [
            'format' => 'pdf',
            'preview' => 1,
            'penyalur_id' => $this->penyalurPdam->id,
        ]));
        $manipulatedPdf->assertStatus(200);
        $manipulatedPdf->assertSee('TEST-PMI-001');
        $manipulatedPdf->assertDontSee('TEST-PDAM-001');
    }

    private function extractXlsxText(mixed $response): string
    {
        $this->assertInstanceOf(BinaryFileResponse::class, $response);
        $spreadsheet = IOFactory::load($response->getFile()->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        $values = [];
        foreach ($sheet->toArray() as $row) {
            foreach ($row as $cell) {
                if ($cell !== null && $cell !== '') {
                    $values[] = (string) $cell;
                }
            }
        }

        return implode("\n", $values);
    }
}
