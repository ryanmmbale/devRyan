<?php

use App\Actions\PublicFileUrl;
use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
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
            'site' => Setting::map(),
            'photo' => app(PublicFileUrl::class)(Setting::value('about.photo')),
            'cvUrl' => Setting::value('about.cv_url'),
            'projects' => Project::query()->published()->get(),
            'posts' => Post::query()->published()->take(3)->get(),
        ];
    }
};
