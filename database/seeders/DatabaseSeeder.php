<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = config('app.admin.email');
        $password = config('app.admin.password');

        if (blank($password)) {
            $password = Str::password(16);
            $this->command?->warn("ADMIN_PASSWORD is not set in .env, so a random one was generated: {$password}");
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin',
                'phone' => '0910000000',
                'is_active' => 1,
                'password' => Hash::make($password),
            ]
        );
    }
}
