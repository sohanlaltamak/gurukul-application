<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TrackingData;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessGPSData extends Command
{
    protected $signature = 'gps:process';
    protected $description = 'Process GPS tracking data and calculate routes';

    public function handle()
    {
        $this->info('Processing GPS tracking data...');

        $users = User::has('trackingData')->get();
        $processedUsers = 0;

        foreach ($users as $user) {
            try {
                $this->processUserGPSData($user);
                $processedUsers++;
            } catch (\Exception $e) {
                $this->error("Failed to process GPS data for user {$user->name}: " . $e->getMessage());
            }
        }

        $this->info("Processed GPS data for {$processedUsers} users.");

        return Command::SUCCESS;
    }

    private function processUserGPSData(User $user)
    {
        $today = Carbon::today();

        $trackingData = TrackingData::where('user_id', $user->id)
            ->whereDate('added_date', $today)
            ->orderBy('track_timeStamp')
            ->get();

        if ($trackingData->isEmpty()) {
            return;
        }

        $totalDistance = 0;
        $previousPoint = null;

        foreach ($trackingData as $point) {
            if ($previousPoint) {
                $distance = $this->calculateDistance(
                    $previousPoint->track_lat,
                    $previousPoint->track_lng,
                    $point->track_lat,
                    $point->track_lng
                );
                $totalDistance += $distance;
            }
            $previousPoint = $point;
        }

        // Update or create distance record
        DB::table('track_distance')->updateOrInsert(
            ['user_id' => $user->id, 'added_date' => $today],
            [
                'distance' => round($totalDistance, 2) . ' km',
                'time_taken' => $this->calculateTimeTaken($trackingData),
                'updated_at' => now()
            ]
        );
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    private function calculateTimeTaken($trackingData)
    {
        if ($trackingData->count() < 2) {
            return '00:00:00';
        }

        $firstPoint = $trackingData->first();
        $lastPoint = $trackingData->last();

        $start = Carbon::parse($firstPoint->track_timeStamp);
        $end = Carbon::parse($lastPoint->track_timeStamp);

        return $start->diff($end)->format('%H:%I:%S');
    }
}
