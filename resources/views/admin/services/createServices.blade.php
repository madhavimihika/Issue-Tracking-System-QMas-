<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manage Services | Admin</title>

    <!-- Bootstrap 5 + Icons + custom style -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f8;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        /* ========= SIDEBAR (simulated partial) ========= */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(145deg, #1e2a3e 0%, #0f1a24 100%);
            color: #eef2ff;
            box-shadow: 4px 0 20px rgba(0,0,0,0.08);
            z-index: 1050;
            transition: all 0.2s;
        }

        .sidebar-header {
            padding: 28px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h3 {
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: -0.3px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-header h3 i {
            font-size: 1.8rem;
            color: #60a5fa;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 24px;
            margin: 6px 12px;
            border-radius: 14px;
            color: #cddbe9;
            font-weight: 500;
            transition: 0.2s;
            text-decoration: none;
        }

        .nav-link-custom i {
            font-size: 1.35rem;
            width: 28px;
        }

        .nav-link-custom:hover {
            background: #2c3e4e;
            color: white;
        }

        .nav-link-custom.active {
            background: #2c5f8a;
            color: white;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        /* main content */
        .main-content {
            margin-left: 260px;
            padding: 30px 40px;
        }

        /* page header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
            background: white;
            padding: 20px 28px;
            border-radius: 28px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02), 0 1px 2px rgba(0,0,0,0.03);
        }

        .header-content {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-icon {
            background: #eef2ff;
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 28px;
            font-size: 28px;
            color: #1e4a76;
        }

        .page-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            margin: 0;
            color: #0a2b3e;
        }

        .page-header p {
            margin: 6px 0 0;
            color: #4b5565;
        }

        .btn-primary-custom {
            background: #1e4a76;
            border: none;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: #0f3b5e;
            transform: translateY(-2px);
            color: white;
        }

        .card {
            border: none;
            border-radius: 28px;
            background: white;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .card-header {
            background: white;
            padding: 20px 28px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-header h5 {
            font-weight: 700;
            margin: 0;
            font-size: 1.35rem;
            color: #1f2a44;
        }

        .search-box {
            background: #f8fafc;
            border-radius: 48px;
            padding: 6px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #e2e8f0;
        }

        .search-box i {
            color: #7c8ba0;
            font-size: 1.2rem;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 8px 0;
            width: 220px;
            outline: none;
            font-weight: 500;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f9fafc;
            border-bottom: 1px solid #e9edf2;
            color: #334155;
            font-weight: 600;
            padding: 16px 20px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 18px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2f5;
            color: #1f2937;
            font-weight: 500;
        }

        .badge-priority {
            background: #fee2e2;
            color: #b91c1c;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-priority.high {
            background: #ffedea;
            color: #c2410c;
        }

        .badge-priority.medium {
            background: #fff3e3;
            color: #b45309;
        }

        .badge-priority.low {
            background: #e6f7ec;
            color: #2b6e3c;
        }

        .status-badge {
            background: #dff9e6;
            color: #1e7b48;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge.inactive {
            background: #f1f3f4;
            color: #5a6874;
        }

        .category-badge {
            background: #eef2ff;
            color: #1e4a76;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-block;
            margin: 2px 4px 2px 0;
        }

        .action-icons i {
            font-size: 1.2rem;
            margin: 0 8px;
            cursor: pointer;
            transition: 0.1s;
            color: #6c7a91;
        }

        .action-icons i:hover {
            color: #1e4a76;
            transform: scale(1.05);
        }

        /* modal style */
        .modal-custom .modal-content {
            border-radius: 28px;
            border: none;
        }

        .form-control, .form-select {
            border-radius: 16px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .table-responsive {
                overflow-x: auto;
            }
        }

        .icon-preview {
            width: 38px;
            height: 38px;
            background: #eef2ff;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #2c5f8a;
        }
    </style>
</head>
<body>

<!-- Sidebar partial simulation -->
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="bi bi-chat-dots-fill"></i> ComplainHub</h3>
    </div>
    <div>
        <a href="#" class="nav-link-custom">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="#" class="nav-link-custom active">
            <i class="bi bi-grid"></i> Manage Services
        </a>
        <a href="#" class="nav-link-custom">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="#" class="nav-link-custom">
            <i class="bi bi-chat-text"></i> Complaints
        </a>
        <a href="#" class="nav-link-custom">
            <i class="bi bi-gear"></i> Settings
        </a>
    </div>
</div>

<div class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-grid"></i>
            </div>
            <div>
                <h1>Manage Services</h1>
                <p>Manage all services in the complaint system</p>
            </div>
        </div>
        <!-- Trigger modal for Add Service -->
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addServiceModal">
            <i class="bi bi-plus-circle"></i> Add New Service
        </button>
    </div>

    <!-- Success alert (dynamic) -->
    <div id="alertContainer"></div>

    <div class="card">
        <div class="card-header">
            <h5>All Services</h5>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" placeholder="Search services...">
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Icon</th>
                        <th>Service Code</th>
                        <th>Service Name</th>
                        <th>Categories</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="servicesTableBody">
                    <!-- Services will be dynamically loaded from localStorage / default data -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD SERVICE MODAL (services one) -->
<div class="modal fade modal-custom" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="addServiceModalLabel"><i class="bi bi-plus-circle-fill me-2 text-primary"></i>Add New Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-3">
                <form id="addServiceForm">
                    <div class="mb-3">
                        <label class="form-label">Service Name *</label>
                        <input type="text" class="form-control" id="serviceName" placeholder="e.g., Technical Support" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Code *</label>
                        <input type="text" class="form-control" id="serviceCode" placeholder="e.g., SVC-TECH-01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon Class (Bootstrap Icon) *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="serviceIcon" placeholder="bi bi-wrench" value="bi bi-gear">
                            <span class="input-group-text bg-light"><i id="iconPreview" class="bi bi-gear"></i></span>
                        </div>
                        <small class="text-muted">Use any Bootstrap icon class: bi bi-laptop, bi bi-chat, etc.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories (comma separated)</label>
                        <input type="text" class="form-control" id="categoriesInput" placeholder="e.g., Hardware, Software, Network">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priority Level</label>
                        <select class="form-select" id="prioritySelect">
                            <option value="High">High</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="statusSelect">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 py-2"><i class="bi bi-save"></i> Create Service</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Service Modal (hidden, dynamically filled) -->
<div class="modal fade modal-custom" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-3">
                <form id="editServiceForm">
                    <input type="hidden" id="editServiceId">
                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" class="form-control" id="editServiceName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Code</label>
                        <input type="text" class="form-control" id="editServiceCode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon Class</label>
                        <input type="text" class="form-control" id="editServiceIcon">
                        <span class="mt-1 d-inline-block"><i id="editIconPreview" class="bi bi-gear"></i> Preview</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories (comma)</label>
                        <input type="text" class="form-control" id="editCategoriesInput">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <select class="form-select" id="editPrioritySelect">
                            <option>High</option><option>Medium</option><option>Low</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="editStatusSelect">
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">Update Service</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ---------- DATA MANAGEMENT ----------
    let services = [];

    // Load from localStorage or seed default data
    function loadInitialData() {
        const stored = localStorage.getItem('adminServices');
        if(stored) {
            services = JSON.parse(stored);
        } else {
            // default seed services
            services = [
                { id: 1, name: "IT Helpdesk", code: "SVC-IT01", icon: "bi bi-laptop", categories: ["Hardware","Software"], priority: "High", status: "Active", createdAt: "2025-01-10" },
                { id: 2, name: "Facility Maintenance", code: "SVC-FAC02", icon: "bi bi-building", categories: ["Plumbing","Electrical"], priority: "Medium", status: "Active", createdAt: "2025-02-14" },
                { id: 3, name: "HR Support", code: "SVC-HR03", icon: "bi bi-people", categories: ["Payroll","Benefits"], priority: "Low", status: "Inactive", createdAt: "2025-02-20" }
            ];
            saveToLocal();
        }
        renderServicesTable();
    }

    function saveToLocal() {
        localStorage.setItem('adminServices', JSON.stringify(services));
    }

    // Helper: format categories array to badges
    function renderCategories(categoriesArr) {
        if(!categoriesArr || categoriesArr.length === 0) return '<span class="text-muted">—</span>';
        return categoriesArr.map(cat => `<span class="category-badge">${escapeHtml(cat)}</span>`).join(' ');
    }

    // simple escape
    function escapeHtml(str) {
        if(!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if(m === '&') return '&amp;';
            if(m === '<') return '&lt;';
            if(m === '>') return '&gt;';
            return m;
        });
    }

    function getPriorityClass(priority) {
        if(priority === 'High') return 'badge-priority high';
        if(priority === 'Medium') return 'badge-priority medium';
        return 'badge-priority low';
    }

    function renderServicesTable(filterText = '') {
        const tbody = document.getElementById('servicesTableBody');
        if(!tbody) return;
        let filtered = [...services];
        if(filterText.trim() !== '') {
            const lowerFilter = filterText.toLowerCase();
            filtered = services.filter(s => 
                s.name.toLowerCase().includes(lowerFilter) || 
                s.code.toLowerCase().includes(lowerFilter) ||
                (s.categories && s.categories.some(cat => cat.toLowerCase().includes(lowerFilter)))
            );
        }
        if(filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-5 text-muted">No services found</td></tr>`;
            return;
        }
        tbody.innerHTML = filtered.map(service => {
            const catHtml = renderCategories(service.categories || []);
            const statusClass = service.status === 'Active' ? 'status-badge' : 'status-badge inactive';
            const priorityClass = getPriorityClass(service.priority);
            const iconHtml = `<div class="icon-preview"><i class="${service.icon}"></i></div>`;
            return `
                <tr data-id="${service.id}">
                    <td>#${service.id}</td>
                    <td>${iconHtml}</td>
                    <td><span class="fw-semibold">${escapeHtml(service.code)}</span></td>
                    <td><strong>${escapeHtml(service.name)}</strong></td>
                    <td>${catHtml}</td>
                    <td><span class="${priorityClass}">${service.priority}</span></td>
                    <td><span class="${statusClass}">${service.status}</span></td>
                    <td><small>${service.createdAt || '2025-03-01'}</small></td>
                    <td class="action-icons">
                        <i class="bi bi-pencil-square" onclick="openEditModal(${service.id})" title="Edit"></i>
                        <i class="bi bi-trash3" onclick="deleteService(${service.id})" title="Delete"></i>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Add new service (triggered from modal)
    function addServiceFromForm(event) {
        event.preventDefault();
        const name = document.getElementById('serviceName').value.trim();
        const code = document.getElementById('serviceCode').value.trim();
        let icon = document.getElementById('serviceIcon').value.trim();
        if(!icon) icon = "bi bi-gear";
        const categoriesRaw = document.getElementById('categoriesInput').value.trim();
        const categories = categoriesRaw ? categoriesRaw.split(',').map(c => c.trim()).filter(c => c) : [];
        const priority = document.getElementById('prioritySelect').value;
        const status = document.getElementById('statusSelect').value;
        
        if(!name || !code) {
            showAlert('Service Name and Code are required!', 'danger');
            return;
        }
        // check code uniqueness
        if(services.some(s => s.code.toLowerCase() === code.toLowerCase())) {
            showAlert(`Service code "${code}" already exists.`, 'danger');
            return;
        }
        const newId = services.length > 0 ? Math.max(...services.map(s => s.id)) + 1 : 4;
        const today = new Date().toISOString().slice(0,10);
        const newService = {
            id: newId,
            name: name,
            code: code,
            icon: icon,
            categories: categories,
            priority: priority,
            status: status,
            createdAt: today
        };
        services.push(newService);
        saveToLocal();
        renderServicesTable(document.getElementById('searchInput').value);
        // reset form & close modal
        document.getElementById('addServiceForm').reset();
        document.getElementById('serviceIcon').value = "bi bi-gear";
        const modalEl = document.getElementById('addServiceModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        showAlert(`Service "${name}" added successfully!`, 'success');
    }

    // delete service
    window.deleteService = function(id) {
        if(confirm('Are you sure you want to delete this service?')) {
            services = services.filter(s => s.id !== id);
            saveToLocal();
            renderServicesTable(document.getElementById('searchInput').value);
            showAlert('Service deleted.', 'success');
        }
    }

    // open edit modal with data
    window.openEditModal = function(id) {
        const service = services.find(s => s.id === id);
        if(!service) return;
        document.getElementById('editServiceId').value = service.id;
        document.getElementById('editServiceName').value = service.name;
        document.getElementById('editServiceCode').value = service.code;
        document.getElementById('editServiceIcon').value = service.icon || 'bi bi-gear';
        const categoriesStr = (service.categories || []).join(', ');
        document.getElementById('editCategoriesInput').value = categoriesStr;
        document.getElementById('editPrioritySelect').value = service.priority;
        document.getElementById('editStatusSelect').value = service.status;
        // preview icon
        const previewIcon = document.getElementById('editIconPreview');
        if(previewIcon) {
            previewIcon.className = service.icon || 'bi bi-gear';
        }
        // update preview on icon change
        const iconInput = document.getElementById('editServiceIcon');
        const updatePreview = () => {
            const val = iconInput.value.trim();
            if(val) previewIcon.className = val;
            else previewIcon.className = 'bi bi-gear';
        };
        iconInput.oninput = updatePreview;
        updatePreview();
        
        const editModal = new bootstrap.Modal(document.getElementById('editServiceModal'));
        editModal.show();
    }

    // update submit
    function handleEditSubmit(e) {
        e.preventDefault();
        const id = parseInt(document.getElementById('editServiceId').value);
        const index = services.findIndex(s => s.id === id);
        if(index === -1) return;
        const newName = document.getElementById('editServiceName').value.trim();
        const newCode = document.getElementById('editServiceCode').value.trim();
        let newIcon = document.getElementById('editServiceIcon').value.trim();
        if(!newIcon) newIcon = "bi bi-gear";
        const categoriesRaw = document.getElementById('editCategoriesInput').value.trim();
        const categories = categoriesRaw ? categoriesRaw.split(',').map(c => c.trim()).filter(c => c) : [];
        const priority = document.getElementById('editPrioritySelect').value;
        const status = document.getElementById('editStatusSelect').value;
        if(!newName || !newCode) {
            showAlert('Name and Code cannot be empty', 'danger');
            return;
        }
        // unique code except self
        if(services.some((s,i) => s.code.toLowerCase() === newCode.toLowerCase() && i !== index)) {
            showAlert('Service code already used by another service.', 'danger');
            return;
        }
        services[index] = {
            ...services[index],
            name: newName,
            code: newCode,
            icon: newIcon,
            categories: categories,
            priority: priority,
            status: status,
        };
        saveToLocal();
        renderServicesTable(document.getElementById('searchInput').value);
        const modalEl = document.getElementById('editServiceModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        showAlert('Service updated successfully', 'success');
    }

    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show mb-4`;
        alertDiv.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        const container = document.getElementById('alertContainer');
        container.innerHTML = '';
        container.appendChild(alertDiv);
        setTimeout(() => {
            if(alertDiv && alertDiv.remove) alertDiv.remove();
        }, 4000);
    }

    // live search
    document.getElementById('searchInput')?.addEventListener('input', (e) => {
        renderServicesTable(e.target.value);
    });

    // icon preview in add modal
    const iconField = document.getElementById('serviceIcon');
    const iconPreviewSpan = document.getElementById('iconPreview');
    if(iconField && iconPreviewSpan) {
        iconField.addEventListener('input', () => {
            let val = iconField.value.trim();
            if(val === '') val = 'bi bi-gear';
            iconPreviewSpan.className = val;
        });
    }

    // attach form listeners
    document.getElementById('addServiceForm')?.addEventListener('submit', addServiceFromForm);
    document.getElementById('editServiceForm')?.addEventListener('submit', handleEditSubmit);

    // on page load
    loadInitialData();
</script>
</body>
</html>