<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverLogin;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $driver = DriverLogin::where('username', $request->username)->first();

        if (!$driver || !Hash::check($request->password, $driver->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create or update driver location record
        Driver::updateOrCreate(
            ['id' => $driver->username],
            [
                'longitude' => $request->lng ?? 0,
                'latitude' => $request->lat ?? 0,
                'avail' => 1,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Driver login successful',
            'data' => [
                'driver' => [
                    'id' => $driver->id,
                    'username' => $driver->username,
                ]
            ]
        ]);
    }

    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        Driver::updateOrCreate(
            ['id' => $request->driver_id],
            [
                'latitude' => $request->lat,
                'longitude' => $request->lng,
                'avail' => $request->available ?? 1,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Location updated successfully'
        ]);
    }

    public function getAvailableDrivers(Request $request)
    {
        $lat = $request->get('lat');
        $lng = $request->get('lng');
        $radius = $request->get('radius', 10); // km

        $drivers = Driver::where('avail', 1);

        if ($lat && $lng) {
            // Calculate distance using Haversine formula
            $drivers = $drivers->selectRaw("
                *,
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance
            ", [$lat, $lng, $lat])
            ->having('distance', '<', $radius)
            ->orderBy('distance');
        }

        $drivers = $drivers->get();

        return response()->json([
            'status' => true,
            'data' => ['drivers' => $drivers]
        ]);
    }
}
