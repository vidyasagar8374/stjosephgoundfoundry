<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account – St. Joseph's Cathedral</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts: Playfair Display + Nunito -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary: #c41e3a;    /* Catholic Red */
      --dark: #2c3e50;
      --light: #f8f9fa;
    }
    body {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-family: 'Nunito', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    .register-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.12);
      max-width: 480px;
      margin: 20px auto;
    }
    .card-header-custom {
      background: linear-gradient(135deg, var(--primary), #a1162f);
      color: white;
      padding: 2.5rem 2rem;
      text-align: center;
    }
    .logo-text {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      font-weight: 700;
    }
    .form-control {
      border-radius: 12px;
      padding: 0.75rem 1rem;
      border: 1.5px solid #ddd;
      transition: all 0.3s;
    }
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(196, 30, 58, 0.15);
    }
    .input-group-text {
      border-radius: 12px 0 0 12px;
      background: var(--primary);
      color: white;
      border: none;
    }
    .btn-register {
      background: var(--primary);
      border: none;
      border-radius: 12px;
      padding: 0.9rem;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s;
    }
    .btn-register:hover {
      background: #a1162f;
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(196, 30, 58, 0.3);
    }
    .social-login {
      display: flex;
      gap: 12px;
      justify-content: center;
    }
    .social-btn {
      width: 50px; height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.3rem;
      transition: all 0.3s;
    }
    .social-btn:hover { transform: scale(1.1); }
    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      color: #888;
      margin: 1.5rem 0;
    }
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #ddd;
    }
    .divider span { padding: 0 15px; }
    .cross-bg {
      position: absolute;
      top: -50px;
      right: -50px;
      font-size: 300px;
      color: rgba(196, 30, 58, 0.05);
      z-index: 0;
      pointer-events: none;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="position-relative">
    <i class="fas fa-cross cross-bg"></i>

    <div class="register-card" data-aos="fade-up" data-aos-duration="800">
      <!-- Header -->
      <div class="card-header-custom position-relative">
        <div class="mb-3">
          <i class="fas fa-church fa-3x"></i>
        </div>
        <h2 class="logo-text mb-1">St. Joseph's Cathedral</h2>
        <p class="mb-0 opacity-90">Join Our Faith Community</p>
      </div>

      <div class="card-body p-5">

        <form class="row g-4 needs-validation" action="{{ route('registerationsave') }}" method="post" novalidate>
          @csrf

          <div class="col-12">
            <label class="form-label fw-semibold">Full Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" name="name" class="form-control form-control-lg" required>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
              <input type="email" name="email" class="form-control form-control-lg" required>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold">Username</label>
            <div class="input-group">
              <span class="input-group-text">@</span>
              <input type="text" name="username" class="form-control form-control-lg" required>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-register w-100 text-white">
              <i class="fas fa-user-plus me-2"></i> Create Account
            </button>
          </div>
        </form>

        <div class="divider"><span>or</span></div>

        <div class="text-center">
          <p class="mb-3 text-muted">Already have an account?</p>
          <a href="{{ route('login') }}" class="btn btn-outline-danger px-5">
            <i class="fas fa-sign-in-alt me-2"></i> Sign In
          </a>
        </div>

        <div class="text-center mt-4 text-muted small">
          <p>A Parish of the Archdiocese of Hyderabad</p>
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

  // Bootstrap form validation
  (() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>
</body>
</html>