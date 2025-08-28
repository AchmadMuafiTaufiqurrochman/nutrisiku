<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Test Login Form</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('status'))
        <div style="color: green;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <button type="submit">Login</button>
        </div>
    </form>

    <h3>Test Users:</h3>
    <p><strong>Admin:</strong> admin@nutrisiku.com / admin123</p>
    <p><strong>User:</strong> test@test.com / password</p>

    <h3>Debug Info:</h3>
    <p><strong>CSRF Token:</strong> {{ csrf_token() }}</p>
    <p><strong>Session ID:</strong> {{ session()->getId() }}</p>
    <p><strong>Current URL:</strong> {{ url()->current() }}</p>
</body>
</html>
