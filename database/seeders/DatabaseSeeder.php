<?php

namespace Database\Seeders;

use App\Models\Categories;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */


    public function run(): void
    {


        User::factory()->create([
            // "name" => "test",
            "email" => "test@example.com",
        ]);
        $categories = [
            'Technology',
            'Health',
            'Business',
            'Education',
            'Science',
            'Sports',
            'Entertainment',
            'Lifestyle',
        ];



        foreach ($categories as $category) {
            Categories::create([
                'name' => $category,
            ]);
        }

        // Post::factory(100)->create();
    }
}
