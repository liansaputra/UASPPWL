<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // =========================
        // 1. AKUN ADMIN
        // =========================
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // =========================
        // 2. AKUN USER CONTOH
        // =========================
        User::create([
            'name' => 'LIAN',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // =========================
        // 3. DATA KATEGORI DRONE
        // =========================
        $categories = [
            'Cinematic',
            'Photography',
            'Videography',
            'Mapping & Survey',
            'FPV Racing',
            'Long Range',
            'Industrial Inspection',
            'Agriculture (Spraying)',
            'Search & Rescue',
            'Heavy Lift / Payload',
            'Beginner / Entry Level',
            'Professional',
            'Indoor Drone',
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}
