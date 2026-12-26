<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PageView extends Model
{
    use Prunable;

    protected $fillable = [
        'page',
        'visitor',
        'referrer',
        'country',
    ];

    /**
     * Recognises a visitor within one day without storing who it is: the key
     * is random, lives only in the cache and is gone the next day.
     */
    public static function visitorHash(string $ip, string $userAgent): string
    {
        $key = Cache::remember(
            'page-view-key:'.today()->toDateString(),
            now()->endOfDay(),
            fn (): string => Str::random(40),
        );

        return hash_hmac('sha256', $ip.$userAgent, $key);
    }

    /**
     * The privacy page promises twelve months.
     *
     * @return Builder<self>
     */
    public function prunable(): Builder
    {
        return self::query()->where('created_at', '<', now()->subYear());
    }
}
