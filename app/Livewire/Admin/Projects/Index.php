<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Work')]
class Index extends Component
{
    /**
     * Ordering is manual and the list is short, so it is not paginated —
     * moving an item needs its neighbours on the same page.
     *
     * @return Collection<int, Project>
     */
    #[Computed]
    public function projects(): Collection
    {
        return Project::query()->ordered()->get();
    }

    public function move(Project $project, string $direction): void
    {
        $project->move($direction);

        unset($this->projects);
    }

    public function togglePublished(Project $project): void
    {
        $project->update([
            'published_at' => $project->published_at === null ? now() : null,
        ]);

        unset($this->projects);

        Flux::toast(
            text: $project->published_at === null
                ? __('":name" is hidden.', ['name' => $project->name])
                : __('":name" is on the site.', ['name' => $project->name]),
            variant: 'success',
        );
    }

    public function delete(Project $project): void
    {
        $name = $project->name;

        $project->delete();

        unset($this->projects);

        Flux::toast(text: __('Deleted ":name".', ['name' => $name]), variant: 'success');
    }

    public function render(): mixed
    {
        return view('livewire.admin.projects.index');
    }
}
