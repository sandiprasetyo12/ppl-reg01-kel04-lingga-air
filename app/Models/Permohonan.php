<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Permohonan extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'rincian_kriteria' => 'array',
        'skor_ahp_saw' => 'float',
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class, 'kode_desa', 'kode_desa');
    }

    public function keputusanPermohonans()
    {
        return $this->hasMany(KeputusanPermohonan::class)->latest();
    }

    public function penugasans()
    {
        return $this->hasMany(PenugasanDistribusi::class, 'permohonan_id')->latest();
    }

    public function getSuratKadesUrlAttribute(): ?string
    {
        return $this->resolveBerkasUrl($this->surat_kades);
    }

    public function getFotoLapanganUrlAttribute(): ?string
    {
        return $this->resolveBerkasUrl($this->foto_lapangan);
    }

    /**
     * Ubah path berkas publik F-03/F-04 menjadi URL yang valid baik untuk URL eksternal maupun disk public.
     */
    private function resolveBerkasUrl(?string $path): ?string
    {
        $value = trim((string) ($path ?? ''));
        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/')) {
            return $value;
        }

        $normalized = ltrim($value, '/');
        if (str_starts_with($normalized, 'storage/')) {
            $diskPath = substr($normalized, strlen('storage/'));

            return Storage::disk('public')->exists($diskPath) ? asset($normalized) : null;
        }

        return Storage::disk('public')->exists($normalized)
            ? Storage::url($normalized)
            : null;
    }
}
