<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Course;
use App\Models\SellerForm;
use App\Models\PartyDetail;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        // Get statistics
        $salesPersonsCount = User::where('admin_group', function($query) {
            $query->select('id')->from('users_groups')->where('name', 'Sales');
        })->count();

        $teachersCount = 0;
        $studentsCount = 0;
        $booksCount = 0;

        // Get users with search, sorting and pagination
        $query = User::with('usersGroup');

        // Handle search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%");
            });
        }

        // Handle sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        // Validate sort column
        $allowedSortColumns = ['id', 'name', 'username', 'email', 'phone', 'merchant_email', 'created_at'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'id';
        }

        // Validate sort direction
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortBy, $sortDirection);

        // Handle pagination length
        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $users = $query->paginate($perPage);

        // Append query parameters to pagination links
        $users->appends($request->query());

        return view('admin.dashboard', compact(
            'salesPersonsCount',
            'teachersCount',
            'studentsCount',
            'booksCount',
            'users'
        ));
    }

    // AJAX endpoint for live search - MAKE SURE THIS METHOD EXISTS
    public function searchUsers(Request $request)
    {
        // Check if it's an AJAX request
        if (!$request->ajax()) {
            return redirect()->route('admin.dashboard');
        }

        $query = User::with('usersGroup');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        $allowedSortColumns = ['id', 'name', 'username', 'email', 'phone', 'merchant_email', 'created_at'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'id';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortBy, $sortDirection);

        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $users = $query->paginate($perPage);
        $users->appends($request->query());

        return view('admin.partials.users-table', compact('users'))->render();
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'merchant_email' => 'required|email|max:255',
        ]);

        $updateData = $request->only([
            'name', 'email', 'username', 'phone', 'merchant_email'
        ]);

        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.dashboard')->with('success', 'User updated successfully');
    }

    public function userInfo(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Get seller forms with search, sorting and pagination
        $formsQuery = SellerForm::where('seller_id', $id);

        // Handle search for forms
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

        // Handle sorting for forms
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

        return view('admin.users.info', compact('user', 'forms'));
    }

    // AJAX search for forms - MAKE SURE THIS METHOD EXISTS TOO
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

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User deleted successfully');
    }
}
