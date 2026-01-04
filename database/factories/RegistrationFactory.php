<?php

namespace Database\Factories;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),  // Menggunakan factory untuk User
            'regist_number' => 'PSB' . now()->format('Ymd') . '-' . fake()->numberBetween(1000, 9999),
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'nik' => fake()->unique()->numerify('###############'),
            'nisn' => fake()->unique()->numerify('##########'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(),
            'jalan_dusun' => fake()->streetAddress(),
            'desa_kelurahan' => fake()->streetName(),
            'kecamatan' => fake()->word(),
            'kabupaten_kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->postcode(),
            'tempat_tinggal' => fake()->randomElement(['Rumah', 'Kos', 'Apartemen']),
            'deskripsi_tempat_tinggal' => fake()->sentence(),
            'penyakit' => fake()->word(),
            'penanganan_khusus' => fake()->boolean(50),
            'deskripsi_penanganan' => fake()->sentence(),
            'jenjang_pendidikan' => fake()->randomElement(['SMA', 'S1', 'S2']),
            'riwayat_pendidikan_formal' => fake()->sentence(),
            'riwayat_pesantren' => fake()->optional()->sentence(),
            'ukuran_baju' => fake()->randomElement(['S', 'M', 'L']),
            'ukuran_songkok' => fake()->randomElement(['S', 'M', 'L']),
            'nama_ayah' => fake()->name(),
            'nik_ayah' => fake()->numerify('###############'),
            'pekerjaan_ayah' => fake()->jobTitle(),
            'penghasilan_ayah' => fake()->randomNumber(5),
            'nama_ibu' => fake()->name(),
            'nik_ibu' => fake()->numerify('###############'),
            'pekerjaan_ibu' => fake()->jobTitle(),
            'penghasilan_ibu' => fake()->randomNumber(5),
            'nomor_telepon' => fake()->phoneNumber(),
            'fileKTP' => fake()->word() . '.jpg',
            'fileKK' => fake()->word() . '.pdf',
            'fileAkta' => fake()->word() . '.png',
            'fileIjazah' => fake()->optional()->word() . '.jpg',
            'fileSK' => fake()->optional()->word() . '.pdf',
            'form_generated' => 0,
        ];
    }
}
