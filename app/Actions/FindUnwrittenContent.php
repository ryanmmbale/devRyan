<?php

namespace App\Actions;

use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * Finds site copy that is still a placeholder.
 *
 * These values render live on the public site, so anything this returns is
 * currently visible to visitors — a publishing gap, not a saved draft.
 */
class FindUnwrittenContent
{
    /**
     * Placeholder values that are not wrapped in brackets.
     */
    private const SENTINELS = [
        'profile.email' => 'you@yourdomain.com',
    ];

    /**
     * @return Collection<int, array{path: string, value: string, label: string}>
     */
    public function __invoke(): Collection
    {
        $found = [];

        foreach (Setting::map() as $key => $value) {
            foreach ($this->flatten($value, $key) as $entry) {
                $found[] = $entry;
            }
        }

        return collect($found)->sortBy('path')->values();
    }

    /**
     * Settings hold strings, lists of strings and lists of rows, so each value
     * is walked rather than assumed to be flat.
     *
     * @return list<array{path: string, value: string, label: string}>
     */
    private function flatten(mixed $value, string $path): array
    {
        if (is_array($value)) {
            $found = [];

            foreach ($value as $key => $item) {
                $found = array_merge($found, $this->flatten($item, $path.'.'.$key));
            }

            return $found;
        }

        if (! is_string($value)) {
            return [];
        }

        if (str_contains($value, '[')) {
            return [$this->entry($path, $value)];
        }

        if (($this->isSentinel($path, $value)) || $this->isEmptyLink($path, $value)) {
            return [$this->entry($path, $value)];
        }

        return [];
    }

    private function isSentinel(string $path, string $value): bool
    {
        return (self::SENTINELS[$path] ?? null) === $value;
    }

    /**
     * A social row whose URL was never filled in.
     */
    private function isEmptyLink(string $path, string $value): bool
    {
        return str_starts_with($path, 'socials.')
            && str_ends_with($path, '.url')
            && ($value === '#' || $value === '');
    }

    /**
     * @return array{path: string, value: string, label: string}
     */
    private function entry(string $path, string $value): array
    {
        return [
            'path' => $path,
            'value' => $value,
            'label' => str($path)
                ->explode('.')
                ->map(fn (string $segment): string => is_numeric($segment)
                    ? '#'.((int) $segment + 1)
                    : (string) str($segment)->headline())
                ->implode(' · '),
        ];
    }
}
