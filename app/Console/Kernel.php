<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Daily Reports Processing - Run at 2 AM daily
        $schedule->command('reports:daily')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->onOneServer()
            ->appendOutputTo(storage_path('logs/cron-daily-reports.log'));

        // Weekly Reports Generation - Run every Monday at 3 AM
        $schedule->command('reports:weekly')
            ->weeklyOn(1, '03:00')
            ->withoutOverlapping()
            ->onOneServer()
            ->appendOutputTo(storage_path('logs/cron-weekly-reports.log'));

        // Daily Notifications - Run at 9 AM on weekdays
        $schedule->command('notifications:daily')
            ->weekdays()
            ->at('09:00')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/cron-notifications.log'));

        // Data Cleanup - Run weekly on Sunday at 1 AM
        $schedule->command('cleanup:old-data --days=90')
            ->weeklyOn(0, '01:00')
            ->withoutOverlapping()
            ->onOneServer()
            ->appendOutputTo(storage_path('logs/cron-cleanup.log'));

        // Database Optimization - Run monthly on 1st at 4 AM
        $schedule->command('db:optimize')
            ->monthlyOn(1, '04:00')
            ->withoutOverlapping()
            ->onOneServer()
            ->appendOutputTo(storage_path('logs/cron-db-optimize.log'));

        // User Statistics Update - Run every 4 hours
        $schedule->command('stats:update-user')
            ->everyFourHours()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/cron-user-stats.log'));

        // Expense Report Reminders - Run daily at 6 PM on weekdays
        $schedule->command('reminders:expense')
            ->weekdays()
            ->at('18:00')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/cron-expense-reminders.log'));

        // GPS Data Processing - Run every hour during business hours
        $schedule->command('gps:process')
            ->hourly()
            ->between('08:00', '20:00')
            ->weekdays()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/cron-gps-processing.log'));

        // Cache Cleanup - Run daily at midnight
        $schedule->command('cache:clear')
            ->dailyAt('00:00')
            ->appendOutputTo(storage_path('logs/cron-cache-clear.log'));

        // Log Rotation - Run daily at 11 PM
        $schedule->command('logs:rotate')
            ->dailyAt('23:00')
            ->appendOutputTo(storage_path('logs/cron-log-rotation.log'));

        // Health Check - Run every 15 minutes during business hours
        $schedule->command('health:check')
            ->everyFifteenMinutes()
            ->between('08:00', '20:00')
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/cron-health-check.log'));

        // Backup Database - Run daily at 5 AM
        $schedule->command('backup:database')
            ->dailyAt('05:00')
            ->withoutOverlapping()
            ->onOneServer()
            ->appendOutputTo(storage_path('logs/cron-database-backup.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
