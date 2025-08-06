<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="date">
                        ID
                        @if(request('sort_by') == 'date')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="date">
                        Visited Date
                        @if(request('sort_by') == 'date')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="forms_count">
                        Forms Count
                        @if(request('sort_by') == 'forms_count')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($availableDates as $index => $dateData)
            <tr>
                <td>{{ $availableDates->firstItem() + $index }}</td>
                <td>
                    <strong>{{ \Carbon\Carbon::parse($dateData->date)->format('l jS \\of F Y') }}</strong>
                    <br>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($dateData->date)->format('d-m-Y') }}</small>
                </td>
                <td>
                    <span class="badge bg-info">{{ $dateData->forms_count }} forms</span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.reports.details', [$user->id, $dateData->date]) }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>
                            View Form
                        </a>
                        <a href="{{ route('admin.reports.track', [$user->id, $dateData->date]) }}"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            Track User
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-calendar fa-2x mb-2"></i>
                        <p>No visit dates found</p>
                        @if(request('search'))
                            <small>Try adjusting your search criteria</small>
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination and Info -->
<div class="row mt-3">
    <div class="col-sm-6">
        <div class="dataTables_info">
            Showing {{ $availableDates->firstItem() ?? 0 }} to {{ $availableDates->lastItem() ?? 0 }} of {{ $availableDates->total() }} entries
            @if(request('search'))
                <span class="text-muted">(filtered from total entries)</span>
            @endif
        </div>
    </div>
    <div class="col-sm-6">
        <div class="d-flex justify-content-end">
            {{ $availableDates->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
