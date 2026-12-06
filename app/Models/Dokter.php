<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dokter',
        'nomor_sip',
        'spesialisasi',
        'no_hp',
        'alamat',
        'status',
    ];

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'dokter_id');
    }
}
