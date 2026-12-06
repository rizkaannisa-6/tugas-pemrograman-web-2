<?php

namespace Database\Factories;

use App\Models\Dokter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dokter>
 */
class DokterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_dokter' => 'dr. ' . fake()->firstName() . ' ' . fake()->lastName(),
            'nomor_sip' => fake()->unique()->numerify('SIP-########'),
            'spesialisasi' => fake()->randomElement([
                'Umum',
                'Anak',
                'Gigi',
                'Penyakit Dalam',]),
            'no_hp' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
            'status' => 'Aktif',
        ];
    }
}
