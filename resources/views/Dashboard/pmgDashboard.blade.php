<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PMG Dashboard | Postal Complaint System</title>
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
                <i class="bi bi-graph-up"></i>
            </div>
            <div>
                @php
                    $user = auth()->user();
                @endphp
                
                <h1>PMG Dashboard</h1>
                <p>Welcome back, {{ $user->first_name ?? $user->name }}. Overview of all complaints in the postal system.</p>
                <div class="alert alert-info mt-2">
                    <strong>Your Location:</strong> Postal Department / PMG Office / Post Master General
                </div>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Stats Row - Bigger Cards -->
    <div class="stats-row">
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

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ url('/pmg/report-issue') }}" class="btn-action btn-primary-custom">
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

    <!-- Recent Complaints Table (Last 5-10 complaints only) -->
    <div class="table-card">
        <div class="table-header">
            <div>
                <h5><i class="bi bi-clock-history me-2"></i>Recent Complaints</h5>
                <p>Latest complaints from across the postal system</p>
            </div>
            <div class="table-filters">
                <select id="statusFilter" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="submitted">Submitted</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="escalated">Escalated</option>
                </select>
                <a href="{{ route('pmg.all.complaints') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-eye"></i> View All Complaints
                </a>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Service</th>
                        <th>Category</th>
                        <th>From (Branch/Division)</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Submitted Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="recentComplaintsTableBody">
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="spinner-border text-danger"></div>
                            <p class="mt-2">Loading recent complaints...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="table-footer">
            <div class="pagination-info">
                <i class="bi bi-info-circle me-1"></i> Showing recent <span id="recentCount">0</span> complaints
            </div>
            <a href="{{ route('pmg.all.complaints') }}" class="btn btn-sm btn-danger">
                <i class="bi bi-eye"></i> View All Complaints
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.getElementById('menuToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar')?.classList.toggle('active');
    });

    document.addEventListener('DOMContentLoaded', function() {
        loadRecentComplaints();
        document.getElementById('statusFilter')?.addEventListener('change', function() { loadRecentComplaints(); });
    });

 function loadRecentComplaints() {
    const status = document.getElementById('statusFilter')?.value || '';
    
    console.log('Loading recent complaints with status:', status);
    
    // FIXED: Changed from /api/pmg/recent-complaints to /pmg/api/recent-complaints
    fetch(`/pmg/api/recent-complaints?status=${status}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error('HTTP error ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success) {
            updateStats(data.stats || {});
            displayRecentComplaints(data.complaints || []);
            document.getElementById('recentCount').textContent = (data.complaints || []).length;
        } else {
            console.error('API returned error:', data.error);
            showError(data.error || 'Failed to load complaints');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        document.getElementById('recentComplaintsTableBody').innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4 text-danger">
                    <i class="bi bi-exclamation-triangle"></i> Error: ${error.message}
                    <button class="btn btn-link text-danger" onclick="loadRecentComplaints()">Retry</button>
                </td>
            </tr>
        `;
    });
}
function showError(message) {
    document.getElementById('recentComplaintsTableBody').innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-4 text-danger">
                <i class="bi bi-exclamation-triangle"></i> ${message}
                <button class="btn btn-link text-danger" onclick="loadRecentComplaints()">Retry</button>
            </td>
        </tr>
    `;
}    function updateStats(stats) {
        document.getElementById('totalComplaints').textContent = stats.total || 0;
        document.getElementById('pendingComplaints').textContent = stats.pending || 0;
        document.getElementById('inProgressComplaints').textContent = stats.in_progress || 0;
        document.getElementById('resolvedComplaints').textContent = stats.resolved || 0;
        document.getElementById('escalatedComplaints').textContent = stats.escalated || 0;
    }

    function displayRecentComplaints(complaints) {
        const tbody = document.getElementById('recentComplaintsTableBody');
        if (!complaints || complaints.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4">No recent complaints found</td></tr>';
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
            if (complaint.priority === 'High') priorityClass = 'text-danger fw-bold';
            else if (complaint.priority === 'Medium') priorityClass = 'text-warning fw-bold';
            else priorityClass = 'text-success';
            
            return `
                <tr>
                    <td><strong class="text-danger">${escapeHtml(complaint.ticket_id || complaint.complaint_id)}</strong></td>
                    <td>${escapeHtml(complaint.service || 'N/A')}</td>
                    <td>${escapeHtml(complaint.category || 'N/A')}</td>
                    <td>${escapeHtml(complaint.sender_location || complaint.sender_division || 'Unknown')}</td>
                    <td><span class="${priorityClass}">${escapeHtml(complaint.priority || 'Medium')}</span></td>
                    <td><span class="badge ${statusClass}">${escapeHtml(complaint.status?.replace('_', ' ') || 'Unknown')}</span></td>
                    <td>${complaint.submitted_at ? new Date(complaint.submitted_at).toLocaleDateString() : 'N/A'}</td>
                    <td>
                        <a href="/complaints/${escapeHtml(complaint.ticket_id || complaint.id)}" class="btn btn-sm btn-danger">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
</script>

<style>
    /* Main Content */
    .main-content {
        margin-left: 280px;
        padding: 20px;
        transition: all 0.3s;
        min-height: 100vh;
        background: #f5f7fb;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #991b1b 0%, #7f1d1d 100%);
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        color: white;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 30px 30px;
        opacity: 0.1;
    }

    .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .header-icon i {
        font-size: 30px;
        color: white;
    }

    .page-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .page-header p {
        margin: 5px 0 0;
        opacity: 0.9;
    }

    .alert-info {
        background: rgba(255,255,255,0.15);
        border: none;
        color: white;
        margin-top: 10px;
        padding: 8px 15px;
        border-radius: 10px;
        font-size: 13px;
    }

    /* Stats Row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 30px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border-radius: 28px;
        padding: 35px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .stat-info {
        flex: 1;
    }

    .stat-number {
        font-size: 52px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.1;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 16px;
        color: #64748b;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .stat-icon {
        width: 90px;
        height: 90px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .stat-icon i {
        font-size: 44px;
    }

    /* Card Colors */
    .bg-primary { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
    .bg-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-info { background: linear-gradient(135deg, #0dcaf0, #0d9ec0); }
    .bg-success { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }

    /* Action Buttons */
    .action-buttons {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .btn-action {
        padding: 14px;
        border-radius: 12px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        border: none;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #991b1b, #7f1d1d);
        color: white;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(153, 27, 27, 0.3);
    }

    .btn-outline-custom {
        background: white;
        border: 2px solid #991b1b;
        color: #991b1b;
    }

    .btn-outline-custom:hover {
        background: #991b1b;
        color: white;
        transform: translateY(-3px);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .table-header {
        padding: 20px 25px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .table-header h5 {
        color: #991b1b;
        font-weight: 700;
        margin: 0;
        font-size: 18px;
    }

    .table-header p {
        margin: 5px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .table-filters {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .custom-table {
        width: 100%;
    }

    .custom-table th {
        background: #f8fafc;
        padding: 15px;
        font-size: 13px;
        font-weight: 600;
        color: #991b1b;
        border-bottom: 2px solid #e2e8f0;
    }

    .custom-table td {
        padding: 15px;
        vertical-align: middle;
        font-size: 13px;
        border-bottom: 1px solid #e2e8f0;
    }

    .custom-table tr:hover {
        background: #fef2f2;
    }

    .badge-warning { background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-info { background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-success { background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-danger { background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-secondary { background: #e2e8f0; color: #475569; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }

    .table-footer {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .pagination-info {
        color: #64748b;
        font-size: 13px;
    }

    .btn-sm {
        padding: 5px 12px;
        font-size: 12px;
    }

    .mobile-toggle {
        display: none;
        background: rgba(255,255,255,0.2);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .mobile-toggle:hover {
        background: rgba(255,255,255,0.3);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-row {
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        .stat-number {
            font-size: 40px;
        }
        .stat-icon {
            width: 75px;
            height: 75px;
        }
        .stat-icon i {
            font-size: 36px;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
        .mobile-toggle {
            display: block;
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .stat-number {
            font-size: 32px;
        }
        .stat-label {
            font-size: 12px;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
        }
        .stat-icon i {
            font-size: 28px;
        }
        .action-buttons {
            grid-template-columns: 1fr;
        }
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .table-filters {
            width: 100%;
            flex-direction: column;
        }
        .header-content {
            flex-direction: column;
            text-align: center;
        }
        .page-header {
            flex-direction: column;
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .stats-row {
            grid-template-columns: 1fr;
        }
        .stat-number {
            font-size: 36px;
        }
        .stat-icon {
            width: 65px;
            height: 65px;
        }
        .stat-icon i {
            font-size: 30px;
        }
    }
</style>

</body>
</html>