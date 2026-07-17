<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 300px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .user-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 14px;
        }
        .buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        button, a {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
        }
        .btn-logout:hover {
            background: #c82333;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Logout</h2>
        <H1>Are you sure you want to logout?😒</h1>
        
        @php /** @var \App\Models\User|null $user */ $user = Auth::user(); @endphp 
        {{-- check this out --}}
        <div class="user-info">
            @if($user && $user->name)
                <strong>{{ $user->name }}</strong><br>
            @endif
            @if($user && $user->email)
                <small>{{ $user->email }}</small>
            @endif
        </div>
        
        <div class="buttons">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Yes, Logout</button>
            </form>
            <a href="{{ url('/dashboard') }}" class="btn-cancel">Cancel</a>
        </div>
    </div>
</body>
</html>