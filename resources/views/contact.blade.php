@extends('base')
@section('title', 'contact')
@section('content')
   <!-- Hero Header -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold">Reach Us</h1>
    <p class="lead">We are here for you — in person, by phone, or online</p>
    <p class="fs-5 opacity-90">St. Joseph's Cathedral • Gunfoundry, Hyderabad</p>
  </div>
</section>

<div class="container">

  <!-- 1. Location & Directions -->
  <section class="section">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title">Our Location</h2>
        <p class="lead">Located in the heart of Hyderabad, just 5 minutes from Abids Circle.</p>
        <p>Easily accessible by car, bus, or metro (Nampally Metro Station – 1.2 km). Ample parking available inside the cathedral premises.</p>
        <ul class="list-unstyled mt-4">
          <li class="mb-2"><i class="fas fa-map-marker-alt text-danger me-3"></i> Opposite Big Bazaar, Gunfoundry</li>
          <li class="mb-2"><i class="fas fa-bus text-danger me-3"></i> Nearby Bus Stops: Abids, Nampally</li>
          <li class="mb-2"><i class="fas fa-train text-danger me-3"></i> Nampally Railway Station – 2 km</li>
        </ul>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images\inpage\st-josephs-cathedral-gunfoundry.jpg') }}" 
             alt="Cathedral Exterior" class="img-fluid reach-img">
      </div>
    </div>
  </section>

  <!-- 2. Contact Details -->
  <section class="section">
    <div class="row align-items-center flex-row-reverse">
      <div class="col-lg-6">
        <h2 class="section-title">Get in Touch</h2>
        <div class="info-card">
          <div class="d-flex mb-4">
            <i class="fas fa-map-marker-alt info-icon"></i>
            <div>
              <strong>Address</strong><br>
              St. Joseph's Cathedral<br>
              Gunfoundry, Abids<br>
              Hyderabad, Telangana 500001
            </div>
          </div>

          <div class="d-flex mb-4">
            <i class="fas fa-phone-alt info-icon"></i>
            <div>
              <strong>Phone</strong><br>
              +91 40 2322 2578<br>
              Mobile: +91 98765 43210
            </div>
          </div>

          <div class="d-flex mb-4">
            <i class="fas fa-envelope info-icon"></i>
            <div>
              <strong>Email</strong><br>
              stjosephcathedral.hyd@gmail.com<br>
              parishoffice@stjosephhyd.org
            </div>
          </div>

          <div class="d-flex">
            <i class="fas fa-clock info-icon"></i>
            <div>
              <strong>Office Hours</strong><br>
              Monday – Saturday: 9:00 AM – 1:00 PM<br>
              Sunday: Closed
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images\inpage\altar-st-josephs-cathedral-gunfoundry.jpg')}}" 
             alt="Church Interior" class="img-fluid reach-img">
      </div>
    </div>
  </section>

  <!-- 3. Mass Timings -->
  <section class="section">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title">Holy Mass Timings</h2>
        <div class="row text-center">
          <div class="col-6 mb-4">
            <h5 class="text-danger fw-bold">Weekdays</h5>
            <p>6:30 AM • 6:30 PM (English)</p>
          </div>
          <div class="col-6 mb-4">
            <h5 class="text-danger fw-bold">Saturday</h5>
            <p>6:30 AM • 6:00 PM (Vigil)</p>
          </div>
          <div class="col-12">
            <h5 class="text-danger fw-bold">Sunday</h5>
            <p class="mb-1">5:30 AM (Tamil)</p>
            <p class="mb-1">7:00 AM (English)</p>
            <p class="mb-1">8:30 AM (Kannada)</p>
            <p class="mb-1">10:00 AM (English – Family)</p>
            <p>6:00 PM (Youth Mass)</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images\inpage\adoration.jpg')}}" 
             alt="Holy Mass" class="img-fluid reach-img">
      </div>
    </div>
  </section>

  <!-- 4. Google Map -->
  <section class="section pb-5">
    <div class="text-center mb-5">
      <h and Maps -->
      <h2 class="section-title">Find Us on the Map</h2>
    </div>
    <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3807.097888481346!2d78.4681916149094!3d17.40008598807143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb99d1e9f1b5c7%3A0x5e4a4f1b7b8c9d2f!2sSt.%20Joseph&#39;s%20Cathedral%2C%20Hyderabad!5e0!3m2!1sen!2sin!4v1698000000000" 
        width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy">
      </iframe>
    </div>
  </section>

</div>

@endsection
