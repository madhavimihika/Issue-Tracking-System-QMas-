<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add New Service | SL Postal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
    
    <style>
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-top: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
            outline: none;
        }
        .btn-submit {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(153, 27, 27, 0.3);
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #475569;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .icon-preview {
            width: 50px;
            height: 50px;
            background: #f1f5f9;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #991b1b;
            margin-left: 10px;
        }
        .required-field::after {
            content: " *";
            color: #dc2626;
        }
        .alert-info {
            background: #e0f2fe;
            border: none;
            color: #0369a1;
            border-radius: 12px;
            padding: 12px 15px;
        }
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            .d-flex.gap-3 {
                flex-direction: column;
            }
            .btn-submit, .btn-cancel {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebarAdmin')

<div class="main-content">
    
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="bi bi-grid"></i>
            </div>
            <div>
                <h1>Add New Service</h1>
                <p>Add a new service to the complaint system</p>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="form-container">
        <form id="addServiceForm" method="POST" action="{{ route('admin.services.store') }}">
            @csrf

            <!-- Service Code -->
            <div class="mb-4">
                <label class="form-label required-field">Service Code</label>
                <input type="text" name="service_code" id="service_code" class="form-control" 
                       placeholder="e.g., SLT, WATER, MOBITEL" required>
                <small class="text-muted">Unique identifier for the service (will be auto-uppercased)</small>
            </div>

            <!-- Service Name -->
            <div class="mb-4">
                <label class="form-label required-field">Service Name</label>
                <input type="text" name="service_name" id="service_name" class="form-control" 
                       placeholder="e.g., SLT, Water Bill, Mobitel" required>
                <small class="text-muted">Display name of the service</small>
            </div>

            <!-- Icon Class -->
            <div class="mb-4">
                <label class="form-label">Icon Class</label>
                <div class="d-flex align-items-center">
                    <input type="text" name="icon_class" id="icon_class" class="form-control" 
                           placeholder="e.g., bi-wifi, bi-phone, bi-building" value="bi-building">
                    <div class="icon-preview" id="iconPreview">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <small class="text-muted">Bootstrap icon class (bi-wifi, bi-phone, bi-building, etc.)</small>
                <div class="mt-2">
                    <span class="badge bg-secondary">bi-wifi</span>
                    <span class="badge bg-secondary">bi-phone</span>
                    <span class="badge bg-secondary">bi-building</span>
                    <span class="badge bg-secondary">bi-house</span>
                    <span class="badge bg-secondary">bi-droplet</span>
                    <span class="badge bg-secondary">bi-shield</span>
                    <span class="badge bg-secondary">bi-bank</span>
                    <span class="badge bg-secondary">bi-receipt</span>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="3" 
                          placeholder="Describe what this service offers..."></textarea>
                <small class="text-muted">Optional: Provide a brief description of this service</small>
            </div>

            <!-- Priority -->
            <div class="mb-4">
                <label class="form-label">Priority (Display Order)</label>
                <input type="number" name="priority" id="priority" class="form-control" 
                       placeholder="Leave empty for auto" min="1" max="100">
                <small class="text-muted">Lower numbers appear first. Leave empty to auto-assign.</small>
            </div>

            <!-- Status -->
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                    <label class="form-check-label fw-bold" for="is_active">
                        <i class="bi bi-check-circle text-success"></i> Active
                    </label>
                </div>
                <small class="text-muted">Inactive services won't appear in complaint forms</small>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Note:</strong> After adding a service, you can add categories under this service.
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-save"></i> Create Service
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn-cancel">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });

    // Icon preview
    const iconInput = document.getElementById('icon_class');
    const iconPreview = document.getElementById('iconPreview');

    iconInput.addEventListener('input', function() {
        const iconClass = this.value;
        if (iconClass) {
            iconPreview.innerHTML = `<i class="bi ${iconClass}"></i>`;
        } else {
            iconPreview.innerHTML = `<i class="bi bi-building"></i>`;
        }
    });

    // Auto uppercase service code
    const serviceCodeInput = document.getElementById('service_code');
    serviceCodeInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Form validation
    document.getElementById('addServiceForm').addEventListener('submit', function(e) {
        const serviceCode = document.getElementById('service_code').value;
        const serviceName = document.getElementById('service_name').value;
        
        if (!serviceCode.trim()) {
            e.preventDefault();
            alert('Please enter a service code');
            return false;
        }
        
        if (!serviceName.trim()) {
            e.preventDefault();
            alert('Please enter a service name');
            return false;
        }
        
        const submitBtn = document.querySelector('.btn-submit');
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating...';
        submitBtn.disabled = true;
    });
</script>

</body>
</html>