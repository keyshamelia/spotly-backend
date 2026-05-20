<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'Studio Foto',  'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Meeting Room',  'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Coworking',     'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Boardroom',     'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}