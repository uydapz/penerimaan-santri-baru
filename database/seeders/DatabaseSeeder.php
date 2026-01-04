<?php 

use App\Models\User;
use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat 10 User dan Registration secara eksplisit
        $users = User::factory(50)->create();

        $users->each(function ($user) {
            $registration = Registration::factory()->create([
                'user_id' => $user->id
            ]);

            Payment::factory()->create([
                'registrations_id' => $registration->id
            ]);
        });
    }
}
