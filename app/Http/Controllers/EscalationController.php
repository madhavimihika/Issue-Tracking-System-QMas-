<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Escalation;
use App\Services\EscalationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EscalationController extends Controller
{
    protected $escalationService;

    public function __construct(EscalationService $escalationService)
    {
        $this->escalationService = $escalationService;
    }

    /**
     * Create a new escalation
     */
    public function escalateComplaint(Request $request, Complaint $complaint): JsonResponse
    {
        try {
            $validated = $request->validate([
                'escalation_level' => 'required|integer|min:1|max:5',
                'escalated_from_type' => 'required|string',
                'escalated_from_name' => 'required|string',
                'escalated_to_type' => 'required|string',
                'escalated_to_name' => 'required|string',
                'escalated_to_user_id' => 'nullable|exists:users,id',
                'escalation_reason' => 'required|string|min:10',
                'issue_summary' => 'nullable|string|max:500',
                'impact_level' => 'required|in:low,medium,high,critical',
                'response_deadline_days' => 'required|integer|min:1|max:30',
                'attachments' => 'nullable|array',
            ]);

            $escalation = $this->escalationService->escalateComplaint($complaint, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Escalation created successfully',
                'escalation' => $escalation->getCompleteSummary(),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Acknowledge an escalation
     */
    public function acknowledgeEscalation(Request $request, Escalation $escalation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'acknowledgment_notes' => 'nullable|string|max:500',
            ]);

            $this->escalationService->acknowledgeEscalation(
                $escalation,
                $validated['acknowledgment_notes'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Escalation acknowledged',
                'escalation' => $escalation->refresh()->getCompleteSummary(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Mark escalation as in progress
     */
    public function markInProgress(Request $request, Escalation $escalation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'notes' => 'nullable|string',
            ]);

            $this->escalationService->markInProgress(
                $escalation,
                $validated['notes'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Escalation marked as in progress',
                'escalation' => $escalation->refresh()->getCompleteSummary(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Update escalation progress
     */
    public function updateProgress(Request $request, Escalation $escalation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'progress_percentage' => 'required|integer|min:0|max:100',
                'update' => 'required|string|min:5|max:500',
            ]);

            $this->escalationService->updateEscalationProgress(
                $escalation,
                $validated['progress_percentage'],
                $validated['update']
            );

            return response()->json([
                'success' => true,
                'message' => 'Progress updated',
                'escalation' => $escalation->refresh()->getCompleteSummary(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Resolve escalation
     */
    public function resolveEscalation(Request $request, Escalation $escalation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'resolution_notes' => 'required|string|min:20',
                'resolution_summary' => 'nullable|string|max:200',
                'resolution_status' => 'required|in:resolved,partial,deferred',
            ]);

            $this->escalationService->resolveEscalation(
                $escalation,
                $validated['resolution_notes'],
                $validated['resolution_summary'] ?? null,
                $validated['resolution_status']
            );

            return response()->json([
                'success' => true,
                'message' => 'Escalation resolved',
                'escalation' => $escalation->refresh()->getCompleteSummary(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Reject escalation
     */
    public function rejectEscalation(Request $request, Escalation $escalation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'rejection_reason' => 'required|string|min:10',
            ]);

            $this->escalationService->rejectEscalation(
                $escalation,
                $validated['rejection_reason']
            );

            return response()->json([
                'success' => true,
                'message' => 'Escalation rejected',
                'escalation' => $escalation->refresh()->getCompleteSummary(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get escalation details
     */
    public function show(Escalation $escalation): JsonResponse
    {
        return response()->json([
            'success' => true,
            'escalation' => $escalation->getCompleteSummary(),
            'history' => $escalation->getFormattedHistory(),
        ]);
    }

    /**
     * Get all escalations for a user
     */
    public function userEscalations(Request $request): JsonResponse
    {
        $escalations = $this->escalationService->getEscalationsByUser(auth()->id());

        return response()->json([
            'success' => true,
            'count' => $escalations->count(),
            'escalations' => $escalations->map->getCompleteSummary(),
        ]);
    }

    /**
     * Get overdue escalations
     */
    public function overdueEscalations(): JsonResponse
    {
        $escalations = $this->escalationService->getOverdueEscalations();

        return response()->json([
            'success' => true,
            'count' => $escalations->count(),
            'escalations' => $escalations->map->getCompleteSummary(),
        ]);
    }

    /**
     * Get critical escalations
     */
    public function criticalEscalations(): JsonResponse
    {
        $escalations = $this->escalationService->getCriticalEscalations();

        return response()->json([
            'success' => true,
            'count' => $escalations->count(),
            'escalations' => $escalations->map->getCompleteSummary(),
        ]);
    }

    /**
     * Get escalation statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = $this->escalationService->getStatistics();

        return response()->json([
            'success' => true,
            'statistics' => $stats,
        ]);
    }

    /**
     * Generate escalation report
     */
    public function report(Request $request): JsonResponse
    {
        $filters = $request->only([
            'status',
            'impact_level',
            'escalation_level',
            'from_date',
            'to_date',
        ]);

        $report = $this->escalationService->generateReport($filters);

        return response()->json([
            'success' => true,
            'report' => $report,
        ]);
    }
}
