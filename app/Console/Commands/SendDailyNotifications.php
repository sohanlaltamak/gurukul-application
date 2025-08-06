<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\SellerForm;
use App\Models\TadaFund;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendDailyNotifications extends Command
{
    protected $signature = 'notifications:daily';
    protected $description = 'Send daily notifications to users';

    public function handle()
    {
        $this->info('Sending daily notifications...');

        // Send notifications for pending expense approvals
        $this->sendExpenseReminders();

        // Send notifications for incomplete daily reports
        $this->sendReportReminders();

        // Send motivation/target notifications
        $this->sendMotivationalNotifications();

        $this->info('Daily notifications sent successfully.');

        return Command::SUCCESS;
    }

    private function sendExpenseReminders()
    {
        $pendingExpenses = TadaFund::whereNull('payment')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with('seller')
            ->get();

        foreach ($pendingExpenses as $expense) {
            if ($expense->seller && $expense->seller->and_token) {
                $this->sendFCMNotification(
                    $expense->seller->and_token,
                    'Expense Approval Pending',
                    'Your expense submission is pending approval. Please follow up with admin.',
                    ['type' => 'expense_reminder', 'expense_id' => $expense->id]
                );
            }
        }

        $this->line("✓ Sent {$pendingExpenses->count()} expense reminder notifications");
    }

    private function sendReportReminders()
    {
        $yesterday = Carbon::yesterday();

        $usersWithoutForms = User::whereDoesntHave('sellerForms', function($query) use ($yesterday) {
            $query->whereDate('visit_date', $yesterday);
        })->whereNotNull('and_token')->get();

        foreach ($usersWithoutForms as $user) {
            $this->sendFCMNotification(
                $user->and_token,
                'Daily Report Missing',
                'Please submit your daily visit report for ' . $yesterday->format('M d, Y'),
                ['type' => 'report_reminder', 'date' => $yesterday->format('Y-m-d')]
            );
        }

        $this->line("✓ Sent {$usersWithoutForms->count()} report reminder notifications");
    }

    private function sendMotivationalNotifications()
    {
        $users = User::whereNotNull('and_token')->get();

        $motivationalMessages = [
            'Start your day with energy! Great opportunities await you today.',
            'Your hard work is paying off. Keep up the excellent performance!',
            'Today is a new day to achieve your targets. Best of luck!',
            'Remember: Every visit counts towards your success.',
            'Stay positive and make today productive!'
        ];

        $message = $motivationalMessages[array_rand($motivationalMessages)];

        foreach ($users as $user) {
            $this->sendFCMNotification(
                $user->and_token,
                'Daily Motivation',
                $message,
                ['type' => 'motivation']
            );
        }

        $this->line("✓ Sent motivational notifications to {$users->count()} users");
    }

    private function sendFCMNotification($token, $title, $message, $data = [])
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
                'to' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $message,
                    'sound' => 'default',
                ],
                'data' => $data
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('FCM notification failed', [
                'error' => $e->getMessage(),
                'token' => substr($token, 0, 20) . '...'
            ]);
            return false;
        }
    }
}
