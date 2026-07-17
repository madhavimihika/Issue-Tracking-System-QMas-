<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AssignedIssuesController extends Controller
{
    public function assignedIssues()
    {
        return view('commonPages.assignedIssueBranch');
    }

    public function getAssignedIssues()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            // For now, return sample data to test
            $sampleData = [
                [
                    'id' => 1,
                    'complaint_id' => 'CMP-2025-001',
                    'ticket_id' => 'TKT-2025-001',
                    'service' => 'SLT',
                    'category' => 'Refund',
                    'description' => 'Internet bill payment deducted twice',
                    'status' => 'pending',
                    'priority' => 'high',
                    'created_at' => now()->toISOString(),
                    'sender' => 'Colombo Main Branch',
                    'sender_location' => 'Colombo'
                ],
                [
                    'id' => 2,
                    'complaint_id' => 'CMP-2025-002',
                    'ticket_id' => 'TKT-2025-002',
                    'service' => 'Water Bill',
                    'category' => 'Transfer',
                    'description' => 'Wrong account number entered',
                    'status' => 'in_progress',
                    'priority' => 'medium',
                    'created_at' => now()->subDays(1)->toISOString(),
                    'sender' => 'Galle Sub Office',
                    'sender_location' => 'Galle'
                ]
            ];
            
            return response()->json($sampleData);
            
        } catch (\Exception $e) {
            Log::error('Error in getAssignedIssues: ' . $e->getMessage());
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    public function getAssignedCount()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['count' => 0]);
            }

            $userBranch = $user->location ? $user->location->name : null;
            $userDivision = $user->division ? $user->division->name : null;
            $userLocationId = $user->location_id;
            $userDivisionId = $user->division_id;

            // Get assigned complaints - match by location/division IDs or routed_to text field
            $complaints = Complaint::where(function($query) use ($userBranch, $userDivision, $userLocationId, $userDivisionId) {
                if ($userLocationId) {
                    $query->orWhere('receiver_location_id', $userLocationId)
                          ->orWhere('routed_to', 'LIKE', '%' . $userBranch . '%');
                }
                if ($userDivisionId) {
                    $query->orWhere('receiver_division_id', $userDivisionId);
                }
            })->get();

            $unreadCount = $complaints->filter(function($complaint) use ($user) {
                $readBy = $complaint->read_by ?? [];
                return !in_array($user->id, $readBy);
            });

            $escalatedTargets = $unreadCount->filter(function($complaint) {
                return $complaint->status === 'escalated' || !empty($complaint->escalated_to);
            })->map(function($complaint) {
                if (!empty($complaint->escalated_to)) {
                    return $complaint->escalated_to;
                }

                if ($complaint->escalation_history && is_array($complaint->escalation_history)) {
                    $lastHistory = end($complaint->escalation_history);
                    return $lastHistory['to'] ?? null;
                }

                return null;
            })->filter()->unique()->values()->all();

            $escalatedToLabel = count($escalatedTargets) === 0 ? null : implode(', ', $escalatedTargets);

            return response()->json([
                'count' => $unreadCount->count(),
                'escalated_to' => $escalatedToLabel,
            ]);

        } catch (\Exception $e) {
            return response()->json(['count' => 0]);
        }
    }
}