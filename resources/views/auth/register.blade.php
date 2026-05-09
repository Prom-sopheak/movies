<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Register | K-Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://assets.nflxext.com/ffe/siteui/vlv3/f841d4c7-10e1-40af-bcae-07a3f8dc141a/f6d7434e-d6de-4185-a6d4-c77a2d08737b/US-en-20220502-popsignuptwoweeks-perspective_alpha_website_medium.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .login-card {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 50px 40px;
            border-radius: 10px;
            width: 100%;
            max-width: 450px;
            color: #fff;
        }
        .form-control {
            background: #333;
            border: none;
            border-radius: 5px;
            color: #fff;
            height: 50px;
        }
        .form-control:focus { background: #444; color: #fff; box-shadow: none; }
        .btn-login {
            background-color: #e50914;
            color: white;
            font-weight: bold;
            height: 50px;
            border-radius: 5px;
            border: none;
            width: 100%;
            margin-top: 10px;
        }
        .btn-login:hover { background-color: #be123c; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 class="fw-bold mb-4">Create Account</h2>
        
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            
            <button type="submit" class="btn-login">Sign Up</button>
            
            @if ($errors->any())
                <div class="alert alert-danger mt-3 py-2 small bg-transparent text-danger border border-danger">
                    {{ $errors->first() }}
                </div>
            @endif
        </form>

        <div class="mt-4 text-secondary small">
            Already have an account? <a href="{{ route('login') }}" class="text-white text-decoration-none fw-bold">Sign In here.</a>
        </div>
    </div>

</body>
</html>