<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    use WithoutModelEvents;
    public function run(): void {
        $this->createStaffAccount(config('siko.admin.name'), config('siko.admin.email'), config('siko.admin.password'), User::ROLE_ADMIN);
        $this->createStaffAccount(config('siko.cashier.name'), config('siko.cashier.email'), config('siko.cashier.password'), User::ROLE_KASIR);
    }
    private function createStaffAccount(?string $name, ?string $email, ?string $password, string $role): void {
        if (blank($email) || blank($password)) { return; }
        User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => $role]);
    }
}
