<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Service;
use App\Models\Category;
use App\Models\Dpmg;
use App\Models\Divsuprtnd;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Escalation;

class ComplaintController extends Controller
{

    public function create()
    {
        $services = Service::all();
        $dpmgs = Dpmg::orderBy('name')->get();
        $divsuprtnds = Divsuprtnd::with('dpmg')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        
        $userLocation = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userLocation = [
                'dpmg' => $user->dpmg_id ? Dpmg::find($user->dpmg_id) : null,
                'division' => $user->division_id ? Divsuprtnd::find($user->division_id) : null,
                'location' => $user->location_id ? Location::find($user->location_id) : null,
            ];
        }

        return view('commonForms.branchReportIssueForm', compact(
            'services', 
            'dpmgs', 
            'divsuprtnds', 
            'locations',
            'userLocation'
        ));
    }
    
    public function createDivision()
    {
        $services = Service::all();
        $dpmgs = Dpmg::orderBy('name')->get();
        $divsuprtnds = Divsuprtnd::with('dpmg')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        
        $userLocation = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userLocation = [
                'dpmg' => $user->dpmg_id ? Dpmg::find($user->dpmg_id) : null,
                'division' => $user->division_id ? Divsuprtnd::find($user->division_id) : null,
                'location' => $user->location_id ? Location::find($user->location_id) : null,
            ];
        }

        return view('commonForms.divisionReportIssueForm', compact(
            'services', 
            'dpmgs', 
            'divsuprtnds', 
            'locations',
            'userLocation'
        ));
    }
    
    public function getMyReports(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $complaints = Complaint::where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json($complaints);
            
        } catch (\Exception $e) {
            \Log::error('Error in getMyReports: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
   
    public function getAllowedOffices(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $allowedData = $user->getAllowedSendingOffices();
            
            if ($allowedData['type'] === 'full_access') {
                $allSubOffices = [];
                
                if ($user->isPostMaster() && $user->location) {
                    $allSubOffices = Location::where('class', 'Sub')
                        ->where(function ($query) use ($user) {
                            $query->where('divsup_id', $user->location->divsup_id)
                                  ->orWhere('control_postoffice_id', $user->location->location_id);
                        })
                        ->orderBy('name')
                        ->get();
                } else {
                    $allSubOffices = Location::where('class', 'Sub')
                        ->orderBy('name')
                        ->get();
                }
                
                $allowedData['all_offices'] = [
                    'dpmg' => Dpmg::orderBy('name')->get(),
                    'division' => Divsuprtnd::orderBy('name')->get(),
                    'post_office' => Location::where('class', 'Class I')
                        ->orWhere('class', 'Class II')
                        ->orWhere('class', 'Supra')
                        ->orderBy('name')->get(),
                    'sub_post' => $allSubOffices,
                ];
            } elseif ($allowedData['type'] === 'restricted') {
                $allowedData['all_offices'] = [
                    'dpmg' => [],
                    'division' => [],
                    'post_office' => $allowedData['control_office'] ? [$allowedData['control_office']] : [],
                    'sub_post' => [],
                ];
            }
            
            return response()->json($allowedData);
            
        } catch (\Exception $e) {
            Log::error('getAllowedOffices error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to submit a complaint.'
                ], 401);
            }
            
            $user = Auth::user();
            $userId = $user->id;
            
            Log::info('Store complaint - User ID: ' . $userId);
    $validated = $request->validate([
    'service' => 'required|string',
    'category' => 'required|string',
    'description' => 'required|string|min:10',
    'receiver_office_type' => 'nullable|string',
    'receiver_office_id' => 'nullable',  // ← REMOVE '|string' - allow any type
    'receiver_office_name' => 'nullable|string',
]);
            
            $controlOffice = null;
            $isSPO = $user->isSubPostMaster();
            
            if ($isSPO) {
                Log::info('User is Sub Post Master, enforcing control office routing');
                $controlOffice = $user->getControlOffice();
                
                if (!$controlOffice) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your control office could not be determined. Please contact your administrator.'
                    ], 400);
                }
                
                $controlOfficeId = $controlOffice->location_id ?? $controlOffice->id;
                $controlOfficeName = $controlOffice->name;
                
                $request->merge([
                    'receiver_office_id' => $controlOfficeId,
                    'receiver_office_name' => $controlOfficeName,
                    'receiver_office_type' => 'post_office'
                ]);
                
                Log::info('SPO complaint routed to control office: ' . $controlOfficeName);
            }
            
            // Generate UNIQUE complaint ID
            $year = date('Y');
            $maxId = Complaint::max('id') ?? 0;
            $nextNumber = $maxId + 1;
            
            $complaintId = 'CMP-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $ticketId = 'TKT-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            while (Complaint::where('complaint_id', $complaintId)->exists()) {
                $nextNumber++;
                $complaintId = 'CMP-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                $ticketId = 'TKT-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }
            
            Log::info('Generated IDs - Complaint: ' . $complaintId . ', Ticket: ' . $ticketId);
            
            $senderLocationName = $user->location ? $user->location->name : ($user->branch_name ?? 'Unknown');
            $senderDivisionName = $user->division ? $user->division->name : ($user->division_name ?? 'Unknown');
            $senderDpmgName = $user->dpmg ? $user->dpmg->name : ($user->dpmg_name ?? 'Unknown');
            
            // Handle IT Division special case
            $receiverName = $request->receiver_office_name;
            if ($request->receiver_office_type === 'it_division') {
                $receiverName = 'IT Division';
            }
            
            $complaintData = [
                'complaint_id' => $complaintId,
                'ticket_id' => $ticketId,
                'user_id' => $userId,
                'service' => $request->service,
                'category' => $request->category,
                'description' => $request->description,
                'status' => 'submitted',
                'priority' => $request->severity ?? 'medium',
                'submitted_at' => now(),
                'assigned_date' => now()->toDateString(),
                'last_updated' => now(),
                'escalation_history' => json_encode([]),
                'mandatory_fields_data' => json_encode($request->mandatory_fields ?? []),
                'receiver_location_name' => $receiverName,
                'routed_to' => $receiverName,
                'current_division' => $receiverName,
                'sender_location_name' => $senderLocationName,
                'sender_division_name' => $senderDivisionName,
                'sender_dpmg_name' => $senderDpmgName,
            ];
            
            Log::info('Complaint data being saved:', $complaintData);
            
            $complaint = Complaint::create($complaintData);
            
            Log::info('Complaint CREATED successfully! ID: ' . $complaint->id);
            
            return response()->json([
                'success' => true,
                'complaint_id' => $complaintId,
                'ticket_id' => $ticketId,
                'message' => 'Complaint submitted successfully'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation errors: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Complaint submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getBranchComplaints(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $userLocationName = $user->location ? $user->location->name : null;
            $userDivisionName = $user->division ? $user->division->name : null;
            $userDpmgName = $user->dpmg ? $user->dpmg->name : null;
            
            // FIX: For IT Division users - show ALL complaints routed to IT Division
            $isITDivisionUser = ($user->role === 'division_it' || $user->role === 'it_division');
            
            Log::info('getBranchComplaints - User: ' . $user->name . ', Role: ' . $user->role . ', IsIT: ' . ($isITDivisionUser ? 'Yes' : 'No'));
            
            $complaints = Complaint::where(function($query) use ($user, $userLocationName, $userDivisionName, $userDpmgName, $isITDivisionUser) {
                
                // FIX: For IT Division - show complaints where routed_to is IT Division
                if ($isITDivisionUser) {
                    $query->orWhere('routed_to', 'IT Division')
                          ->orWhere('routed_to', 'LIKE', '%IT Division%')
                          ->orWhere('receiver_location_name', 'IT Division')
                          ->orWhere('receiver_location_name', 'LIKE', '%IT Division%')
                          ->orWhere('current_division', 'IT Division')
                          ->orWhere('current_division', 'LIKE', '%IT Division%');
                }
                
                // For regular users
                if ($userLocationName && !$isITDivisionUser) {
                    $query->orWhere('routed_to', $userLocationName)
                          ->orWhere('receiver_location_name', $userLocationName)
                          ->orWhere('current_division', $userLocationName);
                }
                
                if ($userDivisionName && !$isITDivisionUser && ($user->isDSDivision() || $user->role === 'division_helpdesk')) {
                    $query->orWhere('routed_to', $userDivisionName)
                          ->orWhere('current_division', $userDivisionName);
                }
                
                if ($userDpmgName && !$isITDivisionUser && ($user->isDPMG() || $user->role === 'dpmg')) {
                    $query->orWhere('routed_to', $userDpmgName)
                          ->orWhere('current_division', $userDpmgName);
                }
                
                if ($user->isSubPostMaster()) {
                    $controlOffice = $user->getControlOffice();
                    if ($controlOffice) {
                        $query->orWhere('routed_to', $controlOffice->name)
                              ->orWhere('receiver_location_name', $controlOffice->name);
                    }
                }
            })
            ->whereNotIn('status', ['closed'])
            ->where('user_id', '!=', $user->id)
            ->with(['user', 'user.location', 'user.division', 'user.dpmg'])
            ->orderBy('submitted_at', 'desc')
            ->get();
            
            Log::info('Found ' . $complaints->count() . ' complaints for user');
            
            $formattedComplaints = $complaints->map(function($complaint) {
                $escalationHistory = $complaint->escalation_history;
                if (is_string($escalationHistory)) {
                    $escalationHistory = json_decode($escalationHistory, true) ?? [];
                }
                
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
                    'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                    'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                    'escalated_to' => $complaint->getActiveEscalation() ? $complaint->getActiveEscalation()->escalated_to_name : null,
                    'resolution_notes' => $complaint->resolution_notes,
                    'is_escalated' => $complaint->status === 'escalated',
                    'can_escalate' => $complaint->canEscalate(),
                    'escalation_history' => $escalationHistory,
                ];
            });
            
            return response()->json($formattedComplaints);
            
        } catch (\Exception $e) {
            Log::error('getBranchComplaints error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }  
    
    public function getEscalatedIssuesForOffice(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $userLocationName = $user->location ? $user->location->name : null;
            $userDivisionName = $user->division ? $user->division->name : null;
            $userDpmgName = $user->dpmg ? $user->dpmg->name : null;
            
            $isITDivisionUser = ($user->role === 'division_it' || $user->role === 'it_division');
            
            $complaints = Complaint::where('status', 'escalated')
                ->where(function($query) use ($user, $userLocationName, $userDivisionName, $userDpmgName, $isITDivisionUser) {
                    
                    if ($isITDivisionUser) {
                        $query->orWhere('routed_to', 'LIKE', '%IT Division%')
                              ->orWhere('receiver_location_name', 'LIKE', '%IT Division%')
                              ->orWhere('current_division', 'LIKE', '%IT Division%');
                    }
                    
                    if ($userLocationName) {
                        $query->orWhere('routed_to', $userLocationName)
                              ->orWhere('receiver_location_name', $userLocationName)
                              ->orWhere('current_division', $userLocationName);
                    }
                    
                    if ($userDivisionName && ($user->isDSDivision() || $user->role === 'division_it' || $user->role === 'division_helpdesk')) {
                        $query->orWhere('routed_to', $userDivisionName)
                              ->orWhere('current_division', $userDivisionName);
                    }
                    
                    if ($userDpmgName && ($user->isDPMG() || $user->role === 'dpmg')) {
                        $query->orWhere('routed_to', $userDpmgName)
                              ->orWhere('current_division', $userDpmgName);
                    }
                })
                ->where('user_id', '!=', $user->id)
                ->with(['user', 'user.location', 'user.division', 'user.dpmg', 'escalations'])
                ->orderBy('submitted_at', 'desc')
                ->get();
            
            $formattedComplaints = $complaints->map(function($complaint) {
                $escalationHistory = $complaint->escalation_history;
                if (is_string($escalationHistory)) {
                    $escalationHistory = json_decode($escalationHistory, true) ?? [];
                }
                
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
                    'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                    'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                    'escalated_to' => $activeEscalation ? $activeEscalation->escalated_to_name : null,
                    'escalation_level' => $activeEscalation ? $activeEscalation->escalation_level : 0,
                    'escalation_reason' => $activeEscalation ? $activeEscalation->reason : null,
                    'escalation_deadline' => $activeEscalation ? $activeEscalation->response_deadline : null,
                    'escalation_status' => $activeEscalation ? $activeEscalation->status : null,
                    'escalation_history' => $escalationHistory,
                    'current_escalation_level' => $complaint->getLastEscalationLevel(),
                    'can_escalate' => $complaint->canEscalate(),
                    'is_escalated' => true,
                ];
            });
            
            return response()->json($formattedComplaints);
            
        } catch (\Exception $e) {
            Log::error('getEscalatedIssuesForOffice error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getMySubmittedComplaints(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $complaints = Complaint::where('user_id', $user->id)
                ->with(['user', 'user.location', 'user.division', 'user.dpmg'])
                ->orderBy('submitted_at', 'desc')
                ->get()
                ->map(function($complaint) {
                    return [
                        'id' => $complaint->id,
                        'ticket_id' => $complaint->ticket_id,
                        'complaint_id' => $complaint->complaint_id,
                        'service' => $complaint->service,
                        'category' => $complaint->category,
                        'description' => $complaint->description,
                        'status' => $complaint->status,
                        'priority' => $complaint->priority,
                        'submitted_at' => $complaint->submitted_at,
                        'created_at' => $complaint->created_at,
                        'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                        'sender_location' => $complaint->sender_location_name ?? $complaint->user->location->name ?? 'N/A',
                        'sender_division' => $complaint->sender_division_name ?? $complaint->user->division->name ?? 'N/A',
                        'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                        'is_escalated' => $complaint->status === 'escalated',
                    ];
                });

            if ($request->wantsJson()) {
                return response()->json($complaints);
            }
            
            return view('myReports.myReport', compact('complaints'));
            
        } catch (\Exception $e) {
            Log::error('getMySubmittedComplaints error: ' . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json([]);
            }
            return view('myReports.myReport', ['complaints' => []]);
        }
    }
    
    public function getMyReceivedComplaints(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            $receivingOffice = $user->getReceivingOfficeName();
            
            $complaints = Complaint::where(function($query) use ($user, $receivingOffice) {
                if ($receivingOffice) {
                    $query->orWhere('routed_to', $receivingOffice)
                          ->orWhere('receiver_location_name', $receivingOffice)
                          ->orWhere('current_division', $receivingOffice);
                }
                
                if ($user->isPostMaster() && $user->location) {
                    $subOffices = Location::where('control_postoffice_id', $user->location->location_id)
                        ->where('class', 'Sub')
                        ->pluck('name')
                        ->toArray();
                    if (!empty($subOffices)) {
                        $query->orWhereIn('sender_location_name', $subOffices);
                    }
                }
                
                if ($user->isSubPostMaster()) {
                    $controlOffice = $user->getControlOffice();
                    if ($controlOffice) {
                        $query->orWhere('routed_to', $controlOffice->name)
                              ->orWhere('receiver_location_name', $controlOffice->name);
                    }
                }
            })
            ->whereNotIn('status', ['resolved', 'closed'])
            ->where('user_id', '!=', $user->id)
            ->with(['user', 'user.location', 'user.division', 'user.dpmg'])
            ->orderBy('submitted_at', 'desc')
            ->get();
            
            $formattedComplaints = $complaints->map(function($complaint) {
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
                    'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                    'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                ];
            });
            
            return response()->json($formattedComplaints);
            
        } catch (\Exception $e) {
            Log::error('getMyReceivedComplaints error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch complaints',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function updateBranchStatus(Request $request, string $ticketId): JsonResponse
    {
        try {
            $complaint = Complaint::where('ticket_id', $ticketId)
                                ->orWhere('complaint_id', $ticketId)
                                ->firstOrFail();
            
            $validated = $request->validate([
                'status' => 'required|in:in_progress,resolved,escalated',
                'resolution_notes' => 'nullable|string',
            ]);

            $complaint->status = $validated['status'];
            $complaint->resolution_notes = $validated['resolution_notes'] ?? $complaint->resolution_notes;
            $complaint->last_updated = now();
            
            if ($validated['status'] === 'resolved') {
                $complaint->resolved_at = now();
            }
            
            $complaint->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update status',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $complaint)
    {
        try {
            $complaint = Complaint::where('ticket_id', $complaint)
                                ->orWhere('complaint_id', $complaint)
                                ->orWhere('id', $complaint)
                                ->with(['user', 'user.location', 'user.division', 'user.dpmg', 'escalations'])
                                ->firstOrFail();
            
            $user = Auth::user();
            $isSender = $complaint->user_id === $user->id;
            $isReceiver = $complaint->receiver_location_name === $user->location?->name;
            
            $isControlOffice = false;
            if ($user->isSubPostMaster()) {
                $controlOffice = $user->getControlOffice();
                if ($controlOffice && $complaint->receiver_location_name === $controlOffice->name) {
                    $isControlOffice = true;
                }
            }
            
            if (!$isSender && !$isReceiver && !$isControlOffice && $user->role !== 'admin') {
                abort(403, 'Unauthorized to view this complaint');
            }
            
            return view('complaints.show', compact('complaint'));
            
        } catch (\Exception $e) {
            abort(404, 'Complaint not found');
        }
    }

    public function markAsRead(Request $request, string $ticketId): JsonResponse
    {
        try {
            $complaint = Complaint::where('ticket_id', $ticketId)
                ->orWhere('complaint_id', $ticketId)
                ->orWhere('id', $ticketId)
                ->firstOrFail();

            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $readBy = $complaint->read_by ?? [];
            if (is_string($readBy)) {
                $readBy = json_decode($readBy, true) ?? [];
            }

            if (!in_array($user->id, $readBy)) {
                $readBy[] = $user->id;
                $complaint->read_by = array_values(array_unique($readBy));
                $complaint->save();
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Unable to mark as read'], 500);
        }
    }
    
    public function showDivision(string $complaint)
    {
        try {
            $complaint = Complaint::where('ticket_id', $complaint)
                                ->orWhere('complaint_id', $complaint)
                                ->orWhere('id', $complaint)
                                ->with(['user', 'user.location', 'user.division', 'user.dpmg', 'escalations'])
                                ->firstOrFail();

            $user = Auth::user();
            $isSender = $complaint->user_id === $user->id;
            $isReceiver = $complaint->receiver_location_name === $user->location?->name;

            if (!$isSender && !$isReceiver && $user->role !== 'admin') {
                abort(403, 'Unauthorized to view this complaint');
            }

            return view('complaints.showDivision', compact('complaint'));

        } catch (\Exception $e) {
            abort(404, 'Complaint not found');
        }
    }
    
    public function getComplaintDetails(string $identifier): JsonResponse
    {
        try {
            $complaint = Complaint::where('ticket_id', $identifier)
                ->orWhere('complaint_id', $identifier)
                ->orWhere('id', $identifier)
                ->with(['user', 'user.location', 'user.division', 'user.dpmg', 'escalations'])
                ->firstOrFail();
            
            $escalationHistory = $complaint->escalation_history;
            if (is_string($escalationHistory)) {
                $escalationHistory = json_decode($escalationHistory, true) ?? [];
            }
            
            return response()->json([
                'id' => $complaint->id,
                'ticket_id' => $complaint->ticket_id,
                'complaint_id' => $complaint->complaint_id,
                'service' => $complaint->service,
                'category' => $complaint->category,
                'description' => $complaint->description,
                'status' => $complaint->status,
                'priority' => $complaint->priority,
                'current_division' => $complaint->current_division,
                'submitted_at' => $complaint->submitted_at,
                'receiver_location' => $complaint->receiver_location_name,
                'routed_to' => $complaint->routed_to,
                'mandatory_fields_data' => $complaint->mandatory_fields_data,
                'resolution_notes' => $complaint->resolution_notes,
                'created_at' => $complaint->created_at,
                'updated_at' => $complaint->updated_at,
                'sender_location' => $complaint->sender_location_name ?? $complaint->user->location->name ?? 'N/A',
                'sender_division' => $complaint->sender_division_name ?? $complaint->user->division->name ?? 'N/A',
                'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                'escalation_history' => $escalationHistory,
                'total_escalations' => $complaint->escalations->count(),
                'current_escalation_level' => $complaint->getLastEscalationLevel(),
                'can_escalate' => $complaint->canEscalate(),
                'max_escalation_level' => $complaint->getMaxEscalationLevel(),
                'active_escalation' => $complaint->getActiveEscalation(),
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Complaint not found'], 404);
        }
    }
    
    public function userComplaints(Request $request)
    {
        try {
            $user = Auth::user();
            
            $complaints = Complaint::where('user_id', $user->id)
                ->orderBy('submitted_at', 'desc')
                ->get()
                ->map(function($complaint) {
                    return [
                        'id' => $complaint->id,
                        'complaint_id' => $complaint->complaint_id,
                        'ticket_id' => $complaint->ticket_id,
                        'service' => $complaint->service,
                        'category' => $complaint->category,
                        'description' => $complaint->description,
                        'status' => $complaint->status,
                        'priority' => $complaint->priority,
                        'submitted_at' => $complaint->submitted_at,
                        'created_at' => $complaint->created_at,
                        'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                    ];
                });

            if ($request->wantsJson()) {
                return response()->json($complaints);
            }
            
            return view('myReports.myReport', compact('complaints'));
            
        } catch (\Exception $e) {
            Log::error('userComplaints error: ' . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return view('myReports.myReport', ['complaints' => []]);
        }
    }
    
    public function divisionUserComplaints(Request $request)
    {
        try {
            $complaints = Complaint::where('user_id', Auth::id())
                ->with(['user', 'user.location', 'user.division', 'user.dpmg'])
                ->orderBy('submitted_at', 'desc')
                ->get()
                ->map(function($complaint) {
                    return [
                        'id' => $complaint->id,
                        'complaint_id' => $complaint->complaint_id,
                        'ticket_id' => $complaint->ticket_id,
                        'service' => $complaint->service,
                        'category' => $complaint->category,
                        'description' => $complaint->description,
                        'status' => $complaint->status,
                        'priority' => $complaint->priority,
                        'submitted_at' => $complaint->submitted_at,
                        'created_at' => $complaint->created_at,
                        'routed_to' => $complaint->routed_to ?? $complaint->current_division,
                        'sender_location' => $complaint->sender_location_name ?? $complaint->user->location->name ?? 'N/A',
                        'sender_division' => $complaint->sender_division_name ?? $complaint->user->division->name ?? 'N/A',
                        'sender_dpmg' => $complaint->sender_dpmg_name ?? $complaint->user->dpmg->name ?? 'N/A',
                    ];
                });

            if ($request->wantsJson()) {
                return response()->json($complaints);
            }

            return view('myReports.myReportDivision', compact('complaints'));

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([]);
            }
            return view('myReports.myReportDivision', ['complaints' => []]);
        }
    }

    public function getUserComplaintsCount(): JsonResponse
    {
        try {
            $userId = Auth::id();
            $complaints = Complaint::where('user_id', $userId)->get();
            $unreadCount = $complaints->filter(function($complaint) use ($userId) {
                $readBy = $complaint->read_by ?? [];
                if (is_string($readBy)) {
                    $readBy = json_decode($readBy, true) ?? [];
                }
                return !in_array($userId, $readBy);
            })->count();
            
            return response()->json(['count' => $unreadCount]);
        } catch (\Exception $e) {
            return response()->json(['count' => 0]);
        }
    }

    public function getDivisionComplaints(Request $request): JsonResponse
{
    try {
        $user = Auth::user();
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 10);

        $query = Complaint::query();

        // For IT Division users - show complaints routed to IT related offices
        if ($user->role === 'division_it' || $user->role === 'it_division') {
            $query->where(function($q) {
                $q->where('routed_to', 'IT Division')
                  ->orWhere('routed_to', 'LIKE', '%IT Division%')
                  ->orWhere('routed_to', 'IT Department')
                  ->orWhere('routed_to', 'LIKE', '%IT Department%')
                  ->orWhere('receiver_location_name', 'IT Division')
                  ->orWhere('receiver_location_name', 'LIKE', '%IT Division%')
                  ->orWhere('receiver_location_name', 'IT Department')
                  ->orWhere('receiver_location_name', 'LIKE', '%IT Department%')
                  ->orWhere('current_division', 'IT Division')
                  ->orWhere('current_division', 'LIKE', '%IT Division%')
                  ->orWhere('current_division', 'IT Department')
                  ->orWhere('current_division', 'LIKE', '%IT Department%');
            });
        } else {
            // For other division users
            $userDivision = $user->division ? $user->division->name : null;
            $query->where(function ($q) use ($userDivision) {
                $q->where('current_division', $userDivision)
                  ->orWhere('routed_to', $userDivision);
            });
        }

        $complaints = $query->with(['user', 'user.location', 'user.division', 'user.dpmg'])
            ->orderBy('submitted_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);
        
        return response()->json($complaints);
        
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to fetch complaints'], 500);
    }
}    public function updateDivisionStatus(Request $request, string $ticketId): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:submitted,in_progress,resolved,escalated',
                'resolution_notes' => 'nullable|string',
            ]);

            $complaint = Complaint::where('ticket_id', $ticketId)
                                ->orWhere('complaint_id', $ticketId)
                                ->firstOrFail();
            
            $complaint->status = $validated['status'];
            $complaint->resolution_notes = $validated['resolution_notes'] ?? $complaint->resolution_notes;
            $complaint->last_updated = now();
            
            if ($validated['status'] === 'resolved') {
                $complaint->resolved_at = now();
            }
            
            $complaint->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'status' => $complaint->status
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update status',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Complaint $complaint): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:submitted,under_review,in_progress,resolved,closed',
            'resolution_notes' => 'nullable|string'
        ]);
        
        $user = Auth::user();
        $isReceiver = $complaint->receiver_location_name === $user->location?->name ||
                      $user->role === 'admin';
        
        if (!$isReceiver) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this complaint status'
            ], 403);
        }
        
        $updateData = ['status' => $request->status];
        
        if ($request->status === 'resolved') {
            $updateData['resolved_at'] = now();
            if ($request->resolution_notes) {
                $updateData['resolution_notes'] = $request->resolution_notes;
            }
        }
        
        $complaint->update($updateData);
        
        return response()->json([
            'success' => true, 
            'message' => 'Status updated successfully'
        ]);
    }

    public function assign(Request $request, Complaint $complaint): JsonResponse
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id'
        ]);
        
        $complaint->update([
            'assigned_to' => $request->assigned_to,
            'assigned_at' => now()
        ]);
        
        return response()->json([
            'success' => true, 
            'message' => 'Complaint assigned'
        ]);
    }

    public function success(string $complaintId)
    {
        $complaint = Complaint::where('complaint_id', $complaintId)
            ->firstOrFail();
        
        return view('complaints.success', compact('complaint'));
    }

    public function escalateComplaint(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ticket_id' => 'required|string',
                'escalate_to' => 'required|string',
                'reason' => 'required|string'
            ]);

            $complaint = Complaint::where('ticket_id', $request->ticket_id)
                ->orWhere('complaint_id', $request->ticket_id)
                ->firstOrFail();

            if ($complaint->status === 'resolved' || $complaint->status === 'closed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot escalate a resolved or closed complaint.'
                ], 400);
            }

            $user = Auth::user();
            $lastLevel = $complaint->getLastEscalationLevel();
            $newLevel = $lastLevel + 1;
            
            $escalatedFromType = 'unknown';
            $escalatedFromName = 'Unknown';
            
            if ($user->location) {
                $escalatedFromType = 'location';
                $escalatedFromName = $user->location->name;
            } elseif ($user->division) {
                $escalatedFromType = 'division';
                $escalatedFromName = $user->division->name;
            } elseif ($user->dpmg) {
                $escalatedFromType = 'dpmg';
                $escalatedFromName = $user->dpmg->name;
            } else {
                $escalatedFromType = 'user';
                $escalatedFromName = $user->name;
            }
            
            $escalatedToType = 'location';
            $escalatedToName = $request->escalate_to;
            
            if (str_contains($request->escalate_to, 'Division') || str_contains($request->escalate_to, 'DS')) {
                $escalatedToType = 'division';
            } elseif (str_contains($request->escalate_to, 'DPMG')) {
                $escalatedToType = 'dpmg';
            } elseif (str_contains($request->escalate_to, 'Admin') || str_contains($request->escalate_to, 'PMG')) {
                $escalatedToType = 'admin';
            }
            
            $responseDeadline = now()->addHours(24);
            
            $escalation = Escalation::create([
                'complaint_id' => $complaint->id,
                'ticket_id' => $complaint->ticket_id,
                'complaint_id_number' => $complaint->complaint_id,
                'escalation_level' => $newLevel,
                'escalated_by_user_id' => $user->id,
                'escalated_by_name' => $user->name,
                'escalated_from_type' => $escalatedFromType,
                'escalated_from_name' => $escalatedFromName,
                'escalated_to_type' => $escalatedToType,
                'escalated_to_name' => $escalatedToName,
                'reason' => $request->reason,
                'status' => 'pending',
                'response_deadline' => $responseDeadline,
            ]);

            $escalationHistory = $complaint->escalation_history ?? [];
            if (is_string($escalationHistory)) {
                $escalationHistory = json_decode($escalationHistory, true) ?? [];
            }
            
            $escalationHistory[] = [
                'id' => $escalation->id,
                'level' => $newLevel,
                'escalated_at' => now()->toDateTimeString(),
                'escalated_by' => $user->name,
                'escalated_from' => $escalatedFromName,
                'escalated_to' => $escalatedToName,
                'reason' => $request->reason,
                'status' => 'pending',
                'deadline' => $responseDeadline->toDateTimeString()
            ];
            
            $complaint->update([
                'status' => 'escalated',
                'routed_to' => $escalatedToName,
                'current_division' => $escalatedToName,
                'escalated_from' => $escalatedFromName,
                'last_updated' => now(),
                'escalation_history' => json_encode($escalationHistory),
            ]);

            Log::info('Complaint escalated - ID: ' . $complaint->id . ', Level: ' . $newLevel . ', Routed To: ' . $escalatedToName);

            return response()->json([
                'success' => true,
                'message' => "Complaint escalated to Level {$newLevel}: {$escalatedToName}",
                'escalation' => $escalation,
                'escalation_id' => $escalation->id,
                'escalation_level' => $newLevel,
                'routed_to' => $escalatedToName,
                'can_escalate_further' => $complaint->canEscalate(),
                'response_deadline' => $responseDeadline
            ]);

        } catch (\Exception $e) {
            Log::error('Escalation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to escalate complaint: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getEscalationStatus(string $ticketId): JsonResponse
    {
        try {
            $complaint = Complaint::where('ticket_id', $ticketId)
                ->orWhere('complaint_id', $ticketId)
                ->with('escalations')
                ->firstOrFail();
            
            return response()->json([
                'success' => true,
                'current_status' => $complaint->status,
                'total_escalations' => $complaint->escalations->count(),
                'current_escalation_level' => $complaint->getLastEscalationLevel(),
                'max_escalation_level' => $complaint->getMaxEscalationLevel(),
                'can_escalate_further' => $complaint->canEscalate(),
                'active_escalation' => $complaint->getActiveEscalation(),
                'escalation_history' => $complaint->escalations,
                'escalation_hierarchy' => $complaint->getEscalationHierarchy()
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function acknowledgeEscalation(Request $request, int $escalationId): JsonResponse
    {
        try {
            $escalation = Escalation::findOrFail($escalationId);
            $user = Auth::user();
            
            $escalation->update([
                'status' => 'acknowledged',
                'acknowledged_at' => now(),
                'acknowledged_by' => $user->id
            ]);
            
            if (method_exists($escalation, 'addHistoryEntry')) {
                $escalation->addHistoryEntry('acknowledged', 'Escalation acknowledged by ' . $user->name);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Escalation acknowledged successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function resolveEscalation(Request $request, int $escalationId): JsonResponse
    {
        try {
            $request->validate([
                'resolution_notes' => 'required|string|min:10'
            ]);
            
            $escalation = Escalation::findOrFail($escalationId);
            
            $escalation->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolution_notes' => $request->resolution_notes,
            ]);
            
            $complaint = Complaint::find($escalation->complaint_id);
            if ($complaint) {
                $complaint->update([
                    'status' => 'resolved',
                    'resolution_notes' => $request->resolution_notes,
                    'resolved_at' => now(),
                    'last_updated' => now()
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Escalation resolved successfully',
                'resolution_notes' => $request->resolution_notes
            ]);
            
        } catch (\Exception $e) {
            Log::error('Resolve escalation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to resolve escalation: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function resolveEscalationByTicket(Request $request, string $ticketId): JsonResponse
    {
        try {
            $request->validate([
                'resolution_notes' => 'required|string|min:10'
            ]);
            
            $complaint = Complaint::where('ticket_id', $ticketId)
                ->orWhere('complaint_id', $ticketId)
                ->firstOrFail();
            
            $escalation = Escalation::where('complaint_id', $complaint->id)
                ->where('status', 'pending')
                ->first();
            
            if (!$escalation) {
                return response()->json([
                    'success' => false,
                    'message' => 'No pending escalation found for this complaint'
                ], 404);
            }
            
            $escalation->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolution_notes' => $request->resolution_notes,
            ]);
            
            $complaint->update([
                'status' => 'in_progress',
                'resolution_notes' => $request->resolution_notes,
                'last_updated' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Escalation resolved successfully',
                'resolution_notes' => $request->resolution_notes
            ]);
            
        } catch (\Exception $e) {
            Log::error('Resolve escalation by ticket error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to resolve escalation: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAllEscalatedIssues(): JsonResponse
    {
        try {
            $escalations = Escalation::with(['complaint', 'complaint.user', 'complaint.user.location'])
                ->where('status', 'pending')
                ->orderBy('escalation_level', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();
            
            $formattedEscalations = $escalations->map(function($escalation) {
                $complaint = $escalation->complaint;
                return [
                    'id' => $escalation->id,
                    'escalation_id' => $escalation->id,
                    'ticket_id' => $escalation->ticket_id,
                    'complaint_id' => $escalation->complaint_id_number,
                    'escalation_level' => $escalation->escalation_level,
                    'escalated_from' => $escalation->escalated_from_name,
                    'escalated_to' => $escalation->escalated_to_name,
                    'reason' => $escalation->reason,
                    'status' => $escalation->status,
                    'response_deadline' => $escalation->response_deadline,
                    'escalated_at' => $escalation->created_at,
                    'service' => $complaint ? $complaint->service : 'N/A',
                    'category' => $complaint ? $complaint->category : 'N/A',
                    'description' => $complaint ? $complaint->description : 'N/A',
                    'priority' => $complaint ? $complaint->priority : 'medium',
                    'sender_location_name' => $complaint && $complaint->user && $complaint->user->location ? $complaint->user->location->name : 'N/A',
                    'sender_division_name' => $complaint && $complaint->user && $complaint->user->division ? $complaint->user->division->name : 'N/A',
                    'resolution_notes' => $escalation->resolution_notes,
                    'resolved_at' => $escalation->resolved_at,
                ];
            });
            
            return response()->json($formattedEscalations);
            
        } catch (\Exception $e) {
            Log::error('getAllEscalatedIssues error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch escalated issues',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getEscalatedIssues(): JsonResponse
    {
        return $this->getAllEscalatedIssues();
    }
}