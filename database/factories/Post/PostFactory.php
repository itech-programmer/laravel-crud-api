<?php

namespace Database\Factories\Post;

use App\Models\Post\Post;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'body' => $this->faker->paragraph(),
        ];
    }

    public function withUser(): static
    {
        return $this->for(User::factory(), 'user');
    }
}
