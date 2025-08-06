<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\SellerForm;
use App\Models\TadaFund;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UpdateUserStats extends Command
{
    protected $signature = 'stats:update-user';
    protected $description = 'Update user statistics and performance metrics';

    public function handle()
    {
        $this->info('Updating user statistics...');

        $users = User::all();
        $updatedUsers = 0;

        foreach ($users as $user) {
            try {
                $this->updateUserStats($user);
                $updatedUsers++;
            } catch (\Exception $e) {
                $this->error("Failed to update stats for user {$user->name}: " . $e->getMessage());
            }
        }

        $this->info("Updated statistics for {$updatedUsers} users.");

        return Command::SUCCESS;
    }

    private function updateUserStats(User $user)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $stats = [
            'user_id' => $user->id,
            'today_forms' => SellerForm::where('seller_id', $user->id)->whereDate('visit_date', $today)->count(),
            'month_forms' => SellerForm::where('seller_id', $user->id)->where('visit_date', '>=', $thisMonth)->count(),
            'total_forms' => SellerForm::where('seller_id', $user->id)->count(),
            'month_expenses' => TadaFund::where('seller_id', $user->id)->where('created_at', '>=', $thisMonth)->sum('total_expenses'),
            'total_expenses' => TadaFund::where('seller_id', $user->id)->sum('total_expenses'),
            'last_activity' => $user->updated_at,
            'updated_at' => now()
        ];

        DB::table('user_statistics')->updateOrInsert(
            ['user_id' => $user->id],
            $stats
        );
    }
}

