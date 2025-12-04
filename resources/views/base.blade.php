<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Lifes - Church & Religion Template</title>
  <meta name="description" content="The lifes was a meeting of the parish ratepayers chaired by the incumbent of the parish..." />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Karla:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome (for icons used in the template) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primary: #fc8e44;
      --dark: #222;
      --light: #fff;
      --gray: #f8f9fa;
    }
    body { font-family: 'Karla', sans-serif; color: #555;
     padding-top: 75px; /* Adjust this value based on your navbar height */
    
     }
    h1, h2, h3, h4, h5, h6 { font-family: 'Playfair Display', serif; }
    .btn-primary { background-color: var(--primary); border-color: var(--primary); }
    .btn-primary:hover { background-color: #e67e22; border-color: #e67e22; }
    .text-primary { color: var(--primary) !important; }
    .bg-primary { background-color: var(--primary) !important; }
    .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); }
    .icon-circle { width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .service-card { transition: all 0.3s; }
    .service-card:hover { transform: translateY(-10px); }
    .sermon-slide {
      background-size: cover;
      background-position: center;
      height: 400px;
      position: relative;
      color: white;
    }
    .sermon-slide::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
    }
    .sermon-content { position: relative; z-index: 2; }
    footer { background: #111; color: #aaa; }
    footer a { color: #aaa; text-decoration: none; }
    footer a:hover { color: var(--primary); }
    .carousel-item {
    height: 60vh;
}

.carousel-item img {
    width: 100%;
    height: 100%;
}
.sermon-slide {
  background: #000;
  transition: transform .3s ease;
}

.sermon-slide:hover {
  transform: translateY(-5px);
}

.sermon-content {
  background: rgba(0,0,0,0.7);
}
.video-thumbnail {
      position: relative;
      cursor: pointer;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .video-thumbnail:hover {
      transform: scale(1.03);
    }
    .play-button {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 80px;
      height: 80px;
      background: rgba(255,255,255,0.9);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: #ff0000;
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
      transition: all 0.3s ease;
    }
    .play-button:hover {
      background: white;
      transform: translate(-50%, -50%) scale(1.1);
      color: #ff0000;
    }
    .play-button i {
      margin-left: 6px;
    }
    .profile-card {
      max-width: 900px;
      margin: 40px auto;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .profile-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }
    .profile-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .card-body-content {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 2.5rem;
    }
    .profile-name {
      font-size: 2rem;
      font-weight: 700;
      color: #2c3e50;
    }
    .profile-title {
      color: #e74c3c;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    .profile-bio {
      font-size: 1.1rem;
      line-height: 1.7;
      color: #555;
    }
    .social-links a {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
      font-size: 1.3rem;
      transition: all 0.3s;
    }
    .social-links a:hover {
      transform: translateY(-3px);
    }

    .timings-section { max-width: 1100px; margin: 40px auto; padding: 20px; }
    .section-title {
      text-align: center;
      font-size: 2.2rem;
      color: #2c3e50;
      margin-bottom: 2rem;
      font-weight: 700;
    }
    .day-card {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      height: 100%;
    }
    .day-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    .day-header {
      padding: 1.5rem;
      color: white;
      text-align: center;
      font-weight: 600;
      font-size: 1.3rem;
    }
    .sunday { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    .saturday { background: linear-gradient(135deg, #3498db, #2980b9); }
    .weekday { background: linear-gradient(135deg, #2ecc71, #27ae60); }
    .special { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
    .time-list {
      padding: 1.5rem;
      list-style: none;
    }
    .time-list li {
      padding: 0.7rem 0;
      border-bottom: 1px dashed #eee;
      font-size: 1.1rem;
      display: flex;
      align-items: center;
    }
    .time-list li:last-child { border-bottom: none; }
    .time-list i {
      margin-right: 12px;
      color: #2c3e50;
      width: 24px;
    }
    .note {
      font-size: 0.9rem;
      color: #7f8c8d;
      font-style: italic;
      text-align: center;
      margin-top: 2rem;
    }
    
     .hero-section {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&q=80') center/cover no-repeat;
      color: white;
      padding: 120px 0;
      text-align: center;
    }
    /* .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2c3e50;
      position: relative;
      display: inline-block;
      margin-bottom: 3rem;
    }
    .section-title::after {
      content: '';
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: #e74c3c;
      border-radius: 2px;
    } */
    .history-img { border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); }


     .history-img { border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
    .vision-card, .mission-card {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .vision-card:hover, .mission-card:hover { transform: translateY(-10px); }
    .patron-img {
      width: 100%;
      max-width: 350px;
      border: 12px solid #fff;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }


    /* about */
        .hero {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                  url('https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&q=80') center/cover;
      color:white; padding:130px 0; text-align:center;
    }
    .section { padding:70px 0; }
    .section:nth-child(even) { background:#f8f9fa; }
    .section-title {
      font-size:2.3rem; color:#2c3e50; margin-bottom:1.5rem;
      position:relative; padding-bottom:15px;
    }
    .section-title::after {
      content:''; position:absolute; left:0; bottom:0;
      width:80px; height:4px; background:#e74c3c; border-radius:2px;
    }
    .history-img { border-radius:12px; box-shadow:0 15px 35px rgba(0,0,0,0.12); }


    /* contact form */
    /* Hero Section – Same as History Page */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.72), rgba(0,0,0,0.72)),
                  url('https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&q=80') center/cover no-repeat;
      color:white;
      padding:140px 0 100px;
      text-align:center;
    }

    .section { padding:80px 0; }
    .section:nth-child(even) { background:#f8f9fa; }

    .section-title {
      font-size:2.4rem; color:#2c3e50; margin-bottom:2rem;
      position:relative; padding-bottom:15px;
    }
    .section-title::after {
      content:''; position:absolute; left:0; bottom:0;
      width:80px; height:4px; background:#e74c3c; border-radius:2px;
    }

    .reach-img {
      border-radius:16px;
      box-shadow:0 15px 40px rgba(0,0,0,0.15);
      transition:transform 0.4s ease;
    }
    .reach-img:hover { transform:scale(1.03); }

    .info-card {
      background:white;
      border-radius:16px;
      padding:2.5rem;
      box-shadow:0 15px 40px rgba(0,0,0,0.1);
    }
    .info-icon {
      font-size:1.8rem;
      color:#e74c3c;
      width:50px;
    }

    /* Here’s exactly how to make your carousel images fit perfectly (no white bars, no cropping of important parts, always full-screen, and looking great on mobile + desktop).
Best CSS for Perfect Full-Screen Carousel Images (2025 Standard)
Replace your current image CSS with this one – it’s the most reliable method used on 99% of professional church / ministry websites:
CSS */
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm bg-white">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand" href="{{ route('indexPage') }}">
      <img src="https://cdn.prod.website-files.com/60acccdc119513ce0412e466/61f3d58c78264fbbd2d98ede_Lifes_logo_2.png"
           height="50" alt="Lifes">
    </a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center gap-3">

        <!-- Home Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Home
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Home 1</a></li>
            <li><a class="dropdown-item" href="#">Home 2</a></li>
            <li><a class="dropdown-item" href="#">Home 3</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('aboutus') }}">About Us</a>
        </li>

        <!-- Authenticated User: User Icon Dropdown -->
        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                   style="width: 38px; height: 38px; font-size: 16px;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
              </div>
              <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="{{ route('admindashboard') }}">
                  <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <!-- <a class="dropdown-item text-danger" href="#"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a> -->
                  <a class="dropdown-item" href="{{ route('logout') }}">
                  <i class="bi bi-speedometer2 me-2"></i> logout
                </a>
              </li>
            </ul>
          </li>
        @endauth

        <!-- Guest: Login & Register -->
        @guest
          <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('registeration') }}">Sign Up</a>
          </li>
        @endguest

        <!-- Reach Us Button (always visible) -->
        <li class="nav-item">
          <a href="{{ route('contactus') }}"
             class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
            Reach Us
          </a>
        </li>
      </ul>
    </div>
  </div>

  <!-- Hidden Logout Form -->
  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
  </form>
</nav>
  @yield('content')
    <!-- Footer -->
<footer class="bg-dark text-white py-5 position-relative overflow-hidden">
  <!-- Optional subtle background pattern -->
  <div class="position-absolute top-0 start-0 w-100 h-100 opacity-5">
    <img src="https://images.unsplash.com/photo-1558591320-example-cross-pattern.jpg?auto=format&fit=crop&q=10" 
         class="w-100 h-100 object-cover" style="filter: brightness(0.3);">
  </div>

  <div class="container position-relative">
    <div class="row g-5">

      <!-- 1. Church Info + Logo -->
      <div class="col-lg-4">
        <div class="d-flex align-items-center mb-4">
          <i class="fas fa-church fa-3x text-danger me-3"></i>
          <h3 class="fw-bold mb-0">St. Joseph's Cathedral</h3>
        </div>
        <p class="text-light opacity-90">
          Gunfoundry, Abids, Hyderabad<br>
          Telangana 500001, India
        </p>
        <p class="mb-1"><i class="fas fa-phone text-danger me-2"></i> +91 40 2322 2578</p>
        <p class="mb-1"><i class="fas fa-envelope text-danger me-2"></i> stjosephcathedral.hyd@gmail.com</p>
        <p class="mb-3"><i class="fas fa-clock text-danger me-2"></i> Office: Mon–Sat 9 AM – 1 PM</p>

        <!-- Social Icons -->
        <div class="social-links">
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-instagram"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-youtube"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- 2. Recent Posts / Announcements -->
      <div class="col-lg-4">
        <h5 class="fw-bold text-danger mb-4 position-relative">
          Latest Announcements
          <span class="position-absolute bottom-0 start-0 w-25 border-2 border-danger"></span>
        </h5>
        <ul class="list-unstyled">
          <li class="mb-3">
            <a href="#" class="text-white text-decoration-none hover-text-danger transition">
              <small class="text-danger">30 Nov – 8 Dec</small><br>
              Novena to Immaculate Conception
            </a>
          </li>
          <li class="mb-3">
            <a href="#" class="text-white text-decoration-none hover-text-danger transition">
              <small class="text-danger">8 December</small><br>
              Feast Mass at 8 AM & 6 PM
            </a>
          </li>
          <li>
            <a href="#" class="text-white text-decoration-none hover-text-danger transition">
              <small class="text-danger">Every Saturday</small><br>
              Adoration & Confession 5–6 PM
            </a>
          </li>
        </ul>
      </div>

      <!-- 3. Quick Links -->
      <div class="col-lg-4">
        <h5 class="fw-bold text-danger mb-4 position-relative">
          Quick Links
          <span class="position-absolute bottom-0 start-0 w-25 border-2 border-danger"></span>
        </h5>
        <div class="row">
          <div class="col-6">
            <ul class="list-unstyled">
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← About Us</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Our History</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Mass Timings</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Sacraments</a></li>
            </ul>
          </div>
          <div class="col-6">
            <ul class="list-unstyled">
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Ministries</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Youth Group</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Gallery</a></li>
              <li class="mb-2"><a href="#" class="text-white hover-text-danger transition">← Contact</a></li>
            </ul>
          </div>
        </div>
      </div>

    </div>

    <hr class="my-5 border-secondary">

    <!-- Bottom Bar -->
    <div class="row align-items-center">
      <div class="col-md-6 text-center text-md-start">
        <p class="mb-0">
          &copy; 2025 St. Joseph's Cathedral, Hyderabad. 
          All Rights Reserved.
        </p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <p class="mb-0 small opacity-75">
          A Parish of the <strong>Archdiocese of Hyderabad</strong>
        </p>
      </div>
    </div>
  </div>

  <!-- Optional decorative cross at bottom -->
  <div class="position-absolute bottom-0 start-50 translate-middle-x text-danger opacity-10">
    <i class="fas fa-cross fa-10x"></i>
  </div>
</footer>

<!-- Custom CSS for hover effects -->
<style>
  .hover-text-danger { transition: color 0.3s ease; }
  .hover-text-danger:hover { color: #e74c3c !important; }
  footer a { position: relative; }
  footer a::before {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -2px;
    left: 0;
    background-color: #e74c3c;
    transition: width 0.3s ease;
  }
  footer a:hover::before { width: 100%; }
</style>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modal = document.getElementById('youtubeModal');
    modal.addEventListener('hidden.bs.modal', function () {
      const iframe = modal.querySelector('iframe');
      iframe.src = iframe.src; // Reset src to stop video
    });
  </script>
</body>
</html>