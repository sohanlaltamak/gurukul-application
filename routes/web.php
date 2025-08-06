<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SubjectsController;
use App\Http\Controllers\Admin\ReportsController;

// Redirect root to admin login
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Admin Authentication Routes
Route::group(['prefix' => 'admin'], function () {
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminLoginController::class, 'login']);
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
});

// Admin Protected Routes
Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/start', [DashboardController::class, 'index']); // Alternative route

    // AJAX Search Routes
    Route::get('/users/search', [DashboardController::class, 'searchUsers'])->name('admin.users.search');
    Route::get('/forms/search/{userId}', [DashboardController::class, 'searchForms'])->name('admin.forms.search');

    // Users Management
    Route::get('/settings/admins/edit/{id}', [DashboardController::class, 'editUser'])->name('admin.users.edit');
    Route::post('/settings/admins/edit/{id}', [DashboardController::class, 'updateUser']);
    Route::get('/settings/sellerInfo/seller/{id}', [DashboardController::class, 'userInfo'])->name('admin.users.info');
    Route::delete('/users/{id}', [DashboardController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/settings/TADA_Expenses/{id}', [ReportsController::class, 'tadaExpenses'])->name('admin.users.tada');

    // Users List
    Route::get('/settings/admins', [DashboardController::class, 'index'])->name('admin.users.list');

    // Subjects & Classes with Search
    Route::get('/settings/subjects', [SubjectsController::class, 'index'])->name('admin.subjects');
    Route::get('/settings/subjects/search', [SubjectsController::class, 'searchSubjects'])->name('admin.subjects.search');
    Route::get('/settings/subjects/addSubCla', [SubjectsController::class, 'addSubClass'])->name('admin.subjects.add');
    Route::post('/settings/subjects/store-class', [SubjectsController::class, 'storeClass'])->name('admin.classes.store');
    Route::post('/settings/subjects/store-subject', [SubjectsController::class, 'storeSubject'])->name('admin.subjects.store');
    Route::delete('/settings/classes/{id}', [SubjectsController::class, 'deleteClass'])->name('admin.classes.delete');

    // Courses with Search
    Route::get('/settings/courses', [SubjectsController::class, 'courses'])->name('admin.courses');
    Route::get('/settings/courses/search', [SubjectsController::class, 'searchCourses'])->name('admin.courses.search');
    Route::post('/settings/courses/store', [SubjectsController::class, 'storeCourse'])->name('admin.courses.store');

    // Reports with Search - UPDATED WITH NEW SEARCH ROUTES
    Route::get('/settings/reports', [ReportsController::class, 'index'])->name('admin.reports');
    Route::get('/settings/reports/search', [ReportsController::class, 'searchReports'])->name('admin.reports.search');
    Route::get('/settings/reports/{id}', [ReportsController::class, 'userReports'])->name('admin.reports.user');
    Route::get('/settings/reports/{id}/search', [ReportsController::class, 'searchUserReports'])->name('admin.reports.user.search');
    Route::get('/settings/get_reporting/{userId}/{date}', [ReportsController::class, 'allDetails'])->name('admin.reports.details');
    Route::get('/settings/sellerInfo/forminfo/{formId}', [ReportsController::class, 'viewForm'])->name('admin.reports.form');
    Route::get('/settings/getTrack_info/{userId}/{date}', [ReportsController::class, 'trackUser'])->name('admin.reports.track');

    // Excel Reports with Search - NEW ROUTES ADDED
    Route::get('/settings/excelreports', [ReportsController::class, 'excelReports'])->name('admin.excel.reports');
    Route::get('/settings/excelreports/search', [ReportsController::class, 'searchExcelReports'])->name('admin.excel.reports.search');
    Route::get('/settings/export/{userId}', [ReportsController::class, 'exportUserData'])->name('admin.export.user');
});
