<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #02162F;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-card {
            background-color: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 0 20px rgba(0, 150, 255, 0.3);
            color: white;
        }
        .form-control {
            background-color: rgba(219, 205, 205, 0.92);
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
        /* .small{
            color: yellow !important;

        } */
     
    </style>
</head>
<body>

    <div class="register-card text-center">
        <h2 class="mb-4">Register</h2>
          @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
      <form method="POST" action="{{ url('registeruser') }}">
    @csrf
    <div class="mb-3">
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Full Name" >
  @error('name')
            <small class="small" style="color: red;">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <input type="email" name="email"
         class="form-control" value="{{ old('email') }}" placeholder="Email Address" >
           @error('email')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" value="{{ old('password') }}" placeholder="Password" >
          @error('password')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" >
          @error('password_confirmation')
            <small style="color: red;">{{ $message }}</small>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary w-100">Register</button>
    <p class="mt-3">Already have an account? <a href="login" style="color:#00aaff;">Login</a></p>
</form>

    </div>

</body>
</html>
