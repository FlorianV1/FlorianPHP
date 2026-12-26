<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'title' => 'Junior Software Developer',
                'company' => 'TFC',
                'company_url' => null,
                'company_logo' => null,
                'location' => 'Breda, Netherlands',
                'employment_type' => 'full-time',
                'started_at' => '2025-12-01',
                'ended_at' => null,
                'is_current' => true,
                'description' => "I work at TFC as a Software Developer, where I build internal tools and backend dashboards using Laravel and Filament. I'm part of a team of four developers, with our current focus on the backend dashboard side of things. Alongside development, I also handle some support responsibilities.",
                'responsibilities' => [],
                'skills' => ['Laravel', 'FilamentPHP', 'IT Support', 'Tailwind'],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Software Developer | Administrator',
                'company' => 'BingoMC',
                'company_url' => 'https://bingomc.net',
                'company_logo' => null,
                'location' => 'Remote',
                'employment_type' => 'part-time',
                'started_at' => '2023-06-01',
                'ended_at' => null,
                'is_current' => true,
                'description' => 'A cross-platform Minecraft bingo server I joined early on and have since administered — covering game server logic, web backend, public API, and community tooling. Supports Java and Bedrock editions with real-time player stats, private events, and third-party network integration.',
                'responsibilities' => [
                    ['responsibility' => 'Built a real-time leaderboard, player ranking, and economy system'],
                    ['responsibility' => 'Grew the platform to 18k+ monthly active players and 2.2k+ Discord members'],
                    ['responsibility' => 'Handled all community management, feature prioritisation, and roadmap planning'],
                ],
                'skills' => ['PHP', 'Laravel', 'Java', 'MySQL', 'Redis', 'Docker'],
                'order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($experiences as $data) {
            Experience::updateOrCreate(
                ['title' => $data['title'], 'company' => $data['company']],
                $data
            );
        }
    }
}
