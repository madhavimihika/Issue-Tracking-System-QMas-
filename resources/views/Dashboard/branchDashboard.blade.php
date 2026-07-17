<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Dashboard | Issue Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .bg-primary-custom {
            background: linear-gradient(135deg, #991b1b 0%, #7f1d1d 100%);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            border: none;
            color: white;
        }
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #7f1d1d, #5a1212);
            color: white;
        }
        .btn-outline-primary-custom {
            border: 2px solid #991b1b;
            color: #991b1b;
            background: white;
        }
        .btn-outline-primary-custom:hover {
            background: #991b1b;
            color: white;
        }
        .text-primary-custom {
            color: #991b1b !important;
        }
        .border-primary-custom {
            border-color: #991b1b !important;
        }
        .table-hover tbody tr:hover {
            background-color: #fff5f5;
            cursor: pointer;
        }
        .stat-card-icon {
            background: rgba(153, 27, 27, 0.1);
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0 !important;
                padding: 15px !important;
            }
        }
    </style>
</head>

<body class="bg-light">
    
    @include('partials.sidebar')
    
    <div class="main-content" style="margin-left: 280px; padding: 20px; transition: all 0.3s;">
        
        <!-- Header Section with Red Gradient -->
        <div class="bg-primary-custom rounded-4 p-4 mb-4 text-white shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">Post Office Dashboard</h1>
                    <p class="opacity-75 mb-0">Welcome back! Here's your issue reporting overview.</p>
                </div>
                <button class="btn btn-light btn-lg rounded-circle d-md-none" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
        
        <!-- Stats Cards Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-card-icon rounded-3 p-3 me-3" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-clock fs-3" style="color: #991b1b;"></i>
                            </div>
                            <div>
                                <h3 class="h2 fw-bold mb-0" style="color: #991b1b;">{{ $stats['pending'] ?? 0 }}</h3>
                                <span class="text-muted small">Pending Issues</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-card-icon rounded-3 p-3 me-3" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-arrow-repeat fs-3" style="color: #991b1b;"></i>
                            </div>
                            <div>
                                <h3 class="h2 fw-bold mb-0" style="color: #991b1b;">{{ $stats['in_progress'] ?? 0 }}</h3>
                                <span class="text-muted small">In Progress</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-card-icon rounded-3 p-3 me-3" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-check-circle fs-3" style="color: #991b1b;"></i>
                            </div>
                            <div>
                                <h3 class="h2 fw-bold mb-0" style="color: #991b1b;">{{ $stats['resolved'] ?? 0 }}</h3>
                                <span class="text-muted small">Resolved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="stat-card-icon rounded-3 p-3 me-3" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-file-earmark fs-3" style="color: #991b1b;"></i>
                            </div>
                            <div>
                                <h3 class="h2 fw-bold mb-0" style="color: #991b1b;">{{ $stats['total'] ?? 0 }}</h3>
                                <span class="text-muted small">Total Reported</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <a href="{{ url('reportIssueForm') }}" class="btn btn-primary-custom w-100 py-3 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #991b1b, #7f1d1d);">
                    <i class="bi bi-plus-circle me-2"></i> New Issue
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="#" class="btn btn-outline-primary-custom w-100 py-3 rounded-4 shadow-sm" style="border-color: #991b1b; color: #991b1b;">
                    <i class="bi bi-search me-2"></i> Track Issue
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="#" class="btn btn-outline-primary-custom w-100 py-3 rounded-4 shadow-sm" style="border-color: #991b1b; color: #991b1b;">
                    <i class="bi bi-printer me-2"></i> Print Report
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="#" class="btn btn-outline-primary-custom w-100 py-3 rounded-4 shadow-sm" style="border-color: #991b1b; color: #991b1b;">
                    <i class="bi bi-headset me-2"></i> Help & Support
                </a>
            </div>
        </div>
        
        <!-- Recent Issues Table -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0" style="color: #991b1b;">
                        <i class="bi bi-list-check me-2"></i>Recent Issues
                    </h5>
                    <a href="#" class="text-decoration-none small" style="color: #991b1b;">View All <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="py-3">Service</th>
                    <th class="py-3">Category</th>
                    <th class="py-3">Description</th>     
                    <th class="py-3">Priority</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Date</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentComplaints as $complaint)
                <tr>
                    <td class="px-4">
                        <span class="fw-semibold" style="color: #991b1b;">{{ $complaint->complaint_id ?? $complaint->ticket_id ?? 'N/A' }}</span>
                    </td>
                    
                    <td class="py-3">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                            <i class="bi bi-building me-1"></i> {{ $complaint->service ?? 'N/A' }}
                        </span>
                    </td>
                    
                    <td class="py-3">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                            <i class="bi bi-tag me-1"></i> {{ $complaint->category ?? 'N/A' }}
                        </span>
                    </td>
                    
                    <td class="py-3">
                        <span class="small">{{ Str::limit($complaint->description ?? 'No description', 50) }}</span>
                    </td>
                    
                    <td class="py-3">
                        @php
                            $priority = strtolower($complaint->priority ?? 'medium');
                        @endphp
                        @if($priority == 'high' || $priority == 'critical')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #dc2626;">
                                <i class="bi bi-flag-fill me-1"></i> {{ ucfirst($priority) }}
                            </span>
                        @elseif($priority == 'medium')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #d97706;">
                                <i class="bi bi-flag me-1"></i> Medium
                            </span>
                        @else
                            <span class="badge px-3 py-2 rounded-pill" style="background: #059669;">
                                <i class="bi bi-flag me-1"></i> Low
                            </span>
                        @endif
                    </td>
                    
                    <td class="py-3">
                        @php
                            $status = $complaint->status ?? 'submitted';
                        @endphp
                        @if($status == 'submitted')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #991b1b;">
                                <i class="bi bi-clock me-1"></i> Submitted
                            </span>
                        @elseif($status == 'in_progress')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #d97706;">
                                <i class="bi bi-arrow-repeat me-1"></i> In Progress
                            </span>
                        @elseif($status == 'resolved')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #059669;">
                                <i class="bi bi-check-circle me-1"></i> Resolved
                            </span>
                        @elseif($status == 'escalated')
                            <span class="badge px-3 py-2 rounded-pill" style="background: #dc2626;">
                                <i class="bi bi-arrow-up-circle me-1"></i> Escalated
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill">{{ ucfirst($status) }}</span>
                        @endif
                    </td>
                    
                    <td class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i> 
                        {{ $complaint->submitted_at ? $complaint->submitted_at->format('Y-m-d') : 'N/A' }}
                    </td>
                    
                    <td class="px-4">
                        <a href="{{ route('complaints.show', $complaint->id) }}" class="btn btn-sm rounded-pill px-3" style="background: #991b1b; color: white; border: none;">
                            <i class="bi bi-eye me-1"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="bi bi-inbox display-4 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">No complaints found</p>
                        <small class="text-muted">Click "New Issue" to report your first complaint</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
        
        <!-- Tips Section -->
        <div class="row g-4 mt-2">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-2 me-2" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-check-lg" style="color: #991b1b;"></i>
                            </div>
                            <small class="text-muted">Be Specific in Descriptions</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-2 me-2" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-camera" style="color: #991b1b;"></i>
                            </div>
                            <small class="text-muted">Attach Photos When Possible</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-2 me-2" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-flag" style="color: #991b1b;"></i>
                            </div>
                            <small class="text-muted">Set Correct Priority Level</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-2 me-2" style="background: rgba(153, 27, 27, 0.1);">
                                <i class="bi bi-clock-history" style="color: #991b1b;"></i>
                            </div>
                            <small class="text-muted">Track Your Issues Regularly</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('active');
        });
        
        // Make table rows clickable
        document.querySelectorAll('.table tbody tr').forEach(row => {
            if (!row.querySelector('td[colspan]')) {
                const viewLink = row.querySelector('.btn-sm');
                if (viewLink) {
                    row.addEventListener('click', (e) => {
                        if (!e.target.closest('.btn')) {
                            window.location.href = viewLink.href;
                        }
                    });
                }
            }
        });
    </script>
</body>
</html>