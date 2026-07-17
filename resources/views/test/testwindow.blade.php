<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports | Issue Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #0066cc;
            --secondary: #764ba2;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #dc3545 0%, #dc3545 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            font-weight: 600;
        }
        
        .sidebar-header img.logo {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 10px;
            border: 2px solid rgba(255,255,255,0.2);
        }
        
        .nav-links {
            padding: 20px 15px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        
        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .nav-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            font-weight: 500;
        }
        
        .nav-item i {
            font-size: 18px;
            width: 24px;
        }
        
        /* Page Header */
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .page-title p {
            color: #64748b;
            margin: 0;
        }
        
        
        .search-filter-bar {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            
        }
        
        .search-box input {
            padding-left: 45px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            height: 45px;
        }
        
        .filter-dropdown {
            min-width: 150px;
        }
        
       
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .report-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .report-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }
        
        .report-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--primary);
        }
        
        .report-card.pending::before { background: var(--warning); }
        .report-card.in-progress::before { background: var(--info); }
        .report-card.resolved::before { background: var(--success); }
        .report-card.escalated::before { background: var(--danger); }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .report-id {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .status-badge {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .badge-pending { background: #ffc107; color: #000; }
        .badge-in-progress { background: #0d6efd; color: white; }
        .badge-resolved { background: #198754; color: white; }
        .badge-escalated { background: #dc3545; color: white; }
        
        .priority-tag {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 12px;
            margin-left: 8px;
        }
        
        .priority-high { background: #fee2e2; color: #dc2626; }
        .priority-medium { background: #fef3c7; color: #d97706; }
        .priority-low { background: #d1fae5; color: #059669; }
        
        .report-info {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .info-label {
            color: #64748b;
            min-width: 120px;
        }
        
        .info-value {
            color: #1e293b;
            font-weight: 500;
        }
        
        .report-description {
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        
        .report-date {
            color: #94a3b8;
            font-size: 13px;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-view {
            padding: 6px 15px;
            font-size: 13px;
            border-radius: 8px;
        }
        
        /* Pagination */
        .pagination-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        .page-info {
            color: #64748b;
            font-size: 14px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        .empty-icon {
            font-size: 64px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }
        
       
        .mobile-toggle {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: flex;
            }
            
            .search-box {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0">
                <img class="logo" src="sl_postal_logo.jpg" alt="SL Postal Logo">
                SL Postal
            </h4>
            <small class="text-light">Issue Tracking System</small>
        </div>
        
        <div class="user-info px-3 py-4">
            <div class="d-flex align-items-center">
                <div class="avatar bg-light text-dark rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 40px; height: 40px; font-weight: bold;">
                    BR
                </div>
                <div>
                    <h6 class="mb-0">Branch User</h6>
                    <small class="text-light">Colombo Main Branch</small>
                </div>
            </div>
        </div>




        <div>
            <div>
                <label>Add New Branch</label>
                <label></label>
            </div>
            <div>
            </div>


        </div>
       
        {{-- <div class="nav-links">
            <a href="branchDashboard.html" class="nav-item">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="reportIssueForm.html" class="nav-item">
                <i class="bi bi-plus-circle"></i>
                <span>Report New Issue</span>
            </a>
            <a href="myReports.html" class="nav-item active">
                <i class="bi bi-list-task"></i>
                <span>My Reports</span>
                <span class="badge bg-light text-dark ms-auto">24</span>
            </a>
            <a href="#" class="nav-item">
                <i class="bi bi-clock-history"></i>
                <span>Recent Activity</span>
            </a>
            <a href="#" class="nav-item">
                <i class="bi bi-file-earmark-text"></i>
                <span>Reports</span>
            </a>
            <a href="#" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="#" class="nav-item" style="color: #fca5a5;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div> --}}
        
        <div class="mt-auto px-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <small class="text-light d-block mb-2">Branch Code: COL-001</small>
            <small class="text-light d-block">Last Login: Today, 10:30 AM</small>
        </div>
    </div>
    
  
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
                <input type="text" class="form-control" placeholder="Search reports by ID, description, or category...">
            </div>
            
            <select class="form-select filter-dropdown" style="max-width: 200px;">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="in-progress">In Progress</option>
                <option value="resolved">Resolved</option>
                <option value="escalated">Escalated</option>
            </select>
            
            <select class="form-select filter-dropdown" style="max-width: 200px;">
                <option value="all">All Categories</option>
                <option value="network">Network Issues</option>
                <option value="hardware">Hardware</option>
                <option value="software">Software</option>
                <option value="facilities">Facilities</option>
            </select>
            
            <button class="btn btn-outline-primary">
                <i class="bi bi-funnel"></i> Apply Filters
            </button>
        </div>
        
       
        <div class="report-grid">
           
            <div class="report-card in-progress">
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-001</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-in-progress">In Progress</span>
                            <span class="priority-tag priority-high">High Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 2 days ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Network Issue</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">SLT Internet</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Assigned To:</div>
                        <div class="info-value">Network Team</div>
                    </div>
                </div>
                
                <div class="report-description">
                    Internet connectivity completely lost at counter 3 since morning. Unable to process any online transactions...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Reported: 15 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-secondary btn-view">
                            <i class="bi bi-chat"></i>
                        </button>
                    </div>
                </div>
            </div>
            
          
            <div class="report-card resolved">
                {{-- report card 2 --}}
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-002</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-resolved">Resolved</span>
                            <span class="priority-tag priority-medium">Medium Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 3 days ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Hardware</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">Printer Maintenance</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Resolved By:</div>
                        <div class="info-value">IT Support Team</div>
                    </div>
                </div>
                
                <div class="report-description">
                    Printer not responding at counter 5. Paper jams and error codes displayed. Affecting receipt printing...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Resolved: 14 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-success btn-view">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            
            <div class="report-card pending">
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-003</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-pending">Pending</span>
                            <span class="priority-tag priority-low">Low Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 5 days ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Facilities</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">Air Conditioning</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Department:</div>
                        <div class="info-value">Maintenance</div>
                    </div>
                </div>
                
                <div class="report-description">
                    AC not working in customer waiting area. Room temperature too high causing discomfort to visitors...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Reported: 12 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-warning btn-view">
                            <i class="bi bi-exclamation"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Report Card 4 -->
            <div class="report-card escalated">
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-004</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-escalated">Escalated</span>
                            <span class="priority-tag priority-high">High Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 1 week ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Software</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">Postal System</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Escalated To:</div>
                        <div class="info-value">Senior Management</div>
                    </div>
                </div>
                
                <div class="report-description">
                    Critical system login error preventing access to customer database. Multiple users affected across all counters...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Reported: 10 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-danger btn-view">
                            <i class="bi bi-flag"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Report Card 5 -->
            <div class="report-card in-progress">
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-005</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-in-progress">In Progress</span>
                            <span class="priority-tag priority-medium">Medium Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 2 days ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Network Issue</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">Internet Connection</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Assigned To:</div>
                        <div class="info-value">IT Department</div>
                    </div>
                </div>
                
                <div class="report-description">
                    Slow internet speed affecting transaction processing. Takes 2-3 minutes to complete single transaction...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Reported: 15 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-secondary btn-view">
                            <i class="bi bi-chat"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Report Card 6 -->
            <div class="report-card resolved">
                <div class="report-header">
                    <div>
                        <div class="report-id">ISS-2024-006</div>
                        <div class="d-flex align-items-center mt-1">
                            <span class="status-badge badge-resolved">Resolved</span>
                            <span class="priority-tag priority-low">Low Priority</span>
                        </div>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <i class="bi bi-clock"></i> 1 week ago
                    </div>
                </div>
                
                <div class="report-info">
                    <div class="info-row">
                        <div class="info-label">Category:</div>
                        <div class="info-value">Facilities</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Service:</div>
                        <div class="info-value">Lighting</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Resolved By:</div>
                        <div class="info-value">Maintenance Team</div>
                    </div>
                </div>
                
                <div class="report-description">
                    Broken fluorescent lights in corridor area creating dark spots. Safety concern for evening operations...
                </div>
                
                <div class="report-footer">
                    <div class="report-date">
                        Resolved: 9 Jan 2024
                    </div>
                    <div class="action-buttons">
                        <a href="report-detail.html" class="btn btn-primary btn-view">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <button class="btn btn-outline-success btn-view">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="page-info" tabindex="0">
                    Showing 1-6 of 24 reports
                </div>
                <nav>
                    <ul class="pagination mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    
    <script>
        // Mobile sidebar toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Search functionality
        document.querySelector('.search-box input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const reportCards = document.querySelectorAll('.report-card');
            
            reportCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
        
        // Filter by status
        document.querySelector('.filter-dropdown').addEventListener('change', function(e) {
            const status = e.target.value;
            const reportCards = document.querySelectorAll('.report-card');
            
            if (status === 'all') {
                reportCards.forEach(card => card.style.display = 'block');
                return;
            }
            
            reportCards.forEach(card => {
                const cardStatus = card.classList.contains(status) ? status : '';
                if (cardStatus === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>