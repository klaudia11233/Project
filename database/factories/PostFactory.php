<?php

namespace Database\Factories;

use App\Models\User;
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
    public function definition(): array
    {
        return [
            'uuid' => $this->faker->uuid(),
            'title' => $this->faker->words(3, true),
            'images' => [],
            'background_music_url' => $this->faker->optional()->url(),
            'background_music_file' => null,
            'user_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
