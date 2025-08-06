<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrackingData;
use App\Models\TrackDistance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrackingController extends Controller
{
    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'address' => 'nullable|string',
            'place_id' => 'nullable|string',
            'stop_time' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();

        // Get or create login session
        $loginSession = \App\Models\UserLogginData::where('user_id', $user->id)
                                                 ->whereDate('added_date', today())
                                                 ->orderBy('loggin_id', 'desc')
                                                 ->first();

        $loggId = $loginSession ? $loginSession->loggin_id : 1;

        TrackingData::create([
            'user_id' => $user->id,
            'logg_id' => $loggId,
            'track_lat' => $request->lat,
            'track_lng' => $request->lng,
            'address' => $request->address ?? '',
            'place_id' => $request->place_id ?? '',
            'track_timeStamp' => now()->format('H:i:s'),
            'stop_time' => $request->stop_time ?? '0',
            'added_date' => today(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Location updated successfully'
        ]);
    }

    public function updateDistance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'distance' => 'required|string',
            'time_taken' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();

        TrackDistance::create([
            'user_id' => $user->id,
            'distance' => $request->distance,
            'time_taken' => $request->time_taken,
            'added_date' => today(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Distance updated successfully'
        ]);
    }

    public function getMyTracking(Request $request)
    {
        $user = $request->user();
        $date = $request->get('date', today());

        $tracking = TrackingData::where('user_id', $user->id)
                               ->whereDate('added_date', $date)
                               ->orderBy('track_timeStamp')
                               ->get();

        return response()->json([
            'status' => true,
            'data' => ['tracking' => $tracking]
        ]);
    }
}
