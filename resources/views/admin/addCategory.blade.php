<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add New Category | SL Postal</title>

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
        .btn-cancel:hover {
            background: #cbd5e1;
        }
        .slug-preview {
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
        }
        .slug-preview code {
            background: #e2e8f0;
            padding: 3px 8px;
            border-radius: 6px;
            color: #991b1b;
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
                <i class="bi bi-tag"></i>
            </div>
            <div>
                <h1>Add New Category</h1>
                <p>Add a new service category to the complaint system</p>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="form-container">
        <form id="addCategoryForm" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <!-- Service Selection -->
            <div class="mb-4">
                <label class="form-label required-field">Select Service</label>
                <select name="service_id" id="service_id" class="form-select" required>
                    <option value="">-- Select a service --</option>
                    @php
                        use App\Models\Service;
                        $services = Service::where('is_active', 1)->orderBy('priority', 'asc')->get();
                    @endphp
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->service_name }} @if($service->service_code) ({{ $service->service_code }}) @endif</option>
                    @endforeach
                </select>
                <small class="text-muted">Choose which service this category belongs to</small>
            </div>

            <!-- Category Name -->
            <div class="mb-4">
                <label class="form-label required-field">Category Name</label>
                <input type="text" name="category_name" id="category_name" class="form-control" 
                       placeholder="e.g., Refund, Transfer, Name Change" required>
                <small class="text-muted">Enter the complaint category name</small>
            </div>

            <!-- Slug (Auto-generated) -->
            <div class="mb-4">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" id="slug" class="form-control" 
                       placeholder="auto-generated from category name" readonly style="background: #f8fafc;">
                <div class="slug-preview">
                    <i class="bi bi-link"></i> URL: <code>/categories/<span id="slugPreview">category-slug</span></code>
                </div>
            </div>

            <!-- SLA Hours -->
            <div class="mb-4">
                <label class="form-label required-field">SLA Hours</label>
                <input type="number" name="sla_hours" id="sla_hours" class="form-control" 
                       value="48" min="1" max="168" required>
                <small class="text-muted">Expected resolution time in hours (1-168 hours)</small>
            </div>

            <!-- Require Refund -->
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="require_refund" id="require_refund" value="1">
                    <label class="form-check-label fw-bold" for="require_refund">
                        <i class="bi bi-cash-stack"></i> Require Refund Information
                    </label>
                </div>
                <small class="text-muted">Enable if this category requires refund details</small>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Note:</strong> Categories help organize complaints by type. Each category can have its own SLA hours.
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-save"></i> Create Category
                </button>
                <a href="{{ route('admin.categories') }}" class="btn-cancel">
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

    // Auto-generate slug from category name
    const categoryNameInput = document.getElementById('category_name');
    const slugInput = document.getElementById('slug');
    const slugPreview = document.getElementById('slugPreview');

    function generateSlug(text) {
        if (!text) return 'category-slug';
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    categoryNameInput.addEventListener('input', function() {
        const slug = generateSlug(this.value);
        slugInput.value = slug;
        slugPreview.textContent = slug;
    });

    // Form validation
    document.getElementById('addCategoryForm').addEventListener('submit', function(e) {
        const service = document.getElementById('service_id').value;
        const categoryName = document.getElementById('category_name').value;
        const slaHours = document.getElementById('sla_hours').value;
        
        if (!service) {
            e.preventDefault();
            alert('Please select a service');
            return false;
        }
        
        if (!categoryName.trim()) {
            e.preventDefault();
            alert('Please enter category name');
            return false;
        }
        
        if (!slaHours || slaHours < 1 || slaHours > 168) {
            e.preventDefault();
            alert('Please enter valid SLA hours (1-168 hours)');
            return false;
        }
        
        const submitBtn = document.querySelector('.btn-submit');
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating...';
        submitBtn.disabled = true;
    });
</script>

</body>
</html>