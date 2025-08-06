@extends('layouts.admin')

@section('title', 'Courses')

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
                <li class="breadcrumb-item active">Courses</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-graduation-cap me-2"></i>
            Courses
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
                        <th>Course <i class="fas fa-sort"></i></th>
                        <th>Subject <i class="fas fa-sort"></i></th>
                        <th>Class <i class="fas fa-sort"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->course_name }}</td>
                        <td>{{ $course->subjectInfo->sub ?? 'N/A' }}</td>
                        <td>{{ $course->classInfo->class_name ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No courses found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <span>Showing 1 to {{ $courses->count() }} of {{ $courses->total() }} entries</span>
            <div>
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
