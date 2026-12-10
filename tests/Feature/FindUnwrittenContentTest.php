<?php

use App\Actions\FindUnwrittenContent;

test('it finds bracketed placeholders at any depth', function () {
    config()->set('portfolio', [
        'profile' => ['name' => 'Ryan', 'open_to' => '[Freelance]'],
        'posts' => [
            ['title' => 'Written', 'summary' => '[One-line summary]'],
        ],
    ]);

    $paths = (new FindUnwrittenContent)()->pluck('path');

    expect($paths)->toContain('profile.open_to')
        ->toContain('posts.0.summary')
        ->not->toContain('profile.name')
        ->not->toContain('posts.0.title');
});

test('it flags the default email and unset social links', function () {
    config()->set('portfolio', [
        'profile' => ['email' => 'you@yourdomain.com'],
        'socials' => [
            ['label' => 'GitHub', 'url' => '#'],
            ['label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/ryan'],
        ],
    ]);

    $paths = (new FindUnwrittenContent)()->pluck('path');

    expect($paths)->toContain('profile.email')
        ->toContain('socials.0.url')
        ->not->toContain('socials.1.url');
});

test('it returns nothing once every placeholder is written', function () {
    config()->set('portfolio', [
        'profile' => ['email' => 'ryan@example.com', 'open_to' => 'Freelance'],
        'socials' => [['label' => 'GitHub', 'url' => 'https://github.com/ryanmmbale']],
    ]);

    expect((new FindUnwrittenContent)())->toBeEmpty();
});

test('it labels entries with a one-based index', function () {
    config()->set('portfolio', [
        'posts' => [['title' => 'Written'], ['title' => '[Post title]']],
    ]);

    expect((new FindUnwrittenContent)()->first()['label'])->toBe('Posts · #2 · Title');
});
