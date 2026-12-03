<?php

namespace Database\Factories;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pemeriksaan>
 */
class PemeriksaanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dokter_id' => Dokter::factory(),
            'pasien_id' => Pasien::factory(),
            'tanggal_pemeriksaan' => fake()->date(),
            'keluhan' => fake()->sentence(),
            'diagnosis' => fake()->sentence(),
            'tindakan' => fake()->sentence(),
            'biaya' => fake()->randomFloat(2, 50000, 500000),
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
