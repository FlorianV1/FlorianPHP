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
