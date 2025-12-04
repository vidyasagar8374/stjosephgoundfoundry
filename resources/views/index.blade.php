
@extends('base') @section('title', 'infant Jesus Shrine') @section('content')
@section('title', 'Infant Jesus  Shrine Yamjal')
@section('content')
 <div class="content">
        <!-- Carousel -->
         <!-- hero section about catherath -->
 <section class="hero-section">
  <div class="container">
    <h1 class="display-3 fw-bold">Welcome to St. Joseph's Cathedral</h1>
    <p class="lead mt-3">A Spiritual Home Since 1875 | Hyderabad, India</p>
    <a href="#history" class="btn btn-danger btn-lg mt-4">Discover Our Story</a>
  </div>
</section>

<!-- history -->
   <div class="container">
         <section id="history" class="py-5">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title text-start">Our Rich History</h2>
        <p class="lead">Founded in 1875, St. Joseph’s Cathedral stands as a beacon of faith in the heart of Hyderabad.</p>
        <p>Built during the Nizam era, this magnificent Gothic-style cathedral was consecrated on Christmas Day 1875 by Bishop Domenico Barbero. It has witnessed countless baptisms, weddings, and moments of grace for generations of faithful.</p>
        <p>From surviving wars and revolutions to becoming a symbol of unity among diverse communities, our parish continues to grow in faith and love.</p>
        <a href="#" class="btn btn-outline-danger mt-3">Read Full History →</a>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images\inpage\st-josephs-cathedral-gunfoundry.jpg') }}" 
             alt="Church History" class="img-fluid history-img">
      </div>
    </div>
  </section>
   </div>

<!-- history -->
<!-- hero section about catherath -->
<!-- timings -->
 <div class="timings-section">
  <h2 class="section-title">
    <i class="fas fa-church me-3"></i> Holy Mass & Prayer Timings
  </h2>

  <div class="row g-4">

    <!-- Weekdays (Mon - Fri) -->
    <div class="col-lg-4 col-md-6">
      <div class="day-card">
        <div class="day-header weekday">
          <i class="fas fa-calendar-week me-2"></i> Monday – Friday
        </div>
        <ul class="time-list">
          <li><i class="fas fa-praying-hands"></i> Morning Prayer  6:15 AM</li>
          <li><i class="fas fa-cross"></i> Holy Mass    6:30 AM</li>
          <li><i class="fas fa-cross"></i> Holy Mass (English) 7:00 PM</li>
          <li><i class="fas fa-rosary"></i> Rosary & Novena  6:30 PM</li>
        </ul>
      </div>
    </div>

    <!-- Saturday & Vigil -->
    <div class="col-lg-4 col-md-6">
      <div class="day-card">
        <div class="day-header saturday">
          <i class="fas fa-calendar-day me-2"></i> Saturday
        </div>
        <ul class="time-list">
          <li><i class="fas fa-cross"></i> Morning Mass   6:30 AM</li>
          <li><i class="fas fa-praying-hands"></i> Novena to Mother Mary 5:30 PM</li>
          <li><i class="fas fa-cross text-warning"></i> Vigil Mass (Sunday)  6:00 PM</li>
        </ul>
      </div>
    </div>

    <!-- Sunday -->
    <div class="col-lg-4 col-md-12">
      <div class="day-card">
        <div class="day-header sunday">
          <i class="fas fa-sun me-2"></i> Sunday Masses
        </div>
        <ul class="time-list">
          <li><i class="fas fa-cross"></i> 5:30 AM (Tamil)</li>
          <li><i class="fas fa-cross"></i> 7:00 AM (English)</li>
          <li><i class="fas fa-cross"></i> 8:30 AM (Kannada)</li>
          <li><i class="fas fa-cross"></i> 10:00 AM (English - Family)</li>
          <li><i class="fas fa-cross"></i> 6:00 PM  (Youth Mass)</li>
        </ul>
      </div>
    </div>

  </div>

  <!-- Special / Feast Days -->
  <div class="row mt-5">
    <div class="col-12">
      <div class="day-card">
        <div class="day-header special">
          <i class="fas fa-star me-2"></i> Special Days & Feast Masses
        </div>
        <div class="row g-4 p-4">
          <div class="col-md-4">
            <strong><i class="fas fa-birthday-cake text-warning"></i> New Year Mass</strong><br>
            31st Dec – 11:00 PM | 1st Jan – 9:00 AM
          </div>
          <div class="col-md-4">
            <strong><i class="fas fa-cross text-danger"></i> Good Friday</strong><br>
            Service of the Passion – 3:00 PM
          </div>
          <div class="col-md-4">
            <strong><i class="fas fa-egg text-success"></i> Easter Vigil</strong><br>
            Saturday Night – 10:00 PM
          </div>
        </div>
      </div>
    </div>
  </div>

  <p class="note">
    <i class="fas fa-info-circle"></i>
    Timings are subject to change on feast days and special occasions. 
    Please check the weekly bulletin or contact the parish office.
  </p>
</div>
<!-- timings -->

<!-- EVENTS / ANNOUNCEMENTS SECTION -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold text-dark fs-1">
      <i class="fas fa-calendar-alt me-3 text-danger"></i>Latest Announcements & Events
    </h2>

    <div class="row g-4">

      <!-- Event Post 1 -->
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-danger text-white rounded-pill px-3 py-1 small fw-bold">
                30 Nov – 8 Dec 2025
              </div>
              <span class="ms-auto text-muted small">6:30 PM Daily</span>
            </div>
            <h5 class="fw-bold text-dark">Novena to Immaculate Conception</h5>
            <p class="text-muted small">
              Nine days of prayer and reflection leading to the Feast of the Immaculate Conception.
            </p>
            <a href="pdf/novena-2025.pdf" class="btn btn-outline-danger btn-sm mt-2" target="_blank">
              <i class="fas fa-file-pdf me-2"></i>Download Schedule (PDF)
            </a>
          </div>
        </div>
      </div>

      <!-- Event Post 2 -->
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-success text-white rounded-pill px-3 py-1 small fw-bold">
                8 December 2025
              </div>
              <span class="ms-auto text-muted small">8:00 AM & 6:00 PM</span>
            </div>
            <h5 class="fw-bold text-dark">Feast of Immaculate Conception</h5>
            <p class="text-muted small">
              Solemn Holy Mass (Obligation Day). Special blessing with the Miraculous Medal.
            </p>
            <a href="pdf/feast-dec8.pdf" class="btn btn-outline-success btn-sm mt-2" target="_blank">
              <i class="fas fa-file-pdf me-2"></i>Download Bulletin (PDF)
            </a>
          </div>
        </div>
      </div>

      <!-- Event Post 3 -->
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-primary text-white rounded-pill px-3 py-1 small fw-bold">
                24 December 2025
              </div>
              <span class="ms-auto text-muted small">11:00 PM</span>
            </div>
            <h5 class="fw-bold text-dark">Christmas Midnight Mass</h5>
            <p class="text-muted small">
              Carols start at 10:30 PM. Come celebrate the birth of Our Lord!
            </p>
            <a href="pdf/christmas-2025.pdf" class="btn btn-outline-primary btn-sm mt-2" target="_blank">
              <i class="fas fa-file-pdf me-2"></i>Christmas Program (PDF)
            </a>
          </div>
        </div>
      </div>

      <!-- Event Post 4 -->
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">
                Every Saturday
              </div>
              <span class="ms-auto text-muted small">5:00 – 6:00 PM</span>
            </div>
            <h5 class="fw-bold text-dark">Adoration & Confession</h5>
            <p class="text-muted small">
              Eucharistic Adoration with opportunity for Confession every Saturday.
            </p>
            <a href="pdf/adoration.pdf" class="btn btn-outline-warning btn-sm mt-2" target="_blank">
              <i class="fas fa-file-pdf me-2"></i>Readings & Prayers (PDF)
            </a>
          </div>
        </div>
      </div>

      <!-- Event Post 5 -->
      <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-info text-white rounded-pill px-3 py-1 small fw-bold">
                1st Sunday Monthly
              </div>
              <span class="ms-auto text-muted small">After 10 AM Mass</span>
            </div>
            <h5 class="fw-bold text-dark">Youth Meeting & Fellowship</h5>
            <p class="text-muted small">
              All youth (15–35) are invited for formation, fun, and planning.
            </p>
            <a href="pdf/youth-dec2025.pdf" class="btn btn-outline-info btn-sm mt-2" target="_blank">
              <i class="fas fa-file-pdf me-2"></i>December Schedule (PDF)
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- parish prist -->
 <div class="container">
    <div class="row justify-content-center">
      <div class="col-12">
           <h2 class="section-title">
            <i class="me-3"></i> Parish Priest
          </h2>
        <div class="profile-card bg-white">
          <div class="row g-0 align-items-center">

            <!-- Left Side: Image -->
            <div class="col-lg-5 col-md-6">
              <img src="{{ asset('images\inpage\fr-govindu-arogya-swamy.jpg') }}"
                   alt="Profile Picture" 
                   class="profile-img">
            </div>

            <!-- Right Side: Text Content -->
            <div class="col-lg-7 col-md-6">
              <div class="card-body-content">
                <h2 class="profile-name mb-1">fr.govindu arogya swamy</h2>
                <p class="profile-title"></p>
                <p class="profile-bio">
                  
                </p>

                <div class="mt-4">
                  <div class="social-links">
                    <a href="#" class="bg-primary text-white"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="bg-info text-white"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="bg-dark text-white"><i class="fab fa-github"></i></a>
                    <a href="#" class="bg-danger text-white"><i class="fab fa-instagram"></i></a>
                  </div>
                </div>

                <div class="mt-4">
                  <a href="#" class="btn btn-outline-danger btn-lg px-4">Contact Me</a>
                  <a href="#" class="btn btn-danger btn-lg px-4 ms-3">View Portfolio</a>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

<!-- parish prist -->



<!-- About Section -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <img src="https://cdn.prod.website-files.com/60acccdc119513ce0412e466/60ae23604ef6b8241c0307e2_aboutimg1.jpeg" class="img-fluid rounded shadow" alt="Church">
      </div>
      <div class="col-lg-6 mt-5 mt-lg-0">
        <span class="text-uppercase small text-primary fw-bold">About Us</span>
        <h2 class="display-5 fw-bold mt-2">A church that loves God and people</h2>
        <p class="lead">We have a strong sense of community with parishioners. People and children of all ages here are encouraged to learn about their own faith and the role of the church in our community and worldwide.</p>
        <a href="#" class="btn btn-primary rounded-pill px-5">More About Us</a>
      </div>
    </div>
  </div>
</section>


<!-- Services -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="text-uppercase small text-primary fw-bold">Our Services</span>
      <h2 class="display-5 fw-bold">Keeping our church running smoothly</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="text-center service-card p-4 bg-white rounded shadow-sm h-100">
          <div class="icon-circle mx-auto mb-4"><i class="fas fa-dove"></i></div>
          <h4>Praise & Worship</h4>
          <p>Our church is open and friendly with many social activities. To keep our church running smoothly, we have committees.</p>
          <a href="#" class="text-primary">Read More →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="text-center service-card p-4 bg-white rounded shadow-sm h-100">
          <div class="icon-circle mx-auto mb-4"><i class="fas fa-bible"></i></div>
          <h4>Counseling</h4>
          <p>We exist to represent Christ to our community and world so that they might see Jesus and realize all that God has planned for them!</p>
          <a href="#" class="text-primary">Read More →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="text-center service-card p-4 bg-white rounded shadow-sm h-100">
          <div class="icon-circle mx-auto mb-4"><i class="fas fa-church"></i></div>
          <h4>Exhortation</h4>
          <p>We invite you to see for yourself how exciting church can be when the focus is simple and people are free to go after God with passion.</p>
          <a href="#" class="text-primary">Read More →</a>
        </div>
      </div>
    </div>
  </div>
</section>




<!-- Sermons Slider -->
<div class="container py-4">
    <div class="video-thumbnail" data-bs-toggle="modal" data-bs-target="#youtubeModal">
      <!-- YouTube Thumbnail (auto-generated) -->
      <img src="https://img.youtube.com/vi/R2h7PDaqD2U/hqdefault.jpg" 
           alt="Video thumbnail" class="img-fluid w-100">

      <!-- Big Play Icon Overlay -->
      <div class="play-button">
        <i class="fas fa-play"></i>
      </div>
    </div>
  </div>


  <div class="modal fade" id="youtubeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-black">
        <div class="modal-body p-0">
          <div class="ratio ratio-16x9">
            <iframe 
              src="https://www.youtube-nocookie.com/embed/R2h7PDaqD2U?autoplay=1&rel=0&modestbranding=1" 
              title="History Of St Joseph's Cathedral | Hyderabad Shaan | Gunfoundry | V6 News"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              referrerpolicy="strict-origin-when-cross-origin"
              allowfullscreen
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>




 @endsection