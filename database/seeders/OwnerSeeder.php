
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('OWNER_PASSWORD');

        if (empty($password)) {
            $this->command?->warn(
                'Owner tidak dibuat karena OWNER_PASSWORD belum diatur.'
            );

            return;
        }

        User::updateOrCreate(
            ['email' => env('OWNER_EMAIL', 'pemilik@koskuki.com')],
            [
                'name' => 'Pemilik Kos',
                'password' => $password,
                'role' => 'pemilik',
            ]
        );
    }
}
