<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedbackPenyaluran extends Model
{
    use HasFactory;

    protected $table = 'feedback_penyaluran';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'rating_kualitas_air' => 'integer',
            'rating_ketepatan_waktu' => 'integer',
            'waktu_tanggapan' => 'datetime',
        ];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(PenugasanDistribusi::class, 'penugasan_distribusi_id');
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditanggapi_oleh');
    }
}
