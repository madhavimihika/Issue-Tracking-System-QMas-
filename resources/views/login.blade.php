<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Issue Tracking System</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <div class="logo-icon">
                    <img class="logo" src="sl_postal_logo.jpg" alt="SL Postal Logo">
                </div>
                <h1>Issue Tracking System</h1>
                <p>SL Postal Service</p>
            </div>
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">National ID Card (NIC)</label>
                    <input type="text" 
                           class="form-control @error('nic') is-invalid @enderror" 
                           id="nic" 
                           name="nic"
                           value="{{ old('nic') }}"
                           placeholder="Enter your NIC (e.g., 123456789V)"
                           required>
                    @error('nic')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="password-container">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password"
                               placeholder="Enter your password"
                               required>
                        <button type="button" class="toggle-password" id="togglePassword">
                            👁
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        Remember me
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
                
                <button type="submit" class="btn-login">
                    <span>Sign In</span>
                </button>
                
                <div style="text-align: center; font-size: 14px; color: #64748b; margin-top: 20px;">
                    <p>Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary);">Create Account</a></p>
                </div>
            </form>
            
            <div class="footer-links">
                <p> 2026 SL Postal Service. All rights reserved.</p>
                <p><a href="#">Privacy Policy</a> <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👀' : '🫣';
        });
        
        // Optional: Keep some client-side validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const nic = document.getElementById('nic').value;
            const password = document.getElementById('password').value;
            const submitBtn = this.querySelector('.btn-login');
            
            if (!nic || !password) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return;
            }
            
            // Optional: Show loading state
            submitBtn.innerHTML = '<span>Authenticating...</span>';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>