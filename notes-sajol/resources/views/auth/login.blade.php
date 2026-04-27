<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: system-ui, sans-serif;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-card {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
        }
    </style>
</head>

<body>

<div class="auth-container">
    <form action="{{ route('login') }}" method="POST" class="auth-card">
        @csrf

        <h5 class="text-center mb-3">Login Account</h5>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
            placeholder="Email Address" value="{{ old('email') }}">
        </div>

       
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password"
            class="form-control" placeholder="Password">
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">
            Login
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('register') }}">
                Don't have an account? Register
            </a>
        </div>

    </form>
</div>

</body>
</html>
