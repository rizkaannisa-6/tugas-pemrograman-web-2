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

        Pemeriksaan::factory(100)->state(fn() => [
            'dokter_id' => $dokters->random()->id,
            'pasien_id' => $pasiens->random()->id,
        ])->create();
    }
}
