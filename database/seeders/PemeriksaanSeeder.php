<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Database\Seeder;

class PemeriksaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokters = Dokter::all();
        $pasiens = Pasien::all();

        if ($dokters->isEmpty() || $pasiens->isEmpty()) {
            return;
        }

        foreach (range(1, 10) as $i) {
            Pemeriksaan::create([
                'dokter_id' => $dokters->random()->id,
                'pasien_id' => $pasiens->random()->id,
                'tanggal_pemeriksaan' => now()->subDays($i)->toDateString(),
                'keluhan' => 'Keluhan pasien contoh ' . $i,
                'diagnosis' => 'Diagnosis pemeriksaan contoh ' . $i,
                'tindakan' => 'Pemeriksaan dan konsultasi',
                'biaya' => 100000,
                'catatan' => 'Data contoh untuk pengujian',
            ]);
        }
    }
}
