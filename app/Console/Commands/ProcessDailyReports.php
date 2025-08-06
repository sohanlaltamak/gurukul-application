<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\SellerForm;
use App\Models\TrackingData;
use App\Models\TadaFund;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessDailyReports extends Command
{
    protected $signature = 'reports:daily {--date= : Process reports for specific date (Y-m-d)}';
    protected $description = 'Process daily reports for all users';

    public function handle()
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::yesterday();

        $this->info("Processing daily reports for: " . $date->format('Y-m-d'));

        $users = User::all();
        $processedUsers = 0;

        foreach ($users as $user) {
            try {
                $this->processUserDailyReport($user, $date);
                $processedUsers++;
                $this->line("✓ Processed reports for user: {$user->name}");
            } catch (\Exception $e) {
                $this->error("✗ Failed to process user {$user->name}: " . $e->getMessage());
                Log::error("Daily report processing failed for user {$user->id}", [
                    'error' => $e->getMessage(),
                    'date' => $date->format('Y-m-d')
                ]);
            }
        }

        $this->info("Daily report processing completed. Processed {$processedUsers} users.");

        return Command::SUCCESS;
    }

    private function processUserDailyReport(User $user, Carbon $date)
    {
        // Calculate daily statistics
        $stats = [
            'user_id' => $user->id,
            'report_date' => $date->format('Y-m-d'),
            'forms_submitted' => $this->getFormsCount($user->id, $date),
            'distance_traveled' => $this->getTotalDistance($user->id, $date),
            'expense_amount' => $this->getTotalExpenses($user->id, $date),
            'working_hours' => $this->getWorkingHours($user->id, $date),
            'locations_visited' => $this->getUniqueLocations($user->id, $date),
        ];

        // Store or update daily report
        DB::table('daily_user_reports')->updateOrInsert(
            ['user_id' => $user->id, 'report_date' => $date->format('Y-m-d')],
            array_merge($stats, [
                'created_at' => now(),
                'updated_at' => now()
            ])
        );
    }

    private function getFormsCount($userId, Carbon $date)
    {
        return SellerForm::where('seller_id', $userId)
            ->whereDate('visit_date', $date)
            ->count();
    }

    private function getTotalDistance($userId, Carbon $date)
    {
        return DB::table('track_distance')
            ->where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->sum(DB::raw('CAST(REGEXP_REPLACE(distance, "[^0-9.]", "") AS DECIMAL(10,2))'));
    }

    private function getTotalExpenses($userId, Carbon $date)
    {
        return TadaFund::where('seller_id', $userId)
            ->whereDate('created_at', $date)
            ->sum('total_expenses');
    }

    private function getWorkingHours($userId, Carbon $date)
    {
        $loginData = DB::table('user_loggin_data')
            ->where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->orderBy('time_stamp')
            ->get();

        if ($loginData->count() < 2) {
            return 0;
        }

        $firstLogin = $loginData->where('status', 'login')->first();
        $lastLogout = $loginData->where('status', 'logout')->last();

        if (!$firstLogin || !$lastLogout) {
            return 0;
        }

        $start = Carbon::parse($date->format('Y-m-d') . ' ' . $firstLogin->time_stamp);
        $end = Carbon::parse($date->format('Y-m-d') . ' ' . $lastLogout->time_stamp);

        return $start->diffInHours($end);
    }

    private function getUniqueLocations($userId, Carbon $date)
    {
        return TrackingData::where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->distinct('place_id')
            ->count('place_id');
    }
}
