@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">My Dashboard</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card card-stats text-center">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title text-uppercase text-muted mb-0">Sales Persons!</h5>
                        <span class="h2 font-weight-bold mb-0">{{ $salesPersonsCount }}</span>
                    </div>
                    <div class="col-auto">
                        <div class="icon">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card card-stats green text-center">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title text-uppercase text-muted mb-0">Teachers!</h5>
                        <span class="h2 font-weight-bold mb-0">{{ $teachersCount }}</span>
                    </div>
                    <div class="col-auto">
                        <div class="icon">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card card-stats orange text-center">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title text-uppercase text-muted mb-0">Students!</h5>
                        <span class="h2 font-weight-bold mb-0">{{ $studentsCount }}</span>
                    </div>
                    <div class="col-auto">
                        <div class="icon">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card card-stats red text-center">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title text-uppercase text-muted mb-0">Books!</h5>
                        <span class="h2 font-weight-bold mb-0">{{ $booksCount }}</span>
                    </div>
                    <div class="col-auto">
                        <div class="icon">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Users
        </h5>
        <button class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>
            Add User
        </button>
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
                                   placeholder="Search users..."
                                   value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table Container -->
        <div id="usersTableContainer">
            @include('admin.partials.users-table', ['users' => $users])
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
            loadUsers();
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
                loadUsers();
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
        loadUsers();
    });
});

function loadUsers() {
    $('#loadingSpinner').show();

    let params = {
        search: $('#searchInput').val(),
        per_page: $('#perPageSelect').val(),
        page: currentPage,
        sort_by: sortBy,
        sort_direction: sortDirection
    };

    // Use the current page URL with AJAX instead of named route
    let ajaxUrl = '{{ url("/admin/users/search") }}';

    $.ajax({
        url: ajaxUrl,
        type: 'GET',
        data: params,
        success: function(response) {
            $('#usersTableContainer').html(response);
            $('#loadingSpinner').hide();

            // Update URL without page reload
            let newUrl = updateQueryString(window.location.href, params);
            window.history.replaceState({}, '', newUrl);
        },
        error: function(xhr) {
            $('#loadingSpinner').hide();
            console.log('Error:', xhr);

            // Fallback: reload the page with search parameters
            let fallbackUrl = '{{ route("admin.dashboard") }}?' + $.param(params);
            window.location.href = fallbackUrl;
        }
    });
}

function changePerPage() {
    currentPage = 1;
    loadUsers();
}

function clearSearch() {
    $('#searchInput').val('');
    currentPage = 1;
    loadUsers();
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/users/${userId}`;

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = '{{ csrf_token() }}';

        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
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
