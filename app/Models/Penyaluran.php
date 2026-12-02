<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Penyaluran extends Model
{
    use HasFactory;

    protected $table = 'penyalurans';

    protected $guarded = [];

    protected $casts = [
        'tanggal_penyaluran' => 'date',
        'volume_air_liter' => 'integer',
        'jumlah_tangki' => 'integer',
    ];

    protected static bool $isSeeding = false;

    /**
     * Memastikan tabel penyalurans tersedia secara otomatis dan terisi data awal jika kosong
     */
    public static function ensureTableExists(): void
    {
        if (static::$isSeeding) {
            return;
        }

        if (!Schema::hasTable('penyalurans')) {
            Schema::create('penyalurans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_penyaluran', 30)->unique();
                $table->string('nomor_tiket', 50)->nullable()->index();
                $table->string('kode_desa', 20)->index();
                $table->foreignId('penyalur_id')->nullable()->constrained('penyalurs')->nullOnDelete();
                $table->date('tanggal_penyaluran');
                $table->integer('volume_air_liter')->default(5000);
                $table->integer('jumlah_tangki')->default(1);
                $table->enum('status', ['Terkirim', 'Dalam Pengiriman', 'Dijadwalkan', 'Kendala'])->default('Terkirim');
                $table->string('titik_serah_terima')->nullable();
                $table->string('nama_penerima')->nullable();
                $table->string('no_telepon_penerima', 25)->nullable();
                $table->string('armada_nopol', 20)->nullable();
                $table->string('nama_driver')->nullable();
                $table->text('catatan')->nullable();
                $table->string('foto_bukti')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Relasi ke Mitra Penyalur (PMI, PDAM, BPBD)
     */
    public function penyalur(): BelongsTo
    {
        return $this->belongsTo(Penyalur::class, 'penyalur_id');
    }

    /**
     * Relasi ke Desa
     */
    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'kode_desa', 'kode_desa');
    }

    /**
     * Relasi opsional ke Permohonan
     */
    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'nomor_tiket', 'nomor_tiket');
    }

    /**
     * Scope Filter Multi-Kriteria untuk PBI-022 & PBI-023
     */
    public function scopeFilter($query, array $filters)
    {
        // Filter Periode Tanggal Mulai
        if (!empty($filters['start_date'])) {
            $query->whereDate('tanggal_penyaluran', '>=', $filters['start_date']);
        }

        // Filter Periode Tanggal Selesai
        if (!empty($filters['end_date'])) {
            $query->whereDate('tanggal_penyaluran', '<=', $filters['end_date']);
        }

        // Filter Kecamatan
        if (!empty($filters['kecamatan'])) {
            $query->whereHas('desa', function ($q) use ($filters) {
                $q->where('kecamatan', $filters['kecamatan']);
            });
        }

        // Filter Mitra Penyalur
        if (!empty($filters['penyalur_id'])) {
            $query->where('penyalur_id', $filters['penyalur_id']);
        }

        // Filter Status Penyaluran
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }

    /**
     * Hasilkan URL foto bukti BAST yang valid untuk URL eksternal maupun path storage F-05.
     */
    public function getFotoBuktiUrlAttribute(): ?string
    {
        $path = trim((string) ($this->foto_bukti ?? ''));
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }

    /**
     * Sinkronkan satu record PenugasanDistribusi (F-05) ke tabel penyalurans (F-08).
     */
    public static function syncFromPenugasan(PenugasanDistribusi $penugasan): void
    {
        self::ensureTableExists();

        $penugasan->loadMissing(['permohonan.desa', 'penyalur', 'buktiPenyaluran']);
        $permohonan = $penugasan->permohonan;
        $desa = $permohonan?->desa;
        $penyalur = $penugasan->penyalur;
        $latestBukti = $penugasan->buktiPenyaluran->first();

        if (!$permohonan || !$permohonan->kode_desa) {
            return;
        }

        $mappedStatus = match ($penugasan->status) {
            'Selesai' => 'Terkirim',
            'Dalam Perjalanan', 'Tiba di Lokasi' => 'Dalam Pengiriman',
            default => 'Dijadwalkan',
        };

        $kapasitas = max(1, (int) ($penyalur->kapasitas_tangki_liter ?? 5000));
        $jumlahTangki = max(1, (int) ceil($penugasan->volume_air_liter / $kapasitas));
        $existing = self::where('kode_penyaluran', $penugasan->kode_penugasan)->first();

        self::updateOrCreate(
            ['kode_penyaluran' => $penugasan->kode_penugasan],
            [
                'nomor_tiket' => $permohonan->nomor_tiket,
                'kode_desa' => $permohonan->kode_desa,
                'penyalur_id' => $penugasan->penyalur_id,
                'tanggal_penyaluran' => $penugasan->tanggal_distribusi,
                'volume_air_liter' => (int) $penugasan->volume_air_liter,
                'jumlah_tangki' => $jumlahTangki,
                'status' => $mappedStatus,
                'titik_serah_terima' => $desa?->lokasi_drop_point ?: ('Balai Desa ' . ($desa?->nama_desa ?? '')),
                'nama_penerima' => $existing?->nama_penerima ?: $desa?->nama_pj,
                'no_telepon_penerima' => $desa?->no_wa,
                'armada_nopol' => $penugasan->armada_nopol,
                'nama_driver' => $penugasan->nama_driver,
                'catatan' => $latestBukti?->catatan_kendala ?: $penugasan->catatan_admin,
                'foto_bukti' => $latestBukti?->path_foto,
            ]
        );
    }

    /**
     * Sinkronkan seluruh penugasan F-05 yang belum/sudah ada ke tabel penyalurans.
     */
    public static function syncAllFromPenugasanDistribusi(): void
    {
        if (!Schema::hasTable('penugasan_distribusi')) {
            return;
        }

        PenugasanDistribusi::with(['permohonan.desa', 'penyalur', 'buktiPenyaluran'])
            ->get()
            ->each(fn (PenugasanDistribusi $p) => self::syncFromPenugasan($p));
    }
}
