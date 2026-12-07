<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Topping;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->createStaffAccount(config('siko.admin.name'), config('siko.admin.email'), config('siko.admin.password'), User::ROLE_ADMIN);
        $this->createStaffAccount(config('siko.cashier.name'), config('siko.cashier.email'), config('siko.cashier.password'), User::ROLE_KASIR);

        foreach ([
            ['name' => 'Mie Goreng', 'description' => 'Mie goreng khas Mie Siko', 'base_price' => 10000],
            ['name' => 'Mie Lacah (Nyemek)', 'description' => 'Mie dengan kuah nyemek', 'base_price' => 10000],
            ['name' => 'Mie Kuah', 'description' => 'Mie dengan kuah', 'base_price' => 10000],
        ] as $variant) {
            Variant::updateOrCreate(['name' => $variant['name']], $variant + ['is_available' => true]);
        }

        foreach ([
            ['name' => 'Level 1 - Setek Seh', 'extra_price' => 0],
            ['name' => 'Level 2 - Sero Lo Mah', 'extra_price' => 1000],
            ['name' => 'Level 3 - Hayo Lo Mah', 'extra_price' => 2000],
            ['name' => 'Level 4 - Kacau Lo Mah', 'extra_price' => 3000],
            ['name' => 'Level 5 - Sana E Ko', 'extra_price' => 4000],
        ] as $level) {
            Level::updateOrCreate(['name' => $level['name']], $level + ['is_available' => true]);
        }

        foreach (['Telur', 'Sosis', 'Nugget', 'Bakso'] as $name) {
            Topping::updateOrCreate(['name' => $name], ['extra_price' => 3000, 'is_available' => true]);
        }
    }

    private function createStaffAccount(?string $name, ?string $email, ?string $password, string $role): void
    {
        if (blank($email) || blank($password)) {
            return;
        }

        User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => $role]);
    }
}
