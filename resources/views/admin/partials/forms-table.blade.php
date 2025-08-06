<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="form_id">
                        ID
                        @if(request('sort_by') == 'form_id')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="visit_no">
                        Visit No.
                        @if(request('sort_by') == 'visit_no')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="visited_area">
                        Visited area
                        @if(request('sort_by') == 'visited_area')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="school_name">
                        School
                        @if(request('sort_by') == 'school_name')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="address">
                        Address
                        @if(request('sort_by') == 'address')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="sch_phone">
                        Phone
                        @if(request('sort_by') == 'sch_phone')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="sch_email">
                        Email
                        @if(request('sort_by') == 'sch_email')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="remarks">
                        Remarks
                        @if(request('sort_by') == 'remarks')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="visit_date">
                        Visit Date
                        @if(request('sort_by') == 'visit_date')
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
            @forelse($forms as $form)
            <tr>
                <td>{{ $form->form_id }}</td>
                <td>{{ $form->visit_no }}</td>
                <td>{{ $form->visited_area }}</td>
                <td>
                    <div class="text-truncate" style="max-width: 150px;" title="{{ $form->school_name }}">
                        {{ $form->school_name }}
                    </div>
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 120px;" title="{{ $form->address }}">
                        {{ Str::limit($form->address, 20) }}
                    </div>
                </td>
                <td>{{ $form->sch_phone }}</td>
                <td>
                    <div class="text-truncate" style="max-width: 120px;" title="{{ $form->sch_email }}">
                        {{ $form->sch_email }}
                    </div>
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 100px;" title="{{ $form->remarks }}">
                        {{ Str::limit($form->remarks, 25) }}
                    </div>
                </td>
                <td>
                    <small>{{ \Carbon\Carbon::parse($form->visit_date)->format('d-m-Y') }}</small>
                </td>
                <td>
                    <a href="{{ route('admin.reports.form', $form->form_id) }}"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        View Form
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-search fa-2x mb-2"></i>
                        <p>No forms found</p>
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
            Showing {{ $forms->firstItem() ?? 0 }} to {{ $forms->lastItem() ?? 0 }} of {{ $forms->total() }} entries
            @if(request('search'))
                <span class="text-muted">(filtered from total entries)</span>
            @endif
        </div>
    </div>
    <div class="col-sm-6">
        <div class="d-flex justify-content-end">
            {{ $forms->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
