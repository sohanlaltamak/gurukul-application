@extends('layouts.admin')

@section('title', 'All Details')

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
                    <a href="{{ route('admin.reports.user', $user->id) }}">Reports</a>
                </li>
                <li class="breadcrumb-item active">All Details</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-user me-2"></i>
            User details:
        </h5>
    </div>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4" id="detailsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="school-forms-tab" data-bs-toggle="tab" data-bs-target="#school-forms" type="button" role="tab">
            School Forms
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="party-data-tab" data-bs-toggle="tab" data-bs-target="#party-data" type="button" role="tab">
            Party Data
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="expenses-data-tab" data-bs-toggle="tab" data-bs-target="#expenses-data" type="button" role="tab">
            Expenses Data
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="destination-visited-tab" data-bs-toggle="tab" data-bs-target="#destination-visited" type="button" role="tab">
            Destination visited
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <a href="#" class="nav-link btn btn-success text-white">
            <i class="fas fa-download me-1"></i>
            Download PDF
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('admin.reports.track', [$user->id, $date]) }}" class="nav-link btn btn-success text-white ms-2">
            <i class="fas fa-map-marker-alt me-1"></i>
            Track User
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="#" class="nav-link btn btn-primary text-white ms-2">
            <i class="fas fa-file-alt me-1"></i>
            Supported Documents
        </a>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="detailsTabContent">
    <!-- School Forms Tab -->
    <div class="tab-pane fade show active" id="school-forms" role="tabpanel">
        @if($schoolForms->count() > 0)
        <div class="card">
            <div class="card-body">
                <h6>Party Information:</h6>
                @foreach($schoolForms as $form)
                <div class="mb-4 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-4"><strong>Party Name:</strong> {{ $form->school_name }}</div>
                        <div class="col-md-4"><strong>ETT:</strong> {{ $form->bose ?? 'N/A' }}</div>
                        <div class="col-md-4"><strong>Discount:</strong> N/A</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Party Address:</strong> {{ $form->address }}</div>
                        <div class="col-md-4"><strong>Party Email:</strong> {{ $form->sch_email }}</div>
                        <div class="col-md-4"><strong>Party Phone:</strong> {{ $form->sch_phone }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>State:</strong> {{ $form->state }}</div>
                        <div class="col-md-4"><strong>District:</strong> {{ $form->district }}</div>
                        <div class="col-md-4"><strong>City:</strong> {{ $form->city }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Payment Mode:</strong> {{ $form->payment_mode ?? 'No Data' }}</div>
                        <div class="col-md-4"><strong>Cheque No.:</strong> {{ $form->cheque_no ?? 'No Data' }}</div>
                        <div class="col-md-4"><strong>Price:</strong> {{ $form->payment_price ?? 'No Data' }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Pincode:</strong> {{ $form->pincode }}</div>
                        <div class="col-md-4"><strong>Purpose of Visit:</strong> {{ $form->visit_purpose }}</div>
                        <div class="col-md-4"><strong>Party Category:</strong> {{ $form->sch_category }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Concern Person:</strong> {{ $form->concern_person }}</div>
                        <div class="col-md-4"><strong>Name:</strong> {{ $form->concern_name }}</div>
                        <div class="col-md-4"><strong>Mobile:</strong> {{ $form->concern_m }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-8"><strong>Concern Person Remarks:</strong> {{ $form->concern_remarks }}</div>
                        <div class="col-md-4"><strong>Visit Remarks:</strong> {{ $form->remarks }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12"><strong>Sampling:</strong></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="alert alert-info">No school forms found for this date.</div>
        @endif
    </div>

    <!-- Party Data Tab -->
    <div class="tab-pane fade" id="party-data" role="tabpanel">
        @if($partyData->count() > 0)
        <div class="card">
            <div class="card-body">
                @foreach($partyData as $party)
                <div class="mb-4 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-4"><strong>Party Name:</strong> {{ $party->party_name }}</div>
                        <div class="col-md-4"><strong>Contact Person:</strong> {{ $party->concern_person }}</div>
                        <div class="col-md-4"><strong>Phone:</strong> {{ $party->party_phone }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6"><strong>Address:</strong> {{ $party->address }}</div>
                        <div class="col-md-6"><strong>Email:</strong> {{ $party->party_email }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="alert alert-info">No party data found for this date.</div>
        @endif
    </div>

    <!-- Expenses Data Tab -->
    <div class="tab-pane fade" id="expenses-data" role="tabpanel">
        @if($expensesData->count() > 0)
        <div class="card">
            <div class="card-body">
                @foreach($expensesData as $expense)
                <div class="mb-4 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-3"><strong>Travel Mode:</strong> {{ $expense->travel_mode }}</div>
                        <div class="col-md-3"><strong>Distance:</strong> {{ $expense->traveled_km }} km</div>
                        <div class="col-md-3"><strong>TA Expenses:</strong> ₹{{ number_format($expense->TA_expenses, 2) }}</div>
                        <div class="col-md-3"><strong>DA Expenses:</strong> ₹{{ number_format($expense->DA_expenses, 2) }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6"><strong>Total Expenses:</strong> ₹{{ number_format($expense->total_expenses, 2) }}</div>
                        <div class="col-md-6"><strong>Payment:</strong> ₹{{ number_format($expense->payment ?? 0, 2) }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="alert alert-info">No expenses data found for this date.</div>
        @endif
    </div>

    <!-- Destination Visited Tab -->
    <div class="tab-pane fade" id="destination-visited" role="tabpanel">
        @if($trackingData->count() > 0)
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Address</th>
                                <th>Stop Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trackingData as $track)
                            <tr>
                                <td>{{ $track->track_timeStamp }}</td>
                                <td>{{ $track->track_lat }}, {{ $track->track_lng }}</td>
                                <td>{{ $track->address }}</td>
                                <td>{{ $track->stop_time }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="alert alert-info">No tracking data found for this date.</div>
        @endif
    </div>
</div>
@endsection
