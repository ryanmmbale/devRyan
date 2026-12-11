<?php

use App\Models\Project;

test('new projects go to the end of the list', function () {
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->create(['name' => 'Second', 'position' => 2]);

    $third = Project::factory()->create(['name' => 'Third']);

    expect($third->position)->toBe(3);
});

test('moving up swaps with the project above', function () {
    $first = Project::factory()->create(['name' => 'First', 'position' => 1]);
    $second = Project::factory()->create(['name' => 'Second', 'position' => 2]);

    $second->move('up');

    expect(Project::ordered()->pluck('name')->all())->toBe(['Second', 'First'])
        ->and($first->refresh()->position)->toBe(2);
});

test('moving past either end does nothing', function () {
    $first = Project::factory()->create(['position' => 1]);
    $last = Project::factory()->create(['position' => 2]);

    $first->move('up');
    $last->move('down');

    expect($first->refresh()->position)->toBe(1)
        ->and($last->refresh()->position)->toBe(2);
});

test('the published scope hides hidden projects and keeps the order', function () {
    Project::factory()->create(['name' => 'Second', 'position' => 2]);
    Project::factory()->create(['name' => 'First', 'position' => 1]);
    Project::factory()->hidden()->create(['name' => 'Hidden', 'position' => 3]);

    expect(Project::published()->pluck('name')->all())->toBe(['First', 'Second']);
});
