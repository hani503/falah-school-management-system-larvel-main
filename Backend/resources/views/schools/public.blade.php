<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Official school information and contact details for {{ $school->name }}.">
    <title>{{ $school->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --school-ink: #17324d;
            --school-blue: #176b87;
            --school-mint: #e8f5f2;
        }

        body {
            color: var(--school-ink);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .school-nav {
            background: rgba(255, 255, 255, .96);
        }

        .school-brand {
            color: var(--school-ink);
            font-weight: 750;
            text-decoration: none;
        }

        .school-hero {
            background:
                radial-gradient(circle at 85% 20%, rgba(255, 255, 255, .7), transparent 25rem),
                linear-gradient(125deg, var(--school-mint), #f5f8fc 70%);
            min-height: 440px;
        }

        .school-hero h1 {
            max-width: 760px;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .school-hero p {
            max-width: 620px;
        }

        .section-space {
            padding-block: 5rem;
        }

        .info-card {
            border: 1px solid #e8edf2;
            border-radius: 1rem;
            height: 100%;
        }

        .info-icon {
            align-items: center;
            background: var(--school-mint);
            border-radius: .8rem;
            color: var(--school-blue);
            display: inline-flex;
            font-size: 1.25rem;
            height: 2.8rem;
            justify-content: center;
            width: 2.8rem;
        }
    </style>
</head>
<body>
    <header class="school-nav border-bottom sticky-top">
        <nav class="container d-flex align-items-center justify-content-between py-3" aria-label="Main navigation">
            <a class="school-brand" href="#home">{{ $school->name }}</a>
            <div class="d-flex align-items-center gap-3">
                <a class="link-secondary text-decoration-none d-none d-sm-inline" href="#about">About</a>
                <a class="link-secondary text-decoration-none d-none d-sm-inline" href="#admissions">Admissions</a>
                <a class="btn btn-primary" href="#contact">Contact school</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="school-hero d-flex align-items-center" id="home">
            <div class="container py-5">
                <span class="badge rounded-pill text-bg-light border mb-3">Welcome</span>
                <h1>{{ $school->name }}</h1>
                <p class="fs-5 text-secondary mt-3 mb-4">
                    A place to learn, grow, and build a bright future. Contact our school team for information about programs and enrollment.
                </p>
                <a class="btn btn-primary btn-lg" href="#admissions">Admissions information</a>
            </div>
        </section>

        <section class="section-space" id="about">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-7">
                        <span class="text-uppercase fw-semibold small text-primary">About our school</span>
                        <h2 class="display-6 fw-bold mt-2">Learning starts with a conversation.</h2>
                        <p class="text-secondary fs-5 mb-0">
                            Welcome to {{ $school->name }}. We are happy to answer your questions about the school and help families find the information they need.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="info-card p-4 p-md-5 bg-light">
                            <span class="info-icon mb-3"><i class="bi bi-mortarboard" aria-hidden="true"></i></span>
                            <h3 class="h5 fw-bold">Get in touch</h3>
                            <p class="text-secondary mb-0">Our school team can help with general questions and enrollment inquiries.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space bg-light" id="admissions">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <span class="text-uppercase fw-semibold small text-primary">Admissions</span>
                        <h2 class="h1 fw-bold mt-2">Interested in joining {{ $school->name }}?</h2>
                        <p class="text-secondary mb-0">Contact the school directly for current admission requirements, availability, and next steps.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn btn-primary btn-lg" href="mailto:{{ $school->admin_email }}">Ask about admissions</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space" id="contact">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="text-uppercase fw-semibold small text-primary">Contact</span>
                    <h2 class="h1 fw-bold mt-2">We’re here to help</h2>
                </div>
                <div class="row g-3 justify-content-center">
                    <div class="col-md-5">
                        <div class="info-card p-4">
                            <span class="info-icon mb-3"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                            <h3 class="h6 fw-bold">Email</h3>
                            <a href="mailto:{{ $school->admin_email }}">{{ $school->admin_email }}</a>
                        </div>
                    </div>
                    @if ($school->admin_phone)
                        <div class="col-md-5">
                            <div class="info-card p-4">
                                <span class="info-icon mb-3"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                                <h3 class="h6 fw-bold">Phone</h3>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $school->admin_phone) }}">{{ $school->admin_phone }}</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="border-top py-4">
        <div class="container d-flex flex-wrap justify-content-between gap-2 text-secondary small">
            <span>{{ $school->name }}</span>
            <span>&copy; {{ now()->year }}. All rights reserved.</span>
        </div>
    </footer>
</body>
</html>
