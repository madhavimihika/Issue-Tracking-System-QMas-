<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscalatedIssue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'escalation_id',
        'complaint_id',
        'escalated_at',
        'escalated_by',
        'escalation_reason',
        'escalated_to',
        'escalated_to_user_id',
        'resolution_status',
        'resolution_notes',
        'resolution_date',
        'resolution_amount',
        'progress_percentage',
        'progress_updates',
        'escalation_history',
        'attachments',
        'priority',
    ];

    protected $casts = [
        'escalated_at' => 'datetime',
        'resolution_date' => 'datetime',
        'resolution_amount' => 'decimal:2',
        'escalation_history' => 'array',
        'attachments' => 'array',
        'progress_updates' => 'array',
    ];

    // Relationships
    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function escalatedBy()
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }

    public function escalatedToUser()
    {
        return $this->belongsTo(User::class, 'escalated_to_user_id');
    }

    // Scopes for quick filtering
    public function scopeInProgress($query)
    {
        return $query->where('resolution_status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('resolution_status', 'resolved');
    }

    public function scopePending($query)
    {
        return $query->where('resolution_status', 'pending');
    }

    public function scopeOnHold($query)
    {
        return $query->where('resolution_status', 'on_hold');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeRecentEscalations($query, $days = 7)
    {
        return $query->where('escalated_at', '>=', now()->subDays($days));
    }

    // Helper methods
    public function isResolved(): bool
    {
        return $this->resolution_status === 'resolved';
    }

    public function isPending(): bool
    {
        return $this->resolution_status === 'pending';
    }

    public function isInProgress(): bool
    {
        return $this->resolution_status === 'in_progress';
    }

    public function addProgressUpdate($update)
    {
        $updates = $this->progress_updates ?? [];
        $updates[] = [
            'timestamp' => now(),
            'message' => $update,
        ];
        $this->progress_updates = $updates;
        return $this;
    }
}
