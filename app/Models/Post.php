<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * Roughly the adult silent-reading rate, used for the "x min read" label.
     */
    private const WORDS_PER_MINUTE = 200;

    /**
     * `reading_minutes` is left out deliberately — it is derived on save.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'published_at',
    ];

    /**
     * Keep the slug and reading time derived rather than asking anyone to
     * maintain them by hand in the editor.
     */
    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if (blank($post->slug)) {
                $post->slug = $post->uniqueSlug();
            }

            $post->reading_minutes = $post->estimatedReadingMinutes();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Posts visible on the public site, newest first.
     *
     * @param  Builder<Post>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    /**
     * The body is rich text from the editor, so tags are stripped before
     * counting and before falling back to an excerpt.
     */
    public function plainBody(): string
    {
        return trim(html_entity_decode(strip_tags((string) $this->body)));
    }

    public function summary(): string
    {
        return filled($this->excerpt)
            ? $this->excerpt
            : Str::limit($this->plainBody(), 120);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function estimatedReadingMinutes(): int
    {
        $words = str_word_count($this->plainBody());

        return max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
    }

    /**
     * Slugify the title, suffixing a counter when that slug is already taken.
     */
    private function uniqueSlug(): string
    {
        $base = Str::slug($this->title) ?: 'post';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
