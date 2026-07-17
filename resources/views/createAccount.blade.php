<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - SL Postal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/createAccount.css">
    <style>
        .loader {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #fff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .success {
            color: #28a745;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .btn-signin:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6c757d;
        }
        
        .toggle-password:hover {
            color: #495057;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="card-header">
            <div>
                <img src="DOP_header.png" alt="SL Postal Logo" style="width:700px; height:100px; border-radius:10px;">
            </div>
            <h1>Create an Account</h1>
            <p>Join Sri Lanka Postal Service</p>
        </div>
        
        <div class="card-body">
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert-danger">
                    <strong>Registration failed:</strong>
                    <ul style="margin: 10px 0 0 20px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form class="form" method="POST" action="{{ route('register') }}" id="registrationForm">
                @csrf
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-user"></i> First Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="first_name" class="form-input" placeholder="Enter your first name" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="error" id="firstNameError"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-user"></i> Last Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="last_name" class="form-input" placeholder="Enter your last name" value="{{ old('last_name') }}" required>
                    </div>
                    <div class="error" id="lastNameError"></div>
                </div>
                
                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-input" placeholder="Enter your official email address" value="{{ old('email') }}" required>
                    </div>
                    <div class="error" id="emailError"></div>
                </div>
                
                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-id-card"></i> National ID Card (NIC)</label>
                    <div class="input-with-icon">
                        <i class="fas fa-id-card input-icon"></i>
                        <input type="text" name="nic" class="form-input" placeholder="Enter your NIC (e.g., 123456789V)" value="{{ old('nic') }}" required>
                    </div>
                    <div class="error" id="nicError"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                    <div class="input-with-icon password-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="password" class="form-input" placeholder="Create a strong password" required>
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error" id="passwordError"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                    <div class="input-with-icon password-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password_confirmation" id="confirmPassword" class="form-input" placeholder="Re-enter your password" required>
                        <button type="button" class="toggle-password" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error" id="confirmPasswordError"></div>
                </div>
                
                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-id-badge"></i> Role</label>
                    <select name="role" id="roleSelect" class="form-input" required>
                        <option value="">Select your role</option>
                        <option value="branch_staff" {{ old('role') == 'branch_staff' ? 'selected' : '' }}>Branch Staff</option>
                        <option value="division_it" {{ old('role') == 'division_it' ? 'selected' : '' }}>Division IT</option>
                        <option value="division_helpdesk" {{ old('role') == 'division_helpdesk' ? 'selected' : '' }}>Division Help Desk</option>
                        <option value="dpmg" {{ old('role') == 'dpmg' ? 'selected' : '' }}>DPMG</option>
                        <option value="pmg" {{ old('role') == 'pmg' ? 'selected' : '' }}>PMG</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
                
                <!-- DPMG / Division / Location cascading selectors -->
                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-flag"></i> Province (DPMG)</label>
                    <div class="input-with-icon">
                        <i class="fas fa-flag input-icon"></i>
                        <select name="dpmg_id" id="dpmgSelect" class="form-input">
                            <option value="">Select Province (optional)</option>
                            @if(!empty($dpmgs))
                                @foreach($dpmgs as $p)
                                    <option value="{{ $p->id }}" {{ old('dpmg_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-sitemap"></i> Division</label>
                    <div class="input-with-icon">
                        <i class="fas fa-sitemap input-icon"></i>
                        <select name="division_id" id="divSelect" class="form-input">
                            <option value="">Select Division (optional)</option>
                            @if(!empty($divsuprtnds))
                                @foreach($divsuprtnds as $div)
                                    <option value="{{ $div->id }}" data-dpmg="{{ $div->dpmg_id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label"><i class="fas fa-map"></i> Location</label>
                    <div class="input-with-icon">
                        <i class="fas fa-map input-icon"></i>
                        <select name="location_id" id="locationSelect" class="form-input">
                            <option value="">Select Location (optional)</option>
                            @if(!empty($locations))
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->location_id }}" data-div="{{ $loc->divsup_id }}" {{ old('location_id') == $loc->location_id ? 'selected' : '' }}>{{ $loc->name }} {{ $loc->shortcode ? ' (' . $loc->shortcode . ')' : '' }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <button class="btn-signin" type="submit" id="submitBtn">
                        <i class="fas fa-user-plus"></i>
                        <span>Create Account</span>
                    </button>
                </div>
                
                <div class="terms">
                    By creating an account, you agree to our 
                    <a href="#">Terms of Service</a> and 
                    <a href="#">Privacy Policy</a>
                </div>
                
                <div class="login-link">
                    Already have an account? 
                    <a href="{{ route('login') }}">Sign In</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
        }
        
        if (toggleConfirmPassword) {
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
        }
        
        const form = document.getElementById('registrationForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // Real-time validation (doesn't block submission)
        const firstName = document.getElementsByName('first_name')[0];
        const lastName = document.getElementsByName('last_name')[0];
        const email = document.getElementsByName('email')[0];
        const nic = document.getElementsByName('nic')[0];
        
        firstName?.addEventListener('input', function() {
            const errorEl = document.getElementById('firstNameError');
            if (this.value.trim().length < 2 && this.value.trim().length > 0) {
                errorEl.textContent = 'First name must be at least 2 characters';
            } else {
                errorEl.textContent = '';
            }
        });
        
        lastName?.addEventListener('input', function() {
            const errorEl = document.getElementById('lastNameError');
            if (this.value.trim().length < 2 && this.value.trim().length > 0) {
                errorEl.textContent = 'Last name must be at least 2 characters';
            } else {
                errorEl.textContent = '';
            }
        });
        
        email?.addEventListener('input', function() {
            const errorEl = document.getElementById('emailError');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value.trim().length > 0 && !emailRegex.test(this.value.trim())) {
                errorEl.textContent = 'Please enter a valid email address';
            } else {
                errorEl.textContent = '';
            }
        });
        
        nic?.addEventListener('input', function() {
            const errorEl = document.getElementById('nicError');
            if (this.value.trim().length > 0 && this.value.trim().length < 5) {
                errorEl.textContent = 'Please enter a valid NIC';
            } else {
                errorEl.textContent = '';
            }
        });
        
        // Password confirmation real-time check
        confirmPassword?.addEventListener('input', function() {
            const errorEl = document.getElementById('confirmPasswordError');
            if (password.value !== this.value && this.value.length > 0) {
                errorEl.textContent = 'Passwords do not match';
            } else {
                errorEl.textContent = '';
            }
        });
        
        // Show loading on submit (don't prevent default)
        form?.addEventListener('submit', function() {
            // Show loading state
            if (submitBtn) {
                submitBtn.innerHTML = '<div class="loader"></div> Creating Account...';
                submitBtn.disabled = true;
            }
            // Form will submit naturally - NO e.preventDefault()
        });
        
        // cascading selects: DPMG -> Division -> Location
        const allDpmgs = @json($dpmgs ?? []);
        const allDivs = @json($divsuprtnds ?? []);
        const allLocations = @json($locations ?? []);

        const dpmgSelect = document.getElementById('dpmgSelect');
        const divSelect = document.getElementById('divSelect');
        const locationSelect = document.getElementById('locationSelect');
        
        function fillSelect(selectEl, items, textFn, valueFn) {
            if (!selectEl) return;
            const currentValue = selectEl.value;
            selectEl.innerHTML = '<option value="">Select (optional)</option>';
            items.forEach(function(it) {
                const opt = document.createElement('option');
                opt.value = valueFn(it);
                opt.textContent = textFn(it);
                if (currentValue && String(opt.value) === String(currentValue)) {
                    opt.selected = true;
                }
                selectEl.appendChild(opt);
            });
        }
        
        // when province changes, filter divisions
        if (dpmgSelect) {
            dpmgSelect.addEventListener('change', function() {
                const id = this.value;
                if (!id) {
                    fillSelect(divSelect, allDivs, d => d.name, d => d.id);
                    if (locationSelect) locationSelect.innerHTML = '<option value="">Select Location (optional)</option>';
                    return;
                }
                const filtered = allDivs.filter(d => String(d.dpmg_id) === String(id));
                fillSelect(divSelect, filtered, d => d.name, d => d.id);
                if (locationSelect) locationSelect.innerHTML = '<option value="">Select Location (optional)</option>';
            });
        }
        
        // when division changes, filter locations
        if (divSelect) {
            divSelect.addEventListener('change', function() {
                const id = this.value;
                if (!id) {
                    if (locationSelect) locationSelect.innerHTML = '<option value="">Select Location (optional)</option>';
                    return;
                }
                const filtered = allLocations.filter(l => String(l.divsup_id) === String(id));
                fillSelect(locationSelect, filtered, l => l.name + (l.shortcode ? ' (' + l.shortcode + ')' : ''), l => l.location_id);
            });
        }
        
        // Preserve old values on page load
        document.addEventListener('DOMContentLoaded', function() {
            const oldDpmg = @json(old('dpmg_id'));
            const oldDiv = @json(old('division_id'));
            const oldLoc = @json(old('location_id'));
            
            if (oldDpmg && dpmgSelect) {
                dpmgSelect.value = oldDpmg;
                dpmgSelect.dispatchEvent(new Event('change'));
            }
            if (oldDiv && divSelect) {
                setTimeout(() => {
                    divSelect.value = oldDiv;
                    divSelect.dispatchEvent(new Event('change'));
                }, 100);
            }
            if (oldLoc && locationSelect) {
                setTimeout(() => {
                    locationSelect.value = oldLoc;
                }, 200);
            }
        });
        
        // Real-time password strength indicator
        if (password) {
            password.addEventListener('input', function() {
                const strength = checkPasswordStrength(this.value);
                const errorEl = document.getElementById('passwordError');
                
                if (this.value.length === 0) {
                    errorEl.textContent = '';
                    errorEl.className = 'error';
                } else if (strength === 'weak') {
                    errorEl.textContent = 'Password strength: Weak - Use at least 8 characters with uppercase, lowercase, numbers, and symbols';
                    errorEl.className = 'error';
                } else if (strength === 'medium') {
                    errorEl.textContent = 'Password strength: Medium - Add more variety for strong password';
                    errorEl.className = 'error';
                } else if (strength === 'strong') {
                    errorEl.textContent = 'Password strength: Strong';
                    errorEl.className = 'success';
                }
            });
        }
        
        function checkPasswordStrength(password) {
            if (password.length < 8) return 'weak';
            
            let score = 0;
            if (/[A-Z]/.test(password)) score++;
            if (/[a-z]/.test(password)) score++;
            if (/\d/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            
            if (score < 2) return 'weak';
            if (score < 4) return 'medium';
            return 'strong';
        }
    </script>
</body>
</html>