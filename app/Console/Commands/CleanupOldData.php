<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TrackingData;
use App\Models\SellerForm;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CleanupOldData extends Command
{
    protected $signature = 'cleanup:old-data {--days=90 : Days to keep data}';
    protected $description = 'Clean up old tracking data and files';

    public function handle()
    {
        $daysToKeep = (int) $this->option('days');
        $cutoffDate = Carbon::now()->subDays($daysToKeep);

        $this->info("Cleaning up data older than {$daysToKeep} days (before {$cutoffDate->format('Y-m-d')})");

        // Clean up old tracking data
        $this->cleanupTrackingData($cutoffDate);

        // Clean up old uploaded files
        $this->cleanupOldFiles($cutoffDate);

        // Clean up old cache files
        $this->cleanupCache();

        $this->info('Data cleanup completed successfully.');

        return Command::SUCCESS;
    }

    private function cleanupTrackingData(Carbon $cutoffDate)
    {
        $deletedTracking = TrackingData::where('added_date', '<', $cutoffDate)->delete();
        $this->line("✓ Deleted {$deletedTracking} old tracking records");

        Log::info("Cleaned up old tracking data", [
            'records_deleted' => $deletedTracking,
            'cutoff_date' => $cutoffDate->format('Y-m-d')
        ]);
    }

    private function cleanupOldFiles(Carbon $cutoffDate)
    {
        $directories = ['order_images', 'expense_docs', 'temp'];
        $totalDeleted = 0;

        foreach ($directories as $directory) {
            if (Storage::exists($directory)) {
                $files = Storage::files($directory);

                foreach ($files as $file) {
                    $fileTime = Storage::lastModified($file);
                    if (Carbon::createFromTimestamp($fileTime)->lt($cutoffDate)) {
                        Storage::delete($file);
                        $totalDeleted++;
                    }
                }
            }
        }

        $this->line("✓ Deleted {$totalDeleted} old files");

        Log::info("Cleaned up old files", [
            'files_deleted' => $totalDeleted,
            'cutoff_date' => $cutoffDate->format('Y-m-d')
        ]);
    }

    private function cleanupCache()
    {
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');
        $this->line("✓ Cleared application cache");
    }
}
