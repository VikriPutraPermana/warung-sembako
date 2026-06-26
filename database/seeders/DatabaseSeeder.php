<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['username' => 'kasir1'],
            ['name' => 'Kasir 1', 'password' => Hash::make('kasir123'), 'role' => 'kasir']
        );

        $this->call([ProductSeeder::class, SettingSeeder::class]);
    }
}
