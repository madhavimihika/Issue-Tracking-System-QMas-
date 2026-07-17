<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Escalated Issues | Division Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
</head>
<body class="escalated-issues-page">

@include('partials.sidebarDivision')

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <div>
                <h1>Escalated Issues</h1>
                <p>Monitor all escalated complaints requiring higher-level attention</p>
                <div class="alert alert-info mt-2">
                    <strong>Your Location:</strong>
                    @php
                        $user = auth()->user();
                        if ($user->division) {
                            $locationName = $user->division->name;
                            $parentLocation = $user->dpmg->name ?? 'Postal Department';
                        } elseif ($user->location) {
                            $locationName = $user->location->name;
                            $parentLocation = $user->division->name ?? $user->dpmg->name ?? 'Postal Department';
                        } else {
                            $locationName = 'Main Branch';
                            $parentLocation = 'Postal Department';
                        }
                        $roleDisplay = ucfirst(str_replace('_', ' ', $user->role));
                    @endphp
                    {{ $parentLocation }} / {{ $locationName }} / {{ $roleDisplay }}
                </div>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>
{{-- 
    <!-- Stats Row -->
    <div class="stats-row" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px;">
        <div class="stat-card">
            <div>
                <div class="stat-number" id="totalEscalated">0</div>
                <div class="stat-label">Total Escalated</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="highPriority">0</div>
                <div class="stat-label">High Priority</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="pendingResolution">0</div>
                <div class="stat-label">Pending Resolution</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="escalatedToday">0</div>
                <div class="stat-label">Escalated Today</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
    </div>
 --}}
    <!-- Filter Section -->
    <div class="filter-section">
        <h5 style="margin-bottom: 20px; color: #2d3748; font-weight: 700;">Filter Escalated Issues</h5>
        <div class="filter-row">
            <div class="form-group">
                <label for="priorityFilter">Priority</label>
                <select id="priorityFilter" onchange="applyFilters()">
                    <option value="">All Priorities</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
            <div class="form-group">
                <label for="escalatedToFilter">Escalated To</label>
                <select id="escalatedToFilter" onchange="applyFilters()">
                    <option value="">All Destinations</option>
                    <option value="IT Division">IT Division</option>
                    <option value="Help Desk">Help Desk</option>
                    <option value="Accounts">Accounts</option>
                    <option value="DPMG Office">DPMG Office</option>
                </select>
            </div>
            <div class="form-group">
                <label for="dateFilterEsc">Date from</label>
                <input type="date" id="dateFilterEsc" onchange="applyFilters()">
            </div>
            <div class="form-group">
                <label>&nbsp;</label>
                <button class="btn btn-primary" onclick="resetFilters()">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Escalation Cards -->
    <div id="escalationContainer">
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <div class="empty-title">No Escalated Issues</div>
            <div class="empty-text">There are no escalated complaints at the moment.</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.getElementById('menuToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar')?.classList.toggle('active');
    });

    let allEscalations = [];

    document.addEventListener('DOMContentLoaded', function() {
        loadEscalatedIssues();
    });

    function loadEscalatedIssues() {
        console.log('=== LOADING ESCALATED ISSUES ===');
        
        // Show loading state
        document.getElementById('escalationContainer').innerHTML = `
            <div class="empty-state">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="empty-title mt-3">Loading Escalated Issues...</div>
            </div>
        `;
        
        // Try multiple endpoints
        fetch('/complaints/escalated', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Escalated issues data:', data);
            // Check if data is array or has data property
            const escalations = Array.isArray(data) ? data : (data.data || []);
            allEscalations = escalations;
            renderEscalations(escalations);
            updateStats(escalations);
        })
        .catch(error => {
            console.error('Error loading from /complaints/escalated:', error);
            // Try alternative endpoint
            fetch('/api/escalated-issues', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const escalations = Array.isArray(data) ? data : (data.data || []);
                allEscalations = escalations;
                renderEscalations(escalations);
                updateStats(escalations);
            })
            .catch(err => {
                console.error('Error:', err);
                document.getElementById('escalationContainer').innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="empty-title">Error Loading Issues</div>
                        <div class="empty-text">${error.message}</div>
                        <button class="btn btn-primary mt-3" onclick="loadEscalatedIssues()">Retry</button>
                    </div>
                `;
            });
        });
    }

    function renderEscalations(escalations) {
        const container = document.getElementById('escalationContainer');

        if (!escalations || escalations.length === 0) {
            container.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><div class="empty-title">No Escalated Issues</div><div class="empty-text">There are no escalated complaints at the moment.</div></div>`;
            return;
        }

        container.innerHTML = `<div class="escalation-grid"></div>`;
        const grid = container.querySelector('.escalation-grid');

        escalations.forEach(issue => {
            // Parse escalation history
            let escalationHistory = [];
            try {
                if (issue.escalation_history) {
                    escalationHistory = typeof issue.escalation_history === 'string' 
                        ? JSON.parse(issue.escalation_history) 
                        : issue.escalation_history;
                }
            } catch (e) {}

            const priorityClass = issue.priority === 'High' ? 'priority-high' : (issue.priority === 'Medium' ? 'priority-medium' : 'priority-low');
            const isResolved = issue.status === 'resolved' || (issue.resolution_notes && issue.resolution_notes !== null);
            const escalatedTo = issue.routed_to || issue.current_division || issue.escalated_to || 'Pending';
            const escalationLevel = issue.current_escalation_level || issue.escalation_level || 1;

            const card = document.createElement('div');
            card.className = 'escalation-card';
            card.innerHTML = `
                <div class="card-header">
                    <div class="ticket-id">${issue.ticket_id || issue.complaint_id || 'N/A'}</div>
                    <div>
                        <span class="escalation-badge">ESCALATED</span>
                        <span class="escalation-level">Level ${escalationLevel}</span>
                    </div>
                </div>
                <div class="escalation-details">
                    <div class="detail-row">
                        <span class="detail-label">Priority:</span>
                        <span class="detail-value ${priorityClass}">● ${issue.priority || 'Medium'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">${isResolved ? 'RESOLVED' : (issue.status || 'Escalated').replace('_', ' ')}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Escalated To:</span>
                        <span class="detail-value">${escalatedTo}</span>
                    </div>
                </div>
                <div class="escalation-content">
                    <p><strong>Service:</strong> ${issue.service || 'N/A'}</p>
                    <p><strong>Category:</strong> ${issue.category || 'N/A'}</p>
                    <p><strong>Sender:</strong> ${issue.sender_division || issue.sender_location || issue.sender || 'Unknown'}</p>
                    <p><strong>Escalation Reason:</strong> ${issue.reason || issue.escalation_reason || 'No reason provided'}</p>
                    <p><strong>Description:</strong></p>
                    <p class="description-text">${(issue.description || 'No description').substring(0, 120)}${(issue.description || '').length > 120 ? '...' : ''}</p>
                </div>
                ${escalationHistory.length > 0 ? `
                    <div class="escalation-timeline">
                        <strong>Escalation History (${escalationHistory.length})</strong>
                        ${escalationHistory.slice().reverse().map(esc => `
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-text">
                                    <strong>${esc.escalated_by || esc.by || 'System'}</strong> escalated to <strong>${esc.escalated_to || esc.to || 'Unknown'}</strong>
                                    <br><small>${formatDate(esc.escalated_at || esc.date)} - ${esc.reason || 'No reason provided'}</small>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                ` : ''}
                ${issue.resolution_notes ? `
                    <div class="resolution-notes">
                        <strong><i class="bi bi-check-circle"></i> Resolution Notes:</strong>
                        <p>${issue.resolution_notes}</p>
                    </div>
                ` : ''}
                <div class="action-buttons">
                    <a href="/complaints/${issue.ticket_id || issue.complaint_id || issue.id}" class="btn-view">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                    ${!isResolved ? `
                        <button class="btn-escalate" onclick="escalateFurther('${issue.ticket_id || issue.complaint_id || issue.id}')">
                            <i class="bi bi-arrow-up-circle"></i> Escalate Further
                        </button>
                        <button class="btn-resolve" onclick="markAsResolved('${issue.ticket_id || issue.complaint_id || issue.id}')">
                            <i class="bi bi-check-circle"></i> Resolve
                        </button>
                    ` : `
                        <button class="btn-resolve disabled" disabled>
                            <i class="bi bi-check-circle"></i> Resolved
                        </button>
                    `}
                </div>
            `;
            grid.appendChild(card);
        });
    }

    function updateStats(escalations) {
        const total = escalations.length;
        const high = escalations.filter(e => e.priority === 'High').length;
        const pending = escalations.filter(e => e.status !== 'resolved' && e.status !== 'closed').length;
        const today = escalations.filter(e => {
            const date = new Date(e.submitted_at || e.created_at || e.escalated_at);
            const todayDate = new Date();
            return date.toDateString() === todayDate.toDateString();
        }).length;
        
        const totalEl = document.getElementById('totalEscalated');
        const highEl = document.getElementById('highPriority');
        const pendingEl = document.getElementById('pendingResolution');
        const todayEl = document.getElementById('escalatedToday');
        
        if (totalEl) totalEl.textContent = total;
        if (highEl) highEl.textContent = high;
        if (pendingEl) pendingEl.textContent = pending;
        if (todayEl) todayEl.textContent = today;
    }

    function applyFilters() {
        const priority = document.getElementById('priorityFilter').value;
        const escalatedTo = document.getElementById('escalatedToFilter').value;
        const dateFrom = document.getElementById('dateFilterEsc').value;

        let filtered = [...allEscalations];

        if (priority) {
            filtered = filtered.filter(e => e.priority === priority);
        }

        if (escalatedTo) {
            filtered = filtered.filter(e => (e.routed_to === escalatedTo) || (e.current_division === escalatedTo) || (e.escalated_to === escalatedTo));
        }

        if (dateFrom) {
            filtered = filtered.filter(e => {
                const date = new Date(e.submitted_at || e.created_at || e.escalated_at);
                return date >= new Date(dateFrom);
            });
        }

        renderEscalations(filtered);
    }

    function resetFilters() {
        document.getElementById('priorityFilter').value = '';
        document.getElementById('escalatedToFilter').value = '';
        document.getElementById('dateFilterEsc').value = '';
        renderEscalations(allEscalations);
    }

    function markAsResolved(ticketId) {
        const resolutionNotes = prompt('Please enter resolution notes for this escalated issue:');
        
        if (!resolutionNotes || resolutionNotes.trim() === '') {
            alert('Resolution notes are required to mark as resolved.');
            return;
        }
        
        if (confirm(`Mark this escalated issue as resolved?\n\nResolution Notes: ${resolutionNotes}`)) {
            fetch(`/complaints/${ticketId}/division-status`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: 'resolved',
                    resolution_notes: resolutionNotes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Issue marked as resolved!\n\nResolution notes saved.');
                    loadEscalatedIssues();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update issue: ' + error.message);
            });
        }
    }

    function escalateFurther(ticketId) {
        const escalateTo = prompt('Enter department/office to escalate this issue to:', 'IT Division');
        
        if (!escalateTo || escalateTo.trim() === '') {
            alert('Escalation cancelled - destination is required.');
            return;
        }
        
        const reason = prompt('Please provide a reason for escalation:');
        
        if (!reason || reason.trim() === '') {
            alert('Escalation cancelled - reason is required.');
            return;
        }

        if (confirm(`Escalate this issue to: ${escalateTo}\nReason: ${reason}\n\nContinue?`)) {
            fetch('/complaints/escalate', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    ticket_id: ticketId,
                    escalate_to: escalateTo,
                    reason: reason.trim()
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Issue escalated successfully to Level ${data.escalation_level || '?'}!\n\n${data.message}`);
                    loadEscalatedIssues();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to escalate issue: ' + error.message);
            });
        }
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        try {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch {
            return dateString;
        }
    }
</script>

<style>
    .escalation-content {
        padding: 0 0 10px 0;
    }
    .escalation-content p {
        margin-bottom: 8px;
        font-size: 13px;
    }
    .description-text {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        font-size: 12px;
        color: #4a5568;
        margin-top: 5px;
    }
    .escalation-level {
        background: #6c757d;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        margin-left: 8px;
    }
    .resolution-notes {
        background: #d1fae5;
        padding: 10px;
        margin: 10px 0;
        border-radius: 8px;
    }
    .resolution-notes p {
        margin: 5px 0 0 0;
        font-size: 12px;
    }
    .btn-resolve.disabled {
        background: #d1fae5;
        color: #065f46;
        cursor: default;
        opacity: 0.7;
    }
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    .btn-primary {
        background: #991b1b;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        cursor: pointer;
    }
    .btn-primary:hover {
        background: #7f1d1d;
    }
    @media (max-width: 768px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

</body>
</html>