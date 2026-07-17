<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .form-container { max-width: 500px; margin: 0 auto; }
        .error-message { color: red; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-container">
       
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        
        
        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <h1>Create Account</h1>
        <p class="subtitle">Join our community today</p>
        
        <div class="card p-4">
        
<form method="POST" action="{{ route('testUser.save') }}" id="signupForm">
    @csrf
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" 
                   class="form-control @error('first_name') is-invalid @enderror" 
                   id="first_name" 
                   name="first_name"  <!-- CHANGED: firstName → first_name -->
                   value="{{ old('first_name') }}" 
                   required>
            @error('first_name') 
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">Last Name</label>
            <input type="text" 
                   class="form-control @error('last_name') is-invalid @enderror" 
                   id="last_name" 
                   name="last_name"  <!-- CHANGED: lastName → last_name -->
                   value="{{ old('last_name') }}" 
                   required>
            @error('last_name')  
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" 
               class="form-control @error('email') is-invalid @enderror" 
               id="email" 
               name="email" 
               value="{{ old('email') }}" 
               required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    
    <div class="mb-3">
        <label for="nic" class="form-label">NIC Number</label>
        <input type="text" 
               class="form-control @error('nic') is-invalid @enderror" 
               id="nic" 
               name="nic" 
               value="{{ old('nic') }}"
               required>
        @error('nic')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="phone" class="form-label">Phone Number (Optional)</label>
        <input type="tel" 
               class="form-control @error('phone') is-invalid @enderror" 
               id="phone" 
               name="phone" 
               value="{{ old('phone') }}">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" 
               class="form-control @error('password') is-invalid @enderror" 
               id="password" 
               name="password" 
               required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" 
               class="form-control" 
               id="password_confirmation" 
               name="password_confirmation" 
               required>
    </div>
    
    <div class="mb-3 form-check">
        <input type="checkbox" 
               class="form-check-input @error('terms') is-invalid @enderror" 
               id="terms" 
               name="terms" 
               value="1" 
               {{ old('terms') ? 'checked' : '' }}>
        <label class="form-check-label" for="terms">
            I agree to the <a href="#">Terms & Conditions</a>
        </label>
        @error('terms')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary w-100">Create Account</button>
</form>
        </div>
    </div>

   
    <script>
       
    </script>
</body>
</html>