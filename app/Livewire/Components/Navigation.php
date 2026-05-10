<?php
namespace App\Livewire\Components;

use Illuminate\View\View;
use Livewire\Component;
use App\Models\Collection; // Use your model if you've extended it, or keep Lunar\Models\Collection
use Stephenjude\FilamentBlog\Models\Post;


/**
 * Handles the recursive navigation for the site header.
 */
class Navigation extends Component
{
    public $term = null;

    protected $queryString = ['term'];

    public bool $hasPublishedPosts = false;

    /**
     * Initialize component data.
     */
    public function mount(): void
    {
        $this->hasPublishedPosts = Post::published()->exists();
    }

    /**
     * Retrieves the collection tree for a specific group.
     * * @return \Kalnoy\Nestedset\Collection
     */
    public function getCollectionsProperty()
    {
        // Replace '1' with your actual Collection Group ID (usually 1 for the main catalog)
        return \Lunar\Models\Collection::query()
            ->with(['defaultUrl']) // Eager load URLs for all nodes
            ->where('collection_group_id', 1) 
            ->defaultOrder() 
            ->get()
            ->toTree(); 
    }

    public function render(): View
    {
        return view('livewire.components.navigation');
    }
}