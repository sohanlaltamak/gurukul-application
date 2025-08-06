<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Course;
use App\Models\SampleBooksNew;
use App\Models\GeoLocation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SyncController extends Controller
{
    public function getMasterData(Request $request)
    {
        $user = $request->user();
        $lastSync = $request->get('last_sync');

        $data = [];

        // Get classes
        $classesQuery = Classes::query();
        if ($lastSync) {
            $classesQuery->where('updated_at', '>', $lastSync);
        }
        $data['classes'] = $classesQuery->get();

        // Get subjects
        $subjectsQuery = Subject::query();
        if ($lastSync) {
            $subjectsQuery->where('updated_at', '>', $lastSync);
        }
        $data['subjects'] = $subjectsQuery->get();

        // Get courses
        $coursesQuery = Course::with(['classInfo', 'subjectInfo']);
        if ($lastSync) {
            $coursesQuery->where('updated_at', '>', $lastSync);
        }
        $data['courses'] = $coursesQuery->get();

        // Get sample books
        $booksQuery = SampleBooksNew::where('is_deleted', 0);
        if ($lastSync) {
            $booksQuery->where('updated_at', '>', $lastSync);
        }
        $data['sample_books'] = $booksQuery->get();

        // Get geo locations
        $locationsQuery = GeoLocation::query();
        if ($lastSync) {
            $locationsQuery->where('updated_at', '>', $lastSync);
        }
        $data['locations'] = $locationsQuery->get();

        // App version info
        $data['app_info'] = [
            'current_version' => $user->curr_version,
            'user_version' => $user->user_version,
            'sync_time' => now()->toISOString(),
        ];

        return response()->json([
            'status' => true,
            'message' => 'Master data synced successfully',
            'data' => $data
        ]);
    }

    public function checkAppVersion(Request $request)
    {
        $user = $request->user();
        $currentVersion = $request->get('version', $user->user_version);

        $needsUpdate = version_compare($currentVersion, $user->curr_version, '<');

        return response()->json([
            'status' => true,
            'data' => [
                'current_version' => $currentVersion,
                'latest_version' => $user->curr_version,
                'needs_update' => $needsUpdate,
                'force_update' => $needsUpdate, // Can be configured based on version gap
                'update_message' => $needsUpdate ? 'Please update your app to the latest version' : null,
            ]
        ]);
    }

    public function uploadPendingData(Request $request)
    {
        $user = $request->user();
        $pendingData = $request->get('pending_data', []);

        $processed = [
            'forms' => 0,
            'tracking' => 0,
            'expenses' => 0,
            'errors' => []
        ];

        // Process pending forms
        if (isset($pendingData['forms'])) {
            foreach ($pendingData['forms'] as $formData) {
                try {
                    $formData['seller_id'] = $user->id;
                    \App\Models\SellerForm::create($formData);
                    $processed['forms']++;
                } catch (\Exception $e) {
                    $processed['errors'][] = "Form error: " . $e->getMessage();
                }
            }
        }

        // Process pending tracking data
        if (isset($pendingData['tracking'])) {
            foreach ($pendingData['tracking'] as $trackData) {
                try {
                    $trackData['user_id'] = $user->id;
                    \App\Models\TrackingData::create($trackData);
                    $processed['tracking']++;
                } catch (\Exception $e) {
                    $processed['errors'][] = "Tracking error: " . $e->getMessage();
                }
            }
        }

        // Process pending expenses
        if (isset($pendingData['expenses'])) {
            foreach ($pendingData['expenses'] as $expenseData) {
                try {
                    $expenseData['seller_id'] = $user->id;
                    \App\Models\TadaFund::create($expenseData);
                    $processed['expenses']++;
                } catch (\Exception $e) {
                    $processed['errors'][] = "Expense error: " . $e->getMessage();
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Pending data processed successfully',
            'data' => $processed
        ]);
    }
}
