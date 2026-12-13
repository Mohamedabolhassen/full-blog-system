<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence();

        return [
            'image'        => null,
            'title'        => $title,
            'slug'         => Str::slug($title),
            'content'      => fake()->paragraphs(5, true),
            'category_id'  => Category::factory(),
            'user_id'      => User::factory(),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year'),
        ];
    }
}