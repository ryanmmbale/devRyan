<?php

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::site')] class extends Component
{
    public Post $post;

    /**
     * Drafts stay invisible to anyone but a signed-in admin previewing them.
     */
    public function mount(Post $post): void
    {
        abort_unless($post->isPublished() || auth()->check(), 404);

        $this->post = $post;
    }

    public function title(): string
    {
        return $this->post->title;
    }
};
