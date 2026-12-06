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
        $variasi = [
            [
                'keluhan' => 'Demam naik turun dan nyeri otot sejak 2 hari lalu',
                'diagnosis' => 'Infeksi saluran pernapasan atas (ISPA)',
                'tindakan' => 'Pemeriksaan fisik umum dan pemberian antipiretik',
                'biaya' => 125000,
                'catatan' => 'Perbanyak minum air putih dan kontrol jika demam berlanjut',
            ],
            [
                'keluhan' => 'Perih di ulu hati dan mual setelah makan',
                'diagnosis' => 'Gastritis akut',
                'tindakan' => 'Konsultasi medis dan pemberian obat pelindung lambung',
                'biaya' => 115000,
                'catatan' => 'Makan teratur dalam porsi kecil, hindari pedas dan asam',
            ],
            [
                'keluhan' => 'Batuk kering dan tenggorokan terasa nyeri saat menelan',
                'diagnosis' => 'Faringitis akut',
                'tindakan' => 'Pemeriksaan tenggorokan dan terapi simptomatik',
                'biaya' => 95000,
                'catatan' => 'Hindari minuman dingin dan istirahat suara',
            ],
            [
                'keluhan' => 'Sakit kepala berdenyut dan badan terasa lemas',
                'diagnosis' => 'Tension headache',
                'tindakan' => 'Pengukuran tekanan darah dan pemberian analgesik',
                'biaya' => 85000,
                'catatan' => 'Kurangi begadang dan pantau tekanan darah secara berkala',
            ],
            [
                'keluhan' => 'Gatal kemerahan pada lengan setelah terpapar debu',
                'diagnosis' => 'Dermatitis kontak alergi',
                'tindakan' => 'Pemeriksaan kulit dan pemberian salep kortikosteroid',
                'biaya' => 140000,
                'catatan' => 'Hindari pemicu alergi dan jangan menggaruk area ruam',
            ],
        ];

        $item = fake()->randomElement($variasi);

        return [
            'dokter_id' => Dokter::inRandomOrder()->value('id') ?? Dokter::factory(),
            'pasien_id' => Pasien::inRandomOrder()->value('id') ?? Pasien::factory(),
            'tanggal_pemeriksaan' => fake()->dateTimeBetween('-90 days', 'now'),
            'keluhan' => $item['keluhan'],
            'diagnosis' => $item['diagnosis'],
            'tindakan' => $item['tindakan'],
            'biaya' => $item['biaya'],
            'catatan' => $item['catatan'],
        ];
    }
}
