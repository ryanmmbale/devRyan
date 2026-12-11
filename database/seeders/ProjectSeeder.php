<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * The work that used to live in config/portfolio.php, moved here so the
 * content survived the switch to the database.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['NEXUS', 'Identity and access management platform — roles, permissions and approval workflows.', 'Laravel · MySQL'],
            ['Herspace', 'E-commerce marketplace for women.', 'Cross-platform'],
            ['Spotlight', 'A platform for showcasing sponsors.', 'Web'],
            ['Luyah Nation', 'Learning and preserving the Luhya language.', '[STACK]'],
            ['Shiraho Development Forum', '[One line on what it does]', 'New'],
        ];

        foreach ($projects as $position => [$name, $summary, $stack]) {
            Project::query()->firstOrCreate(
                ['name' => $name],
                [
                    'summary' => $summary,
                    'stack' => $stack,
                    'position' => $position + 1,
                    'published_at' => now(),
                ],
            );
        }
    }
}
