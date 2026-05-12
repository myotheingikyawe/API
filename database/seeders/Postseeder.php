<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class Postseeder extends Seeder
{
    public function run(): void
    {
        $user = User::inRandomOrder()->first();
        $category = Category::inRandomOrder()->first();

        Post::create([
            'name' => fake()->name(),
            'description' => fake()->text(),
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);
    }
}
