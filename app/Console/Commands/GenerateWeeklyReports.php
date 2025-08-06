<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GenerateWeeklyReports extends Command
{
    protected $signature = 'reports:weekly {--week= : Week to process (Y-m-d format for week start)}';
    protected $description = 'Generate weekly performance reports';

    public function handle()
    {
        $weekStart = $this->option('week')
            ? Carbon::parse($this->option('week'))->startOfWeek()
            : Carbon::now()->subWeek()->startOfWeek();

        $weekEnd = $weekStart->copy()->endOfWeek();

        $this->info("Generating weekly reports for: {$weekStart->format('M d')} - {$weekEnd->format('M d, Y')}");

        $users = User::all();
        $reports = [];

        foreach ($users as $user) {
            $report = $this->generateUserWeeklyReport($user, $weekStart, $weekEnd);
            $reports[] = $report;
            $this->line("✓ Generated report for: {$user->name}");
        }

        // Save consolidated report
        $this->saveWeeklyReport($reports, $weekStart);

        $this->info('Weekly reports generated successfully.');

        return Command::SUCCESS;
    }

    private function generateUserWeeklyReport(User $user, Carbon $weekStart, Carbon $weekEnd)
    {
        return [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'week_start' => $weekStart->format('Y-m-d'),
            'week_end' => $weekEnd->format('Y-m-d'),
            'total_forms' => SellerForm::where('seller_id', $user->id)
                ->whereBetween('visit_date', [$weekStart, $weekEnd])
                ->count(),
            'total_expenses' => TadaFund::where('seller_id', $user->id)
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->sum('total_expenses'),
            'working_days' => DB::table('user_loggin_data')
                ->where('user_id', $user->id)
                ->whereBetween('added_date', [$weekStart, $weekEnd])
                ->where('status', 'login')
                ->distinct('added_date')
                ->count(),
            'average_daily_distance' => $this->getAverageDistance($user->id, $weekStart, $weekEnd),
        ];
    }

    private function getAverageDistance($userId, Carbon $weekStart, Carbon $weekEnd)
    {
        $distances = DB::table('track_distance')
            ->where('user_id', $userId)
            ->whereBetween('added_date', [$weekStart, $weekEnd])
            ->get();

        if ($distances->isEmpty()) {
            return 0;
        }

        $totalDistance = $distances->sum(function($item) {
            return floatval(preg_replace('/[^0-9.]/', '', $item->distance));
        });

        return round($totalDistance / $distances->count(), 2);
    }

    private function saveWeeklyReport(array $reports, Carbon $weekStart)
    {
        $filename = 'weekly_reports/week_' . $weekStart->format('Y_m_d') . '.json';

        $reportData = [
            'generated_at' => now()->toISOString(),
            'week_start' => $weekStart->format('Y-m-d'),
            'week_end' => $weekStart->copy()->endOfWeek()->format('Y-m-d'),
            'total_users' => count($reports),
            'reports' => $reports
        ];

        Storage::put($filename, json_encode($reportData, JSON_PRETTY_PRINT));

        $this->line("✓ Saved weekly report: {$filename}");
    }
}
