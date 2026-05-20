<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // Tambahin ini bos!

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'customer']);
    }
}