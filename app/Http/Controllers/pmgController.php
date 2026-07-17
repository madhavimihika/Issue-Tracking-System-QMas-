<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PmgController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('Dashboard.pmgDashboard');
    }

    public function reportIssue()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('commonForms.pmgReportIssueForm');
    }

    public function myReports()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('myReports.pmgMyReports');
    }

    public function allComplaints()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('pmgRelatedFiles.pmgAllComplaints'); 
    }

    public function escalated()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('pmgRelatedFiles.pmgAllEscalatedIssues');
    }

    public function reports()
    {
        if (auth()->user()->role !== 'pmg') {
            abort(403, 'Unauthorized access');
        }
        return view('pmgRelatedFiles.pmgOverview');
    }

    /**
     * PMG sees EVERY SINGLE COMPLAINT in the database
     * No WHERE clauses - just get ALL records
     */
    public function getAllComplaints(Request $request)
    {
        try {
            $user = Auth::user();
            
            if ($user->role !== 'pmg') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            
            $search = $request->get('search', '');
            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 15);
            
            // PMG sees ALL complaints - NO WHERE clauses at all!
            $query = Complaint::query();
            
            // Only apply search filter if provided
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('complaint_id', 'like', "%{$search}%")
                      ->orWhere('ticket_id', 'like', "%{$search}%")
                      ->orWhere('service', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('sender_location_name', 'like', "%{$search}%");
                });
            }
            
            // Get ALL complaints ordered by newest first
            $complaints = $query->orderBy('created_at', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);
            
            // Calculate statistics from ALL complaints
            $stats = [
                'total' => Complaint::count(),  // EVERY complaint
                'pending' => Complaint::where('status', 'submitted')->count(),
                'in_progress' => Complaint::where('status', 'in_progress')->count(),
                'resolved' => Complaint::where('status', 'resolved')->count(),
                'escalated' => Complaint::where('status', 'escalated')->count(),
                'today' => Complaint::whereDate('created_at', today())->count(),
                'this_week' => Complaint::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => Complaint::whereMonth('created_at', now()->month)->count(),
            ];
            
            // Format complaints
            $formattedComplaints = $complaints->map(function($complaint) {
                return [
                    'id' => $complaint->id,
                    'complaint_id' => $complaint->complaint_id,
                    'ticket_id' => $complaint->ticket_id,
                    'service' => $complaint->service,
                    'category' => $complaint->category,
                    'description' => substr($complaint->description, 0, 100),
                    'status' => $complaint->status,
                    'priority' => $complaint->priority,
                    'submitted_at' => $complaint->submitted_at,
                    'sender' => $complaint->sender_location_name ?? 'N/A',
                    'sender_division' => $complaint->sender_division_name ?? 'N/A',
                    'sender_dpmg' => $complaint->sender_dpmg_name ?? 'N/A',
                    'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                ];
            });
            
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'complaints' => $formattedComplaints,
                'current_page' => $complaints->currentPage(),
                'last_page' => $complaints->lastPage(),
                'total' => $complaints->total(),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('PMG GetAllComplaints error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
       public function getEscalatedComplaints(Request $request)
    {
        try {
            $user = Auth::user();
            
            if ($user->role !== 'pmg') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            
            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 10);
            
            // Get ALL complaints with status 'escalated'
            $complaints = Complaint::where('status', 'escalated')
                ->with(['user', 'user.location', 'user.division', 'user.dpmg'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);
            
            $formattedComplaints = $complaints->map(function($complaint) {
                // Get escalation history
                $escalationHistory = $complaint->escalation_history;
                if (is_string($escalationHistory)) {
                    $escalationHistory = json_decode($escalationHistory, true) ?? [];
                }
                
                // Get active escalation
                $activeEscalation = $complaint->getActiveEscalation();
                
                return [
                    'id' => $complaint->id,
                    'ticket_id' => $complaint->ticket_id,
                    'complaint_id' => $complaint->complaint_id,
                    'service' => $complaint->service,
                    'category' => $complaint->category,
                    'description' => $complaint->description,
                    'priority' => $complaint->priority,
                    'status' => $complaint->status,
                    'submitted_at' => $complaint->submitted_at,
                    'created_at' => $complaint->created_at,
                    'sender' => $complaint->sender_location_name ?? $complaint->user->location->name ?? 'N/A',
                    'sender_division' => $complaint->sender_division_name ?? $complaint->user->division->name ?? 'N/A',
                    'sender_location' => $complaint->sender_location_name ?? 'N/A',
                    'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                    'escalated_to' => $activeEscalation ? $activeEscalation->escalated_to_name : null,
                    'escalation_level' => $activeEscalation ? $activeEscalation->escalation_level : 0,
                    'escalation_reason' => $activeEscalation ? $activeEscalation->reason : null,
                    'response_deadline' => $activeEscalation ? $activeEscalation->response_deadline : null,
                    'resolution_notes' => $complaint->resolution_notes,
                    'escalation_history' => $escalationHistory,
                ];
            });
            
            return response()->json([
                'success' => true,
                'complaints' => $formattedComplaints,
                'current_page' => $complaints->currentPage(),
                'last_page' => $complaints->lastPage(),
                'total' => $complaints->total(),
                'per_page' => $complaints->perPage(),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('PMG GetEscalatedComplaints error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

public function getRecentComplaints(Request $request)
{
    try {
        $user = Auth::user();
        
        if ($user->role !== 'pmg') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $status = $request->get('status', '');
        
        // Debug log
        \Log::info('PMG getRecentComplaints called - Status filter: ' . $status);
        
        $query = Complaint::query();
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $complaints = $query->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Debug log
        \Log::info('Found ' . $complaints->count() . ' complaints');
        
        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'submitted')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('status', 'resolved')->count(),
            'escalated' => Complaint::where('status', 'escalated')->count(),
        ];
        
        // Debug log
        \Log::info('Stats: ' . json_encode($stats));
        
        $formattedComplaints = $complaints->map(function($complaint) {
            return [
                'id' => $complaint->id,
                'ticket_id' => $complaint->ticket_id,
                'complaint_id' => $complaint->complaint_id,
                'service' => $complaint->service ?? 'N/A',
                'category' => $complaint->category ?? 'N/A',
                'description' => substr($complaint->description ?? '', 0, 100),
                'status' => $complaint->status ?? 'unknown',
                'priority' => ucfirst($complaint->priority ?? 'medium'),
                'submitted_at' => $complaint->submitted_at,
                'sender_location' => $complaint->sender_location_name ?? 'N/A',
                'sender_division' => $complaint->sender_division_name ?? 'N/A',
            ];
        });
        
        return response()->json([
            'success' => true,
            'stats' => $stats,
            'complaints' => $formattedComplaints,
        ]);
        
    } catch (\Exception $e) {
        \Log::error('PMG getRecentComplaints error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}

/**
 * Get reports data for PMG overview
 */
public function getReportsData(Request $request)
{
    try {
        $user = Auth::user();
        
        if ($user->role !== 'pmg') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $fromDate = $request->get('from', now()->subDays(30)->toDateString());
        $toDate = $request->get('to', now()->toDateString());
        
        \Log::info('Reports data requested from: ' . $fromDate . ' to: ' . $toDate);
        
        // Summary statistics
        $total = Complaint::count();
        $active = Complaint::whereIn('status', ['submitted', 'in_progress', 'escalated'])->count();
        $resolved = Complaint::where('status', 'resolved')->count();
        $avgResolution = Complaint::whereNotNull('resolved_at')
            ->selectRaw('AVG(DATEDIFF(resolved_at, created_at)) as avg_days')
            ->first();
        
        $summary = [
            'total' => $total,
            'active' => $active,
            'resolution_rate' => $total > 0 ? round(($resolved / $total) * 100) : 0,
            'avg_resolution_days' => round($avgResolution->avg_days ?? 0, 1),
        ];
        
        // By status - Make sure all statuses are included
        $statuses = ['submitted', 'in_progress', 'resolved', 'escalated', 'closed'];
        $byStatus = [];
        foreach ($statuses as $status) {
            $count = Complaint::where('status', $status)->count();
            if ($count > 0 || $status === 'submitted') {
                $byStatus[$status] = $count;
            }
        }
        
        // By priority
        $priorities = ['high', 'medium', 'low'];
        $byPriority = [];
        foreach ($priorities as $priority) {
            $count = Complaint::where('priority', $priority)->count();
            if ($count > 0 || $priority === 'medium') {
                $byPriority[ucfirst($priority)] = $count;
            }
        }
        
        // By office type
        $byOfficeType = [
            'Sub Post Office' => Complaint::where('sender_location_name', 'like', '%SPO%')->count(),
            'Main Post Office' => Complaint::where('sender_location_name', 'not like', '%SPO%')
                ->whereNotNull('sender_location_name')->count(),
            'Division' => Complaint::whereNotNull('sender_division_name')->count(),
            'DPMG' => Complaint::whereNotNull('sender_dpmg_name')->count(),
        ];
        
        // Monthly trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M Y');
            $count = Complaint::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $monthlyTrend[] = [
                'month' => $monthName,
                'total' => $count
            ];
        }
        
        // Top divisions
        $topDivisions = Complaint::whereNotNull('sender_division_name')
            ->select('sender_division_name as name', \DB::raw('count(*) as count'))
            ->groupBy('sender_division_name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->name ?: 'Unknown',
                    'count' => $item->count
                ];
            });
        
        if ($topDivisions->isEmpty()) {
            $topDivisions = collect([['name' => 'No Data', 'count' => 0]]);
        }
        
        // Top services
        $topServices = Complaint::whereNotNull('service')
            ->select('service as name', \DB::raw('count(*) as count'))
            ->groupBy('service')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->name ?: 'Unknown',
                    'count' => $item->count
                ];
            });
        
        if ($topServices->isEmpty()) {
            $topServices = collect([['name' => 'No Data', 'count' => 0]]);
        }
        
        // Recent activity
        $recentActivity = Complaint::select('ticket_id', 'service', 'category', 'sender_location_name', 'priority', 'status', 'submitted_at')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'ticket_id' => $item->ticket_id,
                    'service' => $item->service ?? 'N/A',
                    'category' => $item->category ?? 'N/A',
                    'sender_location' => $item->sender_location_name ?? 'N/A',
                    'priority' => ucfirst($item->priority ?? 'Medium'),
                    'status' => $item->status ?? 'unknown',
                    'submitted_at' => $item->submitted_at,
                ];
            });
        
        $responseData = [
            'success' => true,
            'summary' => $summary,
            'by_status' => $byStatus,
            'by_priority' => $byPriority,
            'by_office_type' => $byOfficeType,
            'monthly_trend' => $monthlyTrend,
            'top_divisions' => $topDivisions,
            'top_services' => $topServices,
            'recent_activity' => $recentActivity,
        ];
        
        \Log::info('Reports data prepared', ['summary' => $summary]);
        
        return response()->json($responseData);
        
    } catch (\Exception $e) {
        \Log::error('PMG Reports error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function dashboardStats(Request $request)
    {
        try {
            $user = Auth::user();
            
            if ($user->role !== 'pmg') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            
            $stats = [
                'total' => Complaint::count(),
                'pending' => Complaint::where('status', 'submitted')->count(),
                'in_progress' => Complaint::where('status', 'in_progress')->count(),
                'resolved' => Complaint::where('status', 'resolved')->count(),
                'escalated' => Complaint::where('status', 'escalated')->count(),
                'today' => Complaint::whereDate('created_at', today())->count(),
            ];
            
            return response()->json([
                'success' => true,
                'stats' => $stats,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Keep original for backward compatibility
    public function getComplaints(Request $request)
    {
        return $this->getAllComplaints($request);
    }
}