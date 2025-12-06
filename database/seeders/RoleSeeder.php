<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Roles baru
        $roles = ['program', 'berita', 'teknik', 'kmb', 'promo', 'umum', 'tata_usaha', 'pengembangan_usaha', 'keuangan', 'admin'];

        // Buat user contoh untuk setiap role
        foreach ($roles as $role) {
            $user = User::create([
                'name' => ucfirst($role) . ' User',
                'email' => $role . '@gmail.com',
                'password' => bcrypt('password'),
                'role' => $role,
            ]);
        }
    }
}
