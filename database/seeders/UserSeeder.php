<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $name = trim((string) env('SEED_ADMIN_NAME'));
        $email = trim((string) env('SEED_ADMIN_EMAIL'));
        $password = (string) env('SEED_ADMIN_PASSWORD');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'nama' => $name,
                'role' => 'admin',
                'password' => Hash::make($password),
            ],
        );
    }
}
