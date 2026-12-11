<?php

use App\Actions\FindUnwrittenContent;
use App\Models\Setting;

test('it finds bracketed placeholders, including inside lists', function () {
    Setting::put('profile.open_to', '[Freelance]');
    Setting::put('profile.name', 'Ryan');
    Setting::put('about.paragraphs', ['Written already.', '[Still to write.]']);

    $paths = (new FindUnwrittenContent)()->pluck('path');

    expect($paths)->toContain('profile.open_to')
        ->toContain('about.paragraphs.1')
        ->not->toContain('profile.name')
        ->not->toContain('about.paragraphs.0');
});

test('it flags the default email and social links that were never set', function () {
    Setting::put('profile.email', 'you@yourdomain.com');
    Setting::put('socials', [
        ['label' => 'GitHub', 'url' => '#'],
        ['label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/ryan'],
    ]);

    $paths = (new FindUnwrittenContent)()->pluck('path');

    expect($paths)->toContain('profile.email')
        ->toContain('socials.0.url')
        ->not->toContain('socials.1.url');
});

test('it returns nothing once everything is written', function () {
    Setting::put('profile.email', 'ryan@example.com');
    Setting::put('profile.open_to', 'Freelance');
    Setting::put('socials', [['label' => 'GitHub', 'url' => 'https://github.com/ryanmmbale']]);

    expect((new FindUnwrittenContent)())->toBeEmpty();
});

test('it labels list entries with a one-based index', function () {
    Setting::put('about.paragraphs', ['Written.', '[Not written.]']);

    expect((new FindUnwrittenContent)()->first()['label'])->toBe('About · Paragraphs · #2');
});
