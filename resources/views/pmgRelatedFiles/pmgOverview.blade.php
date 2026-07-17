<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PMG Reports | Postal Complaint System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
    <style>
        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            height: 100%;
        }
        .chart-title {
            font-size: 18px;
            font-weight: 700;
            color: #991b1b;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .chart-title i {
            margin-right: 10px;
        }
        .stat-summary-card {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            border-radius: 16px;
            padding: 20px;
            color: white;
            text-align: center;
        }
        .stat-summary-number {
            font-size: 32px;
            font-weight: 800;
        }
        .stat-summary-label {
            font-size: 13px;
            opacity: 0.9;
        }
        .filter-bar {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .date-range {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .date-range input {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        .btn-download {
            background: #991b1b;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-download:hover {
            background: #7f1d1d;
        }
        canvas {
            max-height: 300px;
        }
    </style>
</head>
<body>

@include('partials.sidebarPmg')

<div class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-bar-chart"></i>
            </div>
            <div>
                <h1>PMG Overview & Reports</h1>
                <p>View system-wide statistics and complaint trends</p>
                <div class="alert alert-info mt-2">
                    <i class="bi bi-info-circle"></i>
                    <strong>PMG Reports:</strong> System-wide analytics showing complaint trends, priorities, and performance metrics.
                </div>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="date-range">
            <div>
                <label class="form-label fw-bold small">From Date</label>
                <input type="date" id="fromDate" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label fw-bold small">To Date</label>
                <input type="date" id="toDate" class="form-control form-control-sm">
            </div>
            <button class="btn-download btn-sm" onclick="applyDateFilter()">
                <i class="bi bi-funnel"></i> Apply Filter
            </button>
            <button class="btn btn-outline-secondary btn-sm" onclick="resetDateFilter()">
                <i class="bi bi-arrow-repeat"></i> Reset
            </button>
        </div>
        <button class="btn-download ms-auto" onclick="exportReport()">
            <i class="bi bi-download"></i> Export Report
        </button>
    </div>

    <!-- Summary Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-summary-card">
                <div class="stat-summary-number" id="totalComplaints">0</div>
                <div class="stat-summary-label">Total Complaints</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-summary-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <div class="stat-summary-number" id="avgResolutionDays">0</div>
                <div class="stat-summary-label">Avg Resolution (Days)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-summary-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <div class="stat-summary-number" id="resolutionRate">0%</div>
                <div class="stat-summary-label">Resolution Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-summary-card" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                <div class="stat-summary-number" id="activeComplaints">0</div>
                <div class="stat-summary-label">Active Complaints</div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-bar-chart-fill"></i> Complaints by Status
                </div>
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-pie-chart-fill"></i> Complaints by Priority
                </div>
                <canvas id="priorityChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-building"></i> Complaints by Office Type
                </div>
                <canvas id="officeTypeChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-calendar-week"></i> Monthly Trends
                </div>
                <canvas id="trendChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 3 -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-diagram-3"></i> Top Divisions by Complaints
                </div>
                <canvas id="divisionChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="bi bi-speedometer2"></i> Top Services
                </div>
                <canvas id="serviceChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- <!-- Recent Activity Table -->
    <div class="table-card">
        <div class="table-header">
            <h5><i class="bi bi-clock-history me-2"></i>Recent Complaints Activity</h5>
            <small class="text-muted">Last 10 complaints in the system</small>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Service</th>
                        <th>Category</th>
                        <th>From</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="activityTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="spinner-border text-danger"></div>
                            <p class="mt-2">Loading data...</p>
                        </td>
                    </tr>
                </tbody>
            <tr>
        </div>
    </div>
</div> --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let statusChart, priorityChart, officeTypeChart, trendChart, divisionChart, serviceChart;

    document.getElementById('menuToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar')?.classList.toggle('active');
    });

    document.addEventListener('DOMContentLoaded', function() {
        loadReports();
        setDefaultDates();
    });

    function setDefaultDates() {
        const toDate = new Date();
        const fromDate = new Date();
        fromDate.setDate(toDate.getDate() - 30);
        
        document.getElementById('toDate').value = toDate.toISOString().split('T')[0];
        document.getElementById('fromDate').value = fromDate.toISOString().split('T')[0];
    }

    function loadReports() {
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        
        fetch(`/pmg/api/reports-data?from=${fromDate}&to=${toDate}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }

        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateSummaryStats(data.summary);
                updateStatusChart(data.by_status);
                updatePriorityChart(data.by_priority);
                updateOfficeTypeChart(data.by_office_type);
                updateTrendChart(data.monthly_trend);
                updateDivisionChart(data.top_divisions);
                updateServiceChart(data.top_services);
                updateActivityTable(data.recent_activity);
            }
        })
        .catch(error => {
            console.error('Error loading reports:', error);
        });
    }
function updateSummaryStats(summary) {
    console.log('Updating summary:', summary);
    document.getElementById('totalComplaints').textContent = summary.total || 0;
    document.getElementById('avgResolutionDays').textContent = summary.avg_resolution_days || 0;
    document.getElementById('resolutionRate').textContent = (summary.resolution_rate || 0) + '%';
    document.getElementById('activeComplaints').textContent = summary.active || 0;
}

function updateStatusChart(data) {
    const ctx = document.getElementById('statusChart').getContext('2d');
    console.log('Status data:', data);
    
    // Ensure data is an object
    const labels = Object.keys(data || {});
    const values = Object.values(data || {});
    
    // If no data, show placeholder
    if (labels.length === 0) {
        labels.push('No Data');
        values.push(1);
    }
    
    const colorMap = {
        'submitted': '#f59e0b',
        'in_progress': '#0dcaf0',
        'resolved': '#10b981',
        'escalated': '#dc2626',
        'closed': '#6c757d'
    };
    
    const backgroundColors = labels.map(label => colorMap[label] || '#6c757d');
    
    if (statusChart) statusChart.destroy();
    
    statusChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.map(l => l.replace('_', ' ').toUpperCase()),
            datasets: [{
                label: 'Number of Complaints',
                data: values,
                backgroundColor: backgroundColors,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
}

function updatePriorityChart(data) {
    const ctx = document.getElementById('priorityChart').getContext('2d');
    console.log('Priority data:', data);
    
    const labels = Object.keys(data || {});
    const values = Object.values(data || {});
    
    if (labels.length === 0) {
        labels.push('No Data');
        values.push(1);
    }
    
    const colors = {
        'High': '#dc2626',
        'Medium': '#f59e0b',
        'Low': '#10b981'
    };
    
    const backgroundColors = labels.map(label => colors[label] || '#6c757d');
    
    if (priorityChart) priorityChart.destroy();
    
    priorityChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: backgroundColors,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}

function updateOfficeTypeChart(data) {
    const ctx = document.getElementById('officeTypeChart').getContext('2d');
    console.log('Office type data:', data);
    
    const labels = Object.keys(data || {});
    const values = Object.values(data || {});
    
    if (labels.length === 0 || values.every(v => v === 0)) {
        labels.length = 0;
        labels.push('No Data');
        values.length = 0;
        values.push(1);
    }
    
    const colors = ['#991b1b', '#dc2626', '#f59e0b', '#3b82f6'];
    
    if (officeTypeChart) officeTypeChart.destroy();
    
    officeTypeChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: colors.slice(0, labels.length),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}

function updateTrendChart(data) {
    const ctx = document.getElementById('trendChart').getContext('2d');
    console.log('Trend data:', data);
    
    const labels = (data || []).map(item => item.month);
    const values = (data || []).map(item => item.total);
    
    if (labels.length === 0) {
        labels.push('No Data');
        values.push(0);
    }
    
    if (trendChart) trendChart.destroy();
    
    trendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Complaints',
                data: values,
                borderColor: '#991b1b',
                backgroundColor: 'rgba(153, 27, 27, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#991b1b',
                pointBorderColor: 'white',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
}

function updateDivisionChart(data) {
    const ctx = document.getElementById('divisionChart').getContext('2d');
    console.log('Division data:', data);
    
    // Handle both array and object responses
    let divisions = [];
    if (Array.isArray(data)) {
        divisions = data;
    } else if (data && typeof data === 'object') {
        divisions = Object.keys(data).map(key => ({ name: key, count: data[key] }));
    }
    
    const labels = divisions.map(item => item.name || 'Unknown');
    const values = divisions.map(item => item.count || 0);
    
    if (labels.length === 0 || values.every(v => v === 0)) {
        labels.push('No Data');
        values.push(1);
    }
    
    if (divisionChart) divisionChart.destroy();
    
    divisionChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Complaints',
                data: values,
                backgroundColor: '#991b1b',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
}

function updateServiceChart(data) {
    const ctx = document.getElementById('serviceChart').getContext('2d');
    console.log('Service data:', data);
    
    // Handle both array and object responses
    let services = [];
    if (Array.isArray(data)) {
        services = data;
    } else if (data && typeof data === 'object') {
        services = Object.keys(data).map(key => ({ name: key, count: data[key] }));
    }
    
    const labels = services.map(item => item.name || 'Unknown');
    const values = services.map(item => item.count || 0);
    
    if (labels.length === 0 || values.every(v => v === 0)) {
        labels.push('No Data');
        values.push(1);
    }
    
    if (serviceChart) serviceChart.destroy();
    
    serviceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Complaints',
                data: values,
                backgroundColor: '#f59e0b',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
}

function loadReports() {
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    
    console.log('Loading reports from:', fromDate, 'to:', toDate);
    
    fetch(`/pmg/api/reports-data?from=${fromDate}&to=${toDate}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Reports data received:', data);
        
        if (data.success) {
            updateSummaryStats(data.summary);
            updateStatusChart(data.by_status);
            updatePriorityChart(data.by_priority);
            updateOfficeTypeChart(data.by_office_type);
            updateTrendChart(data.monthly_trend);
            updateDivisionChart(data.top_divisions);
            updateServiceChart(data.top_services);
            updateActivityTable(data.recent_activity);
        } else {
            console.error('API error:', data.error);
            showError(data.error || 'Failed to load reports');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showError(error.message);
    });
}

function showError(message) {
    const activityBody = document.getElementById('activityTableBody');
    if (activityBody) {
        activityBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4 text-danger">
                    <i class="bi bi-exclamation-triangle"></i> Error: ${message}
                    <button class="btn btn-link" onclick="loadReports()">Retry</button>
                </td>
            </tr>
        `;
    }
}
</script>

<style>
    .badge-warning { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
    .badge-info { background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
    .badge-success { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
    .badge-danger { background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
    .badge-secondary { background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
</style>

</body>
</html>