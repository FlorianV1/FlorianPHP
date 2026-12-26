<?php

use App\Models\Project;
use App\Models\Settings;
use App\Support\SiteBranding;
use Database\Seeders\ProfileSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('gives every seeded project a working case study', function () {
    $this->seed([SettingsSeeder::class, ProfileSeeder::class, ServiceSeeder::class, ProjectSeeder::class]);

    $this->get('/')->assertOk()->assertSee('Custom websites');

    foreach (Project::all() as $project) {
        $this->get(route('case-study', $project))->assertOk()->assertSee($project->title);

        foreach ($project->screenshots ?? [] as $screenshot) {
            Storage::disk('public')->assertExists($screenshot);
        }
    }
});

it('keeps panel uploads and branding when the seeders run again', function () {
    Settings::set(SiteBranding::KEY, ['og_image' => 'og/mine.png']);
    $this->seed([SettingsSeeder::class, ProjectSeeder::class]);

    Project::firstWhere('slug', 'bingomc')->update(['title' => 'Renamed', 'screenshots' => ['mine.png']]);
    $this->seed([SettingsSeeder::class, ProjectSeeder::class]);

    expect(Project::count())->toBe(5)
        ->and(Project::firstWhere('slug', 'bingomc')->screenshots)->toBe(['mine.png'])
        ->and(SiteBranding::get('og_image'))->toBe('og/mine.png');
});
