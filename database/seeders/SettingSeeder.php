<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * The copy that used to live in config/portfolio.php. Values still wrapped in
 * [square brackets] are the design handoff's placeholders — they render as-is
 * on the site, so anything bracketed is visibly unwritten.
 */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::defaults() as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'profile.name' => 'Ryan',
            'profile.role' => 'Software developer',
            'profile.location' => 'Kenya',
            'profile.timezone' => 'EAT · UTC+3',
            'profile.email' => 'you@yourdomain.com',
            'profile.tagline' => 'Laravel platforms and Flutter apps, built in Kenya.',
            'profile.open_to' => '[Freelance · full-time · collaborations]',
            'profile.now_building' => 'Shiraho Development Forum',

            'hero.headline' => 'Laravel platforms. Flutter apps.',
            'hero.accent' => 'built in Kenya.',
            'hero.intro' => 'I’m Ryan. I build identity and access systems, marketplaces and community platforms — from the database schema to the app in your pocket.',

            'contact.headline' => 'Have a project',
            'contact.accent' => 'in mind?',

            'about.paragraphs' => [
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
        ];
    }
}
