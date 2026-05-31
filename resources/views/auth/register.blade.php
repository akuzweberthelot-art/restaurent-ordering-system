<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restaurant Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); }
        .register-box { background: #fff; border-radius: 8px; padding: 40px; width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,.3); }
        .register-box h1 { font-size: 24px; margin-bottom: 5px; color: #333; }
        .register-box p { font-size: 13px; color: #888; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-control:focus { border-color: #e94560; outline: none; box-shadow: 0 0 0 3px rgba(233,69,96,.15); }
        .btn { width: 100%; padding: 12px; background: #e94560; color: #fff; border: none; border-radius: 5px; font-size: 15px; cursor: pointer; transition: .2s; }
        .btn:hover { background: #d63851; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px 14px; border-radius: 5px; margin-bottom: 18px; font-size: 13px; border: 1px solid #f5c6cb; }
        .footer-text { text-align: center; margin-top: 18px; font-size: 13px; color: #888; }
        .footer-text a { color: #e94560; text-decoration: none; }
        .footer-text a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="register-box">
        <h1>Restaurant MS</h1>
        <p>Create a new account</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>

        <div class="footer-text">
            Already have an account? <a href="{{ route('login') }}">Sign In</a>
        </div>
    </div>
</body>
</html>
