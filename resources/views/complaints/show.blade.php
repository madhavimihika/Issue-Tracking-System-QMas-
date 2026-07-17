@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">Complaint Details</h2>
                <p class="text-muted mb-0">Review this complaint and update status or escalate when needed.</p>
            </div>
            <a href="{{ route('assigned.issues') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Issues
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card complaint-card shadow-sm">
                <div class="card-header bg-primary text-white py-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="mb-1">Complaint #{{ $complaint->ticket_id ?? $complaint->complaint_id }}</h3>
                            <p class="mb-0 text-white-75">Submitted by {{ $complaint->sender_division_name ?? 'Unknown Division' }}</p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-info fs-6">{{ ucfirst(str_replace('_', ' ', $complaint->status ?? 'unknown')) }}</span>
                            <p class="mb-0 mt-2 text-white-75">Priority: {{ $complaint->priority ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-secondary rounded-4 border-0">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Use the fields below to check route details, escalation history, and update the complaint status.
                    </div>

                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
                        <div class="col">
                            <div class="complaint-info-card">
                                <small class="text-muted">Service</small>
                                <h5 class="mt-2">{{ $complaint->service ?? 'N/A' }}</h5>
                            </div>
                        </div>
                        <div class="col">
                            <div class="complaint-info-card">
                                <small class="text-muted">Category</small>
                                <h5 class="mt-2">{{ $complaint->category ?? 'N/A' }}</h5>
                            </div>
                        </div>
                        <div class="col">
                            <div class="complaint-info-card">
                                <small class="text-muted">Submitted At</small>
                                <h5 class="mt-2">{{ $complaint->submitted_at ? \Carbon\Carbon::parse($complaint->submitted_at)->format('M d, Y h:i A') : 'N/A' }}</h5>
                            </div>
                        </div>
                        <div class="col">
                            <div class="complaint-info-card">
                                <small class="text-muted">Last Updated</small>
                                <h5 class="mt-2">{{ $complaint->last_updated ? \Carbon\Carbon::parse($complaint->last_updated)->format('M d, Y h:i A') : 'N/A' }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-lg-7">
                            <div class="bg-light p-4 rounded-4 h-100">
                                <h5 class="mb-3">Description</h5>
                                <p class="mb-0 text-dark">{{ $complaint->description ?? 'No description provided.' }}</p>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="bg-white border rounded-4 p-4 h-100">
                                <h5 class="mb-3">Route & Sender Info</h5>
                                <div class="info-list text-muted">
                                    <p class="mb-2"><strong>Location:</strong> {{ $complaint->sender_location_name ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong>Division:</strong> {{ $complaint->sender_division_name ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong>DPMG:</strong> {{ $complaint->sender_dpmg_name ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong>Routed To:</strong> {{ $complaint->routed_to ?? 'N/A' }}</p>
                                    <p class="mb-0"><strong>Escalated From:</strong> {{ $complaint->escalated_from ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $escalationHistory = $complaint->escalation_history;
                        if (is_string($escalationHistory)) {
                            $escalationHistory = json_decode($escalationHistory, true) ?? [];
                        }
                        $escalationHistory = is_array($escalationHistory) ? $escalationHistory : [];
                    @endphp

                    @if($escalationHistory && count($escalationHistory) > 0)
                        <div class="mb-4">
                            <h5 class="mb-3">Escalation History</h5>
                            <div class="timeline">
                                @foreach($escalationHistory as $escalation)
                                    <div class="timeline-item">
                                        <p class="mb-1 text-muted small">{{ isset($escalation['escalated_at']) ? \Carbon\Carbon::parse($escalation['escalated_at'])->format('M d, Y h:i A') : 'N/A' }}</p>
                                        <p class="mb-1"><strong>Escalated by:</strong> {{ $escalation['escalated_by'] ?? 'System' }}</p>
                                        <p class="mb-1"><strong>From:</strong> {{ $escalation['escalated_from'] ?? $escalation['from'] ?? 'N/A' }} <i class="bi bi-arrow-right mx-1"></i> <strong>To:</strong> {{ $escalation['escalated_to'] ?? $escalation['to'] ?? 'N/A' }}</p>
                                        <p class="mb-0 text-muted"><strong>Reason:</strong> {{ $escalation['reason'] ?? 'No reason provided' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($complaint->mandatory_fields_data)
                        <div class="mb-4">
                            <h5 class="mb-3">Additional Information</h5>
                            <div class="bg-light rounded-4 p-4">
                                @php
                                    $fields = is_string($complaint->mandatory_fields_data) ? json_decode($complaint->mandatory_fields_data, true) : $complaint->mandatory_fields_data;
                                @endphp
                                @foreach($fields as $key => $value)
                                    <p class="mb-2"><strong>{{ $key }}:</strong> {{ $value }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($complaint->resolution_notes)
                        <div class="mb-4">
                            <h5 class="mb-3">Resolution Notes</h5>
                            <div class="bg-white rounded-4 p-4 border">
                                <p class="mb-0">{{ $complaint->resolution_notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-white border-0 py-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-center">
                        <div class="d-flex flex-wrap gap-2">
                            @if($complaint->status !== 'escalated' && $complaint->status !== 'resolved')
                                @php
                                    $isSPO = Auth::user()->isSubPostMaster();
                                @endphp
                                @if(!$isSPO)
                                    <button type="button" class="btn btn-warning" onclick="openEscalateModal()">
                                        <i class="bi bi-arrow-up-circle"></i> Escalate Issue
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled style="opacity: 0.6;">
                                        <i class="bi bi-shield-lock"></i> Escalation Not Available (SPO)
                                    </button>
                                @endif
                            @endif
                            <button type="button" class="btn btn-success" onclick="openStatusModal()">
                                <i class="bi bi-check-circle"></i> Update Status
                            </button>
                        </div>
                        <a href="{{ route('assigned.issues') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Return to Issues
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Escalation Modal -->
<!-- Escalation Modal -->
<div class="modal fade" id="escalateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-arrow-up-circle me-2"></i>Escalate Issue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Escalate to Type</label>
                    <select class="form-select" id="escalateType" onchange="loadEscalationDestinations()">
                        <option value="">-- Select type --</option>
                        <option value="division">📊 DS Division</option>
                        <option value="dpmg">🏛️ DPMG Office</option>
                        <option value="it">💻 IT Division</option>
                        <option value="accounts">💰 Accounts Division</option>
                        <option value="hr">👥 HR Division</option>
                        <option value="pmg">👑 PMG Office</option>
                    </select>
                </div>
                
                <div class="mb-3" id="destinationContainer" style="display: none;">
                    <label class="form-label fw-bold">Select Destination</label>
                    <select class="form-select" id="escalateTo" required>
                        <option value="">-- Select destination --</option>
                    </select>
                    <small class="text-muted d-block mt-1" id="destinationHelp"></small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for Escalation <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="escalationReason" rows="3" 
                              placeholder="Explain why this issue needs escalation..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="submitEscalation()">
                    <i class="bi bi-arrow-up-circle"></i> Escalate
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Update Complaint Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">New Status</label>
                    <select class="form-select" id="newStatus" onchange="handleStatusChange()">
                        <option value="">-- Select status --</option>
                        <option value="submitted">Submitted</option>
                        <option value="under_review">Under Review</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="mb-3" id="resolutionNotesDiv" style="display: none;">
                    <label class="form-label fw-bold">Resolution Notes</label>
                    <textarea class="form-control" id="resolutionNotes" rows="3" placeholder="Describe how the issue was resolved..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="updateStatus()">Update Status</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.updateSidebarCounts) {
            window.updateSidebarCounts();
        }
    });

    function openEscalateModal() {
        @php
            $isSPO = Auth::user()->isSubPostMaster();
        @endphp
        
        @if($isSPO)
            alert('❌ Sub Post Offices cannot escalate issues directly.\n\nPlease send the complaint to your Control Office first, and they will handle the escalation if needed.');
            return;
        @endif
        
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

        // Disable button to prevent double submission
        const escalateBtn = document.querySelector('#escalateModal .btn-warning');
        const originalText = escalateBtn.innerHTML;
        escalateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Escalating...';
        escalateBtn.disabled = true;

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
                alert('✅ Issue escalated successfully to ' + escalateTo + '!\n\n' + data.message);
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to escalate'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Escalation failed: ' + error.message);
        })
        .finally(() => {
            escalateBtn.innerHTML = originalText;
            escalateBtn.disabled = false;
        });
    }

    function openStatusModal() {
        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
        modal.show();
    }
    
    function handleStatusChange() {
        const status = document.getElementById('newStatus').value;
        const resolutionDiv = document.getElementById('resolutionNotesDiv');
        resolutionDiv.style.display = status === 'resolved' ? 'block' : 'none';
    }

    function updateStatus() {
        const newStatus = document.getElementById('newStatus').value;
        const resolutionNotes = document.getElementById('resolutionNotes').value;
        
        if (!newStatus) {
            alert('Please select a status');
            return;
        }
        
        if (newStatus === 'resolved' && !resolutionNotes.trim()) {
            alert('Please provide resolution notes when marking as resolved');
            return;
        }
        
        const requestData = { status: newStatus };
        if (newStatus === 'resolved') {
            requestData.resolution_notes = resolutionNotes;
        }
        
        // Disable button
        const updateBtn = document.querySelector('#statusModal .btn-success');
        const originalText = updateBtn.innerHTML;
        updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        updateBtn.disabled = true;
        
        fetch('/complaints/{{ $complaint->id }}/status', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(requestData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Status updated successfully!');
                location.reload();
            } else {
                alert('Error updating status: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating status');
        })
        .finally(() => {
            updateBtn.innerHTML = originalText;
            updateBtn.disabled = false;
        });
        // Load escalation destinations based on selected type
function loadEscalationDestinations() {
    const escalateType = document.getElementById('escalateType').value;
    const destinationContainer = document.getElementById('destinationContainer');
    const escalateToSelect = document.getElementById('escalateTo');
    const destinationHelp = document.getElementById('destinationHelp');
    
    if (!escalateType) {
        destinationContainer.style.display = 'none';
        return;
    }
    
    destinationContainer.style.display = 'block';
    escalateToSelect.innerHTML = '<option value="">Loading...</option>';
    
    // Fetch destinations from API
    fetch(`/api/escalation-destinations/${escalateType}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        escalateToSelect.innerHTML = '<option value="">-- Select destination --</option>';
        
        if (data.length === 0) {
            escalateToSelect.innerHTML += '<option value="" disabled>No destinations available</option>';
            destinationHelp.textContent = 'No ' + escalateType + ' offices found.';
        } else {
            data.forEach(item => {
                escalateToSelect.innerHTML += `<option value="${item.name}">${item.name}</option>`;
            });
            
            // Set help text
            switch(escalateType) {
                case 'division':
                    destinationHelp.textContent = 'Select the DS Division to escalate this issue to.';
                    break;
                case 'dpmg':
                    destinationHelp.textContent = 'Select the DPMG Provincial Office to escalate this issue to.';
                    break;
                case 'it':
                    destinationHelp.textContent = 'Select the IT Division to escalate this issue to.';
                    break;
                case 'accounts':
                    destinationHelp.textContent = 'Select the Accounts Division to escalate this issue to.';
                    break;
                case 'hr':
                    destinationHelp.textContent = 'Select the HR Division to escalate this issue to.';
                    break;
                case 'pmg':
                    destinationHelp.textContent = 'Escalate to the Post Master General Office.';
                    break;
            }
        }
    })
    .catch(error => {
        console.error('Error loading destinations:', error);
        escalateToSelect.innerHTML = '<option value="">Error loading destinations</option>';
        destinationHelp.textContent = 'Failed to load destinations. Please try again.';
    });
}

// Modified submitEscalation function
function submitEscalation() {
    const escalateType = document.getElementById('escalateType').value;
    const escalateTo = document.getElementById('escalateTo').value;
    const escalationReason = document.getElementById('escalationReason').value;
    const complaintId = '{{ $complaint->ticket_id ?? $complaint->complaint_id }}';

    if (!escalateType) {
        alert('Please select the escalation type');
        return;
    }

    if (!escalateTo) {
        alert('Please select where to escalate this issue');
        return;
    }

    if (!escalationReason.trim()) {
        alert('Please provide a reason for escalation');
        return;
    }

    // Show loading state
    const escalateBtn = document.querySelector('#escalateModal .btn-warning');
    const originalText = escalateBtn.innerHTML;
    escalateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Escalating...';
    escalateBtn.disabled = true;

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
            escalate_type: escalateType,
            reason: escalationReason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(' Issue escalated successfully to ' + escalateTo + '!\n\n' + data.message);
            window.location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to escalate'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Escalation failed: ' + error.message);
    })
    .finally(() => {
        escalateBtn.innerHTML = originalText;
        escalateBtn.disabled = false;
    });
}

// Reset modal when opened
function openEscalateModal() {
    @php
        $isSPO = Auth::user()->isSubPostMaster();
    @endphp
    
    @if($isSPO)
        alert(' Sub Post Offices cannot escalate issues directly.\n\nPlease send the complaint to your Control Office first, and they will handle the escalation if needed.');
        return;
    @endif
    
    // Reset form
    document.getElementById('escalateType').value = '';
    document.getElementById('destinationContainer').style.display = 'none';
    document.getElementById('escalateTo').innerHTML = '<option value="">-- Select destination --</option>';
    document.getElementById('escalationReason').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('escalateModal'));
    modal.show();
}
    }
</script>
@endsection