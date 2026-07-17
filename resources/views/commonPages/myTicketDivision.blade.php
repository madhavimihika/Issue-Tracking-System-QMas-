<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assigned Tickets | Division Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInone.css') }}">
    <style>
        /* Add these styles to match myReport */
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .report-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .report-card.pending { border-left-color: #ffc107; }
        .report-card.submitted { border-left-color: #6c757d; }
        .report-card.in-progress { border-left-color: #0dcaf0; }
        .report-card.resolved { border-left-color: #198754; }
        .report-card.escalated { border-left-color: #dc3545; }

        .report-id {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .report-description {
            color: #4a5568;
            font-size: 14px;
            line-height: 1.6;
            margin: 15px 0;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 3px solid #4361ee;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            border-bottom: 1px dashed #e9ecef;
            padding: 8px 0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #6c757d;
        }

        .info-value {
            color: #2c3e50;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .badge-pending, .badge-submitted {
            background-color: #ffc10720;
            color: #ffc107;
            border: 1px solid #ffc10740;
        }
        
        .badge-in-progress {
            background-color: #0dcaf020;
            color: #0dcaf0;
            border: 1px solid #0dcaf040;
        }
        
        .badge-resolved {
            background-color: #19875420;
            color: #198754;
            border: 1px solid #19875440;
        }
        
        .badge-escalated {
            background-color: #dc354520;
            color: #dc3545;
            border: 1px solid #dc354540;
        }
        
        .priority-tag {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            margin-left: 5px;
            display: inline-block;
        }
        
        .priority-high {
            background-color: #dc354520;
            color: #dc3545;
            border: 1px solid #dc354540;
        }
        
        .priority-medium {
            background-color: #ffc10720;
            color: #ffc107;
            border: 1px solid #ffc10740;
        }
        
        .priority-low {
            background-color: #19875420;
            color: #198754;
            border: 1px solid #19875440;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 30px 0;
        }
        
        .empty-icon {
            font-size: 48px;
            color: #dee2e6;
            margin-bottom: 20px;
        }

        .search-filter-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: 20px 0;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .search-box input {
            padding-left: 35px;
            height: 45px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            width: 100%;
        }
    </style>
</head>
<body>
    @include('partials.sidebarDivision')
    
    <div class="main-content">
        <!-- Page Header - Same as Division Dashboard -->
<div class="page-header">
    <div class="header-content">
        <div class="header-icon">
            <i class="bi bi-file-text"></i>
        </div>
        <div>
            <h1>Assigned Ticket</h1>
            <p>Manage and resolve assigned issues efficiently.</p>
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
        
        <div class="search-filter-bar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Search tickets by ID, description, or category...">
            </div>
            <select class="form-select filter-dropdown" id="statusFilter" style="max-width: 200px;">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="submitted">Submitted</option>
                <option value="in-progress">In Progress</option>
                <option value="resolved">Resolved</option>
                <option value="escalated">Escalated</option>
            </select>
            <button class="btn btn-outline-primary" id="clearFilters">
                <i class="bi bi-x-circle"></i> Clear Filters
            </button>
        </div>

        <div class="empty-state" id="emptyState" style="display: none;">
            <div class="empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <h3>No Tickets Found</h3>
            <p>There are currently no complaints assigned to your division.</p>
        </div>

        <div class="report-grid" id="reportsGrid"></div>
        
        <div class="pagination-container" id="paginationContainer" style="display: none;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="page-info" id="pageInfo">
                    Showing 0 of 0 tickets
                </div>
                <nav>
                    <ul class="pagination mb-0" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Complaint Details Modal -->
    <div class="modal fade" id="complaintModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">Complaint Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <!-- Content will be loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateStatusBtn">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Update Ticket Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="currentTicketId">
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">New Status</label>
                        <select class="form-select" id="statusSelect">
                            <option value="in-progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                            <option value="escalated">Escalate</option>
                        </select>
                    </div>
                    <div class="mb-3" id="escalationField" style="display: none;">
                        <label for="escalateTo" class="form-label">Escalate To</label>
                        <select class="form-select" id="escalateTo">
                            <option value="IT Division">IT Division</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Help Desk">Help Desk</option>
                            <option value="Facilities">Facilities</option>
                            <option value="Management">Management</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="resolutionNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="resolutionNotes" rows="3" placeholder="Add any notes about this update..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitStatusUpdate()">Update</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Load complaints on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadComplaints();
            
            document.getElementById('searchInput').addEventListener('input', filterComplaints);
            document.getElementById('statusFilter').addEventListener('change', filterComplaints);
            document.getElementById('clearFilters').addEventListener('click', function() {
                document.getElementById('searchInput').value = '';
                document.getElementById('statusFilter').value = 'all';
                filterComplaints();
            });

            // Show/hide escalation field based on status selection
            document.getElementById('statusSelect').addEventListener('change', function() {
                document.getElementById('escalationField').style.display = 
                    this.value === 'escalated' ? 'block' : 'none';
            });
        });

        function loadComplaints() {
            const reportsGrid = document.getElementById('reportsGrid');
            const emptyState = document.getElementById('emptyState');
            
            reportsGrid.innerHTML = `
                <div class="text-center py-5" style="grid-column: 1/-1;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading tickets...</p>
                </div>
            `;
            emptyState.style.display = 'none';
            
           fetch('/division-complaints', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Failed to load tickets');
                return response.json();
            })
            .then(result => {
                const complaints = Array.isArray(result) ? result : (result.data || []);
                if (complaints.length === 0) {
                    reportsGrid.innerHTML = '';
                    emptyState.style.display = 'block';
                    document.getElementById('paginationContainer').style.display = 'none';
                } else {
                    emptyState.style.display = 'none';
                    renderComplaints(complaints);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                reportsGrid.innerHTML = `
                    <div class="text-center py-5" style="grid-column: 1/-1;">
                        <i class="bi bi-exclamation-triangle" style="font-size: 48px; color: #dc3545;"></i>
                        <h5 class="mt-3">Error Loading Tickets</h5>
                        <p class="text-muted">${error.message}</p>
                        <button class="btn btn-primary mt-3" onclick="loadComplaints()">
                            <i class="bi bi-arrow-repeat"></i> Try Again
                        </button>
                    </div>
                `;
            });
        }

        function renderComplaints(complaints) {
            const reportsGrid = document.getElementById('reportsGrid');
            if (!reportsGrid) return;
            
            reportsGrid.innerHTML = '';
            
            complaints.forEach((complaint) => {
                const complaintId = complaint.ticket_id || complaint.complaint_id || complaint.id || 'N/A';
                const service = complaint.service || complaint.service_name || 'Not specified';
                const category = complaint.category || complaint.category_name || 'Not specified';
                const description = complaint.description || 'No description provided';
                const status = complaint.status || 'pending';
                const priority = complaint.priority || 'medium';
                const submittedAt = complaint.submitted_at || complaint.created_at || complaint.assigned_date;
                const assignedTo = complaint.assigned_to || complaint.assigned_to_name || null;
                const serviceColor = getServiceColor(service);
                
                // Format status for display
                let statusDisplay = status;
                let statusClass = status;
                if (status === 'in_progress' || status === 'in-progress') {
                    statusDisplay = 'In Progress';
                    statusClass = 'in-progress';
                } else if (status === 'pending' || status === 'submitted') {
                    statusDisplay = status === 'submitted' ? 'Submitted' : 'Pending';
                    statusClass = 'pending';
                } else if (status === 'resolved') {
                    statusDisplay = 'Resolved';
                    statusClass = 'resolved';
                } else if (status === 'escalated') {
                    statusDisplay = 'Escalated';
                    statusClass = 'escalated';
                }
                
                const reportCard = document.createElement('div');
                reportCard.className = `report-card ${statusClass}`;
                reportCard.dataset.id = complaintId;
                reportCard.dataset.service = service;
                reportCard.dataset.category = category;
                reportCard.dataset.priority = priority;
                reportCard.dataset.status = statusClass;
                
                // Format location
                const locationParts = [
                    complaint.dpmg || '', 
                    complaint.division || '', 
                    complaint.location || ''
                ].filter(Boolean);
                const locationDisplay = locationParts.length > 0 ? locationParts.join(' / ') : 'N/A';
                
                reportCard.innerHTML = `
                    <div class="report-header">
                        <div>
                            <div class="report-id">${complaintId}</div>
                            <div class="d-flex align-items-center mt-2 flex-wrap">
                                <span class="status-badge badge-${statusClass}">
                                    ${statusDisplay}
                                </span>
                                <span class="priority-tag priority-${priority} ms-2">
                                    ${priority.charAt(0).toUpperCase() + priority.slice(1)} Priority
                                </span>
                            </div>
                        </div>
                        <div class="text-muted small mt-2">
                            <i class="bi bi-clock"></i> ${timeAgo(submittedAt)}
                        </div>
                    </div>
                    
                    <div class="report-info mt-3">
                        <div class="info-row">
                            <span class="info-label">Service:</span>
                            <span class="info-value" style="color: ${serviceColor};">${service}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Category:</span>
                            <span class="info-value">${category}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Location:</span>
                            <span class="info-value">${locationDisplay}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Submitted:</span>
                            <span class="info-value">${formatDate(submittedAt)}</span>
                        </div>
                    </div>
                    
                    <div class="report-description">
                        ${description.length > 150 ? description.substring(0, 150) + '...' : description}
                    </div>
                    
                    <div class="report-footer mt-3 pt-2 border-top">
                        <div class="small text-muted mb-2">
                            ${assignedTo ? `Assigned to: ${assignedTo}` : 'Awaiting assignment'}
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-primary" onclick="viewComplaint('${complaintId}')">
                                <i class="bi bi-eye"></i> View
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="showUpdateModal('${complaintId}')">
                                <i class="bi bi-pencil"></i> Update
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="trackComplaint('${complaintId}')">
                                <i class="bi bi-geo-alt"></i> Track
                            </button>
                        </div>
                    </div>
                `;
                
                reportsGrid.appendChild(reportCard);
            });
            
            const pageInfo = document.getElementById('pageInfo');
            if (pageInfo) {
                pageInfo.textContent = `Showing ${complaints.length} ticket${complaints.length !== 1 ? 's' : ''}`;
            }
            
            if (complaints.length > 6) {
                document.getElementById('paginationContainer').style.display = 'block';
                setupPagination(complaints);
            } else {
                document.getElementById('paginationContainer').style.display = 'none';
            }
        }

        function viewComplaint(complaintId) {
            fetch(`/complaints/${encodeURIComponent(complaintId)}/details`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Complaint not found');
                return response.json();
            })
            .then(complaint => {
                showComplaintModal(complaint);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Could not load complaint details: ' + error.message);
            });
        }

        function showUpdateModal(complaintId) {
            document.getElementById('currentTicketId').value = complaintId;
            document.getElementById('statusSelect').value = 'in-progress';
            document.getElementById('escalationField').style.display = 'none';
            document.getElementById('resolutionNotes').value = '';
            
            const modal = new bootstrap.Modal(document.getElementById('updateStatusModal'));
            modal.show();
        }

        function submitStatusUpdate() {
            const ticketId = document.getElementById('currentTicketId').value;
            const status = document.getElementById('statusSelect').value;
            const escalateTo = document.getElementById('escalateTo').value;
            const notes = document.getElementById('resolutionNotes').value;
            
            const data = {
                status: status === 'escalated' ? 'escalated' : 
                        status === 'resolved' ? 'resolved' : 'in_progress',
                resolution_notes: notes
            };
            
            if (status === 'escalated') {
                data.escalate_to = escalateTo;
            }
            
            fetch(`/complaints/${ticketId}/division-status`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || `HTTP ${response.status}: ${response.statusText}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Status updated successfully!');
                    console.log('Status updated:', data);
                    bootstrap.Modal.getInstance(document.getElementById('updateStatusModal')).hide();
                    loadComplaints(); // Reload the list
                } else {
                    const errorMsg = data.message || data.error || 'Unknown error';
                    console.error('Update failed:', data);
                    alert('Error: ' + errorMsg);
                }
            })
            .catch(error => {
                console.error('Failed to update status:', error);
                alert('Failed to update status: ' + error.message);
            });
        }

        function showComplaintModal(complaint) {
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');
            
            modalTitle.textContent = `Complaint Details - ${complaint.ticket_id || complaint.complaint_id}`;
            
            let mandatoryFieldsHtml = '';
            if (complaint.mandatory_fields_data) {
                let fields = {};
                try {
                    fields = typeof complaint.mandatory_fields_data === 'string' 
                        ? JSON.parse(complaint.mandatory_fields_data) 
                        : complaint.mandatory_fields_data;
                } catch (e) {
                    fields = {};
                }
                
                if (Object.keys(fields).length > 0) {
                    mandatoryFieldsHtml = `
                        <div class="mb-3">
                            <h6>Additional Information:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <tbody>
                                        ${Object.entries(fields).map(([key, value]) => `
                                            <tr>
                                                <td class="bg-light" style="width: 30%;"><strong>${key}:</strong></td>
                                                <td>${value}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }
            }
            
            modalBody.innerHTML = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Status:</h6>
                        <span class="badge bg-${complaint.status === 'resolved' ? 'success' : complaint.status === 'in_progress' ? 'warning' : complaint.status === 'escalated' ? 'danger' : 'secondary'} p-2">
                            ${(complaint.status || 'Pending').toUpperCase().replace('_', ' ')}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <h6>Priority:</h6>
                        <span class="badge bg-${complaint.priority === 'high' ? 'danger' : complaint.priority === 'medium' ? 'warning' : 'success'} p-2">
                            ${(complaint.priority || 'Medium').toUpperCase()}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Service:</h6>
                        <p class="fw-bold">${complaint.service || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Category:</h6>
                        <p>${complaint.category || 'N/A'}</p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Description:</h6>
                    <p class="bg-light p-3 rounded">${complaint.description || 'No description provided.'}</p>
                </div>
                
                ${mandatoryFieldsHtml}
                
                <div class="row mt-4 pt-3 border-top">
                    <div class="col-md-6">
                        <h6>Submitted:</h6>
                        <p>${formatDate(complaint.submitted_at || complaint.created_at)}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Location:</h6>
                        <p>${[complaint.dpmg, complaint.division, complaint.location].filter(Boolean).join(' / ') || 'N/A'}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <h6>Assigned To:</h6>
                        <p>${complaint.assigned_to || complaint.current_division || 'Not assigned'}</p>
                    </div>
                </div>
                
                ${complaint.resolution_notes ? `
                <div class="row">
                    <div class="col-12">
                        <h6>Resolution Notes:</h6>
                        <p class="bg-light p-2 rounded">${complaint.resolution_notes}</p>
                    </div>
                </div>
                ` : ''}
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('complaintModal'));
            modal.show();
        }

        function trackComplaint(complaintId) {
            fetch(`/complaints/${encodeURIComponent(complaintId)}/details`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(complaint => {
                let history = [];
                try {
                    history = complaint.escalation_history ? 
                        (typeof complaint.escalation_history === 'string' ? 
                            JSON.parse(complaint.escalation_history) : complaint.escalation_history) : [];
                } catch (e) {
                    history = [];
                }
                
                let historyHtml = '';
                if (history.length > 0) {
                    historyHtml = history.map(item => `
                        <div class="mb-2">
                            <strong>${item.date || item.changed_at || 'N/A'}</strong>
                            <p class="mb-0">${item.action || 'Status updated'}</p>
                            <small class="text-muted">${item.notes || item.remarks || ''}</small>
                        </div>
                    `).join('');
                } else {
                    historyHtml = '<p class="text-muted">No tracking history available</p>';
                }
                
                alert('Tracking Info:\n\n' + 
                      `Current Status: ${complaint.status}\n` +
                      `Assigned to: ${complaint.assigned_to || complaint.current_division || 'Not assigned'}\n\n` +
                      `History:\n${history.map(h => h.date || h.changed_at || '').join('\n')}`);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Could not load tracking information');
            });
        }

        function filterComplaints() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            
            const cards = document.querySelectorAll('.report-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const id = card.dataset.id?.toLowerCase() || '';
                const service = card.dataset.service?.toLowerCase() || '';
                const category = card.dataset.category?.toLowerCase() || '';
                const description = card.querySelector('.report-description')?.textContent.toLowerCase() || '';
                const status = card.dataset.status || '';
                
                const searchMatch = searchTerm === '' || 
                    id.includes(searchTerm) || 
                    service.includes(searchTerm) || 
                    category.includes(searchTerm) || 
                    description.includes(searchTerm);
                
                let statusMatch = statusFilter === 'all';
                if (!statusMatch) {
                    if (statusFilter === 'pending') {
                        statusMatch = status === 'pending' || status === 'submitted';
                    } else if (statusFilter === 'in-progress') {
                        statusMatch = status === 'in-progress';
                    } else {
                        statusMatch = status === statusFilter;
                    }
                }
                
                if (searchMatch && statusMatch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            document.getElementById('pageInfo').textContent = `Showing ${visibleCount} of ${cards.length} tickets`;
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            } catch {
                return 'N/A';
            }
        }

        function timeAgo(dateString) {
            if (!dateString) return 'Recently';
            try {
                const date = new Date(dateString);
                const now = new Date();
                const seconds = Math.floor((now - date) / 1000);
                
                if (seconds < 60) return 'just now';
                const minutes = Math.floor(seconds / 60);
                if (minutes < 60) return minutes + ' minute' + (minutes > 1 ? 's' : '') + ' ago';
                const hours = Math.floor(minutes / 60);
                if (hours < 24) return hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
                const days = Math.floor(hours / 24);
                if (days < 7) return days + ' day' + (days > 1 ? 's' : '') + ' ago';
                const weeks = Math.floor(days / 7);
                if (weeks < 4) return weeks + ' week' + (weeks > 1 ? 's' : '') + ' ago';
                const months = Math.floor(days / 30);
                if (months < 12) return months + ' month' + (months > 1 ? 's' : '') + ' ago';
                const years = Math.floor(days / 365);
                return years + ' year' + (years > 1 ? 's' : '') + ' ago';
            } catch {
                return 'Recently';
            }
        }

        function getServiceColor(service) {
            const colors = {
                'SLT': '#4361ee',
                'Water Bill': '#4cc9f0',
                'Holiday Home': '#f72585',
                'User Registration': '#7209b7',
                'Mobitel': '#3a0ca3',
                'PMT': '#3a86ff',
                'OSF': '#ff006e',
                'Ceylinco life': '#8338ec',
                'Fairfirst': '#fb5607',
                'NSB': '#fb8500'
            };
            return colors[service] || '#6c757d';
        }

        function setupPagination(complaints) {
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            
            const itemsPerPage = 6;
            const totalPages = Math.ceil(complaints.length / itemsPerPage);
            
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = i === 1 ? 'page-item active' : 'page-item';
                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                
                li.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelectorAll('.page-item').forEach(item => item.classList.remove('active'));
                    li.classList.add('active');
                    
                    const start = (i - 1) * itemsPerPage;
                    const end = start + itemsPerPage;
                    
                    document.querySelectorAll('.report-card').forEach((card, index) => {
                        card.style.display = (index >= start && index < end) ? 'block' : 'none';
                    });
                });
                
                pagination.appendChild(li);
            }
        }
    </script>
</body>
</html>