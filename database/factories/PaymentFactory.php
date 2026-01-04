<?php

namespace Database\Factories;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Registration>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'registrations_id' => Registration::factory(),  // Menggunakan factory untuk regist
            'status_payment' => 0,
            'bukti_tf' => fake()->word() . '.png',
            'keterangan' => null,
        ];
    }
}
