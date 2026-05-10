<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Component;
use Stephenjude\FilamentBlog\Models\Post;

/**
 * Livewire component responsible for displaying a single blog post.
 */
class BlogPost extends Component
{
    /**
     * The currently active blog post instance.
     */
    public Post $post;

    /**
     * Mount the component and fetch the published post by its slug.
     *
     * @param  string  $slug  The URL slug of the post.
     */
    public function mount(string $slug): void
    {
        $this->post = Post::published()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.blog-post');
    }

    /**
     * Resolve the correct banner URL, handling both absolute dummy URLs and local storage paths.
     *
     * @param  Post  $post
     */
    public function resolveBannerUrl($post): ?string
    {
        if (! $post->banner) {
            return null;
        }

        return str_starts_with($post->banner, 'http')
            ? $post->banner
            : $post->banner_url;
    }
}
