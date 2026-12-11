<?php

namespace App\Livewire\Admin\Posts;

use App\Models\Post;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Writing')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    /**
     * @return LengthAwarePaginator<int, Post>
     */
    #[Computed]
    public function posts(): LengthAwarePaginator
    {
        return Post::query()
            ->when($this->search !== '', fn ($query) => $query->whereLike('title', '%'.$this->search.'%', caseSensitive: false))
            ->when($this->status === 'published', fn ($query) => $query->whereNotNull('published_at'))
            ->when($this->status === 'draft', fn ($query) => $query->whereNull('published_at'))
            ->latest('updated_at')
            ->paginate(12);
    }

    /**
     * Publish an unpublished post, or return a published one to draft.
     */
    public function togglePublished(Post $post): void
    {
        $post->update([
            'published_at' => $post->published_at === null ? now() : null,
        ]);

        unset($this->posts);

        Flux::toast(
            text: $post->published_at === null
                ? __('":title" is back to a draft.', ['title' => $post->title])
                : __('":title" is live.', ['title' => $post->title]),
            variant: 'success',
        );
    }

    public function delete(Post $post): void
    {
        $title = $post->title;

        $post->delete();

        unset($this->posts);

        Flux::toast(text: __('Deleted ":title".', ['title' => $title]), variant: 'success');
    }

    public function render(): mixed
    {
        return view('livewire.admin.posts.index');
    }
}
