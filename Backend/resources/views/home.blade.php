<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Falah School Management System — Run your whole school from one place</title>
  <meta name="description" content="Admissions, attendance, fees, exams and parent communication in one smart school management platform.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <meta property="og:image" content="{{ asset('assets/img/og-image.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/a.css') }}" rel="stylesheet">
  <link href="{{ asset('css/home.css') }}" rel="stylesheet">
</head>
<body id="top" tabindex="0">

<header class="site-nav">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
      <nav class="pill-nav" id="mainNav">
        <a class="active" href="#top">Home</a>
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#faq">About Us</a>
        <a href="{{ route('school-manager.dashboard') }}">Login</a>
      </nav>
      <a class="brand-logo" href="#top"><img src="{{ asset('assets/img/logo.svg') }}" alt="" data-ph="logo" onerror="this.replaceWith(Object.assign(document.createElement('span'),{innerHTML:'<i class=\'bi bi-mortarboard-fill\' style=\'color:var(--sc-cyan)\'></i> SCHOOL'}))"><span class="brand-name">Falah School Management System</span></a>
    </div>
  </div>
</header>

<header class="hero2">
  <span class="blob blob-top"></span>
  <div class="container position-relative">

    <div class="row align-items-center g-4 py-4 pb-5">
      <div class="col-lg-7 reveal">
        <h1 class="hero2-title">
          <span class="line">Simplify <span class="ring">Your School</span></span>
          <span class="line">Anywhere <span class="dots3"><i></i><i></i><i></i></span> And</span>
          <span class="line"><span class="arrow-line"></span> Anytime</span>
        </h1>
        <p class="hero2-text">Admissions, attendance, fees, exams and parent communication — manage your entire school from one smart platform, on any device, at any hour.</p>
        <form class="email-pill" id="heroForm">
          <input type="email" id="heroEmail" placeholder="Enter Your email" aria-label="Email" required>
          <button type="submit">Get Started</button>
        </form>
        <div class="hero-points mt-3">
          <span><i class="bi bi-check-circle-fill"></i>Free demo</span>
          <span><i class="bi bi-check-circle-fill"></i>Setup in 24 hours</span>
          <span><i class="bi bi-check-circle-fill"></i>Free staff training</span>
        </div>
      </div>

      <div class="col-lg-5 reveal">
        <div class="hero2-visual">
          <span class="blob blob-gold"></span>
          <span class="blob blob-slate"></span>
          <span class="dot-grid"></span>
          <img class="hero-person" src="{{ asset('assets/img/hero-student.png') }}" width="520" height="620" alt="Student holding books" data-ph="hero-student.png">
        </div>
      </div>
    </div>
  </div>
</header>

<section class="trust" aria-labelledby="trustHeading">
  <div class="container">
    <div class="trust-head">
      <h2 class="trust-title" id="trustHeading">Trusted by 700+ schools across the country</h2>
    </div>
    <div class="row g-2 g-md-3 g-lg-4" id="trustLogos"></div>
  </div>
</section>

<section class="section" id="features">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Features</span>
      <h2 class="section-title">Everything a school needs, in one place</h2>
      <p class="section-sub">Replace scattered spreadsheets and apps with one platform your whole team can use.</p>
    </div>
    <div class="row g-4" id="featureGrid"></div>
  </div>
</section>

<section class="section pt-0" id="showcase">
  <div class="container">
    <div class="text-center mb-4 reveal">
      <span class="eyebrow">Product</span>
      <h2 class="section-title">Built for everyone in your school</h2>
    </div>
    <div class="text-center mb-5">
      <ul class="nav pill-tabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-admin">Admin</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-teacher">Teachers</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-parent">Parents</button></li>
      </ul>
    </div>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="tab-admin"><div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-5"><h3 class="fw-bold mb-3">A clear view of the whole school</h3>
          <ul class="check-list"><li><i class="bi bi-check-circle-fill"></i>Live dashboard for students, staff and earnings</li><li><i class="bi bi-check-circle-fill"></i>Online fee collection with automatic receipts</li><li><i class="bi bi-check-circle-fill"></i>Role-based access for every team member</li></ul></div>
        <div class="col-lg-7"><img class="shot" src="{{ asset('assets/img/showcase-admin.png') }}" width="1580" height="772" alt="Admin dashboard" data-ph="showcase-admin.png"></div></div></div>
      <div class="tab-pane fade" id="tab-teacher"><div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-5"><h3 class="fw-bold mb-3">Less paperwork, more teaching</h3>
          <ul class="check-list"><li><i class="bi bi-check-circle-fill"></i>Mark attendance for a class in seconds</li><li><i class="bi bi-check-circle-fill"></i>Enter marks and generate report cards</li><li><i class="bi bi-check-circle-fill"></i>Share homework and notices instantly</li></ul></div>
        <div class="col-lg-7"><img class="shot" src="{{ asset('assets/img/showcase-teacher.png') }}" width="1580" height="772" alt="Teacher view" data-ph="showcase-teacher.png"></div></div></div>
      <div class="tab-pane fade" id="tab-parent"><div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-5"><h3 class="fw-bold mb-3">Parents stay in the loop</h3>
          <ul class="check-list"><li><i class="bi bi-check-circle-fill"></i>Track progress, attendance and fees on mobile</li><li><i class="bi bi-check-circle-fill"></i>Pay fees online in a few taps</li><li><i class="bi bi-check-circle-fill"></i>Get SMS and app alerts for important updates</li></ul></div>
        <div class="col-lg-7"><img class="shot" src="{{ asset('assets/img/showcase-parent.png') }}" width="1580" height="772" alt="Parent app" data-ph="showcase-parent.png"></div></div></div>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="container"><div class="row g-4 text-center">
    <div class="col-6 col-md-3"><div class="stat-num"><span data-count="731">0</span>+</div><div class="stat-cap">Schools on platform</div></div>
    <div class="col-6 col-md-3"><div class="stat-num"><span data-count="8836">0</span></div><div class="stat-cap">Active users</div></div>
    <div class="col-6 col-md-3"><div class="stat-num"><span data-count="3625">0</span></div><div class="stat-cap">Students managed</div></div>
    <div class="col-6 col-md-3"><div class="stat-num"><span data-count="99.9" data-dec="1">0</span>%</div><div class="stat-cap">Uptime</div></div>
  </div></div>
</section>

<section class="section" id="pricing">
  <div class="container">
    <div class="text-center mb-4 reveal">
      <span class="eyebrow">Pricing</span>
      <h2 class="section-title">Simple plans that grow with you</h2>
      <p class="section-sub">Pick a plan, switch any time. Save 2 months with yearly billing.</p>
    </div>
    <div class="d-flex justify-content-center align-items-center gap-3 mb-5 small">
      <span>Monthly</span><div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" id="billing" style="width:2.6em;height:1.3em"></div><span>Yearly</span>
    </div>
    <div class="row g-4 justify-content-center" id="pricingGrid"></div>
  </div>
</section>

<section class="section pt-0" id="testimonials">
  <div class="container">
    <div class="text-center mb-5 reveal"><span class="eyebrow">Reviews</span><h2 class="section-title">Loved by school teams</h2></div>
    <div class="row g-4" id="quoteGrid"></div>
  </div>
</section>

<section class="section pt-0" id="faq">
  <div class="container" style="max-width:760px">
    <div class="text-center mb-5 reveal"><span class="eyebrow">FAQ</span><h2 class="section-title">Questions, answered</h2></div>
    <div class="accordion" id="faqList"></div>
  </div>
</section>

<section class="pb-5" id="demo">
  <div class="container">
    <div class="cta reveal"><div class="row align-items-center g-4">
      <div class="col-lg-6"><h2 class="mb-2">Ready to see it in action?</h2><p class="opacity-75 mb-0">Book a free 30-minute demo and we'll set up a sample school for you.</p></div>
      <div class="col-lg-6">
        <form id="demoForm" class="row g-2 needs-validation" novalidate>
          <div class="col-sm-6"><input class="form-control" placeholder="Your name" required><div class="invalid-feedback">Required</div></div>
          <div class="col-sm-6"><input class="form-control" placeholder="School name" required><div class="invalid-feedback">Required</div></div>
          <div class="col-sm-6"><input type="email" class="form-control" placeholder="Email" required><div class="invalid-feedback">Valid email needed</div></div>
          <div class="col-sm-6"><input type="tel" class="form-control" placeholder="Phone" pattern="[0-9+ ()-]{7,}" required><div class="invalid-feedback">Valid phone needed</div></div>
          <div class="col-12"><button class="btn btn-accent w-100 py-2" type="submit">Request my demo</button></div>
          <div class="col-12"><div class="alert alert-success d-none mb-0 py-2 small" id="demoOk"><i class="bi bi-check-circle-fill me-1"></i>Thanks! We'll contact you within one business day.</div></div>
        </form>
      </div>
    </div></div>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4"><div class="brand-logo text-white mb-3"><img src="{{ asset('assets/img/logo.svg') }}" alt="" onerror="this.style.display='none'"><span class="brand-name">Falah School Management System</span></div>
        <p style="max-width:300px">One platform for admissions, attendance, fees, exams and communication.</p>
        <div class="social"><a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a><a href="#" aria-label="X"><i class="bi bi-twitter-x"></i></a><a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a><a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a></div></div>
      <div class="col-6 col-lg-2 offset-lg-1"><h6>Product</h6><a href="#features">Features</a><a href="#pricing">Pricing</a><a href="#showcase">Mobile app</a></div>
      <div class="col-6 col-lg-2"><h6>Company</h6><a href="#">About us</a><a href="#">Blog</a><a href="#">Careers</a></div>
      <div class="col-6 col-lg-3"><h6>Support</h6><a href="#faq">FAQ</a><a href="#demo">Contact</a><a href="#">Privacy policy</a></div>
    </div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2"><span>© <span id="year"></span> Falah School Management System. All rights reserved.</span><span>Made with <i class="bi bi-heart-fill" style="color:var(--sc-red)"></i> for schools</span></div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.homeAssetBase = @json(asset('assets/img'));</script>
<script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
