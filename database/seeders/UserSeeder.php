<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function PHPSTORM_META\map;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = DB::table('users')->insert([
            ['name' => "admin", 
            'email' => 'admin@admin.com', 
            'email_verified_at' => now(),
             'role' => "admin",
             'password' => bcrypt('admin')
        ], 
            ['name' => "user", 
            'email' => 'user@user.com', 
            'email_verified_at' => now(),
             'role' => "user", 
             'password' => bcrypt('user')

        ], 
        ]
        );
    }
}
