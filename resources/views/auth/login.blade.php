<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restaurant Management</title>
    <style>
       * { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
}

.login-box {
    background: #ffffff;
    border-radius: 12px;
    padding: 40px;
    width: 400px;
    box-shadow: 0 10px 40px rgba(15,118,110,.25);
}

.login-box h1 {
    font-size: 24px;
    margin-bottom: 5px;
    color: #0f766e;
}

.login-box p {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #0f766e;
    margin-bottom: 5px;
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
}

.form-control:focus {
    border-color: #14b8a6;
    outline: none;
    box-shadow: 0 0 0 3px rgba(20,184,166,.15);
}

.btn {
    width: 100%;
    padding: 12px;
    background: #0f766e;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    transition: .2s;
}

.btn:hover {
    background: #115e59;
}

.alert-error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px 14px;
    border-radius: 5px;
    margin-bottom: 18px;
    font-size: 13px;
    border: 1px solid #fecaca;
}

.footer-text {
    text-align: center;
    margin-top: 18px;
    font-size: 13px;
    color: #6b7280;
}

.footer-text a {
    color: #0f766e;
    text-decoration: none;
}

.footer-text a:hover {
    color: #14b8a6;
    text-decoration: underline;
}
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Restaurant MS</h1>
        <p>Sign in to your account</p>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn">Sign In</button>
        </form>

        <div class="footer-text">
            Don't have an account? <a href="{{ route('register') }}">Register</a> 
        </div>
    </div>
</body>
</html>
