<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Fundraiser
        $admin = User::create([
            'name'     => 'Admin Crowdfunding',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $fundraiser = User::create([
            'name'     => 'Relawan Nusantara',
            'email'    => 'fundraiser@example.com',
            'password' => Hash::make('password123'),
            'role'     => 'fundraiser',
        ]);

        // 2. Kategori
        $bencana = Category::create(['name' => 'Bencana Alam', 'slug' => 'bencana-alam']);
        $pendidikan = Category::create(['name' => 'Pendidikan', 'slug' => 'pendidikan']);

        // 3. Contoh Kampanye Aktif
        Campaign::create([
            'user_id'          => $fundraiser->id,
            'category_id'      => $bencana->id,
            'title'            => 'Bantuan Darurat Banjir Bandang',
            'slug'             => 'bantuan-darurat-banjir-bandang',
            'description'      => 'Penggalangan dana logistik, makanan siap saji, dan selimut untuk warga terdampak.',
            'target_amount'    => 50000000,
            'collected_amount' => 12500000,
            'deadline'         => now()->addDays(30)->toDateString(),
            'status'           => 'active',
        ]);
    }
}