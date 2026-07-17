@extends('layouts.division')
@section('title', 'Division Complaint Details')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Division Complaint Details</h4>
                            <small>{{ $complaint->ticket_id ?? $complaint->complaint_id }}</small>
                        </div>
                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $complaint->status ?? 'unknown')) }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-secondary">
                        <strong>Note:</strong> This view shows the division escalation routing and current routed destination.
                    </div>
                    <!-- Service & Category -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Service</h6>
                            <p class="fs-5 fw-bold">{{ $complaint->service ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Category</h6>
                            <p class="fs-5 fw-bold">{{ $complaint->category ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Priority & Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Priority</h6>
                            <p class="fs-5">
                                @if($complaint->priority === 'High')
                                    <span class="badge bg-danger">{{ $complaint->priority }}</span>
                                @elseif($complaint->priority === 'Medium')
                                    <span class="badge bg-warning">{{ $complaint->priority }}</span>
                                @else
                                    <span class="badge bg-success">{{ $complaint->priority }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Status</h6>
                            <p class="fs-5"><span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $complaint->status ?? 'unknown')) }}</span></p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="text-muted">Description</h6>
                        <p>{{ $complaint->description ?? 'No description provided' }}</p>
                    </div>

                    <!-- Sender Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted"><i class="bi bi-send"></i> Sender Information</h6>
                            <ul class="list-unstyled">
                                <li><strong>Location:</strong> {{ $complaint->sender_location_name ?? 'N/A' }}</li>
                                <li><strong>Division:</strong> {{ $complaint->sender_division_name ?? 'N/A' }}</li>
                                <li><strong>DPMG:</strong> {{ $complaint->sender_dpmg_name ?? 'N/A' }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted"><i class="bi bi-inbox"></i> Receiver Information</h6>
                            <ul class="list-unstyled">
                                <li><strong>Routed To:</strong> {{ $complaint->routed_to ?? 'N/A' }}</li>
                                <li><strong>Current Routed To:</strong> {{ $complaint->routed_to ?? 'N/A' }}</li>
                                <li><strong>Escalated From:</strong> {{ $complaint->escalated_from ?? 'N/A' }}</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Submitted At</h6>
                            <p>{{ $complaint->submitted_at ? $complaint->submitted_at->format('M d, Y h:i A') : 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Last Updated</h6>
                            <p>{{ $complaint->last_updated ? $complaint->last_updated->format('M d, Y h:i A') : 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Escalation History -->
                    @php
                        $escalationHistory = $complaint->escalation_history;
                        if (is_string($escalationHistory)) {
                            $escalationHistory = json_decode($escalationHistory, true) ?? [];
                        }
                        $escalationHistory = is_array($escalationHistory) ? $escalationHistory : [];
                    @endphp
                    @if($escalationHistory && count($escalationHistory) > 0)
                        <div class="mb-4">
                            <h6 class="text-muted"><i class="bi bi-arrow-up-circle"></i> Escalation History</h6>
                            <div class="timeline">
                                @foreach($escalationHistory as $escalation)
                                    <div class="timeline-item mb-3 pb-3 border-bottom">
                                        <small class="text-muted">{{ isset($escalation['escalated_at']) ? date('M d, Y h:i A', strtotime($escalation['escalated_at'])) : 'N/A' }}</small>
                                        <p class="mb-1">
                                            <strong>Escalated by:</strong> {{ $escalation['escalated_by'] ?? 'System' }}
                                        </p>
                                        <p class="mb-1">
                                            <strong>From:</strong> {{ $escalation['from'] ?? 'N/A' }} 
                                            <i class="bi bi-arrow-right"></i> 
                                            <strong>To:</strong> {{ $escalation['to'] ?? 'N/A' }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Reason:</strong> {{ $escalation['reason'] ?? 'No reason provided' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($complaint->mandatory_fields_data)
                        <div class="mb-4">
                            <h6 class="text-muted">Additional Information</h6>
                            <div class="bg-light p-3 rounded">
                                @php
                                    $fields = is_string($complaint->mandatory_fields_data) ? json_decode($complaint->mandatory_fields_data, true) : $complaint->mandatory_fields_data;
                                @endphp
                                @foreach($fields as $key => $value)
                                    <p class="mb-2">
                                        <strong>{{ $key }}:</strong> {{ $value }}
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($complaint->resolution_notes)
                        <div class="mb-4">
                            <h6 class="text-muted">Resolution Notes</h6>
                            <p>{{ $complaint->resolution_notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="card-footer">
                    <div class="d-flex gap-2">
                        @if($complaint->status !== 'escalated' && $complaint->status !== 'resolved')
                            <button class="btn btn-warning" onclick="openEscalateModal()">
                                <i class="bi bi-arrow-up-circle"></i> Escalate Issue
                            </button>
                        @endif
                        <a href="{{ route('escalated.issues') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Issues
                        </a>
                    </div>
                </div>

                <!-- Escalation Modal -->
                <div class="modal fade" id="escalateModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Escalate Issue</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Escalate to</label>
                                    <select class="form-select" id="escalateTo">
                                        <option value="">Select destination...</option>
                                        <option value="IT Department">IT Department</option>
                                        <option value="Postal Director">Postal Director</option>
                                        <option value="Finance Department">Finance Department</option>
                                        <option value="Customer Care">Customer Care</option>
                                        <option value="Regional Head">Regional Head</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Reason for Escalation</label>
                                    <textarea class="form-control" id="escalationReason" rows="3" placeholder="Explain why this issue needs escalation..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-warning" onclick="submitEscalation()">Escalate</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEscalateModal() {
        const modal = new bootstrap.Modal(document.getElementById('escalateModal'));
        modal.show();
    }

    function submitEscalation() {
        const escalateTo = document.getElementById('escalateTo').value;
        const escalationReason = document.getElementById('escalationReason').value;
        const complaintId = '{{ $complaint->ticket_id ?? $complaint->complaint_id }}';

        if (!escalateTo) {
            alert('Please select where to escalate this issue');
            return;
        }

        if (!escalationReason.trim()) {
            alert('Please provide a reason for escalation');
            return;
        }

        // Send escalation request
        fetch('/complaints/escalate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                ticket_id: complaintId,
                escalate_to: escalateTo,
                reason: escalationReason
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Issue escalated successfully!');
                // Reload the page to show updated escalation history
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to escalate'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error escalating issue');
        });
    }
</script>
@endsection
