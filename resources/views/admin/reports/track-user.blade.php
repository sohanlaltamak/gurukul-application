@extends('layouts.admin')

@section('title', 'Map Tracking')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.reports') }}">Sales Persons</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.reports.user', $user->id) }}">All Reports</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">All Detailssss</a>
                </li>
                <li class="breadcrumb-item active">Map Tracking</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <strong>Sales Person:</strong> {{ $user->name }}
    </div>
    <div class="col-md-4">
        <strong>Tracking Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <strong>Total Distance Traveled:</strong> {{ $totalDistance }} km
    </div>
    <div class="col-md-8">
        <strong>Marked Attendance at:</strong> {{ $startTime ?? '00:00:00' }} - End Time: {{ $endTime ?? '00:00:00' }}
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <input type="text" class="form-control" placeholder="Search School..." style="max-width: 300px;">
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="d-flex mb-2">
            <button class="btn btn-outline-secondary me-2 active" id="mapBtn">Map</button>
            <button class="btn btn-outline-secondary" id="satelliteBtn">Satellite</button>
        </div>

        <!-- Map Container -->
        <div id="map" style="height: 500px; background-color: #e9ecef; border: 1px solid #ddd; border-radius: 5px;">
            <div class="d-flex align-items-center justify-content-center h-100">
                <div class="text-center">
                    <i class="fas fa-map fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Map tracking will be displayed here</p>
                    <p class="small text-muted">Integrate with Google Maps API or similar mapping service</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($trackingData->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Tracking Points</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Address</th>
                                <th>Stop Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trackingData as $track)
                            <tr>
                                <td>{{ $track->track_timeStamp }}</td>
                                <td>{{ $track->track_lat }}</td>
                                <td>{{ $track->track_lng }}</td>
                                <td>{{ Str::limit($track->address, 50) }}</td>
                                <td>{{ $track->stop_time }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.btn.active {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('mapBtn').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('satelliteBtn').classList.remove('active');
});

document.getElementById('satelliteBtn').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('mapBtn').classList.remove('active');
});

// Here you would integrate with Google Maps API
// Example: Load map with tracking points
// const trackingPoints = @json($trackingData);
// initializeMap(trackingPoints);
</script>
@endpush
