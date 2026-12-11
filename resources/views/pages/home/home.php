<?php

use App\Models\Post;
use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::site')] class extends Component
{
    /**
     * Data for the view.
     *
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'profile' => config('portfolio.profile'),
            'headlines' => config('portfolio.headlines'),
            'intro' => config('portfolio.intro'),
            'about' => config('portfolio.about'),
            'tools' => config('portfolio.tools'),
            'stack' => config('portfolio.stack'),
            'socials' => config('portfolio.socials'),
            'projects' => Project::query()->published()->get(),
            'posts' => Post::query()->published()->take(3)->get(),
        ];
    }
};
