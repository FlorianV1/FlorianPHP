<?php

use App\Models\PageView;

function visitHomepage(array $server = []): void
{
    test()->call('GET', '/', server: ['REMOTE_ADDR' => '8.8.8.8', 'HTTP_USER_AGENT' => 'Mozilla/5.0', ...$server])->assertOk();
}

it('fits any referrer in its column', function () {
    // sqlite does not enforce the length; MySQL in strict mode turns it into a 500.
    visitHomepage(['HTTP_REFERER' => "https://example.com/?q=\xFF".str_repeat('é', 300)]);

    $referrer = PageView::query()->sole()->referrer;

    expect(mb_strlen($referrer))->toBe(255)
        ->and(mb_check_encoding($referrer, 'UTF-8'))->toBeTrue();
});

it('recognises a visitor within a day without storing who it is', function () {
    visitHomepage();
    visitHomepage();
    $this->travel(1)->days();
    visitHomepage();

    $visitors = PageView::query()->orderBy('id')->pluck('visitor');

    expect($visitors[0])->toBe($visitors[1])
        ->and($visitors[2])->not->toBe($visitors[0])
        ->and(PageView::query()->get()->toJson())->not->toContain('8.8.8.8')->not->toContain('Mozilla');
});

it('deletes visits after twelve months', function () {
    PageView::create(['page' => '/old'])->forceFill(['created_at' => now()->subMonths(13)])->save();
    PageView::create(['page' => '/recent'])->forceFill(['created_at' => now()->subMonths(11)])->save();

    $this->artisan('model:prune', ['--model' => [PageView::class]]);

    expect(PageView::query()->pluck('page')->all())->toBe(['/recent']);
});

it('explains itself in both languages', function (string $path, string $lang, string $text) {
    $this->get($path)
        ->assertOk()
        ->assertSee('<html lang="'.$lang.'"', false)
        ->assertSee($text);

    $this->get($lang === 'nl' ? '/nl' : '/')->assertSee('href="'.url($path).'"', false);
    $this->get('/sitemap.xml')->assertSee(url($path), false);
})->with([
    ['/privacy', 'en', 'What I store'],
    ['/nl/privacy', 'nl', 'Wat ik bewaar'],
]);
