<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TadaFund;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class SendExpenseReminders extends Command
{
    protected $signature = 'reminders:expense';
    protected $description = 'Send reminders for pending expense approvals';

    public function handle()
    {
        $this->info('Sending expense approval reminders...');

        $pendingExpenses = TadaFund::whereNull('payment')
            ->where('created_at', '>=', Carbon::now()->subDays(3))
            ->where('created_at', '<=', Carbon::now()->subDays(1))
            ->with('seller')
            ->get();

        $sentReminders = 0;

        foreach ($pendingExpenses as $expense) {
            if ($expense->seller && $expense->seller->and_token) {
                $sent = $this->sendReminderNotification($expense);
                if ($sent) {
                    $sentReminders++;
                }
            }
        }

        $this->info("Sent {$sentReminders} expense approval reminders.");

        return Command::SUCCESS;
    }

    private function sendReminderNotification(TadaFund $expense)
    {
        $fcmKey = env('FCM_SERVER_KEY');

        if (!$fcmKey) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $fcmKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to' => $expense->seller->and_token,
                'notification' => [
                    'title' => 'Expense Approval Pending',
                    'body' => "Your expense of ₹{$expense->total_expenses} is pending approval since " . $expense->created_at->format('M d'),
                    'sound' => 'default',
                ],
                'data' => [
                    'type' => 'expense_reminder',
                    'expense_id' => $expense->id
                ]
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            $this->error("Failed to send notification: " . $e->getMessage());
            return false;
        }
    }
}
