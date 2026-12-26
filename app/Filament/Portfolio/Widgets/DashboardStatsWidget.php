<?php

namespace App\Filament\Portfolio\Widgets;

use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /**
     * Filament polls stats widgets every 5s by default, but these counts move on human timescales,
     * so the dashboard was re-running these queries twelve times a minute
     * for a number that had not changed.
     */
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $totalViews = PageView::count();
        $todayViews = PageView::whereDate('created_at', today())->count();
        $weekViews = PageView::where('created_at', '>=', now()->subWeek())->count();
        $yesterdayViews = PageView::whereDate('created_at', today()->subDay())->count();

        $uniqueVisitors = PageView::distinct('visitor')->count('visitor');

        $unreadMessages = ContactMessage::unread()->count();
        $publishedProjects = Project::posted()->count();

        $todayVsYesterday = $yesterdayViews > 0
            ? round((($todayViews - $yesterdayViews) / $yesterdayViews) * 100, 1)
            : ($todayViews > 0 ? 100 : 0);

        return [
            Stat::make('Total Views', number_format($totalViews))
                ->description('Last 12 months')
                ->descriptionIcon('heroicon-m-eye')
                ->color('gray'),

            Stat::make('Today', $todayViews)
                ->description($todayVsYesterday >= 0
                    ? "+{$todayVsYesterday}% vs yesterday"
                    : "{$todayVsYesterday}% vs yesterday")
                ->descriptionIcon($todayVsYesterday >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($todayVsYesterday >= 0 ? 'success' : 'danger'),

            Stat::make('This Week', number_format($weekViews))
                ->description('Last 7 days')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Unique Visitors', number_format($uniqueVisitors))
                ->description('Counted per day, last 12 months')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Unread Messages', $unreadMessages)
                ->description("{$publishedProjects} projects published")
                ->descriptionIcon($unreadMessages > 0 ? 'heroicon-m-envelope' : 'heroicon-m-check-circle')
                ->color($unreadMessages > 0 ? 'danger' : 'success'),
        ];
    }
}
