<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Stephenjude\FilamentBlog\Models\Post;

/**
 * Livewire component responsible for displaying a paginated list of published blog posts.
 */
class BlogList extends Component
{
    use WithPagination;

    /**
     * Render the component view with the latest published blog posts.
     */
    public function render(): View
    {
        $posts = Post::published()
            ->with(['author', 'category'])
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        return view('livewire.blog-list', [
            'posts' => $posts,
        ]);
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
