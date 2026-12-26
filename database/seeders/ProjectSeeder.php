<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'BingoMC',
                'slug' => 'bingomc',
                'description' => 'A Minecraft minigame server platform with custom game logic, real-time leaderboards, player progression, and an economy system serving thousands of concurrent players.',
                'outcome' => 'Scaled to 18k+ monthly active players with sub-100ms game tick latency.',
                'role' => 'Lead Developer',
                'project_type' => 'personal',
                'complexity' => 'high',
                'started_at' => '2023-06-01',
                'finished_at' => null,
                'is_ongoing' => true,
                'is_featured' => true,
                'is_posted' => true,
                'order' => 1,
                'responsibilities' => "Designed and implemented all core game mechanics\nBuilt real-time leaderboard and player ranking system\nCreated custom economy and progression system\nManaged server infrastructure with Docker and Linux",
                'languages' => ['Java', 'PHP'],
                'tech_stack' => ['PHP', 'Laravel', 'MySQL', 'Redis', 'Docker', 'Linux'],
                'live_url' => 'https://bingomc.net',
                'code_url' => null,
            ],
            [
                'title' => 'Techno Events',
                'slug' => 'techno-events',
                'description' => 'Technoevents.nl is an aggregator for the Dutch techno scene. It automatically scrapes upcoming events from organizers\' own websites — dates, venues, ticket links, flyers — into one browsable agenda, and reads each flyer to pull out the lineup so you can find events by artist. On top of the listings sits a social layer: a personal "techno passport" of events you\'ve been to, and a way to find other ravers travelling from your city to the same night.',
                'outcome' => 'The European techno calendar is scattered across dozens of individual promoter sites, each with its own layout and no shared feed. Technoevents.nl consolidates them into a single, searchable place and surfaces the one thing those sites bury in flyer artwork — who\'s actually playing. Beyond convenience, it lowers the barrier to going out: seeing who else from your city is attending turns a solo scroll into a shared plan, which matters most for smaller events that live or die on word of mouth.',
                'role' => 'Solo Developer',
                'project_type' => 'personal',
                'complexity' => 'high',
                'started_at' => '2026-01-01',
                'finished_at' => null,
                'is_ongoing' => true,
                'is_featured' => true,
                'is_posted' => true,
                'order' => 2,
                'responsibilities' => "Built scrapers that pull events from organizers' own websites\nExtracted lineups from event flyers so events are searchable by artist\nDesigned the browsable agenda frontend\nBuilt the Filament admin for curating events and venues",
                'languages' => ['PHP'],
                'tech_stack' => ['PHP', 'Laravel', 'MySQL', 'FilamentPHP', 'Livewire'],
                'live_url' => 'https://technoevents.nl/',
                'code_url' => null,
            ],
            [
                'title' => 'Roadtrip-events.nl',
                'slug' => 'roadtrip-eventsnl',
                'description' => 'Roadtrip Events is a custom web platform for a company that organises curated road trip experiences in the Netherlands and abroad. I built the full application in Laravel: a public-facing website where visitors browse destinations and book trips, and a Filament-powered admin panel where the team manages events, bookings and customers. It covers the complete flow, from discovering a destination to receiving a booking confirmation.',
                'outcome' => 'The platform replaced a manual booking process with a streamlined, self-service system. Customers can browse and book road trips online while the team runs everything from a single admin panel. Automated transactional emails (booking confirmations and notifications) plus a branded newsletter — sent through a dedicated mail service on a verified, authenticated sending domain — gave the business more professional, reliable communication and a stronger online presence.',
                'role' => 'Full-stack Developer (solo)',
                'project_type' => 'client',
                'complexity' => 'high',
                'started_at' => '2025-06-01',
                'finished_at' => null,
                'is_ongoing' => true,
                'is_featured' => true,
                'is_posted' => true,
                'order' => 3,
                'responsibilities' => "Built the public site for browsing destinations and booking trips\nBuilt the Filament admin for events, bookings and customers\nIntegrated Mailcoach for customer mailings\nDeployed and maintained the platform on Laravel Forge",
                'languages' => ['PHP'],
                'tech_stack' => ['FilamentPHP', 'Livewire', 'Laravel', 'mailcoach', 'Laravel Forge'],
                'live_url' => 'https://roadtrip-events.nl/',
                'code_url' => null,
            ],
        ];

        foreach ($projects as $data) {
            Project::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
