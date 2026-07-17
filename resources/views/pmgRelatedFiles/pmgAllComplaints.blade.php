<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>All Complaints | PMG Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
</head>
<body>

@include('partials.sidebarPmg')

<div class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-ticket-detailed"></i>
            </div>
            <div>
                <h1>All Complaints - System Wide</h1>
                <p>PMG Full Access: Viewing all complaints from EVERY office in the postal system</p>
                <div class="alert alert-info mt-2">
                    <i class="bi bi-eye-fill"></i>
                    <strong>PMG Access:</strong> You are viewing complaints from ALL branches, ALL divisions, ALL DPMG offices - No restrictions.
                </div>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Statistics Cards - System Wide -->
    <div class="stats-row mb-4">
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number" id="totalComplaints">0</div>
                <div class="stat-label">Total Complaints</div>
            </div>
            <div class="stat-icon bg-primary">
                <i class="bi bi-ticket"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number" id="pendingComplaints">0</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-icon bg-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number" id="inProgressComplaints">0</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-icon bg-info">
                <i class="bi bi-arrow-repeat"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number" id="resolvedComplaints">0</div>
                <div class="stat-label">Resolved</div>
            </div>
            <div class="stat-icon bg-success">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number" id="escalatedComplaints">0</div>
                <div class="stat-label">Escalated</div>
            </div>
            <div class="stat-icon bg-danger">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by ID, service, location...">
                </div>
            </div>
            <div class="col-md-2">
                <select id="statusFilter" class="form-select">
                    <option value="">All Status</option>
                    <option value="submitted">Submitted</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="escalated">Escalated</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="priorityFilter" class="form-select">
                    <option value="">All Priorities</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="officeTypeFilter" class="form-select">
                    <option value="">All Office Types</option>
                    <option value="spo">Sub Post Office (SPO)</option>
                    <option value="main_po">Main Post Office</option>
                    <option value="division">DS Division</option>
                    <option value="dpmg">DPMG Office</option>
                    <option value="it">IT Division</option>
                    <option value="accounts">Accounts Division</option>
                    <option value="hr">HR Division</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="loadComplaints(1)">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Complaints Table -->
    <div class="table-card">
        <div class="table-header">
            <h5><i class="bi bi-list-check me-2"></i>All Complaints - Complete System View</h5>
            <small class="text-muted">PMG: Showing complaints from EVERY office in the postal system</small>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Service</th>
                        <th>Category</th>
                        <th>From (Office)</th>
                        <th>Office Type</th>
                        <th>Division</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Submitted Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="complaintsTableBody">
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <div class="spinner-border text-danger"></div>
                            <p class="mt-2">Loading all system complaints...</p>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let currentPage = 1;

    document.addEventListener('DOMContentLoaded', function() {
        loadComplaints();
        
        document.getElementById('searchInput')?.addEventListener('keyup', debounce(function() { loadComplaints(1); }, 500));
        document.getElementById('statusFilter')?.addEventListener('change', function() { loadComplaints(1); });
        document.getElementById('priorityFilter')?.addEventListener('change', function() { loadComplaints(1); });
        document.getElementById('officeTypeFilter')?.addEventListener('change', function() { loadComplaints(1); });
    });

    function loadComplaints(page = 1) {
        currentPage = page;
        const search = document.getElementById('searchInput')?.value || '';
        const status = document.getElementById('statusFilter')?.value || '';
        const priority = document.getElementById('priorityFilter')?.value || '';
        const officeType = document.getElementById('officeTypeFilter')?.value || '';
        
        let url = `/pmg/api/complaints?page=${page}&search=${search}&status=${status}&priority=${priority}`;
        if (officeType) {
            url += `&office_type=${officeType}`;
        }
        
        fetch(url, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStats(data.stats);
                displayComplaints(data.complaints);
                renderPagination(data);
            } else {
                showError(data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Failed to load complaints');
        });
    }

    function updateStats(stats) {
        document.getElementById('totalComplaints').textContent = stats.total || 0;
        document.getElementById('pendingComplaints').textContent = stats.pending || 0;
        document.getElementById('inProgressComplaints').textContent = stats.in_progress || 0;
        document.getElementById('resolvedComplaints').textContent = stats.resolved || 0;
        document.getElementById('escalatedComplaints').textContent = stats.escalated || 0;
    }

    function getOfficeType(sender, role) {
        if (sender && sender.includes('SPO')) return ' Sub Post Office';
        if (role === 'division_it') return ' IT Division';
        if (role === 'division_helpdesk') return ' Help Desk';
        if (role === 'division_accounts') return ' Accounts Division';
        if (role === 'division_hr') return ' HR Division';
        if (role === 'dpmg') return ' DPMG Office';
        if (role === 'pmg') return ' PMG Office';
        if (sender && (sender.includes('Main') || sender.includes('PO'))) return ' Main Post Office';
        return ' Branch Office';
    }

    function displayComplaints(complaints) {
        const tbody = document.getElementById('complaintsTableBody');
        if (!complaints || complaints.length === 0) {
            tbody.innerHTML = `<tr><td colspan="10" class="text-center py-4">No complaints found in the system</td></tr>`;
            return;
        }
        
        tbody.innerHTML = complaints.map(complaint => {
            let statusClass = '';
            if (complaint.status === 'submitted') statusClass = 'badge-warning';
            else if (complaint.status === 'in_progress') statusClass = 'badge-info';
            else if (complaint.status === 'resolved') statusClass = 'badge-success';
            else if (complaint.status === 'escalated') statusClass = 'badge-danger';
            else statusClass = 'badge-secondary';
            
            let priorityClass = '';
            if (complaint.priority === 'high') priorityClass = 'text-danger fw-bold';
            else if (complaint.priority === 'medium') priorityClass = 'text-warning fw-bold';
            else priorityClass = 'text-success';
            
            const officeType = getOfficeType(complaint.sender, complaint.sender_role);
            
            return `
                <tr>
                    <td><strong>${complaint.ticket_id || complaint.complaint_id}</strong></td>
                    <td>${complaint.service || 'N/A'}</td>
                    <td>${complaint.category || 'N/A'}</td>
                    <td><strong>${complaint.sender || 'N/A'}</strong><br><small class="text-muted">${complaint.sender_division || ''}</small></td>
                    <td>${officeType}</td>
                    <td>${complaint.sender_division || 'N/A'}</td>
                    <td><span class="${priorityClass}">${(complaint.priority || 'Medium').toUpperCase()}</span></td>
                    <td><span class="badge ${statusClass}">${complaint.status?.replace('_', ' ') || 'Unknown'}</span></td>
                    <td>${complaint.submitted_at ? new Date(complaint.submitted_at).toLocaleDateString() : 'N/A'}</td>
                    <td>
                        <a href="/complaints/${complaint.id}" class="btn btn-sm btn-danger">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination(pageData) {
        const current = pageData.current_page || 1;
        const last = pageData.last_page || 1;
        document.getElementById('currentPage').textContent = current;
        document.getElementById('lastPage').textContent = last;
        
        const pagination = document.getElementById('paginationControls');
        if (!pagination) return;
        pagination.innerHTML = '';
        
        if (current > 1) {
            pagination.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadComplaints(${current - 1})">Previous</a></li>`;
        }
        
        for (let i = 1; i <= last; i++) {
            if (i >= current - 2 && i <= current + 2) {
                pagination.innerHTML += `<li class="page-item ${i === current ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="loadComplaints(${i})">${i}</a>
                </li>`;
            }
        }
        
        if (current < last) {
            pagination.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="loadComplaints(${current + 1})">Next</a></li>`;
        }
    }

    function showError(message) {
        document.getElementById('complaintsTableBody').innerHTML = `
            <tr>
                <td colspan="10" class="text-center py-4 text-danger">
                    <i class="bi bi-exclamation-triangle"></i> ${message}
                    <button class="btn btn-link" onclick="loadComplaints()">Retry</button>
                </td>
            </tr>
        `;
    }

    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
</script>

<style>
    .bg-primary { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
    .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-info { background: linear-gradient(135deg, #0dcaf0, #0d9ec0); }
    .bg-success { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
    
    .badge-warning { background: #fef3c7; color: #92400e; }
    .badge-info { background: #dbeafe; color: #1e40af; }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-danger { background: #fee2e2; color: #991b1b; }
    .badge-secondary { background: #e2e8f0; color: #475569; }
    
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 1;
    }
    
    .search-box input {
        padding-left: 35px;
    }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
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
    }
    
    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 13px;
        color: #6c757d;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        background: #fee2e2;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #991b1b;
        font-size: 24px;
    }
    
    @media (max-width: 768px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .filter-section .row {
            gap: 10px;
        }
    }
</style>

</body>
</html>