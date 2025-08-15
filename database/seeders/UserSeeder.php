<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'avatar' => 'https://st4.depositphotos.com/5934840/23454/v/450/depositphotos_234542254-stock-illustration-man-profile-smiling-cartoon-vector.jpg',
            'role' => 'Administrador',
            'password' => bcrypt('admin123')
        ]);
    }
}
