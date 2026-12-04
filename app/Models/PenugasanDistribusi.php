<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PenugasanDistribusi extends Model
{
    use HasFactory;

    public const STATUS_FLOW = [
        'Dijadwalkan' => 'Dalam Perjalanan',
        'Dalam Perjalanan' => 'Tiba di Lokasi',
        'Tiba di Lokasi' => 'Selesai',
    ];

    protected $table = 'penugasan_distribusi';

    protected $guarded = [];

    protected $casts = [
        'tanggal_distribusi' => 'date',
        'volume_air_liter' => 'integer',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class, 'permohonan_id');
    }

    public function penyalur(): BelongsTo
    {
        return $this->belongsTo(Penyalur::class, 'penyalur_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditugaskan_oleh');
    }

    public function buktiPenyaluran(): HasMany
    {
        return $this->hasMany(BuktiPenyaluran::class, 'penugasan_distribusi_id')->latest('waktu_unggah');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(FeedbackPenyaluran::class, 'penugasan_distribusi_id');
    }

    public function nextAllowedStatus(): ?string
    {
        return self::STATUS_FLOW[$this->status] ?? null;
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        return $this->nextAllowedStatus() === $targetStatus;
    }

    public static function generateKodePenugasan(): string
    {
        $prefix = 'PNG-' . Carbon::now()->format('Ymd') . '-';
        $latest = self::where('kode_penugasan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest->kode_penugasan, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
