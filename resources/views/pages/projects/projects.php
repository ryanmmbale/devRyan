<?php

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
            'projects' => config('portfolio.projects'),
            'stack' => config('portfolio.stack'),
        ];
    }
};
