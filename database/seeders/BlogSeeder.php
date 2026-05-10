<?php

namespace Database\Seeders;

use Database\Factories\BlogAuthorFactory;
use Database\Factories\BlogCategoryFactory;
use Database\Factories\BlogPostFactory;
use Illuminate\Database\Seeder;

/**
 * Seeder class for populating the database with blog data.
 */
class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = BlogCategoryFactory::new()->count(5)->create();
        $authors = BlogAuthorFactory::new()->count(3)->create();

        for ($i = 0; $i < 20; $i++) {
            $post = BlogPostFactory::new()->make();

            $post->category()->associate($categories->random());
            $post->author()->associate($authors->random());

            $post->save();
        }
    }
}
