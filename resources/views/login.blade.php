<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #000000,#02162F);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background-color: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 20px rgba(184, 188, 190, 0.3);
            color: white;
        }
        .form-control {
            background-color: rgba(209, 200, 200, 0.97);
            border: none;
            color: white;
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px #00aaff;
            color: white;
        }
        .btn-primary {
            background-color: #00aaff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0088cc;
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <h2 class="mb-4">Login</h2>
        
   <form action="{{ route('loginuser') }}" method="POST">
    @csrf
    <div class="mb-3">
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email Address" >
        @error('email')
            <small style="color:red;">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" >
        @error('password')
            <small style="color:red;">{{ $message }}</small>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
 <p class="mt-3">Don't have an account? <a href="register" style="color:#00aaff;">Sign Up</a></p>

</form>


    </div>

</body>
</html>