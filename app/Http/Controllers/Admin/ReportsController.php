<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SellerForm;
use App\Models\PartyDetail;
use App\Models\TadaFund;
use App\Models\TrackingData;
use App\Models\UserLogginData;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(Request $request)
    {
        // Get users with search, sorting and pagination
        $query = User::with('usersGroup');

        // Handle search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%")
                  ->orWhereHas('usersGroup', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Handle sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        // Validate sort column
        $allowedSortColumns = ['id', 'name', 'email', 'phone', 'merchant_email', 'created_at'];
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
        $users->appends($request->query());

        return view('admin.reports.index', compact('users'));
    }

    // AJAX search for reports
    public function searchReports(Request $request)
    {
        if (!$request->ajax()) {
            return redirect()->route('admin.reports');
        }

        $query = User::with('usersGroup');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%")
                  ->orWhereHas('usersGroup', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        $allowedSortColumns = ['id', 'name', 'email', 'phone', 'merchant_email', 'created_at'];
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

        return view('admin.partials.reports-table', compact('users'))->render();
    }

    public function userReports(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Get available dates for the user with search and pagination
        $datesQuery = SellerForm::where('seller_id', $id)
            ->selectRaw('DATE(visit_date) as date, COUNT(*) as forms_count')
            ->groupBy('date');

        // Handle search for dates
        if ($request->filled('search')) {
            $search = $request->search;
            // Search by date or any related data
            $datesQuery->whereDate('visit_date', 'LIKE', "%{$search}%");
        }

        // Handle sorting for dates
        $sortBy = $request->get('sort_by', 'date');
        $sortDirection = $request->get('sort_direction', 'desc');

        $allowedSortColumns = ['date', 'forms_count'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'date';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $datesQuery->orderBy($sortBy, $sortDirection);

        // Handle pagination
        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $availableDates = $datesQuery->paginate($perPage);
        $availableDates->appends($request->query());

        return view('admin.reports.user-reports', compact('user', 'availableDates'));
    }

    // AJAX search for user reports dates
    public function searchUserReports(Request $request, $userId)
    {
        if (!$request->ajax()) {
            return redirect()->route('admin.reports.user', $userId);
        }

        $user = User::findOrFail($userId);

        $datesQuery = SellerForm::where('seller_id', $userId)
            ->selectRaw('DATE(visit_date) as date, COUNT(*) as forms_count')
            ->groupBy('date');

        // Handle search
        if ($request->filled('search')) {
            $search = $request->search;
            $datesQuery->whereDate('visit_date', 'LIKE', "%{$search}%");
        }

        // Handle sorting
        $sortBy = $request->get('sort_by', 'date');
        $sortDirection = $request->get('sort_direction', 'desc');

        $allowedSortColumns = ['date', 'forms_count'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'date';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $datesQuery->orderBy($sortBy, $sortDirection);

        // Handle pagination
        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $availableDates = $datesQuery->paginate($perPage);
        $availableDates->appends($request->query());

        return view('admin.partials.user-reports-table', compact('user', 'availableDates'))->render();
    }

    public function allDetails($userId, $date)
    {
        $user = User::findOrFail($userId);

        // Get school forms for the date
        $schoolForms = SellerForm::where('seller_id', $userId)
            ->whereDate('visit_date', $date)
            ->get();

        // Get party data for the date
        $partyData = PartyDetail::where('seller_id', $userId)
            ->whereDate('visit_date', $date)
            ->get();

        // Get expenses data for the date
        $expensesData = TadaFund::where('seller_id', $userId)
            ->whereDate('created_at', $date)
            ->get();

        // Get tracking data for the date
        $trackingData = TrackingData::where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->orderBy('track_timeStamp')
            ->get();

        return view('admin.reports.all-details', compact(
            'user', 'date', 'schoolForms', 'partyData', 'expensesData', 'trackingData'
        ));
    }

    public function viewForm($formId)
    {
        $form = SellerForm::with('seller')->findOrFail($formId);
        return view('admin.reports.view-form', compact('form'));
    }

    public function trackUser($userId, $date)
    {
        $user = User::findOrFail($userId);

        // Get tracking data for the specific date
        $trackingData = TrackingData::where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->orderBy('track_timeStamp')
            ->get();

        // Get login data for attendance calculation
        $loginData = UserLogginData::where('user_id', $userId)
            ->whereDate('added_date', $date)
            ->orderBy('time_stamp')
            ->get();

        // Calculate total distance and time
        $totalDistance = 0;
        $startTime = null;
        $endTime = null;

        if ($loginData->count() > 0) {
            $startTime = $loginData->where('status', 'login')->first()?->time_stamp;
            $endTime = $loginData->where('status', 'logout')->last()?->time_stamp;
        }

        return view('admin.reports.track-user', compact(
            'user', 'date', 'trackingData', 'totalDistance', 'startTime', 'endTime'
        ));
    }

    public function tadaExpenses(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        // Get expenses with search, sorting and pagination
        $expensesQuery = TadaFund::where('seller_id', $userId);

        // Handle search for expenses
        if ($request->filled('search')) {
            $search = $request->search;
            $expensesQuery->where(function($q) use ($search) {
                $q->where('fund_type', 'LIKE', "%{$search}%")
                  ->orWhere('travel_mode', 'LIKE', "%{$search}%")
                  ->orWhere('cities', 'LIKE', "%{$search}%")
                  ->orWhere('remarks', 'LIKE', "%{$search}%")
                  ->orWhere('TA_expenses', 'LIKE', "%{$search}%")
                  ->orWhere('DA_expenses', 'LIKE', "%{$search}%");
            });
        }

        // Handle sorting for expenses
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        $allowedSortColumns = ['id', 'created_at', 'fund_type', 'travel_mode', 'traveled_km', 'TA_expenses', 'DA_expenses', 'total_expenses', 'school_visited_count', 'parties_visited_count', 'payment'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'created_at';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $expensesQuery->orderBy($sortBy, $sortDirection);

        // Handle pagination
        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $expenses = $expensesQuery->paginate($perPage);
        $expenses->appends($request->query());

        return view('admin.users.tada-expenses', compact('user', 'expenses'));
    }

    public function excelReports(Request $request)
    {
        // Same as reports index but for excel reports page
        $query = User::with('usersGroup');

        // Handle search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%")
                  ->orWhereHas('usersGroup', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Handle sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        $allowedSortColumns = ['id', 'name', 'email', 'phone', 'merchant_email', 'created_at'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'id';
        }

        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortBy, $sortDirection);

        // Handle pagination
        $perPage = $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $users = $query->paginate($perPage);
        $users->appends($request->query());

        return view('admin.reports.excel-reports', compact('users'));
    }

    // AJAX search for excel reports
    public function searchExcelReports(Request $request)
    {
        if (!$request->ajax()) {
            return redirect()->route('admin.excel.reports');
        }

        $query = User::with('usersGroup');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('merchant_email', 'LIKE', "%{$search}%")
                  ->orWhereHas('usersGroup', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'asc');

        $allowedSortColumns = ['id', 'name', 'email', 'phone', 'merchant_email', 'created_at'];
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

        return view('admin.partials.excel-reports-table', compact('users'))->render();
    }

    public function exportUserData($userId, Request $request)
    {
        $user = User::findOrFail($userId);

        $query = SellerForm::where('seller_id', $userId);

        if ($request->from_date) {
            $query->whereDate('visit_date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('visit_date', '<=', $request->to_date);
        }

        $forms = $query->get();

        // Here you would implement Excel export logic
        // For now, return JSON for demonstration
        return response()->json([
            'status' => true,
            'message' => 'Export prepared',
            'user' => $user->name,
            'forms_count' => $forms->count(),
            'data' => $forms
        ]);
    }
}
