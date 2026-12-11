<?php

use App\Models\Project;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::site')] #[Title('Work')] class extends Component
{
    /**
     * Data for the view.
     *
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'projects' => Project::query()->published()->get(),
            'stack' => Setting::list('stack'),
        ];
    }
};
