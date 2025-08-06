<!-- resources/views/admin/subjects/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Subjects')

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
                <li class="breadcrumb-item active">Add Course</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-book me-2"></i>
            Subjects
        </h5>
        <a href="{{ route('admin.subjects.add') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>
            Add Classes Or Subjects
        </a>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="d-flex align-items-center">
                    <label class="me-2">Show</label>
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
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
                        <th>Subject <i class="fas fa-sort"></i></th>
                        <th>Class <i class="fas fa-sort"></i></th>
                        <th>Course <i class="fas fa-sort"></i></th>
                        <th>Action <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $index => $subject)
                    <tr>
                        <td>{{ $subject->id }}</td>
                        <td>{{ $subject->sub }}</td>
                        <td>
                            <select class="form-select form-select-sm">
                                <option>Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.courses.store') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                                <div class="input-group">
                                    <input type="text"
                                           class="form-control form-control-sm"
                                           name="course_name"
                                           placeholder="Course name">
                                    <select class="form-select form-select-sm" name="class_id" required>
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                        </td>
                        <td>
                            <button type="button"
                                    class="btn btn-primary btn-sm"
                                    onclick="saveCourse({{ $subject->id }})">
                                Save
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <span>Showing 1 to {{ $subjects->count() }} of {{ $subjects->count() }} entries</span>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled">
                        <span class="page-link">Previous</span>
                    </li>
                    <li class="page-item active">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link">Next</span>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function saveCourse(subjectId) {
    const row = event.target.closest('tr');
    const courseNameInput = row.querySelector('input[name="course_name"]');
    const classSelect = row.querySelector('select[name="class_id"]');

    if (!courseNameInput.value.trim()) {
        alert('Please enter course name');
        return;
    }

    if (!classSelect.value) {
        alert('Please select a class');
        return;
    }

    // Submit the form
    const form = row.querySelector('form');
    form.submit();
}
</script>
@endpush
