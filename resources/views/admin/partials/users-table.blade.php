<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="id">
                        ID
                        @if(request('sort_by') == 'id')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="name">
                        Name
                        @if(request('sort_by') == 'name')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="email">
                        Email
                        @if(request('sort_by') == 'email')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="phone">
                        Phone
                        @if(request('sort_by') == 'phone')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="#" class="text-white text-decoration-none sortable" data-column="merchant_email">
                        Merchant Email
                        @if(request('sort_by') == 'merchant_email')
                            <i class="fas fa-sort-{{ request('sort_direction') == 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort"></i>
                        @endif
                    </a>
                </th>
                <th>Users Group</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->merchant_email }}</td>
                <td>{{ $user->usersGroup->name ?? 'N/A' }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-danger btn-sm" onclick="deleteUser({{ $user->id }})">
                            Delete
                        </button>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm">
                            Edit
                        </a>
                        <div class="btn-group" role="group">
                            <button class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                Info.
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.info', $user->id) }}">
                                        Info
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-info" href="{{ route('admin.users.tada', $user->id) }}">
                                        Allowance details
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-search fa-2x mb-2"></i>
                        <p>No users found</p>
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
            Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries
            @if(request('search'))
                <span class="text-muted">(filtered from total entries)</span>
            @endif
        </div>
    </div>
    <div class="col-sm-6">
        <div class="d-flex justify-content-end">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
