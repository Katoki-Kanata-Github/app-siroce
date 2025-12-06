<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $categories = [
        ['name' => 'UP Bendahara',     'slug' => 'up-bendahara',     'has_sub_category' => true],
        ['name' => 'PNBP',             'slug' => 'pnbp',             'has_sub_category' => false],
        ['name' => 'SPM',              'slug' => 'spm',              'has_sub_category' => false],
        ['name' => 'Laporan Keuangan', 'slug' => 'laporan-keuangan','has_sub_category' => false],
    ];

    foreach ($categories as $cat) {
        $category = \App\Models\Category::create([
            'name'             => $cat['name'],
            'slug'             => $cat['slug'],
            'has_sub_category' => $cat['has_sub_category'],
        ]);

        // Hanya UP Bendahara yang punya sub kategori
        if ($cat['has_sub_category']) {
            \App\Models\SubCategory::insert([
                ['category_id' => $category->id, 'name' => 'KKP', 'slug' => 'kkp', 'created_at' => now(), 'updated_at' => now()],
                ['category_id' => $category->id, 'name' => 'RM',  'slug' => 'rm',  'created_at' => now(), 'updated_at' => now()],
                ['category_id' => $category->id, 'name' => 'TUP', 'slug' => 'tup', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
}
