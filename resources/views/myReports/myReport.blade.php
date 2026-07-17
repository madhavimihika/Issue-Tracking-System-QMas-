<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Reports | Issue Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInone.css') }}">
    <style>
        /* Report Card Styling */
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
            position: relative;
            overflow: hidden;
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
            letter-spacing: 0.5px;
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
            font-size: 13px;
            border-bottom: 1px dashed #e9ecef;
            padding: 8px 0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-buttons .btn {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
        }

        /* Search and Filter Bar */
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
        }

        .filter-dropdown {
            height: 45px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            min-width: 150px;
        }

        /* Pagination */
        .pagination-container {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 20px;
        }

        .page-info {
            color: #6c757d;
            font-size: 14px;
        }

        .pagination {
            gap: 5px;
        }

        .pagination .page-link {
            border-radius: 6px;
            border: 1px solid #dee2e6;
            color: #4361ee;
            padding: 8px 14px;
        }

        .pagination .page-item.active .page-link {
            background-color: #4361ee;
            border-color: #4361ee;
            color: white;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
        
        /* Priority tags */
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

        /* Empty state styling */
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
        
        .empty-state h3 {
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #adb5bd;
        }
        
        .empty-state a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }
        
        .empty-state a:hover {
            text-decoration: underline;
        }

        /* Timeline for tracking */
        .timeline-item {
            position: relative;
            padding-left: 25px;
            margin-bottom: 15px;
        }
        
        .timeline-dot {
            position: absolute;
            left: 0;
            top: 2px;
        }
    </style>
</head>
<body>
   
    @include('partials.sidebar')
    
    <div class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>My Reports</h1>
                <p>View and manage all your submitted issues</p>
            </div>
            <button class="mobile-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
        </div>
        
        <div class="search-filter-bar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Search reports by ID, description, or category...">
            </div>
            
            <select class="form-select filter-dropdown" id="statusFilter">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="submitted">Submitted</option>
                <option value="in-progress">In Progress</option>
                <option value="resolved">Resolved</option>
                <option value="escalated">Escalated</option>
            </select>
            
   <select class="form-select filter-dropdown" id="serviceFilter">
    <option value="all">All Services</option>
    @php
        // Get services from the services table instead of complaints
        $services = App\Models\Service::where('is_active', true)
                     ->orderBy('service_name')
                     ->pluck('service_name');
    @endphp
    @foreach($services as $serviceName)
        <option value="{{ $serviceName }}">{{ $serviceName }}</option>
    @endforeach
</select>
            
            <button class="btn btn-outline-primary" id="clearFilters">
                <i class="bi bi-x-circle"></i> Clear Filters
            </button>
        </div>
        
        <div class="empty-state" id="emptyState" style="display: none;">
            <div class="empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <h3>No Reports Found</h3>
            <p>You haven't submitted any complaints yet. <a href="/reportIssueForm">Report your first issue</a></p>
        </div>
        
        <div class="report-grid" id="reportsGrid">
            <!-- Reports will be loaded here -->
            <div class="text-center py-5" style="grid-column: 1/-1;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Loading your reports...</p>
            </div>
        </div>
        
        <div class="pagination-container" id="paginationContainer" style="display: none;">
            <div class="d-flex justify-content-between align-items-center">
                <div class="page-info" id="pageInfo">
                    Showing 0 of 0 reports
                </div>
                <nav>
                    <ul class="pagination mb-0" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Mobile menu toggle
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });

    // Load complaints from database on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadComplaintsFromDatabase();
        
        // Set up filter listeners
        document.getElementById('searchInput').addEventListener('input', filterComplaints);
        document.getElementById('statusFilter').addEventListener('change', filterComplaints);
        document.getElementById('serviceFilter').addEventListener('change', filterComplaints);
        
        document.getElementById('clearFilters').addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = 'all';
            document.getElementById('serviceFilter').value = 'all';
            filterComplaints();
        });
    });

    function loadComplaintsFromDatabase() {
        const reportsGrid = document.getElementById('reportsGrid');
        const emptyState = document.getElementById('emptyState');
        
        // Fetch complaints from your API endpoint
        fetch('/myReport/data', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(complaints => {
            console.log('Complaints loaded:', complaints);
            
            if (!complaints || complaints.length === 0) {
                reportsGrid.innerHTML = '';
                emptyState.style.display = 'block';
                document.getElementById('paginationContainer').style.display = 'none';
            } else {
                emptyState.style.display = 'none';
                renderComplaints(complaints);
            }
        })
        .catch(error => {
            console.error('Error loading complaints:', error);
            reportsGrid.innerHTML = `
                <div class="text-center py-5" style="grid-column: 1/-1;">
                    <i class="bi bi-exclamation-triangle" style="font-size: 48px; color: #dc3545;"></i>
                    <h5 class="mt-3">Error Loading Reports</h5>
                    <p class="text-muted">${error.message}</p>
                    <button class="btn btn-primary mt-3" onclick="loadComplaintsFromDatabase()">
                        <i class="bi bi-arrow-repeat"></i> Try Again
                    </button>
                </div>
            `;
        });
    }
    function loadReports() {
    const reportsGrid = document.getElementById('reportsGrid');
    const emptyState = document.getElementById('emptyState');
    
    // FIXED: Use the correct URL for branch reports
    fetch('/myReport/data', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(complaints => {
        console.log('Reports loaded:', complaints);
        
        if (!complaints || complaints.length === 0) {
            if (reportsGrid) reportsGrid.innerHTML = '';
            if (emptyState) emptyState.style.display = 'block';
        } else {
            if (emptyState) emptyState.style.display = 'none';
            renderComplaints(complaints);
        }
    })
    .catch(error => {
        console.error('Error loading reports:', error);
        if (reportsGrid) {
            reportsGrid.innerHTML = `
                <div class="text-center py-5" style="grid-column: 1/-1;">
                    <i class="bi bi-exclamation-triangle" style="font-size: 48px; color: #dc3545;"></i>
                    <h5 class="mt-3">Error Loading Reports</h5>
                    <p class="text-muted">${error.message}</p>
                    <button class="btn btn-primary mt-3" onclick="loadReports()">
                        <i class="bi bi-arrow-repeat"></i> Try Again
                    </button>
                </div>
            `;
        }
    });
}

// Make sure this is called on page load
document.addEventListener('DOMContentLoaded', function() {
    loadReports();
});

    function renderComplaints(complaints) {
        const reportsGrid = document.getElementById('reportsGrid');
        if (!reportsGrid) return;
        
        reportsGrid.innerHTML = '';
        
        complaints.forEach((complaint) => {
            // Extract data based on your controller's response structure
            const complaintId = complaint.complaint_id || complaint.id || 'N/A';
            const service = complaint.service_name || complaint.service || 'Not specified';
            const category = complaint.category_name || complaint.category || 'Not specified';
            const description = complaint.description || 'No description provided';
            const status = complaint.status || 'submitted';
            const priority = complaint.priority || 'medium';
            const submittedAt = complaint.submitted_at || complaint.created_at || null;
            
            // Get location info
            const dpmg = complaint.dpmg || '';
            const division = complaint.division || '';
            const location = complaint.location || '';
            
            // Get assigned user info
            const assignedTo = complaint.assigned_to_name || complaint.assigned_to || null;
            
            // Format status for display
            let statusDisplay = status;
            let statusClass = status;
            
            if (status === 'in_progress' || status === 'in-progress') {
                statusDisplay = 'In Progress';
                statusClass = 'in-progress';
            } else if (status === 'pending' || status === 'submitted') {
                statusDisplay = status === 'submitted' ? 'Submitted' : 'Pending';
                statusClass = status === 'submitted' ? 'submitted' : 'pending';
            } else if (status === 'resolved') {
                statusDisplay = 'Resolved';
                statusClass = 'resolved';
            } else if (status === 'escalated') {
                statusDisplay = 'Escalated';
                statusClass = 'escalated';
            } else {
                statusDisplay = status.charAt(0).toUpperCase() + status.slice(1);
            }
            
            // Format priority for display
            let priorityDisplay = priority;
            let priorityClass = 'medium';
            
            if (typeof priority === 'string') {
                priorityDisplay = priority.charAt(0).toUpperCase() + priority.slice(1);
                priorityClass = priority.toLowerCase();
            }
            
            // Get service color
            const serviceColor = getServiceColor(service);
            
            const reportCard = document.createElement('div');
            reportCard.className = `report-card ${statusClass}`;
            reportCard.dataset.id = complaintId;
            reportCard.dataset.service = service;
            reportCard.dataset.category = category;
            reportCard.dataset.priority = priorityClass;
            reportCard.dataset.status = statusClass;
            
            // Format location string
            const locationParts = [dpmg, division, location].filter(part => part && part !== 'N/A' && part !== '');
            const locationDisplay = locationParts.length > 0 ? locationParts.join(' / ') : 'N/A';
            
            // Format date
            const formattedDate = formatDate(submittedAt);
            const timeAgoString = timeAgo(submittedAt);
            
            reportCard.innerHTML = `
                <div class="report-header">
                    <div>
                        <div class="report-id">${complaintId}</div>
                        <div class="d-flex align-items-center mt-2 flex-wrap">
                            <span class="status-badge badge-${statusClass}">
                                ${statusDisplay}
                            </span>
                            <span class="priority-tag priority-${priorityClass} ms-2">
                                ${priorityDisplay} Priority
                            </span>
                        </div>

                        
                    </div>
                    <div class="text-muted small mt-2">
                        <i class="bi bi-clock"></i> ${timeAgoString}
                    </div>
                </div>
                
                <div class="report-info mt-3">
                    <div class="info-row d-flex justify-content-between">
                        <span class="fw-bold text-muted">Service:</span>
                        <span style="color: ${serviceColor}; font-weight: 500;">${service}</span>
                    </div>
                    <div class="info-row d-flex justify-content-between">
                        <span class="fw-bold text-muted">Category:</span>
                        <span>${category}</span>
                    </div>
                    <div class="info-row d-flex justify-content-between">
                        <span class="fw-bold text-muted">Location:</span>
                        <span>${locationDisplay}</span>
                    </div>
                    <div class="info-row d-flex justify-content-between">
                        <span class="fw-bold text-muted">Submitted:</span>
                        <span>${formattedDate}</span>
                    </div>
                </div>
                
                <div class="report-description">
                    <i class="bi bi-quote me-1"></i>
                    ${description.length > 100 ? description.substring(0, 100) + '...' : description}
                </div>
                
                <div class="report-footer mt-3 d-flex justify-content-between align-items-center pt-2 border-top">
                    <div class="small text-muted">
                        ${assignedTo ? `Assigned to: ${assignedTo}` : 'Awaiting assignment'}
                    </div>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-primary" onclick="viewComplaint('${complaintId}')">
                            <i class="bi bi-eye"></i> View
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="trackComplaint('${complaintId}')">
                            <i class="bi bi-geo-alt"></i> Track
                        </button>
                    </div>
                </div>
            `;
            
            reportsGrid.appendChild(reportCard);
        });
        
        // Update page info
        const pageInfo = document.getElementById('pageInfo');
        if (pageInfo) {
            pageInfo.textContent = `Showing ${complaints.length} report${complaints.length !== 1 ? 's' : ''}`;
        }
        
        // Show pagination if needed
        const paginationContainer = document.getElementById('paginationContainer');
        if (complaints.length > 6) {
            paginationContainer.style.display = 'block';
            setupPagination(complaints);
        } else if (paginationContainer) {
            paginationContainer.style.display = 'none';
        }
    }

    function viewComplaint(complaintId) {
        // Show loading state on button
        const button = event?.target.closest('button');
        if (button) {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bi bi-hourglass-split"></i> Loading...';
            button.disabled = true;
            button.dataset.originalText = originalText;
        }
        
        fetch(`/complaints/${encodeURIComponent(complaintId)}/details`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Complaint not found');
            }
            return response.json();
        })
        .then(complaint => {
            showComplaintModal(complaint);
            
            // Update sidebar counts after viewing (with a small delay to ensure marking as read is complete)
            setTimeout(() => {
                if (window.updateSidebarCounts) {
                    window.updateSidebarCounts();
                }
            }, 500);
            
            // Restore button
            if (button) {
                button.innerHTML = button.dataset.originalText || '<i class="bi bi-eye"></i> View';
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Could not load complaint details: ' + error.message);
            
            // Restore button
            if (button) {
                button.innerHTML = button.dataset.originalText || '<i class="bi bi-eye"></i> View';
                button.disabled = false;
            }
        });
    }

    function trackComplaint(complaintId) {
        fetch(`/complaints/${encodeURIComponent(complaintId)}/details`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(complaint => {
            showTrackingModal(complaint);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Could not load tracking information');
        });
    }

    function showComplaintModal(complaint) {
        const modalId = 'complaintModal';
        let modalElement = document.getElementById(modalId);
        
        if (modalElement) {
            modalElement.remove();
        }
        
        // Parse mandatory fields if they exist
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
        
        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-ticket"></i> Complaint Details - ${complaint.ticket_id || complaint.complaint_id}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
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
                                    <p>${complaint.category_name || 'N/A'}</p>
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
                                    <p>${complaint.assigned_to || complaint.current_division || 'Not assigned yet'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        new bootstrap.Modal(document.getElementById(modalId)).show();
        
        document.getElementById(modalId).addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }
    

    function showTrackingModal(complaint) {
        const modalId = 'trackingModal';
        let modalElement = document.getElementById(modalId);
        
        if (modalElement) {
            modalElement.remove();
        }
        
        // Get escalation history
        let history = [];
        try {
            history = complaint.escalation_history ? 
                (typeof complaint.escalation_history === 'string' ? 
                    JSON.parse(complaint.escalation_history) : complaint.escalation_history) : [];
        } catch (e) {
            history = [];
        }
        
        // Create history timeline
        const historyItems = [];
        
        // Add submission
        if (complaint.submitted_at || complaint.created_at) {
            historyItems.push({
                date: complaint.submitted_at || complaint.created_at,
                action: 'Complaint submitted',
                status: 'submitted'
            });
        }
        
        // Add history from escalation_history
        if (history.length > 0) {
            history.forEach(item => {
                historyItems.push({
                    date: item.date || item.changed_at,
                    action: item.action || `Status changed`,
                    status: item.to || item.status,
                    notes: item.notes || item.remarks
                });
            });
        }
        
        // Add current status
        historyItems.push({
            date: new Date().toISOString(),
            action: `Current status: ${complaint.status}`,
            status: complaint.status,
            notes: complaint.assigned_to ? `Assigned to: ${complaint.assigned_to}` : null
        });
        
        // Sort by date
        historyItems.sort((a, b) => new Date(a.date) - new Date(b.date));
        
        const historyHtml = historyItems.map(item => `
            <div class="timeline-item mb-3">
                <div class="timeline-dot">
                    <div class="bg-${item.status === 'resolved' ? 'success' : item.status === 'in_progress' ? 'warning' : item.status === 'escalated' ? 'danger' : 'primary'} rounded-circle" style="width: 12px; height: 12px;"></div>
                </div>
                <div class="timeline-content">
                    <strong>${formatDate(item.date)}</strong>
                    <p class="mb-0">${item.action}</p>
                    ${item.notes ? `<small class="text-muted">${item.notes}</small>` : ''}
                </div>
            </div>
        `).join('');
        
        const modalHtml = `
            <div class="modal fade" id="${modalId}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-geo-alt"></i> Tracking - ${complaint.ticket_id || complaint.complaint_id}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="current-status mb-4 p-3 bg-light rounded">
                                <h6>Current Status:</h6>
                                <span class="badge bg-${complaint.status === 'resolved' ? 'success' : complaint.status === 'in_progress' ? 'warning' : complaint.status === 'escalated' ? 'danger' : 'secondary'} p-2 fs-6">
                                    ${(complaint.status || 'Pending').toUpperCase().replace('_', ' ')}
                                </span>
                                <p class="mt-2 mb-0"><strong>Assigned to:</strong> ${complaint.assigned_to || complaint.current_division || 'Not assigned'}</p>
                                <p class="mb-0"><strong>Priority:</strong> ${(complaint.priority || 'Medium').toUpperCase()}</p>
                            </div>
                            
                            <h6>Status History:</h6>
                            <div class="timeline mt-3" style="max-height: 300px; overflow-y: auto;">
                                ${historyHtml}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        new bootstrap.Modal(document.getElementById(modalId)).show();
        
        document.getElementById(modalId).addEventListener('hidden.bs.modal', function() {
            this.remove();
        });
    }

    // Filter complaints
    function filterComplaints() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const serviceFilter = document.getElementById('serviceFilter').value;
        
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
            
            const serviceMatch = serviceFilter === 'all' || service === serviceFilter.toLowerCase();
            
            if (searchMatch && statusMatch && serviceMatch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Update page info
        const pageInfo = document.getElementById('pageInfo');
        if (pageInfo) {
            pageInfo.textContent = `Showing ${visibleCount} of ${cards.length} reports`;
        }
    }

    // Utility functions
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
                    if (index >= start && index < end) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
            
            pagination.appendChild(li);
        }
    }
    </script>
</body>
</html>