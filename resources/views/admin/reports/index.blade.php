@extends('layouts.admin')

@section('title', 'Sales Persons Reports')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Sales Persons</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-chart-bar me-2"></i>
            Sales Persons Reports ({{ $users->total() }} total)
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
                                   placeholder="Search reports..."
                                   value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reports Table Container -->
        <div id="reportsTableContainer">
            @include('admin.partials.reports-table', ['users' => $users])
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
let sortBy = '{{ request("sort_by", "id") }}';
let sortDirection = '{{ request("sort_direction", "asc") }}';

$(document).ready(function() {
    // Search functionality
    $('#searchInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            currentPage = 1;
            loadReports();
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
                loadReports();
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
        loadReports();
    });
});

function loadReports() {
    $('#loadingSpinner').show();

    let params = {
        search: $('#searchInput').val(),
        per_page: $('#perPageSelect').val(),
        page: currentPage,
        sort_by: sortBy,
        sort_direction: sortDirection
    };

    let ajaxUrl = '{{ url("/admin/settings/reports/search") }}';

    $.ajax({
        url: ajaxUrl,
        type: 'GET',
        data: params,
        success: function(response) {
            $('#reportsTableContainer').html(response);
            $('#loadingSpinner').hide();

            // Update URL without page reload
            let newUrl = updateQueryString(window.location.href, params);
            window.history.replaceState({}, '', newUrl);
        },
        error: function(xhr) {
            $('#loadingSpinner').hide();
            console.log('Error:', xhr);

            // Fallback: reload the page with search parameters
            let fallbackUrl = '{{ route("admin.reports") }}?' + $.param(params);
            window.location.href = fallbackUrl;
        }
    });
}

function changePerPage() {
    currentPage = 1;
    loadReports();
}

function clearSearch() {
    $('#searchInput').val('');
    currentPage = 1;
    loadReports();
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
