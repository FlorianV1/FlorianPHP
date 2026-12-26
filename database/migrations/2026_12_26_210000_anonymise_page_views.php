<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Visits used to keep the visitor's full IP address and browser forever. Swap
 * the address for a hash that differs per day and whose key is thrown away.
 * Not reversible: that is the point.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_views', function (Blueprint $table): void {
            $table->renameColumn('ip', 'visitor');
            $table->dropColumn('user_agent');
        });

        $key = Str::random(40);

        DB::table('page_views')
            ->whereNotNull('visitor')
            ->select('id', 'visitor', 'created_at')
            ->chunkById(500, function ($views) use ($key): void {
                foreach ($views as $view) {
                    DB::table('page_views')->where('id', $view->id)->update([
                        'visitor' => hash_hmac('sha256', $view->visitor.substr((string) $view->created_at, 0, 10), $key),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('page_views', function (Blueprint $table): void {
            $table->renameColumn('visitor', 'ip');
            $table->string('user_agent')->nullable();
        });
    }
};
