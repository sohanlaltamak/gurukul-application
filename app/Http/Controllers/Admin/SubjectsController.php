<?php
// app/Http/Controllers/Admin/SubjectsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Classes;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $subjects = Subject::all();
        $classes = Classes::all();
        $courses = Course::with(['classInfo', 'subjectInfo'])->get();

        return view('admin.subjects.index', compact('subjects', 'classes', 'courses'));
    }

    public function addSubClass()
    {
        $classes = Classes::all();
        $subjects = Subject::all();

        return view('admin.subjects.add-class-subject', compact('classes', 'subjects'));
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:100',
            'class_number' => 'required|string|max:100',
        ]);

        Classes::create([
            'class_name' => $request->class_name,
            'class_number' => $request->class_number,
            'created' => now(),
        ]);

        return redirect()->route('admin.subjects')->with('success', 'Class added successfully');
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'subject_name' => 'required|string|max:100',
        ]);

        Subject::create([
            'sub' => $request->subject_name,
            'created' => now(),
        ]);

        return redirect()->route('admin.subjects')->with('success', 'Subject added successfully');
    }

    public function courses()
    {
        $courses = Course::with(['classInfo', 'subjectInfo'])->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'course_name' => 'required|string|max:500',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        Course::create([
            'course_name' => $request->course_name,
            'class' => $request->class_id,
            'subject' => $request->subject_id,
            'created' => now(),
        ]);

        return redirect()->back()->with('success', 'Course added successfully');
    }

    public function deleteClass($id)
    {
        $class = Classes::findOrFail($id);
        $class->delete();

        return redirect()->back()->with('success', 'Class deleted successfully');
    }

    public function searchForms(Request $request, $userId)
{
    if (!$request->ajax()) {
        return redirect()->route('admin.users.info', $userId);
    }

    $user = User::findOrFail($userId);

    $formsQuery = SellerForm::where('seller_id', $userId);

    // Handle search
    if ($request->filled('search')) {
        $search = $request->search;
        $formsQuery->where(function($q) use ($search) {
            $q->where('school_name', 'LIKE', "%{$search}%")
              ->orWhere('visited_area', 'LIKE', "%{$search}%")
              ->orWhere('address', 'LIKE', "%{$search}%")
              ->orWhere('sch_phone', 'LIKE', "%{$search}%")
              ->orWhere('sch_email', 'LIKE', "%{$search}%")
              ->orWhere('remarks', 'LIKE', "%{$search}%");
        });
    }

    // Handle sorting
    $sortBy = $request->get('sort_by', 'visit_date');
    $sortDirection = $request->get('sort_direction', 'desc');

    $allowedSortColumns = ['form_id', 'visit_no', 'visited_area', 'school_name', 'address', 'sch_phone', 'sch_email', 'visit_date', 'remarks'];
    if (!in_array($sortBy, $allowedSortColumns)) {
        $sortBy = 'visit_date';
    }

    if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
        $sortDirection = 'desc';
    }

    $formsQuery->orderBy($sortBy, $sortDirection);

    // Handle pagination
    $perPage = $request->get('per_page', 10);
    if (!in_array($perPage, [10, 25, 50, 100])) {
        $perPage = 10;
    }

    $forms = $formsQuery->paginate($perPage);
    $forms->appends($request->query());

    return view('admin.partials.forms-table', compact('forms'))->render();
}
}
