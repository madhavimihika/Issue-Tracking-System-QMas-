<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PmgController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\BranchDashboardController;
use App\Http\Controllers\AssignedIssuesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestUserController;
use App\Http\Controllers\ReportIssueFormController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
// ===================================
// PUBLIC ROUTES (No Auth Required)
// ===================================

// Login Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::post('/', [AuthController::class, 'login']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [BranchController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Test Routes
Route::get('/testWindow', function () { return view('testWindow'); });
Route::get('/testJavaScript', function () { return view('testJavaScript'); });
Route::get('/testForm', function () { return view('testFormCard'); })->name('testFrom');
Route::get('/testFormCard', function () { return view('testForm'); })->name('testFormCard');
Route::get('/testSidebar', function () { return view('testSidebar'); })->name('testsidebar');
Route::get('/sidebar', function () { return view('sidebar'); })->name('sidebar');
Route::get('/addCategory', function () { return view('admin.addCategory'); })->name('addCategory');
//Route::get('common pages/myTicketDivision', function () { return view('myTicketDivision'); })->name('myTicketDivision');
Route::get('/createAccount', function () { return view('createAccount'); });

// User Routes
Route::get('/users', [UserController::class, 'showUsers']);
Route::get('/testUser', [TestUserController::class, 'showForm']);
Route::post('/testUser', [TestUserController::class, 'saveTestUser'])->name('testUser.save');

// Logout view (for GET requests)
Route::get('/logout', function () { return view('logout'); })->name('logout.view');

// ===================================
// PROTECTED ROUTES (Auth Required)
// ===================================

Route::middleware(['auth'])->group(function () {

    // ===================================
    // DASHBOARD ROUTES
    // ===================================
    Route::get('/branch-dashboard', [BranchDashboardController::class, 'index'])->name('branch.dashboard');
    Route::get('/branchDashboard', [BranchDashboardController::class, 'index'])->name('branch.dashboard.alt');
    
    Route::get('/divisionDashboard', function () {
        return view('Dashboard.divisionDashboard');
    })->name('division.dashboard');
   Route::get('/addCategory', [CategoryController::class, 'create'])->name('addCategory');
})->name('addCategory');

  // Dashboard
    Route::view('/dashboard', 'admin.dashboard')->name('admin-dashboard');
// Admin Category Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/addCategory', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/addCategory', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
});
    // ===================================
    // COMPLAINT FORM ROUTES
    // ===================================
    
    Route::get('/reportIssueForm', function () {
        $dpmgs = \App\Models\Dpmg::orderBy('name')->get();
        $divisions = \App\Models\Divsuprtnd::with('dpmg')->orderBy('name')->get();
        $locations = \App\Models\Location::orderBy('name')->get();
        
        $userLocation = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userLocation = [
                'dpmg' => $user->dpmg_id ? \App\Models\Dpmg::find($user->dpmg_id) : null,
                'division' => $user->division_id ? \App\Models\Divsuprtnd::find($user->division_id) : null,
                'location' => $user->location_id ? \App\Models\Location::find($user->location_id) : null,
            ];
        }
        
        $officeList = [
            'dpmgs' => $dpmgs,
            'divisions' => $divisions,
            'locations' => $locations,
        ];
        
        return view('commonForms.branchReportIssueForm', compact('userLocation', 'officeList'));
    })->name('branch.report.issue');
    
    Route::get('/createNewIssueForm', function () {
        $dpmgs = \App\Models\Dpmg::orderBy('name')->get();
        $divisions = \App\Models\Divsuprtnd::with('dpmg')->orderBy('name')->get();
        $locations = \App\Models\Location::orderBy('name')->get();
        
        $userLocation = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userLocation = [
                'dpmg' => $user->dpmg_id ? \App\Models\Dpmg::find($user->dpmg_id) : null,
                'division' => $user->division_id ? \App\Models\Divsuprtnd::find($user->division_id) : null,
                'location' => $user->location_id ? \App\Models\Location::find($user->location_id) : null,
            ];
        }
        
        $officeList = [
            'dpmgs' => $dpmgs,
            'divisions' => $divisions,
            'locations' => $locations,
        ];
        
        return view('commonForms.divisionReportIssueForm', compact('userLocation', 'officeList'));
    })->name('division.report.issue');
    
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::post('/api/complaints', [ComplaintController::class, 'store'])->name('api.complaints.store');

    // ===================================
    // COMPLAINT MANAGEMENT ROUTES
    // ===================================
    
    // Branch My Reports
    Route::get('/myReport', [ComplaintController::class, 'userComplaints'])->name('complaints.index');
    Route::get('/myReport/data', [ComplaintController::class, 'userComplaints'])->name('complaints.data');
    
    // Division My Reports
    Route::get('/division-myReport', [ComplaintController::class, 'divisionUserComplaints'])->name('complaints.division.index');
    Route::get('/division-myReport/data', [ComplaintController::class, 'divisionUserComplaints'])->name('complaints.division.data');
    
    Route::get('/api/my-reports-count', [ComplaintController::class, 'getUserComplaintsCount'])->name('api.my.reports.count');
    
    Route::get('/complaints/branch', [ComplaintController::class, 'getBranchComplaints'])->name('complaints.branch');
    Route::post('/complaints/{ticketId}/mark-read', [ComplaintController::class, 'markAsRead'])->name('complaints.markRead');
    
    Route::get('/division-complaints', [ComplaintController::class, 'getDivisionComplaints'])->name('complaints.division');
    
    Route::put('/complaints/{ticketId}/branch-status', [ComplaintController::class, 'updateBranchStatus'])->name('complaints.branch-status');
    Route::put('/complaints/{ticketId}/division-status', [ComplaintController::class, 'updateDivisionStatus'])->name('complaints.division-status');
    
    Route::post('/complaints/escalate', [ComplaintController::class, 'escalateComplaint'])->name('complaints.escalate');
    
    Route::get('/escalated-issues', function () {
        return view('escalatedIssues');
    })->name('escalated.issues');
    
    Route::get('/api/escalated-issues', [ComplaintController::class, 'getEscalatedIssues'])->name('api.escalated.issues');
    
    Route::get('/complaints/{ticketId}/details', [ComplaintController::class, 'getComplaintDetails'])->name('complaints.details');
    
    Route::get('/complaints/success/{complaintId}', [ComplaintController::class, 'success'])->name('complaints.success');
    
    Route::get('/complaints/division/{complaint}', [ComplaintController::class, 'showDivision'])->name('complaints.show.division');
    
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::put('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::post('/complaints/{complaint}/assign', [ComplaintController::class, 'assign'])->name('complaints.assign');

    // ===================================
    // BRANCH MANAGEMENT ROUTES
    // ===================================
    Route::get('/addSubPo', [BranchController::class, 'showAddBranchForm'])->name('addSubPo');
    Route::post('/addBranch', [BranchController::class, 'store'])->name('addBranch');
    Route::resource('branches', BranchController::class);
    Route::post('branches/{id}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle');
    
    Route::get('/api/branches/active', [BranchController::class, 'getActiveBranches']);
    Route::get('/api/branches/district/{district}', [BranchController::class, 'getBranchesByDistrict']);

    // ===================================
    // ASSIGNED ISSUES ROUTES
    // ===================================
    Route::get('/assigned-issues', [AssignedIssuesController::class, 'assignedIssues'])->name('assigned.issues');
    Route::get('/api/assigned-issues', [AssignedIssuesController::class, 'getAssignedIssues'])->name('api.assigned.issues');
    Route::get('/api/assigned-count', [AssignedIssuesController::class, 'getAssignedCount'])->name('api.assigned.count');

    // ===================================
    // PMG ROUTES (MOVED INSIDE AUTH MIDDLEWARE)
    // ===================================
    Route::prefix('pmg')->name('pmg.')->group(function () {
        // Page Routes
        Route::get('/dashboard', [PmgController::class, 'dashboard'])->name('dashboard');
        Route::get('/report-issue', [PmgController::class, 'reportIssue'])->name('report.issue');
        Route::get('/my-reports', [PmgController::class, 'myReports'])->name('my.reports');
        Route::get('/all-complaints', [PmgController::class, 'allComplaints'])->name('all.complaints');
        Route::get('/escalated', [PmgController::class, 'escalated'])->name('escalated');
        Route::get('/reports', [PmgController::class, 'reports'])->name('reports');
        
        // API Routes
        Route::get('/api/complaints', [PmgController::class, 'getAllComplaints'])->name('api.complaints');
        Route::get('/api/escalated', [PmgController::class, 'getEscalatedComplaints'])->name('api.escalated');
        Route::get('/api/stats', [PmgController::class, 'dashboardStats'])->name('api.stats');
        Route::get('/api/recent-complaints', [PmgController::class, 'getRecentComplaints'])->name('api.recent');
    });
    Route::get('/pmg/api/reports-data', [PmgController::class, 'getReportsData'])->middleware('auth');

    // ===================================
    // API OFFICES ROUTES
    // ===================================
    Route::get('/api/offices/{type}', function($type) {
        switch($type) {
            case 'division':
                return \App\Models\Divsuprtnd::select('id', 'name')->get();
            case 'dpmg':
                return \App\Models\Dpmg::select('id', 'name')->get();
            default:
                return response()->json([]);
        }
    });
    
    Route::get('/api/user/allowed-offices', [ComplaintController::class, 'getAllowedOffices']);
    Route::get('/api/user/received-complaints', [ComplaintController::class, 'getMyReceivedComplaints']);

    // ===================================
    // ESCALATION RESOLVE ROUTES
    // ===================================
    Route::put('/escalations/{escalationId}/resolve', [ComplaintController::class, 'resolveEscalation']);
    Route::put('/complaints/{ticketId}/resolve-escalation', [ComplaintController::class, 'resolveEscalationByTicket']);

    // ===================================
    // ADMIN CATEGORY ROUTES
    // ===================================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // ===================================
    // TEST ROUTE
    // ===================================
    Route::get('/test', [ReportIssueFormController::class, 'index'])->name('test');


// ===================================
// FALLBACK REDIRECT FOR LOGGED-IN USERS
// ===================================
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();
    $role = $user->role;
    
    if ($role === 'pmg') {
        return redirect('/pmg/dashboard');
    } elseif ($role === 'dpmg') {
        return redirect('/dpmg/dashboard');
    } elseif (in_array($role, ['division_it', 'division_helpdesk', 'division_accounts', 'division_hr'])) {
        return redirect('/divisionDashboard');
    } else {
        return redirect('/branch-dashboard');
    }
});

// Admin routes group
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Service Management Routes
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::patch('/services/{id}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');
    
    // API Routes
    Route::get('/api/active-services', [ServiceController::class, 'getActiveServices'])->name('api.active-services');
});

// ===================================
// ESCALATION DESTINATIONS API (Outside auth? Already inside? Keep here)
// ===================================
Route::get('/api/escalation-destinations/{type}', function($type) {
    switch($type) {
        case 'division':
            return App\Models\Divsuprtnd::select('name')->orderBy('name')->get();
        case 'dpmg':
            return App\Models\Dpmg::select('name')->orderBy('name')->get();
        case 'it':
            return collect([['name' => 'IT Division']]);
        case 'accounts':
            return collect([['name' => 'Accounts Division']]);
        case 'hr':
            return collect([['name' => 'HR Division']]);
        case 'pmg':
            return collect([['name' => 'PMG Office']]);
        default:
            return response()->json([]);
    }
})->middleware('auth');

// ===================================
// DEBUG ROUTES (Auth Required)
// ===================================
Route::get('/debug-divisions', function() {
    return [
        'divisions_table' => DB::table('divisions')->get(),
        'divsuprtnds_table' => DB::table('divsuprtnds')->get(),
        'user_division_id' => Auth::user()->division_id
    ];
})->middleware('auth');

Route::get('/debug-all-complaints', function() {
    $user = Auth::user();
    $complaints = App\Models\Complaint::all();
    
    return [
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'location_id' => $user->location_id,
            'location_name' => $user->location ? $user->location->name : null,
            'division_id' => $user->division_id,
            'division_name' => $user->division ? $user->division->name : null,
            'dpmg_id' => $user->dpmg_id,
            'dpmg_name' => $user->dpmg ? $user->dpmg->name : null,
        ],
        'total_complaints' => $complaints->count(),
        'complaints' => $complaints->map(function($c) {
            return [
                'id' => $c->id,
                'ticket_id' => $c->ticket_id,
                'complaint_id' => $c->complaint_id,
                'sender_location' => $c->sender_location_name,
                'receiver_location' => $c->receiver_location_name,
                'routed_to' => $c->routed_to,
                'current_division' => $c->current_division,
                'status' => $c->status,
                'created_at' => $c->created_at,
            ];
        }),
    ];
})->middleware('auth');
// IT Division / Division users - My Reported Issues
Route::get('/my-reported-issues', [ComplaintController::class, 'getMySubmittedComplaints'])->name('my.reported.issues');

// Division complaint form
Route::get('/complaints/create/division', [ComplaintController::class, 'createDivision'])->name('complaints.create.division');

Route::get('/my-submitted-complaints', [ComplaintController::class, 'getMySubmittedComplaints'])->name('my.submitted.complaints');

Route::get('/division-complaints', [ComplaintController::class, 'getDivisionComplaints'])->name('division.complaints');

Route::get('/myTicketDivision', function () { return view('commonPages.myTicketDivision'); })->name('myTicketDivision');