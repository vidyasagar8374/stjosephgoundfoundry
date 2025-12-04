<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login – St. Joseph's Cathedral</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary: #c41e3a;
      --dark: #2c3e50;
      --gold: #d4a373;
    }
    body {
      background: linear-gradient(135deg, #1e1e2f 0%, #2c3e50 100%);
      font-family: 'Nunito', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      color: #fff;
    }
    .login-container {
      max-width: 1100px;
      margin: 0 auto;
    }
    .login-card {
      background: white;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 25px 70px rgba(0,0,0,0.3);
      color: #333;
    }
    .image-side {
      background: linear-gradient(rgba(196, 30, 58, 0.85), rgba(0,0,0,0.75)),
                  url('{{ asset('/img/mainchurch.jpg') }}') center/cover no-repeat;
      color: white;
      padding: 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }
    .image-side::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(196, 30, 58, 0.9), rgba(196, 30, 58, 0.6));
    }
    .image-content {
      position: relative;
      z-index: 2;
    }
    .church-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      font-weight: 700;
      text-shadow: 0 3px 10px rgba(0,0,0,0.5);
    }
    .form-side {
      padding: 4rem 3rem;
      background: #fff;
    }
    .form-control {
      border-radius: 14px;
      padding: 0.9rem 1.2rem;
      border: 1.8px solid #e0e0e0;
      font-size: 1.05rem;
    }
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.25rem rgba(196, 30, 58, 0.15);
    }
    .input-group-text {
      background: var(--primary);
      color: white;
      border-radius: 14px 0 0 14px;
      border: none;
      padding: 0.9rem 1rem;
    }
    .btn-login {
      background: var(--primary);
      border: none;
      border-radius: 14px;
      padding: 0.9rem;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.4s;
    }
    .btn-login:hover {
      background: #a1162f;
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(196, 30, 58, 0.35);
    }
    .cross-decoration {
      position: absolute;
      top: 30px;
      right: 30px;
      font-size: 120px;
      color: rgba(255,255,255,0.08);
      pointer-events: none;
    }
    .divider {
      display: flex;
      align-items: center;
      color: #aaa;
      margin: 2rem 0;
    }
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #ddd;
    }
    .divider span { padding: 0 15px; font-size: 0.9rem; }
  </style>
</head>
<body>

<div class="container login-container py-5">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="login-card" data-aos="fade-up" data-aos-duration="900">

        <div class="row g-0">
          <!-- Left: Church Image + Welcome -->
          <div class="col-lg-6 image-side">
            <i class="fas fa-cross cross-decoration"></i>
            <div class="image-content text-center">
              <i class="fas fa-church fa-4x mb-4 text-white opacity-90"></i>
              <h1 class="church-title mb-3">St. Joseph's Cathedral</h1>
              <p class="lead opacity-90 mb-4">Gunfoundry, Hyderabad</p>
              <p class="fs-5 opacity-85">
                “Come to me, all you who are weary and burdened,<br>and I will give you rest.”<br>
                <em>— Matthew 11:28</em>
              </p>
            </div>
          </div>

          <!-- Right: Login Form -->
          <div class="col-lg-6 form-side d-flex align-items-center">
            <div class="w-100">

              <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Welcome Back!</h2>
                <p class="text-muted">Sign in to access your parish dashboard</p>
              </div>

              <form action="{{ route('loaddashboard') }}" method="POST">
                @csrf

                <div class="mb-4">
                  <label class="form-label fw-semibold">Email Address</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="username" class="form-control form-control-lg" 
                           placeholder="Enter your email" required>
                  </div>
                </div>

                <div class="mb-4">
                  <label class="form-label fw-semibold">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control form-control-lg" 
                           placeholder="Enter your password" required>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                  </div>
                  <a href="#" class="text-danger small fw-semibold">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-login w-100 text-white mb-4">
                  <i class="fas fa-sign-in-alt me-2"></i> Sign In
                </button>

                <div class="divider"><span>or</span></div>

                <div class="text-center">
                  <p class="mb-3 text-muted">Don't have an account yet?</p>
                  <a href="{{ route('registeration') }}" class="btn btn-outline-danger px-5 py-3">
                    <i class="fas fa-user-plus me-2"></i> Register Now
                  </a>
                </div>

                <div class="text-center mt-5 text-muted small">
                  <p>A Parish of the Archdiocese of Hyderabad</p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true });
</script>
</body>
</html>