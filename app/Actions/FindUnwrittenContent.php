<?php

namespace App\Actions;

use Illuminate\Support\Collection;

/**
 * Finds copy in config/portfolio.php that is still a placeholder.
 *
 * These strings render live on the public site, so anything this returns is
 * currently visible to visitors — it is a publishing gap, not a saved draft.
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
        /** @var array<string, mixed> $content */
        $content = config('portfolio', []);

        $found = $this->bracketed($content, '');

        foreach (self::SENTINELS as $path => $sentinel) {
            if (data_get($content, $path) === $sentinel) {
                $found[] = $this->entry($path, $sentinel);
            }
        }

        foreach ((array) data_get($content, 'socials', []) as $index => $social) {
            if (($social['url'] ?? null) === '#') {
                $found[] = $this->entry("socials.{$index}.url", $social['label'].' link');
            }
        }

        return collect($found)->sortBy('path')->values();
    }

    /**
     * Recursively collect every string still wrapped in [square brackets].
     *
     * @param  array<array-key, mixed>  $node
     * @return list<array{path: string, value: string, label: string}>
     */
    private function bracketed(array $node, string $path): array
    {
        $found = [];

        foreach ($node as $key => $value) {
            $here = $path === '' ? (string) $key : $path.'.'.$key;

            if (is_array($value)) {
                $found = array_merge($found, $this->bracketed($value, $here));
            } elseif (is_string($value) && str_contains($value, '[')) {
                $found[] = $this->entry($here, $value);
            }
        }

        return $found;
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
