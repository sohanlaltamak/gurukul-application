@extends('layouts.admin')

@section('title', 'Sales Information')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Sales</a>
                </li>
                <li class="breadcrumb-item active">Sales Information</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-user me-2"></i>
            User details: {{ $user->name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>Name:</strong> {{ $user->name }}
            </div>
            <div class="col-md-3">
                <strong>Email:</strong> {{ $user->email }}
            </div>
            <div class="col-md-3">
                <strong>Phone:</strong> {{ $user->phone }}
            </div>
            <div class="col-md-3">
                <strong>Group:</strong> {{ $user->usersGroup->name ?? 'N/A' }}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-file-alt me-2"></i>
            Sales Submitted Forms: ({{ $forms->total() }} total)
        </h5>
    </div>

    <div class="card-body">
        <!-- Search and Pagination Controls -->
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="d-flex align-items-center">
                    <label class="me-2">Show</label>
                    <select class="form-select form-select-sm" id="perPageSelect" style="width: auto;" onchange="changePerPage()">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span class="ms-2">entries</span>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                        <label class="me-2">Search:</label>
                        <div class="input-group" style="width: 250px;">
                            <input type="search"
                                   class="form-control form-control-sm"
                                   id="searchInput"
                                   placeholder="Search forms..."
                                   value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forms Table Container -->
        <div id="formsTableContainer">
            @include('admin.partials.forms-table', ['forms' => $forms])
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="text-center mt-3" style="display: none;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
let searchTimeout;
let currentPage = 1;
let sortBy = '{{ request("sort_by", "visit_date") }}';
let sortDirection = '{{ request("sort_direction", "desc") }}';
const userId = {{ $user->id }};

$(document).ready(function() {
    // Search functionality
    $('#searchInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            currentPage = 1;
            loadForms();
        }, 500);
    });

    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        if (url) {
            let page = getParameterFromUrl(url, 'page');
            if (page) {
                currentPage = page;
                loadForms();
            }
        }
    });

    // Handle sort clicks
    $(document).on('click', '.sortable', function(e) {
        e.preventDefault();
        let column = $(this).data('column');

        if (sortBy === column) {
            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            sortBy = column;
            sortDirection = 'asc';
        }

        currentPage = 1;
        loadForms();
    });
});

function loadForms() {
    $('#loadingSpinner').show();

    let params = {
        search: $('#searchInput').val(),
        per_page: $('#perPageSelect').val(),
        page: currentPage,
        sort_by: sortBy,
        sort_direction: sortDirection
    };

    $.ajax({
        url: '{{ route("admin.users.info", $user->id) }}',
        type: 'GET',
        data: params,
        success: function(response) {
            // Extract just the table HTML from response
            let tableHtml = $(response).find('#formsTableContainer').html();
            $('#formsTableContainer').html(tableHtml);
            $('#loadingSpinner').hide();

            // Update URL without page reload
            let newUrl = updateQueryString(window.location.href, params);
            window.history.replaceState({}, '', newUrl);
        },
        error: function() {
            $('#loadingSpinner').hide();
            alert('Error loading forms. Please try again.');
        }
    });
}

function changePerPage() {
    currentPage = 1;
    loadForms();
}

function clearSearch() {
    $('#searchInput').val('');
    currentPage = 1;
    loadForms();
}

// Helper functions
function getParameterFromUrl(url, parameter) {
    const urlParams = new URLSearchParams(new URL(url).search);
    return urlParams.get(parameter);
}

function updateQueryString(url, params) {
    const urlObj = new URL(url);
    Object.keys(params).forEach(key => {
        if (params[key]) {
            urlObj.searchParams.set(key, params[key]);
        } else {
            urlObj.searchParams.delete(key);
        }
    });
    return urlObj.toString();
}
</script>
@endpush
