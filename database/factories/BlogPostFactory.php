<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Stephenjude\FilamentBlog\Models\Post;

/**
 * Factory for creating blog post models.
 *
 * @extends Factory<Post>
 */
class BlogPostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence();

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => $this->faker->text(150),
            'banner' => $this->faker->imageUrl(1200, 600, 'business', true, 'Blog Banner'),
            // Formatting paragraphs with HTML tags since the component expects rich text
            'content' => '<p>'.implode('</p><p>', $this->faker->paragraphs(6)).'</p>',
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
