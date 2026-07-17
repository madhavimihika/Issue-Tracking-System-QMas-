<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Category Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/allInone.css') }}">
    
    <style>
        :root {
            --admin-primary: #991b1b;
            --admin-primary-dark: #7f1d1d;
            --admin-primary-light: #dc2626;
            --admin-secondary: #1e293b;
            --admin-accent: #f59e0b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        }

        /* Header */
        .admin-header {
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-primary-dark) 100%);
            border-radius: 20px;
            padding: 25px 35px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(153, 27, 27, 0.2);
        }

        .admin-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 20px 20px;
            transform: rotate(30deg);
        }

        .admin-header h3 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 8px 0;
            position: relative;
            z-index: 1;
        }

        .admin-header p {
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 22px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(153, 27, 27, 0.15);
        }

        .stat-info h6 {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-info h3 {
            color: var(--admin-primary-dark);
            font-size: 32px;
            font-weight: 800;
            margin: 0;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .icon-services { background: linear-gradient(135deg, #fee2e2, #fecaca); color: var(--admin-primary); }
        .icon-categories { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }
        .icon-active { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #059669; }
        .icon-inactive { background: linear-gradient(135deg, #fed7aa, #ffedd5); color: #d97706; }

        /* Add Button */
        .btn-add {
            background: white;
            color: var(--admin-primary);
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        /* Services Grid */
        .services-section h5 {
            color: var(--admin-secondary);
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .service-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(153, 27, 27, 0.1);
            border-color: var(--admin-primary-light);
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .service-header h5 {
            font-weight: 700;
            color: var(--admin-secondary);
            margin: 0;
            font-size: 18px;
        }

        .service-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--admin-primary);
            font-size: 20px;
        }

        .badge-count {
            background: #f1f5f9;
            color: var(--admin-secondary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 12px;
        }

        .category-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            background: #f1f5f9;
            color: #475569;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 500;
        }

        /* Table Card */
        .card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: none;
        }

        .card-header {
            background: white;
            padding: 20px 25px;
            border-bottom: 2px solid #f0f2f5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-header h5 {
            color: var(--admin-secondary);
            font-weight: 700;
            margin: 0;
            font-size: 18px;
        }

        .search-box {
            position: relative;
            min-width: 250px;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .search-box input {
            width: 100%;
            padding: 10px 12px 10px 38px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background: #f8fafc;
            color: var(--admin-secondary);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f0f2f5;
        }

        .table tbody tr:hover {
            background: #fef2f2;
        }

        /* Badges */
        .badge-service {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: var(--admin-primary);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-active {
            background: #d1fae5;
            color: #059669;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #dc2626;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        code {
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 11px;
            color: #d97706;
        }

        /* Action Buttons */
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 3px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: white;
            transform: scale(1.05);
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
            transform: scale(1.05);
        }

        .btn-toggle {
            background: #f1f5f9;
            color: #64748b;
        }

        .btn-toggle:hover {
            background: var(--admin-primary);
            color: white;
            transform: scale(1.05);
        }

        /* Pagination */
        .pagination {
            padding: 20px;
            margin: 0;
            justify-content: flex-end;
            gap: 5px;
        }

        .pagination .page-link {
            color: var(--admin-primary);
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 8px 14px;
            font-weight: 500;
        }

        .pagination .page-item.active .page-link {
            background: var(--admin-primary);
            border-color: var(--admin-primary);
            color: white;
        }

        /* Modal */
        .modal-header {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-primary-dark));
            color: white;
            border: none;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                gap: 20px;
            }
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            .services-grid {
                grid-template-columns: 1fr;
            }
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .search-box {
                width: 100%;
            }
            .table-responsive {
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

@include('partials.sidebarAdmin')

<div class="main-content">
    <!-- Header -->
    <div class="admin-header">
        <div>
            <h3><i class="bi bi-grid me-2"></i>Category Management</h3>
            <p>Manage your service categories and complaint types efficiently</p>
        </div>
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-circle"></i>
            Add New Category
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <h6>Total Services</h6>
                <h3>8</h3>
            </div>
            <div class="stat-icon icon-services">
                <i class="bi bi-grid"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <h6>Total Categories</h6>
                <h3>24</h3>
            </div>
            <div class="stat-icon icon-categories">
                <i class="bi bi-tags"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <h6>Active Categories</h6>
                <h3>18</h3>
            </div>
            <div class="stat-icon icon-active">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <h6>Inactive Categories</h6>
                <h3>6</h3>
            </div>
            <div class="stat-icon icon-inactive">
                <i class="bi bi-exclamation-circle"></i>
            </div>
        </div>
    </div>

    <!-- Services Overview -->
    <div class="services-section">
        <h5><i class="bi bi-star-fill me-2" style="color: #f59e0b;"></i>Services Overview</h5>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-header">
                    <h5>SLT</h5>
                    <div class="service-icon">
                        <i class="bi bi-wifi"></i>
                    </div>
                </div>
                <span class="badge-count">3 categories</span>
                <div class="category-tags">
                    <span class="tag">Refund</span>
                    <span class="tag">Transfer</span>
                    <span class="tag">Cancel</span>
                </div>
            </div>
            <div class="service-card">
                <div class="service-header">
                    <h5>Water Bill</h5>
                    <div class="service-icon">
                        <i class="bi bi-droplet"></i>
                    </div>
                </div>
                <span class="badge-count">3 categories</span>
                <div class="category-tags">
                    <span class="tag">Refund</span>
                    <span class="tag">Transfer</span>
                    <span class="tag">Cancel</span>
                </div>
            </div>
            <div class="service-card">
                <div class="service-header">
                    <h5>Holiday Home</h5>
                    <div class="service-icon">
                        <i class="bi bi-house"></i>
                    </div>
                </div>
                <span class="badge-count">2 categories</span>
                <div class="category-tags">
                    <span class="tag">Postpone</span>
                    <span class="tag">Cancel</span>
                </div>
            </div>
            <div class="service-card">
                <div class="service-header">
                    <h5>User Registration</h5>
                    <div class="service-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
                <span class="badge-count">2 categories</span>
                <div class="category-tags">
                    <span class="tag">New Registration</span>
                    <span class="tag">Office Change</span>
                </div>
            </div>
            <div class="service-card">
                <div class="service-header">
                    <h5>Mobitel</h5>
                    <div class="service-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                </div>
                <span class="badge-count">2 categories</span>
                <div class="category-tags">
                    <span class="tag">Transfer</span>
                    <span class="tag">Refund</span>
                </div>
            </div>
            <div class="service-card">
                <div class="service-header">
                    <h5>Insurance</h5>
                    <div class="service-icon">
                        <i class="bi bi-shield"></i>
                    </div>
                </div>
                <span class="badge-count">3 categories</span>
                <div class="category-tags">
                    <span class="tag">Refund</span>
                    <span class="tag">Transfer</span>
                    <span class="tag">Cancel</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card">
        <div class="card-header">
            <h5><i class="bi bi-table me-2"></i>All Categories</h5>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search categories...">
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Service</th>
                        <th>Slug</th>
                        <th>SLA Hours</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#001</td>
                        <td><strong>Refund</strong></td>
                        <td><span class="badge-service">SLT</span></td>
                        <td><code>refund</code></td>
                        <td>48 hrs</td>
                        <td><span class="badge-active">Active</span></td>
                        <td>2026-02-10</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(1)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(1)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(1)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                    <tr>
                        <td>#002</td>
                        <td><strong>Transfer to correct number</strong></td>
                        <td><span class="badge-service">SLT</span></td>
                        <td><code>transfer-number</code></td>
                        <td>24 hrs</td>
                        <td><span class="badge-active">Active</span></td>
                        <td>2026-02-10</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(2)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(2)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(2)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                    <tr>
                        <td>#003</td>
                        <td><strong>Cancel the refund request</strong></td>
                        <td><span class="badge-service">Water Bill</span></td>
                        <td><code>cancel-refund</code></td>
                        <td>72 hrs</td>
                        <td><span class="badge-active">Active</span></td>
                        <td>2026-02-09</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(3)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(3)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(3)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                    <tr>
                        <td>#004</td>
                        <td><strong>Postpone the date</strong></td>
                        <td><span class="badge-service">Holiday Home</span></td>
                        <td><code>postpone-date</code></td>
                        <td>24 hrs</td>
                        <td><span class="badge-inactive">Inactive</span></td>
                        <td>2026-02-08</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(4)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(4)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(4)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                    <tr>
                        <td>#005</td>
                        <td><strong>Name Change</strong></td>
                        <td><span class="badge-service">PMT</span></td>
                        <td><code>name-change</code></td>
                        <td>48 hrs</td>
                        <td><span class="badge-active">Active</span></td>
                        <td>2026-02-07</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(5)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(5)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(5)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                    <tr>
                        <td>#006</td>
                        <td><strong>New registration</strong></td>
                        <td><span class="badge-service">NSB</span></td>
                        <td><code>new-registration</code></td>
                        <td>24 hrs</td>
                        <td><span class="badge-active">Active</span></td>
                        <td>2026-02-06</td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editCategory(6)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteCategory(6)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button class="btn-action btn-toggle" onclick="toggleStatus(6)">
                                <i class="bi bi-power"></i>
                            </button>
                         </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">4</a></li>
            <li class="page-item"><a class="page-link" href="#">5</a></li>
            <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Add New Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Service</label>
                        <select class="form-select">
                            <option selected disabled>Choose a service...</option>
                            <option>SLT</option>
                            <option>Water Bill</option>
                            <option>Holiday Home</option>
                            <option>User Registration</option>
                            <option>Mobitel</option>
                            <option>Insurance Companies</option>
                            <option>NSB</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category Name</label>
                        <input type="text" class="form-control" placeholder="e.g., Refund, Transfer, Cancel">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">SLA Hours</label>
                        <input type="number" class="form-control" value="48">
                        <small class="text-muted">Expected resolution time in hours</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="activeSwitch" checked>
                            <label class="form-check-label" for="activeSwitch">Active</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" style="background: linear-gradient(135deg, #991b1b, #7f1d1d); border: none;">
                    <i class="bi bi-check-circle"></i> Create Category
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Service</label>
                        <select class="form-select">
                            <option>SLT</option>
                            <option selected>Water Bill</option>
                            <option>Holiday Home</option>
                            <option>User Registration</option>
                            <option>Mobitel</option>
                            <option>Insurance Companies</option>
                            <option>NSB</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category Name</label>
                        <input type="text" class="form-control" value="Cancel the refund request">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">SLA Hours</label>
                        <input type="number" class="form-control" value="72">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editActiveSwitch" checked>
                            <label class="form-check-label" for="editActiveSwitch">Active</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" style="background: linear-gradient(135deg, #991b1b, #7f1d1d); border: none;">
                    <i class="bi bi-save"></i> Update Category
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc2626, #991b1b);">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-trash" style="font-size: 52px; color: #dc2626; margin-bottom: 15px;"></i>
                <p class="fw-bold mb-2">Are you sure you want to delete this category?</p>
                <p class="text-muted small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.createElement('button');
        menuToggle.className = 'mobile-toggle';
        menuToggle.innerHTML = '<i class="bi bi-list"></i>';
        menuToggle.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #991b1b;
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            display: none;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        `;
        
        document.body.appendChild(menuToggle);
        
        menuToggle.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) sidebar.style.transform = 'translateX(0)';
        });
        
        function checkWidth() {
            if (window.innerWidth <= 768) {
                menuToggle.style.display = 'block';
            } else {
                menuToggle.style.display = 'none';
                const sidebar = document.getElementById('sidebar');
                if (sidebar) sidebar.style.transform = 'translateX(0)';
            }
        }
        
        checkWidth();
        window.addEventListener('resize', checkWidth);
    });

    function editCategory(id) {
        new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
    }

    function deleteCategory(id) {
        new bootstrap.Modal(document.getElementById('deleteCategoryModal')).show();
    }

    function toggleStatus(id) {
        if (confirm('Toggle status for category ID: ' + id + '?')) {
            alert('Status toggled for category ID: ' + id);
        }
    }

    // Search functionality
    const searchInput = document.querySelector('.search-box input');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
</script>

</body>
</html>