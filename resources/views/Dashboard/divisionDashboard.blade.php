<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Division Dashboard | Issue Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/divisionDashboard.css') }}"> 
</head>
<body>

@include('partials.sidebarDivision')

<div class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-speedometer2"></i>
            </div>
            <div>
                @php
                    $user = auth()->user();
                    $role = $user->role;
                    
                    if ($role === 'pmg') {
                        $dashboardTitle = 'PMG Dashboard';
                        $roleDisplay = 'Post Master General';
                    } elseif ($role === 'dpmg') {
                        $dashboardTitle = 'DPMG Dashboard';
                        $roleDisplay = 'Deputy Post Master General';
                    } elseif ($role === 'division_it') {
                        $dashboardTitle = 'IT Division Dashboard';
                        $roleDisplay = 'IT Division';
                    } elseif ($role === 'division_helpdesk') {
                        $dashboardTitle = 'IT Division Dashboard';
                        $roleDisplay = 'IT Division';
                    } elseif ($role === 'division_accounts') {
                        $dashboardTitle = 'IT Division Dashboard';
                        $roleDisplay = 'IT Division';
                    } elseif ($role === 'division_hr') {
                        $dashboardTitle = 'HR Division Dashboard';
                        $roleDisplay = 'IT Division';
                    } else {
                        $dashboardTitle = 'Division Dashboard';
                        $roleDisplay = ucfirst(str_replace('_', ' ', $role));
                    }
                    
                    // Get location info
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
                @endphp
                
                <h1>{{ $dashboardTitle }}</h1>
                <p>Welcome back, {{ $user->first_name ?? $user->name }}. Manage issues and track progress from one place.</p>
                <div class="alert alert-info mt-2">
                    <strong>Your Location:</strong>
                    {{ $parentLocation }} / {{ $locationName }} / {{ $roleDisplay }}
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
                <div class="stat-number" id="statAssigned">0</div>
                <div class="stat-label">Assigned Issues</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="statInProgress">0</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-arrow-repeat"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="statResolved">0</div>
                <div class="stat-label">Resolved Today</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-number" id="statEscalated">0</div>
                <div class="stat-label">Escalated Issues</div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('division.report.issue') }}" class="btn-action btn-primary-custom">
            <i class="bi bi-plus-circle"></i> Report New Issue
        </a>
        <button class="btn-action btn-outline-custom" onclick="window.location.reload()">
            <i class="bi bi-arrow-repeat"></i> Refresh
        </button>
        <button class="btn-action btn-outline-custom" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Report
        </button>
        <button class="btn-action btn-outline-custom" onclick="alert('📧 support@postal.gov.lk | 📞 0112 345 678')">
            <i class="bi bi-headset"></i> Support
        </button>
    </div>

    <!-- Recent Issues Table -->
    <div class="table-card">
        <div class="table-header">
            <div>
                <h5><i class="bi bi-list-check me-2"></i>Recent Issues</h5>
                <p>Issues assigned to your division are shown below</p>
            </div>
            <div class="table-filters">
                <select id="divisionFilter">
                    <option value="">All Divisions</option>
                    <option value="IT Division">IT Division</option>
                    <option value="Help Desk">Help Desk</option>
                    <option value="Accounts">Accounts</option>
                </select>
                <select id="priorityFilter">
                    <option value="">All Priorities</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Division/Sender</th>
                        <th>Service</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="complaintsTableBody">
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <div class="spinner-border text-danger"></div>
                            <p class="mt-2">Loading complaints...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="table-footer">
            <div class="pagination-info">
                <i class="bi bi-files me-1"></i> Page <span id="currentPage">1</span> of <span id="lastPage">1</span>
            </div>
            <ul id="paginationControls" class="pagination"></ul>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Update Issue Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ticket ID</label>
                        <input type="text" class="form-control" id="ticketId" readonly style="background:#f8f9fa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Status</label>
                        <input type="text" class="form-control" id="currentStatus" readonly style="background:#f8f9fa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">New Status</label>
                        <select class="form-select" id="newStatus" required>
                            <option value="">Select Status</option>
                            <option value="in_progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                            <option value="escalated">Escalate</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Resolution Notes</label>
                        <textarea class="form-control" id="resolutionNotes" rows="3" placeholder="Describe the resolution..."></textarea>
                    </div>
                    <div class="mb-3" id="escalateDivision" style="display: none;">
                        <label class="form-label fw-bold">Escalate to Division</label>
                        <select class="form-select" id="escalateTo">
                            <option value="">Select Division</option>
                            <option value="IT Division">IT Division</option>
                            <option value="Help Desk">Help Desk</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Facilities">Facilities</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitUpdate()">Update Issue</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.getElementById('menuToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar')?.classList.toggle('active');
    });

    let currentPage = 1;
    const itemsPerPage = 10;
    let allComplaints = [];

    document.addEventListener('DOMContentLoaded', function() {
        loadComplaints();
        document.getElementById('divisionFilter')?.addEventListener('change', filterTable);
        document.getElementById('priorityFilter')?.addEventListener('change', filterTable);
    });

    function loadComplaints(page = 1) {
        currentPage = page;
        const tbody = document.getElementById('complaintsTableBody');
        if (tbody) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-danger"></div><p class="mt-2">Loading complaints...</p></td></tr>`;
        }

        fetch(`/division-complaints?page=${page}&per_page=${itemsPerPage}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(res => res.ok ? res.json() : Promise.reject('HTTP ' + res.status))
        .then(result => {
            allComplaints = result.data || [];
            displayComplaints(allComplaints);
            updateStats(allComplaints);
            renderPagination(result);
        })
        .catch(error => {
            console.error(error);
            if (tbody) tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-danger">Error loading complaints. <button class="btn btn-link text-danger" onclick="loadComplaints()">Retry</button></td></tr>`;
        });
    }

    function displayComplaints(complaints) {
        const tbody = document.getElementById('complaintsTableBody');
        if (!tbody) return;
        
        if (!complaints?.length) {
            tbody.innerHTML = `<td><td colspan="9" class="text-center py-4"><i class="bi bi-inbox" style="font-size: 48px; color: #cbd5e0;"></i><p class="mt-2 text-muted">No complaints found</p></td></tr>`;
            return;
        }
        
        tbody.innerHTML = complaints.map(complaint => {
            const statusMap = {
                'in_progress': 'In Progress',
                'resolved': 'Resolved',
                'escalated': 'Escalated'
            };
            const statusClass = `status-${complaint.status || 'assigned'}`;
            const priorityClass = `priority-${(complaint.priority || 'medium').toLowerCase()}`;
            const isResolved = complaint.status === 'resolved';
            
            return `
                <tr>
                    <td><strong class="text-danger">${complaint.ticket_id || complaint.complaint_id}</strong></td>
                    <td>${complaint.sender_division || complaint.sender_location || 'Unknown'}</td>
                    <td>${complaint.service || 'N/A'}</td>
                    <td>${complaint.category || 'N/A'}</td>
                    <td>${(complaint.description || '').substring(0, 40)}${(complaint.description || '').length > 40 ? '...' : ''}</td>
                    <td><span class="priority-dot ${priorityClass}"></span> ${complaint.priority || 'Medium'}</td>
                    <td><span class="status-badge ${statusClass}">${statusMap[complaint.status] || 'Assigned'}</span></td>
                    <td>${complaint.submitted_at ? new Date(complaint.submitted_at).toLocaleDateString() : 'N/A'}</td>
                    <td>
                        ${!isResolved ? `
                            <button class="btn-update" onclick="updateStatus('${complaint.ticket_id}')"><i class="bi bi-pencil"></i> Update</button>
                            <button class="btn-escalate" onclick="escalateIssue('${complaint.ticket_id}')"><i class="bi bi-arrow-up-circle"></i> Escalate</button>
                        ` : `
                            <button class="btn-view" onclick="viewDetails('${complaint.ticket_id}')"><i class="bi bi-eye"></i> View</button>
                        `}
                    </td>
                </tr>
            `;
        }).join('');
    }

    function updateStats(complaints) {
        const today = new Date().toDateString();
        document.getElementById('statAssigned').textContent = complaints.length;
        document.getElementById('statInProgress').textContent = complaints.filter(c => c.status === 'in_progress').length;
        document.getElementById('statResolved').textContent = complaints.filter(c => c.status === 'resolved' && new Date(c.submitted_at).toDateString() === today).length;
        document.getElementById('statEscalated').textContent = complaints.filter(c => c.status === 'escalated').length;
    }

    function renderPagination(pageData) {
        const current = pageData.current_page || 1;
        const last = pageData.last_page || 1;
        document.getElementById('currentPage').textContent = current;
        document.getElementById('lastPage').textContent = last;
        
        const pagination = document.getElementById('paginationControls');
        if (!pagination) return;
        pagination.innerHTML = '';
        
        const createItem = (page, label, isDisabled = false, isActive = false) => {
            const li = document.createElement('li');
            li.className = `page-item ${isDisabled ? 'disabled' : ''} ${isActive ? 'active' : ''}`;
            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = label;
            if (!isDisabled) a.onclick = (e) => { e.preventDefault(); loadComplaints(page); };
            li.appendChild(a);
            return li;
        };
        
        pagination.appendChild(createItem(current - 1, '« Previous', current === 1));
        
        for (let page = Math.max(1, current - 2); page <= Math.min(last, current + 2); page++) {
            pagination.appendChild(createItem(page, page, false, page === current));
        }
        
        pagination.appendChild(createItem(current + 1, 'Next »', current === last));
    }

    function filterTable() {
        const division = document.getElementById('divisionFilter')?.value || '';
        const priority = document.getElementById('priorityFilter')?.value || '';
        
        let filtered = [...allComplaints];
        if (division) filtered = filtered.filter(c => (c.sender_division || '').includes(division));
        if (priority) filtered = filtered.filter(c => c.priority === priority);
        displayComplaints(filtered);
    }

    function updateStatus(ticketId) {
        const complaint = allComplaints.find(c => c.ticket_id === ticketId);
        if (complaint) document.getElementById('currentStatus').value = complaint.status || 'assigned';
        document.getElementById('ticketId').value = ticketId;
        document.getElementById('newStatus').value = '';
        document.getElementById('resolutionNotes').value = '';
        document.getElementById('escalateDivision').style.display = 'none';
        new bootstrap.Modal(document.getElementById('updateModal')).show();
    }

    function escalateIssue(ticketId) {
        const complaint = allComplaints.find(c => c.ticket_id === ticketId);
        if (complaint) document.getElementById('currentStatus').value = complaint.status || 'assigned';
        document.getElementById('ticketId').value = ticketId;
        document.getElementById('newStatus').value = 'escalated';
        document.getElementById('escalateDivision').style.display = 'block';
        new bootstrap.Modal(document.getElementById('updateModal')).show();
    }

    document.getElementById('newStatus')?.addEventListener('change', function() {
        document.getElementById('escalateDivision').style.display = this.value === 'escalated' ? 'block' : 'none';
    });

    function submitUpdate() {
        const ticketId = document.getElementById('ticketId').value;
        const newStatus = document.getElementById('newStatus').value;
        const notes = document.getElementById('resolutionNotes').value;
        const escalateTo = document.getElementById('escalateTo').value;

        if (!newStatus) return alert('⚠️ Please select a status');
        if (newStatus === 'escalated' && !escalateTo) return alert('⚠️ Please select a division to escalate to');

        const body = { status: newStatus, resolution_notes: notes };
        if (newStatus === 'escalated') body.escalate_to = escalateTo;

        fetch(`/complaints/${ticketId}/division-status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(body)
        })
        .then(res => res.ok ? res.json() : Promise.reject())
        .then(data => {
            if (data.success) {
                alert('✅ Status updated successfully!');
                bootstrap.Modal.getInstance(document.getElementById('updateModal')).hide();
                loadComplaints(currentPage);
            } else alert('Error: ' + (data.message || 'Unknown error'));
        })
        .catch(() => alert('Failed to update status'));
    }

    function viewDetails(ticketId) {
        fetch(`/complaints/${ticketId}/details`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            let msg = `📋 TICKET DETAILS\n\n`;
            msg += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
            msg += `Ticket ID: ${data.ticket_id}\n`;
            msg += `Service: ${data.service}\n`;
            msg += `Category: ${data.category}\n`;
            msg += `Description: ${data.description}\n`;
            msg += `Status: ${data.status}\n`;
            msg += `Priority: ${data.priority}\n`;
            msg += `From: ${data.sender_location || 'Unknown'}\n`;
            msg += `Date: ${data.submitted_at ? new Date(data.submitted_at).toLocaleString() : 'N/A'}\n`;
            msg += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
            
            if (data.escalation_history?.length) {
                msg += `\n📈 ESCALATION HISTORY\n`;
                msg += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                data.escalation_history.forEach(e => msg += `• ${e.date}: ${e.action || 'Escalated'} to ${e.to}\n`);
            }
            if (data.resolution_notes) {
                msg += `\n✅ RESOLUTION NOTES\n`;
                msg += `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n`;
                msg += `${data.resolution_notes}\n`;
            }
            alert(msg);
        })
        .catch(() => alert('Could not load details'));
    }
</script>
</body>
</html>