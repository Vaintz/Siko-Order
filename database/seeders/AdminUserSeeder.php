<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('siko.admin.name');
        $email = config('siko.admin.email');
        $password = config('siko.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'SICO_ADMIN_EMAIL dan SICO_ADMIN_PASSWORD wajib diisi sebelum menjalankan AdminUserSeeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name ?: 'Administrator Mie Siko',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}
