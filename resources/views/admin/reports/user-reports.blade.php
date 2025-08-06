@extends('layouts.admin')

@section('title', 'User Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>
                    User details:
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>{{ $user->name }}</h5>
        <p class="text-primary">{{ $user->email }}</p>
        <p>{{ $user->phone }}</p>

        <h6 class="mt-4">Search With Dates:</h6>

        <form id="searchForm" class="row g-3">
            <div class="col-md-4">
                <label for="from_date" class="form-label">From Date:</label>
                <input type="date" class="form-control" id="from_date" name="from_date">
            </div>

            <div class="col-md-4">
                <label for="to_date" class="form-label">To Date:</label>
                <input type="date" class="form-control" id="to_date" name="to_date">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-search me-1"></i>
                    Search
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-calendar me-2"></i>
            Available Dates:
        </h5>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="d-flex align-items-center">
                    <label class="me-2">Show</label>
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option value="10">10</option>
                    </select>
                    <span class="ms-2">entries</span>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                        <label class="me-2">Search:</label>
                        <input type="search" class="form-control form-control-sm" style="width: 200px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID <i class="fas fa-sort"></i></th>
                        <th>Visited Date <i class="fas fa-sort"></i></th>
                        <th>Action <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availableDates as $index => $dateData)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($dateData->date)->format('l jS \of F Y') }}</td>
                        <td>
                            <a href="{{ route('admin.reports.details', [$user->id, $dateData->date]) }}"
                               class="btn btn-primary btn-sm">
                                View Form
                            </a>
                            <a href="{{ route('admin.reports.track', [$user->id, $dateData->date]) }}"
                               class="btn btn-success btn-sm">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Track User
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">No data available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
