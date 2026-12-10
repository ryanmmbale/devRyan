<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
| Copy for the public site. Values still wrapped in [square brackets] are the
| placeholders from the design handoff and are rendered as-is, so anything you
| still see bracketed on the page is waiting to be written.
|
| TODO: replace `profile.email` and every `social.url` before launch.
*/

return [

    'profile' => [
        'name' => 'Ryan',
        'role' => 'Software developer',
        'location' => 'Kenya',
        'timezone' => 'EAT · UTC+3',
        'email' => 'you@yourdomain.com',
        'tagline' => 'Laravel platforms and Flutter apps, built in Kenya.',
        'open_to' => '[Freelance · full-time · collaborations]',
        'now_building' => 'Shiraho Development Forum',
    ],

    /*
    | Headlines are split so the trailing phrase can be set in Pinyon Script,
    | the way the comps show it.
    */
    'headlines' => [
        'hero' => ['Laravel platforms. Flutter apps.', 'built in Kenya.'],
        'contact' => ['Have a project', 'in mind?'],
    ],

    'intro' => 'I’m Ryan. I build identity and access systems, marketplaces and community platforms — from the database schema to the app in your pocket.',

    'about' => [
        'I’m a software developer based in Kenya, building web applications in Laravel and mobile apps in Flutter.',
        '[A sentence or two on how you work and what you care about.]',
    ],

    'tools' => ['Laravel', 'PHP', 'MySQL', 'Flutter', 'Dart', 'Figma', 'GitHub'],

    'stack' => ['Laravel', 'PHP', 'MySQL', 'Flutter', 'Dart'],

    'socials' => [
        ['label' => 'GitHub', 'url' => '#'],
        ['label' => 'LinkedIn', 'url' => '#'],
        ['label' => 'X', 'url' => '#'],
    ],

    'projects' => [
        [
            'name' => 'NEXUS',
            'summary' => 'Identity and access management platform — roles, permissions and approval workflows.',
            'stack' => 'Laravel · MySQL',
            'url' => null,
        ],
        [
            'name' => 'Herspace',
            'summary' => 'E-commerce marketplace for women.',
            'stack' => 'Cross-platform',
            'url' => null,
        ],
        [
            'name' => 'Spotlight',
            'summary' => 'A platform for showcasing sponsors.',
            'stack' => 'Web',
            'url' => null,
        ],
        [
            'name' => 'Luyah Nation',
            'summary' => 'Learning and preserving the Luhya language.',
            'stack' => '[STACK]',
            'url' => null,
        ],
        [
            'name' => 'Shiraho Development Forum',
            'summary' => '[One line on what it does]',
            'stack' => 'New',
            'url' => null,
        ],
    ],

    'posts' => [
        [
            'title' => '[Post title]',
            'summary' => '[One-line summary of the post]',
            'date' => '[Date]',
            'reading_time' => '[x] min read',
            'url' => null,
        ],
        [
            'title' => '[Post title]',
            'summary' => '[One-line summary of the post]',
            'date' => '[Date]',
            'reading_time' => '[x] min read',
            'url' => null,
        ],
        [
            'title' => '[Post title]',
            'summary' => '[One-line summary of the post]',
            'date' => '[Date]',
            'reading_time' => '[x] min read',
            'url' => null,
        ],
    ],

];
