<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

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
                'meta_title' => 'BingoMC — Minecraft bingo server for Java and Bedrock',
                'meta_description' => 'How BingoMC lets Java and Bedrock players race on one Minecraft bingo server, with live leaderboards, player statistics and a public API.',
                'screenshots' => ['project-screenshots/bingomc.webp'],
                'case_study_body' => <<<'HTML'
                    <p>BingoMC is a Minecraft server where every player gets a card of items to find in survival. The first to complete a row, column or diagonal wins. Java and Bedrock players race in the same games, and nobody has to install a mod.</p>
                    <h2>What it involves</h2>
                    <ul><li>Game logic that runs entirely on the server, with a fresh world and a new card for every game</li><li>Public and private games, custom cards, and modes such as lockout bingo</li><li>Player statistics that anyone can look up on the website</li><li>A read-only public API for realtime data and player stats</li></ul>
                    <h2>My part</h2>
                    <p>I joined early on and have since worked on the game server, the web backend and the community tooling. That includes the real-time leaderboard, player ranking and economy system. I also handle community management, feature priorities and the roadmap.</p>
                    HTML,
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
                'meta_title' => 'Techno Events — one agenda for European techno',
                'meta_description' => 'How Techno Events collects events from organizer websites into one agenda, and reads flyers so you can search by artist. Built with Laravel.',
                'screenshots' => ['project-screenshots/techno-events.webp'],
                'case_study_body' => <<<'HTML'
                    <p>Techno events are announced on dozens of separate organizer websites, each with its own layout. Techno Events collects them into one agenda that you can search by title, artist, city or organizer.</p>
                    <h2>Collecting the events</h2>
                    <p>Every source is configured in a Filament admin panel, so most websites need settings rather than new code. Scheduled scrapers read dates, venues, ticket links and flyers. Health checks show when a source stops working, for example after an organizer redesigns their website.</p>
                    <h2>Making them searchable</h2>
                    <p>The line-up is often only printed on the flyer. The platform reads the flyer and links the artists it finds to the event. Cities and countries are worked out from the venue, the source and a list of place names.</p>
                    <h2>For visitors</h2>
                    <ul><li>Star events to keep them at the top of your list</li><li>Keep a passport of the nights you have been to</li><li>Add an event to Google Calendar</li></ul>
                    HTML,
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
                'meta_title' => 'Roadtrip Events — booking platform built with Laravel',
                'meta_description' => 'A website, booking system and admin panel for a road trip organiser: online payments, participant management and Google reviews.',
                'screenshots' => ['project-screenshots/roadtrip-events.webp'],
                'case_study_body' => <<<'HTML'
                    <p>Roadtrip Events organises guided road trips in the Netherlands and abroad. The company needed a website that shows the trips and takes the bookings, and an admin panel the team can run without a developer.</p>
                    <h2>Booking a trip</h2>
                    <p>Visitors pick a trip, fill in their details and pay online through Stripe. Entering a Dutch licence plate looks up the car, which saves typing. A confirmation email follows, and discount codes are supported.</p>
                    <h2>Running the trips</h2>
                    <ul><li>Trips, bookings, customers and participants in one Filament panel</li><li>An Excel export of the participants on a trip</li><li>Email to everyone on a trip, with a log of what was sent</li><li>Homepage texts and photos the team can change themselves</li></ul>
                    <h2>Reviews and photos</h2>
                    <p>Google reviews are imported into the website, and visitors can leave a review that is checked before it goes online. Uploaded photos are converted to smaller formats to keep pages fast.</p>
                    HTML,
            ],
            [
                'title' => 'Roosterradar',
                'slug' => 'roosterradar',
                'description' => 'Staff scheduling for small and medium-sized businesses: shifts, availability, shift swaps, leave requests and time registration in one place.',
                'outcome' => 'In development.',
                'role' => 'Own product, in development',
                'project_type' => 'personal',
                'complexity' => 'high',
                'started_at' => '2026-12-01',
                'finished_at' => null,
                'is_ongoing' => true,
                'is_featured' => false,
                'is_posted' => true,
                'order' => 4,
                'responsibilities' => null,
                'languages' => ['PHP'],
                'tech_stack' => ['Laravel', 'FilamentPHP', 'Horizon', 'MySQL'],
                'live_url' => null,
                'code_url' => null,
                'meta_title' => 'Roosterradar — staff scheduling software in development',
                'meta_description' => 'Roosterradar brings shifts, availability, leave requests and time registration together for small and medium-sized businesses. Built with Laravel.',
                'case_study_body' => <<<'HTML'
                    <p>Roosterradar is my own scheduling product for small and medium-sized businesses. It is in development and not publicly available yet.</p>
                    <h2>What it covers</h2>
                    <ul><li>Shifts, shift templates and schedule periods per location</li><li>Availability, qualifications and shift swaps between colleagues</li><li>Leave requests with approval, and time registration</li><li>Calendar feeds for Google Calendar, Outlook and Apple Calendar</li></ul>
                    <h2>How it is built</h2>
                    <p>Several companies share one Laravel application, with each company's data kept separate. Managers work in a Filament panel, in Dutch or English. An API and webhooks let other systems connect to it.</p>
                    HTML,
            ],
            [
                'title' => 'HecticSquad',
                'slug' => 'hecticsquad',
                'description' => 'A party game where teams complete challenges, judge each other live and get a recap at the end. Playable in the browser and as an Android app.',
                'outcome' => 'In development.',
                'role' => 'Own product, in development',
                'project_type' => 'personal',
                'complexity' => 'high',
                'started_at' => '2026-08-27',
                'finished_at' => null,
                'is_ongoing' => true,
                'is_featured' => false,
                'is_posted' => true,
                'order' => 5,
                'responsibilities' => null,
                'languages' => ['PHP'],
                'tech_stack' => ['Laravel', 'Inertia', 'Reverb', 'NativePHP'],
                'live_url' => null,
                'code_url' => null,
                'meta_title' => 'HecticSquad — live party game built with Laravel',
                'meta_description' => 'HecticSquad is a live party game with teams, challenges and voting, built with Laravel, Reverb and NativePHP for the browser and Android.',
                'case_study_body' => <<<'HTML'
                    <p>HecticSquad is a party game for groups. One person hosts a session, friends join with a link, and teams complete challenges that the group or a host judges. It is in development.</p>
                    <h2>What it does</h2>
                    <ul><li>Live sessions with a lobby, teams and scores</li><li>Packs of challenges, plus custom challenges written for one session</li><li>Voting by the group, or a host who acts as judge</li><li>A recap with awards at the end of the session</li></ul>
                    <h2>How it is built</h2>
                    <p>The game runs on Laravel with Inertia and uses Laravel Reverb for live updates. NativePHP turns the same codebase into an Android app.</p>
                    HTML,
            ],
        ];

        foreach (glob(__DIR__.'/images/*.webp') as $image) {
            Storage::disk('public')->put('project-screenshots/'.basename($image), file_get_contents($image));
        }

        foreach ($projects as $data) {
            // Keyed on the slug: titles get edited in the panel.
            $project = Project::firstOrNew(['slug' => $data['slug']]);

            // Never replace screenshots uploaded in the panel.
            if (filled($project->screenshots)) {
                unset($data['screenshots']);
            }

            $project->fill($data)->save();
        }
    }
}
