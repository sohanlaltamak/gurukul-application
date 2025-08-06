<!-- resources/views/admin/subjects/add-class-subject.blade.php -->
@extends('layouts.admin')

@section('title', 'Add Classes and Subjects')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.subjects') }}">Subjects</a>
                </li>
                <li class="breadcrumb-item active">Add Classes and Subjects</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="class-tab" data-bs-toggle="tab" data-bs-target="#class" type="button" role="tab">
            Class
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="subject-tab" data-bs-toggle="tab" data-bs-target="#subject" type="button" role="tab">
            Subject
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="myTabContent">
    <!-- Class Tab -->
    <div class="tab-pane fade show active" id="class" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Class Section</h5>
                <p class="text-muted">Here user can add Classes Details.</p>

                <form method="POST" action="{{ route('admin.classes.store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="class_name" class="form-label">
                                Class Name<span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('class_name') is-invalid @enderror"
                                   id="class_name"
                                   name="class_name"
                                   placeholder="Fifth"
                                   value="{{ old('class_name') }}"
                                   required>
                            @error('class_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="class_number" class="form-label">
                                Class Number<span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('class_number') is-invalid @enderror"
                                   id="class_number"
                                   name="class_number"
                                   placeholder="8th"
                                   value="{{ old('class_number') }}"
                                   required>
                            @error('class_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Submit
                    </button>
                </form>
            </div>
        </div>

        <!-- Classes List -->
        <div class="card mt-4">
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
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID <i class="fas fa-sort"></i></th>
                                <th>Class Name <i class="fas fa-sort"></i></th>
                                <th>Class Number <i class="fas fa-sort"></i></th>
                                <th>Added <i class="fas fa-sort"></i></th>
                                <th>Action <i class="fas fa-sort"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classes as $class)
                            <tr>
                                <td>{{ $class->id }}</td>
                                <td>{{ $class->class_name }}</td>
                                <td>{{ $class->class_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($class->created)->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" onclick="deleteClass({{ $class->id }})">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No classes found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Subject Tab -->
    <div class="tab-pane fade" id="subject" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Subject Section</h5>
                <p class="text-muted">Here user can add Subject Details.</p>

                <form method="POST" action="{{ route('admin.subjects.store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="subject_name" class="form-label">
                                Subject Name<span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('subject_name') is-invalid @enderror"
                                   id="subject_name"
                                   name="subject_name"
                                   placeholder="Mathematics"
                                   value="{{ old('subject_name') }}"
                                   required>
                            @error('subject_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Submit
                    </button>
                </form>
            </div>
        </div>

        <!-- Subjects List -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Subject Name</th>
                                <th>Added</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $subject)
                            <tr>
                                <td>{{ $subject->id }}</td>
                                <td>{{ $subject->sub }}</td>
                                <td>{{ \Carbon\Carbon::parse($subject->created)->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No subjects found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteClass(classId) {
    if (confirm('Are you sure you want to delete this class?')) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/settings/classes/${classId}`;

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
</script>
@endpush
