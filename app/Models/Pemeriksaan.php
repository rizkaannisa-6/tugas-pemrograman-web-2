<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeriksaan extends Model
{
    /** @use HasFactory<\Database\Factories\PemeriksaanFactory> */
    use HasFactory;

    protected $fillable = [
    'dokter_id',
    'pasien_id',
    'tanggal_pemeriksaan',
    'keluhan',
    'diagnosis',
    'tindakan',
    'biaya',
    'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal_pemeriksaan' => 'date','biaya' => 'decimal:2',];
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }
}


