<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(6);
        return [
            'title' => $title,
            'excerpt' => $this->faker->paragraph(),
            'content' => $this->faker->paragraphs(5, true),
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'category' => $this->faker->randomElement(['Technology', 'Business', 'Health', 'Travel', 'Education']),
            'image' => 'assets/img/blog/default.jpg', // put one default image
            'author_name' => $this->faker->name(),
            'author_image' => 'assets/img/authors/default.png',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
