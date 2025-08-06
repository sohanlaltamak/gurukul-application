<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{
    public function sendNotification(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'user_ids' => 'required|array',
            'title' => 'required|string',
            'message' => 'required|string',
            'data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $users = \App\Models\User::whereIn('id', $request->user_ids)
                                ->whereNotNull('and_token')
                                ->get();

        $tokens = $users->pluck('and_token')->filter()->toArray();

        if (empty($tokens)) {
            return response()->json([
                'status' => false,
                'message' => 'No valid tokens found'
            ], 400);
        }

        // Send FCM notification (configure your FCM server key)
        $fcmResponse = $this->sendFCMNotification($tokens, $request->title, $request->message, $request->data ?? []);

        return response()->json([
            'status' => true,
            'message' => 'Notifications sent successfully',
            'data' => [
                'sent_to' => count($tokens),
                'fcm_response' => $fcmResponse
            ]
        ]);
    }

    private function sendFCMNotification($tokens, $title, $message, $data = [])
    {
        $fcmKey = env('FCM_SERVER_KEY');

        if (!$fcmKey) {
            return ['error' => 'FCM server key not configured'];
        }

        $notification = [
            'registration_ids' => $tokens,
            'notification' => [
                'title' => $title,
                'body' => $message,
                'sound' => 'default',
            ],
            'data' => $data
        ];

        $response = Http::withHeaders([
            'Authorization' => 'key=' . $fcmKey,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', $notification);

        return $response->json();
    }

    public function updateDeviceToken(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'device_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();
        $user->update(['and_token' => $request->device_token]);

        return response()->json([
            'status' => true,
            'message' => 'Device token updated successfully'
        ]);
    }
}
