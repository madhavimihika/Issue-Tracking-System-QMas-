<?php

namespace App\Services;

use App\Models\Escalation;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EscalationService
{
    /**
     * Create an escalation for a complaint
     * 
     * @param Complaint $complaint
     * @param array $data
     * @return Escalation
     * @throws \Exception
     */
    public function escalateComplaint(Complaint $complaint, array $data): Escalation
    {
        return DB::transaction(function () use ($complaint, $data) {
            // Validate complaint exists and not already resolved
            if (!$complaint || $complaint->status === 'resolved') {
                throw new \Exception('Cannot escalate a resolved complaint');
            }

            // Create escalation with full context
            $escalation = Escalation::createFromComplaint($complaint, [
                'escalation_level' => $data['escalation_level'] ?? 1,
                'escalated_from_type' => $data['escalated_from_type'] ?? 'Department',
                'escalated_from_name' => $data['escalated_from_name'] ?? '',
                'escalated_to_type' => $data['escalated_to_type'] ?? 'Department',
                'escalated_to_name' => $data['escalated_to_name'] ?? '',
                'escalated_to_user_id' => $data['escalated_to_user_id'] ?? null,
                'escalation_reason' => $data['escalation_reason'] ?? '',
                'issue_summary' => $data['issue_summary'] ?? null,
                'impact_level' => $data['impact_level'] ?? 'medium',
                'response_deadline_days' => $data['response_deadline_days'] ?? 3,
            ]);

            // Add attachments if provided
            if (isset($data['attachments']) && is_array($data['attachments'])) {
                $escalation->attachments = $data['attachments'];
            }

            $escalation->save();

            // Update complaint status
            $complaint->update([
                'status' => 'escalated',
                'escalated_at' => now(),
                'escalation_history' => json_encode([
                    'escalated_to_level' => $data['escalation_level'] ?? 1,
                    'escalated_by' => Auth::user()->name,
                    'escalated_at' => now()->toIso8601String(),
                ]),
            ]);

            return $escalation;
        });
    }

    /**
     * Acknowledge an escalation
     * 
     * @param Escalation $escalation
     * @param string|null $notes
     * @return bool
     */
    public function acknowledgeEscalation(Escalation $escalation, ?string $notes = null): bool
    {
        return $escalation->acknowledge($notes);
    }

    /**
     * Update escalation progress
     * 
     * @param Escalation $escalation
     * @param int $percentage
     * @param string $update
     * @return bool
     */
    public function updateEscalationProgress(Escalation $escalation, int $percentage, string $update): bool
    {
        return $escalation->updateProgress($percentage, $update);
    }

    /**
     * Mark escalation as in progress
     * 
     * @param Escalation $escalation
     * @param string|null $notes
     * @return bool
     */
    public function markInProgress(Escalation $escalation, ?string $notes = null): bool
    {
        return $escalation->markInProgress($notes);
    }

    /**
     * Resolve an escalation
     * 
     * @param Escalation $escalation
     * @param string $resolutionNotes
     * @param string|null $summary
     * @param string $resolutionStatus
     * @return bool
     */
    public function resolveEscalation(
        Escalation $escalation,
        string $resolutionNotes,
        ?string $summary = null,
        string $resolutionStatus = 'resolved'
    ): bool {
        return DB::transaction(function () use ($escalation, $resolutionNotes, $summary, $resolutionStatus) {
            $escalation->resolve($resolutionNotes, $summary, $resolutionStatus);

            // Update complaint status
            $escalation->complaint()->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolution_notes' => $resolutionNotes,
            ]);

            return true;
        });
    }

    /**
     * Reject an escalation
     * 
     * @param Escalation $escalation
     * @param string $reason
     * @return bool
     */
    public function rejectEscalation(Escalation $escalation, string $reason): bool
    {
        return $escalation->reject($reason);
    }

    /**
     * Get overdue escalations
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getOverdueEscalations()
    {
        return Escalation::overdue()
            ->with(['complaint', 'escalatedByUser', 'escalatedToUser'])
            ->orderBy('response_deadline', 'asc')
            ->get();
    }

    /**
     * Get critical escalations
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCriticalEscalations()
    {
        return Escalation::critical()
            ->pending()
            ->with(['complaint', 'escalatedByUser'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get escalations by user (assigned to or escalated by)
     * 
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getEscalationsByUser(int $userId)
    {
        return Escalation::where('escalated_to_user_id', $userId)
            ->orWhere('escalated_by_user_id', $userId)
            ->with(['complaint', 'escalatedByUser', 'escalatedToUser'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get escalation statistics
     * 
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total' => Escalation::count(),
            'pending' => Escalation::pending()->count(),
            'acknowledged' => Escalation::acknowledged()->count(),
            'in_progress' => Escalation::inProgress()->count(),
            'resolved' => Escalation::resolved()->count(),
            'overdue' => Escalation::overdue()->count(),
            'critical' => Escalation::critical()->count(),
        ];
    }

    /**
     * Generate escalation report
     * 
     * @param array $filters
     * @return array
     */
    public function generateReport(array $filters = []): array
    {
        $query = Escalation::query();

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['impact_level'])) {
            $query->where('impact_level', $filters['impact_level']);
        }

        if (isset($filters['escalation_level'])) {
            $query->where('escalation_level', $filters['escalation_level']);
        }

        if (isset($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (isset($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $escalations = $query->with(['complaint', 'escalatedByUser', 'escalatedToUser'])->get();

        return [
            'total' => $escalations->count(),
            'by_status' => $escalations->groupBy('status')->map->count(),
            'by_impact' => $escalations->groupBy('impact_level')->map->count(),
            'by_level' => $escalations->groupBy('escalation_level')->map->count(),
            'average_resolution_days' => $escalations->where('status', 'resolved')
                ->average(function ($e) {
                    return $e->resolved_at->diffInDays($e->created_at);
                }),
            'escalations' => $escalations->map(function ($e) {
                return $e->getCompleteSummary();
            })->toArray(),
        ];
    }
}
