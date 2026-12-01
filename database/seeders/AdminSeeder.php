<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::exists()) {
            return;
        }

        if (! config('admin.email') || ! config('admin.password')) {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di .env');
        }

        User::create([
            'name' => 'Admin',
            'email' => config('admin.email'),
            'password' => config('admin.password'),
        ]);
    }
}
