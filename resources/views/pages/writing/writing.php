<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::site')] #[Title('Writing')] class extends Component
{
    /**
     * Data for the view.
     *
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'posts' => config('portfolio.posts'),
        ];
    }
};
