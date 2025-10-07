<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author_id' => User::factory(),
            'slug' => Str::slug(fake()->sentence()),
            'body' => fake()->realTextBetween(600, 1800)
        ];
    }

    public function withCategories($min = 1, $max = 3)
    {
        return $this->afterCreating(function (Post $post) use ($min, $max) {
            $count = rand($min, $max);
            $categories = Category::inRandomOrder()->take($count)->pluck('id');

            $post->categories()->attach($categories);
        });
    }
}
