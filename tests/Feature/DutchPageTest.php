<?php

use App\Models\Profile;
use App\Models\Project;

beforeEach(function () {
    Profile::create([
        'name' => 'Florian',
        'role' => 'Software Developer',
        'tagline' => 'I build web applications.',
        'subtitle' => 'Web dev',
        'email' => 'florian@example.com',
        'about_text' => 'About me.',
        'contact_intro' => 'English intro.',
    ]);
});

it('serves the landing page in Dutch', function () {
    $this->get('/nl')
        ->assertOk()
        ->assertSee('<html lang="nl"', false)
        ->assertSee('<link rel="canonical" href="' . route('nl') . '">', false)
        ->assertSee('Verstuur bericht')
        ->assertDontSee('Send message')
        ->assertDontSee('English intro.');
});

it('only mentions projects that are posted', function () {
    $project = Project::create([
        'title' => 'Techno Events', 'slug' => 'techno-events', 'description' => 'a', 'is_posted' => false, 'tech_stack' => [],
    ]);

    $this->get('/nl')->assertDontSee('Techno Events');

    $project->update(['is_posted' => true]);

    $this->get('/nl')->assertSee('Techno Events');
});

it('is linked from the homepage and listed in the sitemap', function () {
    $this->get('/')
        ->assertSee('<html lang="en"', false)
        ->assertSee('Send message')
        ->assertSee('English intro.')
        ->assertSee('href="' . route('nl') . '"', false);

    $this->get('/sitemap.xml')->assertSee(route('nl'), false);
});
