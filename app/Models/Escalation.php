<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Escalation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'escalations';

    protected $fillable = [
        'complaint_id',
        'ticket_id',
        'complaint_id_number',
        'original_title',
        'original_description',
        'original_category',
        'original_service',
        'original_priority',
        'original_status',
        'original_submitted_at',
        'escalation_level',
        'escalated_by_user_id',
        'escalated_by_name',
        'escalated_from_type',
        'escalated_from_name',
        'escalated_to_type',
        'escalated_to_name',
        'escalated_to_user_id',
        'escalation_reason',
        'issue_summary',
        'impact_level',
        'status',
        'acknowledged_at',
        'acknowledged_by',
        'acknowledgment_notes',
        'progress_percentage',
        'progress_updates',
        'resolved_at',
        'resolution_notes',
        'resolution_summary',
        'resolution_status',
        'response_deadline',
        'reminder_sent',
        'rejection_reason',
        'escalation_history',
        'attachments',
        'reason',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
        'response_deadline' => 'datetime',
        'original_submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'reminder_sent' => 'boolean',
        'escalation_history' => 'array',
        'attachments' => 'array',
    ];

    // ========== RELATIONSHIPS ==========

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function escalatedByUser()
    {
        return $this->belongsTo(User::class, 'escalated_by_user_id');
    }

    public function acknowledgedByUser()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    public function escalatedToUser()
    {
        return $this->belongsTo(User::class, 'escalated_to_user_id');
    }

    // ========== MUTATORS ==========

    public function setEscalationHistoryAttribute($value)
    {
        if (is_string($value)) {
            $this->attributes['escalation_history'] = $value;
        } else {
            $this->attributes['escalation_history'] = json_encode($value ?? []);
        }
    }

    // ========== SCOPES ==========

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAcknowledged($query)
    {
        return $query->where('status', 'acknowledged');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeCritical($query)
    {
        return $query->where('impact_level', 'critical');
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('escalation_level', $level);
    }

    public function scopeOverdue($query)
    {
        return $query->where('response_deadline', '<', now())
                     ->where('status', '!=', 'resolved');
    }

    // ========== HELPER METHODS ==========

    /**
     * Create escalation from a complaint with full issue snapshot
     */
    public static function createFromComplaint(Complaint $complaint, array $escalationData)
    {
        $escalation = new self();
        
        // Save original complaint details
        $escalation->complaint_id = $complaint->id;
        $escalation->ticket_id = $complaint->ticket_id;
        $escalation->complaint_id_number = $complaint->complaint_id;
        
        // Snapshot of original issue
        $escalation->original_title = $complaint->title;
        $escalation->original_description = $complaint->description;
        $escalation->original_category = $complaint->category;
        $escalation->original_service = $complaint->service;
        $escalation->original_priority = $complaint->priority;
        $escalation->original_status = $complaint->status;
        $escalation->original_submitted_at = $complaint->submitted_at;
        
        // Escalation specific data
        $escalation->escalation_level = $escalationData['escalation_level'] ?? 1;
        $escalation->escalated_by_user_id = Auth::id();
        $escalation->escalated_by_name = Auth::user()->name ?? 'System';
        $escalation->escalated_from_type = $escalationData['escalated_from_type'] ?? 'Department';
        $escalation->escalated_from_name = $escalationData['escalated_from_name'] ?? '';
        $escalation->escalated_to_type = $escalationData['escalated_to_type'] ?? 'Department';
        $escalation->escalated_to_name = $escalationData['escalated_to_name'] ?? '';
        $escalation->escalated_to_user_id = $escalationData['escalated_to_user_id'] ?? null;
        
        $escalation->escalation_reason = $escalationData['escalation_reason'] ?? '';
        $escalation->issue_summary = $escalationData['issue_summary'] ?? $complaint->description;
        $escalation->impact_level = $escalationData['impact_level'] ?? 'medium';
        $escalation->status = 'pending';
        
        // Set response deadline if provided
        if (isset($escalationData['response_deadline_days'])) {
            $escalation->response_deadline = now()->addDays($escalationData['response_deadline_days']);
        }
        
        // Initialize history
        $escalation->addHistoryEntry('created', "Escalation created by " . Auth::user()->name);
        
        return $escalation;
    }

    /**
     * Add entry to escalation history
     */
/**
 * Add entry to escalation history
 */
public function addHistoryEntry($action, $description, $metadata = [])
{
    $history = $this->escalation_history ?? [];
    if (is_string($history)) {
        $history = json_decode($history, true) ?? [];
    }
    
    $entry = [
        'timestamp' => now()->toIso8601String(),
        'action' => $action,
        'description' => $description,
        'performed_by' => Auth::user()->name ?? 'System',
        'performed_by_id' => Auth::id() ?? null,
    ];
    
    if (!empty($metadata)) {
        $entry['metadata'] = $metadata;
    }
    
    $history[] = $entry;
    $this->escalation_history = json_encode($history);
    
    return $this;
}
    /**
     * Acknowledge the escalation
     */
    public function acknowledge($notes = null)
    {
        $this->status = 'acknowledged';
        $this->acknowledged_at = now();
        $this->acknowledged_by = Auth::id();
        $this->acknowledgment_notes = $notes;
        
        $this->addHistoryEntry(
            'acknowledged',
            'Escalation acknowledged by ' . Auth::user()->name,
            ['notes' => $notes]
        );
        
        return $this->save();
    }

    /**
     * Mark as in progress
     */
    public function markInProgress($notes = null)
    {
        $this->status = 'in_progress';
        
        if ($notes) {
            $this->addHistoryEntry(
                'in_progress',
                'Escalation marked as in progress',
                ['notes' => $notes]
            );
        }
        
        return $this->save();
    }

    /**
     * Update progress
     */
    public function updateProgress($percentage, $update)
    {
        $this->progress_percentage = min(100, max(0, $percentage));
        
        $updates = $this->progress_updates ? json_decode($this->progress_updates, true) : [];
        $updates[] = [
            'timestamp' => now()->toIso8601String(),
            'percentage' => $percentage,
            'update' => $update,
            'updated_by' => Auth::user()->name ?? 'System',
        ];
        
        $this->progress_updates = json_encode($updates);
        
        $this->addHistoryEntry(
            'progress_update',
            "Progress updated to {$percentage}%",
            ['update' => $update]
        );
        
        return $this->save();
    }

    /**
     * Resolve the escalation
     */
    public function resolve($resolutionNotes, $summary = null, $resolutionStatus = 'resolved')
    {
        $this->status = 'resolved';
        $this->resolved_at = now();
        $this->resolution_notes = $resolutionNotes;
        $this->resolution_summary = $summary ?? substr($resolutionNotes, 0, 200);
        $this->resolution_status = $resolutionStatus;
        $this->progress_percentage = 100;
        
        $this->addHistoryEntry(
            'resolved',
            "Escalation resolved with status: {$resolutionStatus}",
            ['resolution_notes' => $resolutionNotes]
        );
        
        return $this->save();
    }

    /**
     * Reject the escalation
     */
    public function reject($reason)
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        
        $this->addHistoryEntry(
            'rejected',
            'Escalation rejected',
            ['reason' => $reason]
        );
        
        return $this->save();
    }

    /**
     * Get formatted history for display
     */
    public function getFormattedHistory()
    {
        return collect($this->escalation_history ?? [])
            ->map(function ($entry) {
                return [
                    'time' => Carbon::parse($entry['timestamp'])->format('M d, Y H:i'),
                    'action' => ucfirst(str_replace('_', ' ', $entry['action'])),
                    'description' => $entry['description'],
                    'by' => $entry['performed_by'],
                    'details' => $entry['metadata'] ?? [],
                ];
            })
            ->toArray();
    }

    /**
     * Get complete issue summary including all relevant info
     */
    public function getCompleteSummary()
    {
        return [
            'escalation_id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'complaint_id' => $this->complaint_id_number,
            'original_issue' => [
                'title' => $this->original_title,
                'description' => $this->original_description,
                'category' => $this->original_category,
                'service' => $this->original_service,
                'priority' => $this->original_priority,
                'submitted_at' => $this->original_submitted_at,
            ],
            'escalation_details' => [
                'level' => $this->escalation_level,
                'reason' => $this->escalation_reason,
                'summary' => $this->issue_summary,
                'impact' => $this->impact_level,
                'escalated_by' => $this->escalated_by_name,
                'from' => "{$this->escalated_from_type}: {$this->escalated_from_name}",
                'to' => "{$this->escalated_to_type}: {$this->escalated_to_name}",
            ],
            'status_info' => [
                'current_status' => $this->status,
                'progress' => "{$this->progress_percentage}%",
                'acknowledged_at' => $this->acknowledged_at,
                'deadline' => $this->response_deadline,
                'resolved_at' => $this->resolved_at,
            ],
            'resolution' => [
                'status' => $this->resolution_status,
                'notes' => $this->resolution_notes,
                'summary' => $this->resolution_summary,
            ],
        ];
    }

    /**
     * Check if escalation is overdue
     */
    public function isOverdue()
    {
        if (!$this->response_deadline || $this->status === 'resolved') {
            return false;
        }
        
        return now()->isAfter($this->response_deadline);
    }

    /**
     * Get days remaining for response
     */
    public function getDaysRemaining()
    {
        if (!$this->response_deadline) {
            return null;
        }
        
        return $this->response_deadline->diffInDays(now(), false);
    }
}