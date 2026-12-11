<?php

namespace App\Livewire\Admin\Posts;

use App\Models\Post;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Write')]
class Edit extends Component
{
    public ?Post $post = null;

    public string $title = '';

    public string $slug = '';

    public string $excerpt = '';

    public string $body = '';

    public bool $published = false;

    public function mount(?Post $post = null): void
    {
        if (! $post?->exists) {
            return;
        }

        $this->post = $post;
        $this->title = $post->title;
        $this->slug = $post->slug;
        $this->excerpt = (string) $post->excerpt;
        $this->body = (string) $post->body;
        $this->published = $post->isPublished();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('posts', 'slug')->ignore($this->post?->getKey()),
            ],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string'],
            'published' => ['boolean'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        $post = $this->post ?? new Post;

        $post->fill([
            'title' => $this->title,
            'slug' => $this->slug !== '' ? $this->slug : null,
            'excerpt' => $this->excerpt !== '' ? $this->excerpt : null,
            'body' => $this->body,
        ]);

        // Keep the original publish date when a live post is edited.
        if ($this->published && $post->published_at === null) {
            $post->published_at = now();
        } elseif (! $this->published) {
            $post->published_at = null;
        }

        $post->save();

        $this->post = $post;
        $this->slug = $post->slug;

        Flux::toast(text: __('Saved.'), variant: 'success');
    }

    public function saveAndClose(): mixed
    {
        $this->save();

        return $this->redirectRoute('admin.posts', navigate: true);
    }

    public function render(): mixed
    {
        return view('livewire.admin.posts.edit');
    }
}
