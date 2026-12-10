<?php

test('the home page renders the hero', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(config('portfolio.headlines.hero')[0])
        ->assertSee('data-splash-host', escape: false);
});

test('the work page lists every project', function () {
    $response = $this->get(route('projects'))->assertOk();

    foreach (config('portfolio.projects') as $project) {
        $response->assertSee($project['name']);
    }
});

test('the writing page lists every post', function () {
    $response = $this->get(route('writing'))->assertOk();

    foreach (config('portfolio.posts') as $post) {
        $response->assertSee($post['title']);
    }
});
