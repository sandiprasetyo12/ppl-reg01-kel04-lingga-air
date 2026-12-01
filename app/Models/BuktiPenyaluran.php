<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiPenyaluran extends Model
{
    use HasFactory;

    protected $table = 'bukti_penyaluran';

    protected $guarded = [];

    protected $casts = [
        'ukuran_file' => 'integer',
        'waktu_unggah' => 'datetime',
    ];

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(PenugasanDistribusi::class, 'penugasan_distribusi_id');
    }
}
