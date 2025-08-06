@extends('layouts.admin')

@section('title', 'TA DA Expenses')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Users</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.users.list') }}">Users List</a>
                </li>
                <li class="breadcrumb-item active">Add TA DA Expenses</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-money-bill me-2"></i>
            TA DA funds Details:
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
                        <th>Visit Date <i class="fas fa-sort"></i></th>
                        <th>Local/ Outstation <i class="fas fa-sort"></i></th>
                        <th>Travel Mode <i class="fas fa-sort"></i></th>
                        <th>Cities Visited <i class="fas fa-sort"></i></th>
                        <th>KM Visited <i class="fas fa-sort"></i></th>
                        <th>TA Expenses <i class="fas fa-sort"></i></th>
                        <th>DA Expenses <i class="fas fa-sort"></i></th>
                        <th>Other Expenses <i class="fas fa-sort"></i></th>
                        <th>No. of School Visited <i class="fas fa-sort"></i></th>
                        <th>No. of Parties Visited <i class="fas fa-sort"></i></th>
                        <th>Payment Collected <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($expense->created_at)->format('d-m-Y') }}</td>
                        <td>{{ $expense->fund_type }}</td>
                        <td>{{ $expense->travel_mode ?? '-' }}</td>
                        <td>{{ $expense->cities ?? '-' }}</td>
                        <td>{{ $expense->traveled_km }}</td>
                        <td>{{ number_format($expense->TA_expenses, 2) }}</td>
                        <td>{{ number_format($expense->DA_expenses, 2) }}</td>
                        <td>{{ number_format($expense->other_expenses, 2) }}</td>
                        <td>{{ $expense->school_visited_count ?? 0 }}</td>
                        <td>{{ $expense->parties_visited_count ?? 0 }}</td>
                        <td>{{ number_format($expense->payment ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center">No expenses found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
        <div class="d-flex justify-content-center">
            {{ $expenses->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
