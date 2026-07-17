<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add Sub Post Office | SL Postal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInone.css') }}">
    
    <style>
        .form-container {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-top: 20px;
        }

        .field-group {
            margin-bottom: 25px;
        }

        .field-group label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
        }

        .field-group label .required {
            color: #dc2626;
            margin-left: 4px;
        }

        .field-group input, 
        .field-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .field-group input:focus, 
        .field-group select:focus {
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
            outline: none;
        }

        .field-group input:hover, 
        .field-group select:hover {
            border-color: #991b1b;
        }

        .btn-submit {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(153, 27, 27, 0.3);
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 14px 35px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f2f5;
        }

        .helper-text {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .helper-text i {
            color: #f59e0b;
            font-size: 20px;
        }

        .helper-text p {
            margin: 0;
            font-size: 13px;
            color: #92400e;
        }

        .row-custom {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        @media (max-width: 768px) {
            .row-custom {
                grid-template-columns: 1fr;
            }
            .form-container {
                padding: 20px;
            }
            .btn-group {
                flex-direction: column;
            }
            .btn-submit, .btn-cancel {
                width: 100%;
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
                <i class="bi bi-building-add"></i>
            </div>
            <div>
                <h1>Add Sub Post Office</h1>
                <p>Register a new Sub Post Office (Branch) into the system</p>
            </div>
        </div>
        <button class="mobile-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="form-container">
        <form action="/addBranch" method="POST">
            @csrf
            
            <div class="form-section active">
                <h3 class="mb-4" style="color: #1e293b; font-weight: 700;">
                    <i class="bi bi-building me-2" style="color: #991b1b;"></i>Branch Information
                </h3>

                <div class="helper-text">
                    <i class="bi bi-info-circle"></i>
                    <p>Please enter accurate branch details before submitting. All fields marked with <span class="text-danger">*</span> are required.</p>
                </div>

                <div class="row-custom">
                    <div class="field-group">
                        <label>Province (DPMG) <span class="required">*</span></label>
                        <select name="dpmg_id" class="form-select" id="dpmgSelect" required>
                            <option value="">-- Select Province --</option>
                            @if(!empty($dpmgs))
                                @foreach($dpmgs as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="field-group">
                        <label>Division <span class="required">*</span></label>
                        <select name="division_id" class="form-select" id="divSelect" required>
                            <option value="">-- Select Division --</option>
                            @if(!empty($divsuprtnds))
                                @foreach($divsuprtnds as $div)
                                    <option value="{{ $div->id }}" data-dpmg="{{ $div->dpmg_id }}">{{ $div->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="field-group">
                        <label>Parent Post Office (Control Office) <span class="required">*</span></label>
                        <select name="location_id" class="form-select" id="locationSelect" required>
                            <option value="">-- Select Parent Post Office --</option>
                            @if(!empty($locations))
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->location_id }}" data-div="{{ $loc->divsup_id }}">{{ $loc->name }} {{ $loc->shortcode ? ' (' . $loc->shortcode . ')' : '' }}</option>
                                @endforeach
                            @endif
                        </select>
                        <small class="text-muted">Select the main post office that controls this sub post office</small>
                    </div>

                    <div class="field-group">
                        <label>Branch Name <span class="required">*</span></label>
                        <input type="text" name="branch_name" placeholder="e.g., Kondavil Sub Post Office" required>
                    </div>

                    <div class="field-group">
                        <label>Branch Code</label>
                        <input type="text" name="branch_code" placeholder="e.g., SPO-001">
                        <small class="text-muted">Unique branch identifier (optional)</small>
                    </div>

                    <div class="field-group">
                        <label>Branch Location <span class="required">*</span></label>
                        <input type="text" name="address" placeholder="Enter complete address" required>
                    </div>

                    <div class="field-group">
                        <label>Contact Number</label>
                        <input type="tel" name="telephone" placeholder="e.g., 011-2 345 678">
                    </div>

                    <div class="field-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="branch@example.com">
                    </div>

                    <div class="field-group">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code" placeholder="e.g., 12345">
                    </div>
                </div>

                <div class="btn-group">
                    {{-- <a href="{{ route('admin.branches') }}" class="btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a> --}}
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle"></i>
                        Register Sub Post Office
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile sidebar toggle
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });

    // Cascading selects logic
    const allDivs = @json($divsuprtnds ?? []);
    const allLocations = @json($locations ?? []);

    const dpmgSelect = document.getElementById('dpmgSelect');
    const divSelect = document.getElementById('divSelect');
    const locationSelect = document.getElementById('locationSelect');

    function fillSelect(el, items, textFn, valueFn) {
        const defaultValue = el.getAttribute('data-default-value') || '';
        el.innerHTML = '<option value="">-- Select --</option>';
        items.forEach(function(item) {
            const opt = document.createElement('option');
            opt.value = valueFn(item);
            opt.textContent = textFn(item);
            if (String(opt.value) === String(defaultValue)) {
                opt.selected = true;
            }
            el.appendChild(opt);
        });
    }

    if (dpmgSelect) {
        dpmgSelect.addEventListener('change', function() {
            const id = this.value;
            if (!id) {
                fillSelect(divSelect, allDivs, d => d.name, d => d.id);
                locationSelect.innerHTML = '<option value="">-- Select Parent Post Office --</option>';
                return;
            }
            const filtered = allDivs.filter(d => String(d.dpmg_id) === String(id));
            fillSelect(divSelect, filtered, d => d.name, d => d.id);
            locationSelect.innerHTML = '<option value="">-- Select Parent Post Office --</option>';
        });
    }

    if (divSelect) {
        divSelect.addEventListener('change', function() {
            const id = this.value;
            if (!id) {
                locationSelect.innerHTML = '<option value="">-- Select Parent Post Office --</option>';
                return;
            }
            const filtered = allLocations.filter(l => String(l.divsup_id) === String(id));
            fillSelect(locationSelect, filtered, l => l.name + (l.shortcode ? ' (' + l.shortcode + ')' : ''), l => l.location_id);
        });
    }

    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const dpmg = dpmgSelect?.value;
            const division = divSelect?.value;
            const location = locationSelect?.value;
            const branchName = document.querySelector('input[name="branch_name"]')?.value;
            const address = document.querySelector('input[name="address"]')?.value;
            
            if (!dpmg) {
                e.preventDefault();
                alert('Please select a Province (DPMG)');
                dpmgSelect?.focus();
                return false;
            }
            
            if (!division) {
                e.preventDefault();
                alert('Please select a Division');
                divSelect?.focus();
                return false;
            }
            
            if (!location) {
                e.preventDefault();
                alert('Please select a Parent Post Office');
                locationSelect?.focus();
                return false;
            }
            
            if (!branchName?.trim()) {
                e.preventDefault();
                alert('Please enter the Branch Name');
                document.querySelector('input[name="branch_name"]')?.focus();
                return false;
            }
            
            if (!address?.trim()) {
                e.preventDefault();
                alert('Please enter the Branch Location/Address');
                document.querySelector('input[name="address"]')?.focus();
                return false;
            }
            
            // Show loading state
            const submitBtn = document.querySelector('.btn-submit');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Registering...';
            submitBtn.disabled = true;
        });
    }
</script>

</body>
</html>