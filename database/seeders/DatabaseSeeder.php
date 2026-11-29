<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::create([
            'name' => 'Admin MotoGuide',
            'email' => 'admin@motoguide.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Kategori panduan
        $categories = [
            'Oli Mesin', 'CVT', 'Rantai dan Gear', 'Sistem Pengereman',
            'Ban', 'Aki', 'Busi', 'Filter Udara',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }
    }
}