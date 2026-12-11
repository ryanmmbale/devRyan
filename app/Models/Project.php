<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'summary',
        'stack',
        'url',
        'position',
        'published_at',
    ];

    /**
     * New projects go to the end of the list rather than silently sharing
     * position 0 with whatever is already there.
     */
    protected static function booted(): void
    {
        static::creating(function (Project $project): void {
            $project->position ??= (int) static::query()->max('position') + 1;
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
     * Projects visible on the public site, in the order they are numbered.
     *
     * @param  Builder<Project>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('position');
    }

    /**
     * @param  Builder<Project>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    /**
     * Swap places with the neighbour in the given direction, if there is one.
     */
    public function move(string $direction): void
    {
        $neighbour = static::query()
            ->when($direction === 'up',
                fn (Builder $query) => $query->where('position', '<', $this->position)->orderByDesc('position'),
                fn (Builder $query) => $query->where('position', '>', $this->position)->orderBy('position'),
            )
            ->first();

        if (! $neighbour) {
            return;
        }

        [$this->position, $neighbour->position] = [$neighbour->position, $this->position];

        $this->save();
        $neighbour->save();
    }
}
