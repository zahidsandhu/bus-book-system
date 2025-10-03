@extends('website.website_app')
@section('content')
@section('login_page', 'active')
@section('title', 'Login')

  <style scoped>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      /*display: flex;*/
      /*justify-content: center;*/
      /*align-items: center;*/
      /*font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;*/
      /*padding: 1rem;*/
    }
    .login-card {
      background: rgba(255, 255, 255, 0.95);
      padding: 2.5rem 2rem;
      border-radius: 1rem;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .login-card h3 {
      font-weight: 700;
      color: #333;
      margin-bottom: 1rem;
      text-align: center;
    }
    .form-label {
      font-weight: 600;
      color: #333;
    }
    .form-control {
      padding: 0.75rem 1rem;
      border-radius: 0.75rem;
      border: 2px solid #e9ecef;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
      transform: translateY(-2px);
    }
    .btn-primary {
      width: 100%;
      padding: 0.75rem;
      border-radius: 0.75rem;
      font-weight: 600;
      font-size: 1.1rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      transition: all 0.3s ease;
      margin-top: 1rem;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 0.5rem 1.5rem rgba(102, 126, 234, 0.4);
    }
    .form-text {
      font-size: 0.875rem;
      color: #6c757d;
      margin-top: 0.25rem;
    }
    @media (max-width: 576px) {
      .login-card {
        padding: 2rem 1.5rem;
        max-width: 285px;
      }
    }
  </style>

  <div class="login-card m-auto mt-3 mb-3">
    <h3>Welcome Back</h3>
    <form action="{{ route('website.employee.login') }}" method="post">
        @csrf
      <div class="mb-4">
        <label for="phone" class="form-label">Phone Number</label>
        <input
          type="text"
          class="form-control"
          id="phone"
          name="phone_no"
          placeholder="+92 3XX XXXXXXX"
          required
        />
        <div class="form-text">Enter your 0-11 digit phone number</div>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          class="form-control"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
        />
      </div>
      <button type="submit" class="btn btn-primary">Sign In</button>
    </form>
  </div>

@endsection