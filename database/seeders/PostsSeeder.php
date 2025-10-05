<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;  // Importando o Faker
class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $faker = Faker::create();

        for($i = 1; $i < 30; $i++){
            Post::create([
                'name' => $faker->name,
                'comment' => $faker->text
            ]);
        }
    }
}
