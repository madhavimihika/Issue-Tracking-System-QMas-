<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Escalated Issues | PMG Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
</head>
<body class="escalated-issues-page">

@include('partials.sidebarPmg')

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <div>
                <h1>Escalated Issues - System Wide</h1>
                <p>PMG Full Access: Monitor ALL escalated complaints requiring higher-level attention</p>
                <div class="alert alert-info mt-2">
                    <i class="bi bi-eye-fill"></i>
                    <strong>PMG Access:</strong> You are viewing ALL escalated issues from the entire postal system.
                </div>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div>
                <div class="stat-number" id="totalEscalated">0</div>
                <div class="stat-label">Total Escalated</div>
            </div>
            <div class="stat-icon bg-danger">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="highPriority">0</div>
                <div class="stat-label">High Priority</div>
            </div>
            <div class="stat-icon bg-warning">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="pendingResolution">0</div>
                <div class="stat-label">Pending Resolution</div>
            </div>
            <div class="stat-icon bg-info">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="escalatedToday">0</div>
                <div class="stat-label">Escalated Today</div>
            </div>
            <div class="stat-icon bg-primary">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
    </div>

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
                    <option value="PMG Office">PMG Office</option>
                </select>
            </div>
            <div class="form-group">
                <label for="escalatedFromFilter">Escalated From</label>
                <select id="escalatedFromFilter" onchange="applyFilters()">
                    <option value="">All Sources</option>
                    <option value="Sub Post Office">Sub Post Office</option>
                    <option value="Main Post Office">Main Post Office</option>
                    <option value="DS Division">DS Division</option>
                    <option value="DPMG Office">DPMG Office</option>
                    <option value="IT Division">IT Division</option>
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
        console.log('=== LOADING ALL ESCALATED ISSUES FOR PMG ===');
        
        // Show loading state
        document.getElementById('escalationContainer').innerHTML = `
            <div class="empty-state">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="empty-title mt-3">Loading all escalated issues from system...</div>
            </div>
        `;
        
        // Fetch all escalated issues from API
        fetch('/pmg/api/escalated', {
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
            const escalations = data.complaints || (Array.isArray(data) ? data : []);
            allEscalations = escalations;
            renderEscalations(escalations);
            updateStats(escalations);
        })
        .catch(error => {
            console.error('Error loading escalated issues:', error);
            document.getElementById('escalationContainer').innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="empty-title">Error Loading Issues</div>
                    <div class="empty-text">${error.message}</div>
                    <button class="btn btn-primary mt-3" onclick="loadEscalatedIssues()">Retry</button>
                </div>
            `;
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
            const escalationLevel = issue.escalation_level || 1;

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
                    <div class="detail-row">
                        <span class="detail-label">Escalated From:</span>
                        <span class="detail-value">${issue.sender || issue.sender_location || 'Unknown'}</span>
                    </div>
                </div>
                <div class="escalation-content">
                    <p><strong>Service:</strong> ${issue.service || 'N/A'}</p>
                    <p><strong>Category:</strong> ${issue.category || 'N/A'}</p>
                    <p><strong>Sender Office:</strong> ${issue.sender || issue.sender_location || 'Unknown'}</p>
                    <p><strong>Sender Division:</strong> ${issue.sender_division || 'N/A'}</p>
                    <p><strong>Escalation Reason:</strong> ${issue.escalation_reason || issue.reason || 'No reason provided'}</p>
                    <p><strong>Response Deadline:</strong> ${issue.response_deadline ? formatDate(issue.response_deadline) : 'N/A'}</p>
                    <p><strong>Description:</strong></p>
                    <p class="description-text">${(issue.description || 'No description').substring(0, 150)}${(issue.description || '').length > 150 ? '...' : ''}</p>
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
                    <a href="/complaints/${issue.id || issue.ticket_id}" class="btn-view">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                    ${!isResolved ? `
                        <button class="btn-resolve" onclick="markAsResolved('${issue.ticket_id || issue.complaint_id || issue.id}')">
                            <i class="bi bi-check-circle"></i> Mark as Resolved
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
        
        document.getElementById('totalEscalated').textContent = total;
        document.getElementById('highPriority').textContent = high;
        document.getElementById('pendingResolution').textContent = pending;
        document.getElementById('escalatedToday').textContent = today;
    }

    function applyFilters() {
        const priority = document.getElementById('priorityFilter').value;
        const escalatedTo = document.getElementById('escalatedToFilter').value;
        const escalatedFrom = document.getElementById('escalatedFromFilter').value;
        const dateFrom = document.getElementById('dateFilterEsc').value;

        let filtered = [...allEscalations];

        if (priority) {
            filtered = filtered.filter(e => e.priority === priority);
        }

        if (escalatedTo) {
            filtered = filtered.filter(e => (e.routed_to === escalatedTo) || (e.current_division === escalatedTo) || (e.escalated_to === escalatedTo));
        }

        if (escalatedFrom) {
            filtered = filtered.filter(e => (e.sender === escalatedFrom) || (e.sender_location === escalatedFrom));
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
        document.getElementById('escalatedFromFilter').value = '';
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
    .escalation-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }
    
    .escalation-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 4px solid #dc2626;
    }
    
    .escalation-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .card-header {
        background: #fef2f2;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #fee2e2;
    }
    
    .ticket-id {
        font-weight: 700;
        color: #991b1b;
        font-family: monospace;
        font-size: 14px;
    }
    
    .escalation-badge {
        background: #dc2626;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .escalation-level {
        background: #6c757d;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        margin-left: 8px;
    }
    
    .escalation-details {
        background: #f8fafc;
        padding: 12px 20px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }
    
    .detail-label {
        color: #64748b;
        font-weight: 500;
    }
    
    .detail-value {
        font-weight: 600;
        color: #1e293b;
    }
    
    .priority-high { color: #dc2626; }
    .priority-medium { color: #f59e0b; }
    .priority-low { color: #10b981; }
    
    .escalation-content {
        padding: 15px 20px;
    }
    
    .escalation-content p {
        margin-bottom: 10px;
        font-size: 13px;
    }
    
    .description-text {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        font-size: 12px;
        color: #4a5568;
        margin-top: 5px;
        line-height: 1.5;
    }
    
    .escalation-timeline {
        background: #f8fafc;
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .escalation-timeline strong {
        display: block;
        margin-bottom: 12px;
        color: #1e293b;
        font-size: 13px;
    }
    
    .timeline-item {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 12px;
    }
    
    .timeline-dot {
        width: 8px;
        height: 8px;
        background: #dc2626;
        border-radius: 50%;
        margin-top: 4px;
        flex-shrink: 0;
    }
    
    .timeline-text {
        color: #475569;
    }
    
    .timeline-text strong {
        display: inline;
        margin: 0;
        color: #1e293b;
    }
    
    .resolution-notes {
        background: #d1fae5;
        padding: 12px 15px;
        margin: 10px 15px;
        border-radius: 10px;
    }
    
    .resolution-notes strong {
        color: #065f46;
        font-size: 12px;
    }
    
    .resolution-notes p {
        margin: 5px 0 0 0;
        font-size: 12px;
        color: #065f46;
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        padding: 15px 20px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }
    
    .btn-view, .btn-escalate, .btn-resolve {
        flex: 1;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-view {
        background: #e2e8f0;
        color: #334155;
    }
    
    .btn-view:hover {
        background: #cbd5e1;
    }
    
    .btn-escalate {
        background: #fef3c7;
        color: #92400e;
    }
    
    .btn-escalate:hover {
        background: #fde68a;
    }
    
    .btn-resolve {
        background: #d1fae5;
        color: #065f46;
    }
    
    .btn-resolve:hover {
        background: #a7f3d0;
    }
    
    .btn-resolve.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }
    
    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
    
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 20px 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        align-items: end;
    }
    
    .filter-section .form-group {
        display: flex;
        flex-direction: column;
    }
    
    .filter-section label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 5px;
    }
    
    .filter-section select, .filter-section input {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .btn-primary {
        background: #991b1b;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        font-weight: 600;
        width: 100%;
    }
    
    .btn-primary:hover {
        background: #7f1d1d;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 16px;
    }
    
    .empty-icon {
        font-size: 64px;
        color: #cbd5e0;
        margin-bottom: 15px;
    }
    
    .empty-title {
        font-size: 20px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 10px;
    }
    
    .empty-text {
        color: #718096;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .escalation-grid {
            grid-template-columns: 1fr;
        }
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .filter-row {
            grid-template-columns: 1fr;
        }
        .escalation-details {
            grid-template-columns: 1fr;
        }
    }
</style>

</body>
</html>