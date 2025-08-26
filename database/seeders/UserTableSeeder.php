<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
    	 DB::table('users')->insert([
            'name' => 'Hari',
            'email' => 'hari@example.com',
            'password' => bcrypt('password123'),
        ]);
    }
}
