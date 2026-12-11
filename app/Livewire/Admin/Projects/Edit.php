<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Project')]
class Edit extends Component
{
    public ?Project $project = null;

    public string $name = '';

    public string $summary = '';

    public string $stack = '';

    public string $url = '';

    public bool $published = true;

    public function mount(?Project $project = null): void
    {
        if (! $project?->exists) {
            return;
        }

        $this->project = $project;
        $this->name = $project->name;
        $this->summary = (string) $project->summary;
        $this->stack = (string) $project->stack;
        $this->url = (string) $project->url;
        $this->published = $project->isPublished();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:300'],
            'stack' => ['nullable', 'string', 'max:80'],
            'url' => ['nullable', 'url', 'max:255'],
            'published' => ['boolean'],
        ];
    }

    public function save(): mixed
    {
        $this->validate();

        $project = $this->project ?? new Project;

        $project->fill([
            'name' => $this->name,
            'summary' => $this->summary !== '' ? $this->summary : null,
            'stack' => $this->stack !== '' ? $this->stack : null,
            'url' => $this->url !== '' ? $this->url : null,
        ]);

        if ($this->published && $project->published_at === null) {
            $project->published_at = now();
        } elseif (! $this->published) {
            $project->published_at = null;
        }

        $project->save();

        Flux::toast(text: __('Saved.'), variant: 'success');

        return $this->redirectRoute('admin.projects', navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.projects.edit');
    }
}
