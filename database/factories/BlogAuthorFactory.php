<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Stephenjude\FilamentBlog\Models\Author;

/**
 * Factory for creating blog author models.
 *
 * @extends Factory<Author>
 */
class BlogAuthorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Author::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'name' => $name,
            'email' => $this->faker->unique()->safeEmail(),
            'photo' => 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=7F9CF5&background=EBF4FF',
            // bio' => $this->faker->paragraph(),
            'github_handle' => $this->faker->userName(),
            'twitter_handle' => $this->faker->userName(),
        ];
    }
}
