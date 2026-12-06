<?php

namespace Database\Factories;

use App\Models\Pasien;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pasien>
 */
class PasienFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisKelamin = fake()->randomElement(['Laki-laki', 'Perempuan']);

        $namaDepan = $jenisKelamin === 'Laki-laki'
            ? fake()->firstNameMale()
            : fake()->firstNameFemale();

        return [
            'no_rekam_medis' => fake()->unique()->numerify('RM-######'),
            'nama_pasien' => $namaDepan . ' ' . fake()->lastName(),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => fake()->dateTimeBetween('-90 years', '-1 day')->format('Y-m-d'),
            'alamat' => fake()->address(),
            'no_telepon' => fake()->numerify('08##########'),
            'golongan_darah' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
        ];
    }
}
