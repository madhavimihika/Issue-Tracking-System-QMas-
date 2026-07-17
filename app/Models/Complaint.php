<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'complaints';

protected $fillable = [
    'complaint_id',
    'ticket_id',
    'service',
    'category',
    'user_id',
    'title',
    'description',
    'additional_info',
    'status',
    'priority',
    'submitted_at',
    'resolved_at',
    'estimated_resolution_date',
    'is_confirmed',
    'confirmed_at',
    'refund_amount',
    'refund_status',
    'assigned_to',
    'assigned_date',
    'resolution_notes',
    'escalation_history',      // ← Keep once
    'escalated_from',          // ← Keep once
    'escalated_at',
    'mandatory_fields_data',
    'attachments',
    'division_id',
    'location_id',
    'sender_division_id',
    'receiver_division_id',
    'receiver_location_id',
    'receiver_location_name',
    'routed_to',
    'read_by',
    'current_division',
    'last_updated',
    'sender_location_name',
    'sender_division_name',
    'sender_dpmg_name',
];
    
    protected $casts = [
        'submitted_at' => 'datetime',
        'assigned_date' => 'date',
        'last_updated' => 'datetime',
        'resolved_at' => 'datetime',
        'escalated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'mandatory_fields_data' => 'array',
        'escalation_history' => 'array',
        
        'read_by' => 'array',
    ];

    // ==========================================
    // ESCALATION METHODS - FIXED FOR UNLIMITED ESCALATIONS
    // ==========================================
    
    public function escalations()
    {
        return $this->hasMany(Escalation::class)->orderBy('escalation_level', 'desc');
    }
    
    public function latestEscalation()
    {
        return $this->hasOne(Escalation::class)->latest();
    }
    
    public function pendingEscalations()
    {
        return $this->hasMany(Escalation::class)->where('status', 'pending');
    }
    
    public function isEscalated()
    {
        return $this->status === 'escalated';
    }
    
    public function getActiveEscalation()
    {
        return $this->escalations()
            ->where('status', 'pending')
            ->orderBy('escalation_level', 'desc')
            ->first();
    }
    
    public function getLastEscalationLevel()
    {
        $lastEscalation = $this->escalations()
            ->orderBy('escalation_level', 'desc')
            ->first();
        return $lastEscalation ? $lastEscalation->escalation_level : 0;
    }
    
    /**
     * FIXED: Allows unlimited escalations until resolved/closed
     */
    public function canEscalate()
    {
        // Only prevent escalation if the complaint is already resolved or closed
        // Allow escalation regardless of how many times it's been escalated before
        return $this->status !== 'resolved' && $this->status !== 'closed';
    }
    
    /**
     * FIXED: No practical limit on escalations
     */
    public function getMaxEscalationLevel()
    {
        return 999; // Allow up to 999 escalations (practically unlimited)
    }
    
    public function getEscalationHierarchy()
    {
        return [
            1 => ['level' => 1, 'type' => 'immediate_supervisor', 'name' => 'Immediate Supervisor', 'time_limit' => 48],
            2 => ['level' => 2, 'type' => 'branch_manager', 'name' => 'Branch Manager', 'time_limit' => 48],
            3 => ['level' => 3, 'type' => 'division_head', 'name' => 'Division Head', 'time_limit' => 24],
            4 => ['level' => 4, 'type' => 'dpmg', 'name' => 'DPMG Office', 'time_limit' => 24],
            5 => ['level' => 5, 'type' => 'pmg', 'name' => 'PMG Office', 'time_limit' => 12]
        ];
    }
    
    public function getFormattedEscalationHistory()
    {
        $history = $this->escalation_history;
        if (is_string($history)) {
            $history = json_decode($history, true) ?? [];
        }
        
        if (!is_array($history)) {
            $history = [];
        }
        
        $dbEscalations = $this->escalations()->get();
        
        foreach ($dbEscalations as $esc) {
            $exists = false;
            foreach ($history as $item) {
                if (isset($item['id']) && $item['id'] == $esc->id) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $history[] = [
                    'id' => $esc->id,
                    'level' => $esc->escalation_level,
                    'escalated_at' => $esc->created_at ? $esc->created_at->toDateTimeString() : null,
                    'escalated_by' => $esc->escalated_by_name,
                    'escalated_from' => $esc->escalated_from_name,
                    'escalated_to' => $esc->escalated_to_name,
                    'reason' => $esc->reason,
                    'status' => $esc->status,
                    'deadline' => $esc->response_deadline,
                    'acknowledged_at' => $esc->acknowledged_at,
                    'resolved_at' => $esc->resolved_at,
                ];
            }
        }
        
        usort($history, function($a, $b) {
            return ($a['level'] ?? 0) <=> ($b['level'] ?? 0);
        });
        
        return $history;
    }
    
    public function isEscalationOverdue()
    {
        $activeEscalation = $this->getActiveEscalation();
        if (!$activeEscalation || !$activeEscalation->response_deadline) {
            return false;
        }
        return now()->gt($activeEscalation->response_deadline);
    }
    
    public function getEscalationTimeRemaining()
    {
        $activeEscalation = $this->getActiveEscalation();
        if (!$activeEscalation || !$activeEscalation->response_deadline) {
            return null;
        }
        
        $now = now();
        $deadline = $activeEscalation->response_deadline;
        
        if ($now->gt($deadline)) {
            return 'Overdue';
        }
        
        $hours = $now->diffInHours($deadline);
        if ($hours < 1) {
            $minutes = $now->diffInMinutes($deadline);
            return "{$minutes} minutes remaining";
        }
        
        return "{$hours} hours remaining";
    }

    // ==========================================
    // BASIC RELATIONSHIPS
    // ==========================================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id')->withDefault();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class, 'dpmg_id');
    }

    public function division()
    {
        return $this->belongsTo(Divsuprtnd::class, 'division_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function escalatedIssue()
    {
        return $this->hasOne(EscalatedIssue::class);
    }
    
    public function getSenderLocationAttribute()
    {
        return $this->user->location->name ?? 'N/A';
    }
    
    public function getSenderDivisionAttribute()
    {
        return $this->user->division->name ?? 'N/A';
    }
    
    public function getSenderDpmgAttribute()
    {
        return $this->user->dpmg->name ?? 'N/A';
    }
    
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'submitted' => 'badge-warning',
            'in_progress' => 'badge-info',
            'resolved' => 'badge-success',
            'escalated' => 'badge-danger',
            'closed' => 'badge-secondary',
        ];
        return $classes[$this->status] ?? 'badge-secondary';
    }
    
    public function getPriorityBadgeClassAttribute()
    {
        $classes = [
            'low' => 'badge-success',
            'medium' => 'badge-warning',
            'high' => 'badge-danger',
            'critical' => 'badge-dark',
        ];
        return $classes[$this->priority] ?? 'badge-secondary';
    }
}