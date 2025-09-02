<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Link to External CSS -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

  <div class="login-box">
    <!-- Optional Logo/Icon -->
    <div class="custom-icon">
      <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="icon">
    </div>

    <h3>Login</h3>

    {{-- Alert component --}}
    <x-alert />

    <form method="POST" action="{{ route('login.submit') }}">
    @csrf
      <div class="mb-3">
         <input type="text" name="loginusername" class="form-control" placeholder="User Name" required>
      </div>
      <div class="mb-2">
          <input type="password" name="loginpassword" class="form-control" placeholder="Password" required>
      </div>
      <div class="text-end">
          <a href="#" class="forgot-link">Forgot password?</a>
      </div>
      <button type="submit" class="btn login-btn">Login</button>
  </form>

  </div>

</body>
</html>
