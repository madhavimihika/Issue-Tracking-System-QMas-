# Improved Escalation System Documentation

## Overview

The improved escalation system is designed to save reported issues on the escalation table in a structured way that captures full context, maintains audit trails, and enables better understanding of each issue and its resolution.

## Key Features

### 1. **Complete Issue Snapshot**
When an issue is escalated, the system captures a complete snapshot of the original complaint:
- Title, description, category, service
- Priority level and current status
- Submission date and time
- All original information is preserved

### 2. **Structured Escalation Details**
- **Escalation Reason**: Why the issue was escalated
- **Issue Summary**: Detailed summary specific to escalation context
- **Impact Level**: low, medium, high, or critical
- **Escalation Level**: Track multi-level escalations (1-5)
- **Routing Information**: From which team/department to which

### 3. **Complete Audit Trail**
Every action on an escalation is logged in the `escalation_history` field:
- Creation, acknowledgment, progress updates
- Status changes, resolutions
- Who performed the action and when
- Metadata for additional context

### 4. **Progress Tracking**
- Progress percentage (0-100%)
- Timestamped progress updates
- Detailed notes on resolution steps
- Track who updated what and when

### 5. **Resolution Documentation**
- Detailed resolution notes
- Brief resolution summary for users
- Resolution status (resolved, partial, deferred)
- Timestamp of resolution

## Database Schema

### New Fields in Escalations Table

```
Original Issue Snapshot:
- original_title
- original_description
- original_category
- original_service
- original_priority
- original_status
- original_submitted_at

Escalation Context:
- escalation_level (1-5)
- issue_summary
- impact_level (low, medium, high, critical)
- escalation_reason
- acknowledgment_notes

Progress Tracking:
- progress_percentage (0-100)
- progress_updates (JSON array)

Resolution:
- resolution_notes
- resolution_summary
- resolution_status
- resolved_at

Audit Trail:
- escalation_history (JSON array of all actions)
- attachments (JSON array)
```

## Usage Examples

### 1. Creating an Escalation

```php
// In your controller
use App\Services\EscalationService;
use App\Models\Complaint;

$escalationService = new EscalationService();

$complaint = Complaint::find($complaintId);

$escalation = $escalationService->escalateComplaint($complaint, [
    'escalation_level' => 2,
    'escalated_from_type' => 'Department',
    'escalated_from_name' => 'Customer Service',
    'escalated_to_type' => 'Department',
    'escalated_to_name' => 'Management',
    'escalated_to_user_id' => $managerId,
    'escalation_reason' => 'Customer repeatedly complained, requires immediate attention',
    'issue_summary' => 'Service delivery issue causing financial loss to customer',
    'impact_level' => 'high',
    'response_deadline_days' => 3,
]);
```

### 2. Acknowledging an Escalation

```php
$escalationService->acknowledgeEscalation(
    $escalation,
    'We are investigating this issue immediately'
);
```

### 3. Updating Progress

```php
$escalationService->updateEscalationProgress(
    $escalation,
    50, // Progress percentage
    'Contacted customer service team, gathering additional information'
);
```

### 4. Resolving an Escalation

```php
$escalationService->resolveEscalation(
    $escalation,
    'Root cause was incorrect processing by Department X. We have corrected the issue and applied compensation. Process updated to prevent recurrence.',
    'Issue resolved with customer compensation',
    'resolved' // or 'partial' or 'deferred'
);
```

### 5. Getting Complete Summary

```php
$summary = $escalation->getCompleteSummary();

// Returns:
// [
//     'escalation_id' => 1,
//     'ticket_id' => 'TKT-001',
//     'complaint_id' => 'CMP-001',
//     'original_issue' => [...],
//     'escalation_details' => [...],
//     'status_info' => [...],
//     'resolution' => [...]
// ]
```

### 6. Getting Formatted History

```php
$history = $escalation->getFormattedHistory();

// Returns formatted timeline of all actions:
// [
//     [
//         'time' => 'Jan 28, 2026 10:30',
//         'action' => 'Created',
//         'description' => 'Escalation created by John Doe',
//         'by' => 'John Doe',
//         'details' => []
//     ],
//     [
//         'time' => 'Jan 28, 2026 11:00',
//         'action' => 'Acknowledged',
//         'description' => 'Escalation acknowledged by Jane Smith',
//         'by' => 'Jane Smith',
//         'details' => ['notes' => 'Investigation started']
//     ]
// ]
```

## API Endpoints (Routes)

Add these to your `routes/web.php` or `routes/api.php`:

```php
Route::middleware('auth')->group(function () {
    // Create escalation
    Route::post('/complaints/{complaint}/escalate', 
        [EscalationController::class, 'escalateComplaint']);
    
    // Escalation actions
    Route::post('/escalations/{escalation}/acknowledge', 
        [EscalationController::class, 'acknowledgeEscalation']);
    Route::post('/escalations/{escalation}/in-progress', 
        [EscalationController::class, 'markInProgress']);
    Route::post('/escalations/{escalation}/progress', 
        [EscalationController::class, 'updateProgress']);
    Route::post('/escalations/{escalation}/resolve', 
        [EscalationController::class, 'resolveEscalation']);
    Route::post('/escalations/{escalation}/reject', 
        [EscalationController::class, 'rejectEscalation']);
    
    // View escalations
    Route::get('/escalations/{escalation}', 
        [EscalationController::class, 'show']);
    Route::get('/user/escalations', 
        [EscalationController::class, 'userEscalations']);
    
    // Dashboard data
    Route::get('/escalations/overdue', 
        [EscalationController::class, 'overdueEscalations']);
    Route::get('/escalations/critical', 
        [EscalationController::class, 'criticalEscalations']);
    Route::get('/escalations/statistics', 
        [EscalationController::class, 'statistics']);
    Route::get('/escalations/report', 
        [EscalationController::class, 'report']);
});
```

## Query Examples

### Get All Pending Escalations

```php
$pending = Escalation::pending()->get();
```

### Get Critical Escalations

```php
$critical = Escalation::critical()->pending()->get();
```

### Get Overdue Escalations

```php
$overdue = Escalation::overdue()->get();
```

### Get Escalations by Level

```php
$levelTwo = Escalation::byLevel(2)->get();
```

### Get Escalations by Status

```php
$resolved = Escalation::resolved()->get();
$inProgress = Escalation::inProgress()->get();
```

## Migration

Run the new migration to add all the new fields:

```bash
php artisan migrate
```

Or if you need to modify existing escalations table:

```bash
php artisan make:migration alter_escalations_table_add_new_fields
```

## Benefits of This System

### For Management
- Clear visibility into which issues are escalated and why
- Impact level assessment for priority decisions
- Progress tracking for accountability
- Overdue escalations easily identifiable

### For Support Staff
- Full context available when taking over an escalation
- Clear audit trail of what was done and by whom
- Structured documentation for future reference
- Progress tracking prevents duplicated work

### For Customers
- Transparency on issue status
- Understanding of escalation reasoning
- Clear resolution documentation
- No loss of context during handoffs

### For Reporting
- Easy generation of escalation reports
- Statistics on escalation patterns
- Average resolution time tracking
- Impact level distribution analysis

## Best Practices

1. **Always Provide Context**: When escalating, include detailed summary of the issue
2. **Set Realistic Deadlines**: Response deadline should match impact level
3. **Regular Updates**: Update progress regularly to keep stakeholders informed
4. **Document Resolution**: Provide detailed resolution notes for future reference
5. **Use Impact Levels**: Correctly classify issue impact for proper prioritization

## Troubleshooting

### History Not Showing Up?
Ensure `escalation_history` is being cast as array in the model (it is by default).

### Progress Not Saving?
Make sure you're using the `updateProgress()` method, not directly setting `progress_percentage`.

### Need to Run Migration?
```bash
php artisan migrate:fresh --seed
```

## Integration with Existing System

The improved escalation system works alongside your existing `Complaint` and `EscalatedIssue` models:

- **Complaint**: Contains the original user report
- **Escalation**: Contains escalation-specific information with full context
- **EscalatedIssue**: Can be kept for legacy support or specific requirements

Update your Complaint model to include:

```php
public function escalations()
{
    return $this->hasMany(Escalation::class);
}

public function latestEscalation()
{
    return $this->hasOne(Escalation::class)->latest();
}
```

## Support

For questions or issues with the escalation system, refer to:
- Model methods: `app/Models/Escalation.php`
- Service logic: `app/Services/EscalationService.php`
- Controller examples: `app/Http/Controllers/EscalationController.php`
