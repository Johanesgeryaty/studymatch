<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Study Match – Find Your Perfect Study Partner</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <style>
        /* ─── Design Tokens ─────────────────────────────── */
        :root {
            --navy: #0D1B2A;
            --navy-light: #1a2d42;
            --teal: #00BFA5;
            --teal-light: #E0F7F4;
            --slate: #64748b;
            --light: #F4F7FA;
            --white: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--white);
            scroll-behavior: smooth;
        }

        /* ─── Navbar ─────────────────────────────────────── */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid #e8eef5;
            padding: 14px 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--navy) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand .brand-icon {
            width: 28px;
            height: 28px;
            background: var(--navy);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
        }

        .btn-login {
            font-weight: 500;
            color: var(--text);
            background: transparent;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            transition: background .2s;
        }

        .btn-login:hover {
            background: var(--light);
        }

        .btn-find {
            background: var(--navy);
            color: var(--white) !important;
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 22px;
            border: none;
            transition: background .2s, transform .15s;
        }

        .btn-find:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
        }

        /* ─── Hero ───────────────────────────────────────── */
        .hero {
            background: linear-gradient(135deg, #f0f4f9 0%, #e8f0fe 100%);
            padding: 80px 0 0;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dff4f0;
            color: #0a8f7a;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            background: var(--teal);
            border-radius: 50%;
        }

        .hero h1 {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 800;
            color: var(--navy);
            line-height: 1.18;
            margin-bottom: 16px;
        }

        .hero p.lead {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.6;
            max-width: 420px;
            margin-bottom: 32px;
        }

        .btn-start {
            background: var(--navy);
            color: white !important;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 12px;
            font-size: 1rem;
            border: none;
            display: inline-block;
            transition: background .2s, transform .15s;
        }

        .btn-start:hover {
            background: var(--navy-light);
            transform: translateY(-2px);
        }

        .social-proof {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
        }

        .avatars {
            display: flex;
        }

        .avatars span {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: white;
            margin-left: -8px;
        }

        .avatars span:first-child {
            margin-left: 0;
        }

        .social-proof p {
            font-size: 0.8rem;
            color: var(--muted);
            margin: 0;
        }

        .social-proof strong {
            color: var(--text);
        }

        /* Hero image side */
        .hero-img-wrap {
            position: relative;
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
            padding-top: 20px;
        }

        .hero-card-main {
            background: var(--navy);
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
            max-width: 480px;
            min-height: 320px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-card-main .illustration {
            width: 100%;
            padding: 40px 30px 10px;
        }

        /* SVG Illustration replacement – colored placeholder */
        .hero-illustration {
            width: 100%;
            height: 280px;
            background: linear-gradient(160deg, #0d2137 0%, #0a3d5c 100%);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-illustration svg {
            width: 80%;
            opacity: .92;
        }

        .match-badge {
            position: absolute;
            bottom: 16px;
            right: 16px;
            background: white;
            border-radius: 12px;
            padding: 10px 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
        }

        .match-badge .check {
            width: 26px;
            height: 26px;
            background: var(--teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: .9rem;
            flex-shrink: 0;
        }

        .match-badge strong {
            display: block;
            font-weight: 700;
            font-size: .85rem;
            color: var(--navy);
        }

        .match-badge span {
            display: block;
            font-size: .7rem;
            color: var(--muted);
        }

        /* ─── Stats Bar ──────────────────────────────────── */
        .stats-bar {
            background: var(--navy);
            padding: 32px 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .num {
            font-size: 1.9rem;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        .stat-item .lbl {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .5);
            margin-top: 4px;
        }

        .stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, .12);
        }

        /* ─── Features ───────────────────────────────────── */
        .section-eyebrow {
            text-align: center;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 800;
            color: var(--navy);
            text-align: center;
        }

        .section-sub {
            color: var(--muted);
            text-align: center;
            max-width: 480px;
            margin: 10px auto 48px;
            font-size: .95rem;
            line-height: 1.6;
        }

        .feat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto;
            gap: 20px;
        }

        @media (max-width: 767px) {
            .feat-grid {
                grid-template-columns: 1fr;
            }
        }

        .feat-card {
            background: var(--light);
            border-radius: var(--radius);
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .feat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(13, 27, 42, .09);
        }

        .feat-card.dark {
            background: var(--navy);
            color: white;
        }

        .feat-card.accent {
            background: var(--teal-light);
        }

        .feat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .feat-icon.light-icon {
            background: white;
            color: var(--teal);
        }

        .feat-icon.dark-icon {
            background: rgba(255, 255, 255, .12);
            color: white;
        }

        .feat-icon.teal-icon {
            background: white;
            color: var(--teal);
        }

        .feat-card h4 {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 10px;
        }

        .feat-card p {
            font-size: .88rem;
            line-height: 1.6;
            color: var(--muted);
            margin: 0;
        }

        .feat-card.dark p {
            color: rgba(255, 255, 255, .65);
        }

        .feat-card.accent p {
            color: #2d7a6e;
        }

        .feat-card.accent h4 {
            color: var(--navy);
        }

        .learn-more {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--teal);
            font-size: .85rem;
            font-weight: 600;
            margin-top: 16px;
            text-decoration: none;
            transition: gap .2s;
        }

        .learn-more:hover {
            gap: 10px;
        }

        /* Floating pills inside schedule card */
        .tag-pills {
            display: flex;
            gap: 8px;
            position: absolute;
            bottom: 20px;
            right: 20px;
        }

        .tag-pill {
            background: white;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: .72rem;
            font-weight: 600;
            color: var(--navy);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        /* ─── How It Works ───────────────────────────────── */
        .steps-section {
            background: var(--light);
        }

        .step-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--navy);
            background: white;
            margin: 0 auto 20px;
            transition: border-color .2s, background .2s, color .2s;
        }

        .step-card:hover .step-circle {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        .step-card h5 {
            font-weight: 700;
            font-size: 1rem;
            color: var(--navy);
        }

        .step-card p {
            font-size: .85rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ─── CTA ────────────────────────────────────────── */
        .cta-section {
            background: var(--navy);
            border-radius: 24px;
            padding: 64px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(0, 191, 165, .18) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 191, 165, .12) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-section h2 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 800;
            color: white;
            margin-bottom: 12px;
        }

        .cta-section p {
            color: rgba(255, 255, 255, .65);
            font-size: .95rem;
            margin-bottom: 32px;
        }

        .btn-cta {
            background: var(--teal);
            color: white !important;
            font-weight: 700;
            padding: 15px 36px;
            border-radius: 12px;
            font-size: 1rem;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .2s, transform .15s;
        }

        .btn-cta:hover {
            background: #00a891;
            transform: translateY(-2px);
        }

        .star-rating {
            margin-top: 24px;
            color: #fbbf24;
            font-size: 1.1rem;
            letter-spacing: 2px;
        }

        .rating-label {
            font-size: .75rem;
            color: rgba(255, 255, 255, .4);
            letter-spacing: .1em;
            text-transform: uppercase;
            margin-top: 6px;
        }

        /* ─── Footer ─────────────────────────────────────── */
        footer {
            border-top: 1px solid #e8eef5;
            padding: 52px 0 32px;
        }

        .footer-brand {
            font-weight: 800;
            font-size: 1rem;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .footer-brand .brand-icon {
            width: 24px;
            height: 24px;
            background: var(--navy);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
        }

        footer p.tagline {
            font-size: .82rem;
            color: var(--muted);
            max-width: 200px;
            line-height: 1.6;
        }

        .footer-col h6 {
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--navy);
            margin-bottom: 14px;
        }

        .footer-col a {
            display: block;
            font-size: .84rem;
            color: var(--muted);
            text-decoration: none;
            margin-bottom: 8px;
            transition: color .15s;
        }

        .footer-col a:hover {
            color: var(--navy);
        }

        .footer-bottom {
            border-top: 1px solid #e8eef5;
            margin-top: 36px;
            padding-top: 20px;
            font-size: .78rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-socials a {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: .9rem;
            text-decoration: none;
            transition: border-color .2s, color .2s;
        }

        .footer-socials a:hover {
            border-color: var(--navy);
            color: var(--navy);
        }

        /* ─── Utilities ──────────────────────────────────── */
        section {
            padding: 80px 0;
        }

        .container {
            max-width: 1100px;
        }

        /* Scroll-in animation */
        .fade-up {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .55s ease, transform .55s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: none;
        }
    </style>
</head>

<body>

    <!-- ── NAVBAR ──────────────────────────────────────────── -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                Study Match
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{route('login')}}" class="btn-login">Login</a>
                <a href="#" class="btn-find">Find a Partner</a>
            </div>
        </div>
    </nav>

    <!-- ── HERO ────────────────────────────────────────────── -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-end g-4">
                <!-- Left copy -->
                <div class="col-lg-6 pb-5">
                    <div class="hero-badge fade-up">
                        <span class="dot"></span>
                        AI-Powered Academic Collaboration
                    </div>
                    <h1 class="fade-up">Find Your Perfect Study Partner</h1>
                    <p class="lead fade-up">Boost your academic performance with smart AI-based collaboration. Connect
                        with peers who share your interests and complementary skills.</p>
                    <a href="#" class="btn-start fade-up">Start Now</a>
                    <div class="social-proof fade-up">
                        <div class="avatars">
                            <span style="background:#e07b54;">AK</span>
                            <span style="background:#5b8dee;">MR</span>
                            <span style="background:#00BFA5;">SL</span>
                            <span style="background:#8b5cf6;">TY</span>
                        </div>
                        <p>Joined by <strong>10,000+</strong> ambitious students.</p>
                    </div>
                </div>
                <!-- Right image -->
                <div class="col-lg-6">
                    <div class="hero-img-wrap">
                        <div class="hero-card-main">
                            <div class="illustration">
                                <!-- SVG Illustration: two people studying together -->
                                <svg viewBox="0 0 440 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <!-- desk -->
                                    <rect x="60" y="195" width="320" height="14" rx="7" fill="#0a3652" />
                                    <!-- laptop -->
                                    <rect x="150" y="130" width="140" height="90" rx="8" fill="#0e4a72" />
                                    <rect x="158" y="138" width="124" height="70" rx="4" fill="#1565a0" />
                                    <!-- screen glow lines -->
                                    <rect x="166" y="148" width="60" height="5" rx="2.5"
                                        fill="rgba(0,191,165,.5)" />
                                    <rect x="166" y="158" width="85" height="4" rx="2"
                                        fill="rgba(255,255,255,.2)" />
                                    <rect x="166" y="166" width="70" height="4" rx="2"
                                        fill="rgba(255,255,255,.15)" />
                                    <!-- laptop base -->
                                    <rect x="135" y="198" width="170" height="8" rx="4" fill="#0e4a72" />
                                    <!-- Person 1 (left, orange shirt) -->
                                    <circle cx="145" cy="105" r="28" fill="#e07b54" />
                                    <rect x="117" y="128" width="56" height="70" rx="16" fill="#e88a40" />
                                    <!-- arm left -->
                                    <rect x="118" y="168" width="30" height="16" rx="8" fill="#e88a40" />
                                    <!-- Person 2 (right, teal shirt) -->
                                    <circle cx="295" cy="110" r="26" fill="#00BFA5" />
                                    <rect x="268" y="133" width="54" height="65" rx="16" fill="#00a891" />
                                    <!-- arm right -->
                                    <rect x="290" y="170" width="30" height="14" rx="7" fill="#00a891" />
                                    <!-- notebook on desk -->
                                    <rect x="200" y="192" width="50" height="10" rx="3" fill="#dbeafe" />
                                    <rect x="203" y="195" width="40" height="2" rx="1"
                                        fill="#93c5fd" />
                                    <!-- floating dots -->
                                    <circle cx="82" cy="60" r="5" fill="rgba(0,191,165,.4)" />
                                    <circle cx="370" cy="50" r="7" fill="rgba(255,255,255,.12)" />
                                    <circle cx="395" cy="130" r="4" fill="rgba(0,191,165,.3)" />
                                    <circle cx="55" cy="175" r="4" fill="rgba(255,255,255,.1)" />
                                </svg>
                            </div>
                            <!-- Match badge -->
                            <div class="match-badge">
                                <div class="check"><i class="bi bi-check-lg"></i></div>
                                <div>
                                    <strong>98% Match Rate</strong>
                                    <span>Based on AI Compatibility</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── STATS BAR ────────────────────────────────────────── -->
    <div class="stats-bar">
        <div class="container">
            <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
                <div class="stat-item fade-up">
                    <div class="num">10k+</div>
                    <div class="lbl">Students</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item fade-up">
                    <div class="num">500+</div>
                    <div class="lbl">Universities</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item fade-up">
                    <div class="num">25k+</div>
                    <div class="lbl">Study Sessions</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item fade-up">
                    <div class="num">120+</div>
                    <div class="lbl">Academic Subjects</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── FEATURES ─────────────────────────────────────────── -->
    <section>
        <div class="container">
            <p class="section-title fade-up">Top Features for Academic Success</p>
            <p class="section-sub fade-up">Our platform is specifically designed to support your intensive and
                professional study needs.</p>

            <div class="feat-grid">
                <!-- Smart Matching -->
                <div class="feat-card fade-up">
                    <div class="feat-icon light-icon"><i class="bi bi-cpu"></i></div>
                    <h4>Smart Matching</h4>
                    <p>Our advanced AI algorithm analyzes your subjects, learning style, and availability to connect you
                        with the most academically compatible partners.</p>
                </div>

                <!-- Virtual Study Room (dark) -->
                <div class="feat-card dark fade-up">
                    <div class="feat-icon dark-icon"><i class="bi bi-display"></i></div>
                    <h4 class="text-white">Virtual Study Room</h4>
                    <p>Interactive study rooms equipped with whiteboards, shared notes, and integrated video
                        conferencing for limitless in-depth discussions.</p>
                    <a href="#" class="learn-more">Learn More <i class="bi bi-arrow-right"></i></a>
                </div>

                <!-- Schedule Management -->
                <div class="feat-card fade-up" style="position:relative; min-height:160px;">
                    <div class="feat-icon light-icon"><i class="bi bi-calendar3"></i></div>
                    <h4>Schedule Management</h4>
                    <p>Sync your calendar and set study routines with ease. Automatic notifications ensure you never
                        miss an important collaboration session.</p>
                    <div class="tag-pills">
                        <span class="tag-pill">Deep Learning</span>
                        <span class="tag-pill">Python</span>
                    </div>
                </div>

                <!-- Progress & Expertise Tracking (accent) -->
                <div class="feat-card accent fade-up">
                    <div class="feat-icon teal-icon"><i class="bi bi-bar-chart-line"></i></div>
                    <h4>Progress &amp; Expertise Tracking</h4>
                    <p>Showcase your academic skills and track your collaborative study hours to build a credible
                        academic portfolio.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ── HOW IT WORKS ──────────────────────────────────────── -->
    <section class="steps-section">
        <div class="container">
            <p class="text-center fade-up"
                style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--teal);margin-bottom:8px;">
                SIMPLE PROCESS</p>
            <h2 class="section-title fade-up">How to Get Started with Study Match</h2>

            <div class="row g-4 mt-2 justify-content-center">
                <div class="col-md-4 step-card text-center fade-up">
                    <div class="step-circle">1</div>
                    <h5>Sign Up</h5>
                    <p>Create your academic profile complete with your current university and field of study.</p>
                </div>
                <div class="col-md-4 step-card text-center fade-up">
                    <div class="step-circle">2</div>
                    <h5>Choose Subjects</h5>
                    <p>Define the topics you want to master or the help you need from your peers.</p>
                </div>
                <div class="col-md-4 step-card text-center fade-up">
                    <div class="step-circle">3</div>
                    <h5>Find Matches</h5>
                    <p>Start collaborating! Connect directly with the best partners selected by our AI.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ── CTA ──────────────────────────────────────────────── -->
    <section>
        <div class="container">
            <div class="cta-section fade-up">
                <h2>Ready to boost your academic performance?</h2>
                <p>Join thousands of students who have found their best study partners. Don't let academic challenges
                    hold back your potential.</p>
                <a href="#" class="btn-cta">Find Partner Now <i class="bi bi-rocket-takeoff-fill"></i></a>
                <div class="star-rating">★★★★★</div>
                <div class="rating-label">Rating 4.9/5 from active users</div>
            </div>
        </div>
    </section>

    <!-- ── FOOTER ───────────────────────────────────────────── -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <!-- Brand -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                        Study Match
                    </div>
                    <p class="tagline">Platform for AI-based academic collaboration to help students grow together.</p>
                </div>
                <!-- Links -->
                <div class="col-lg-2 col-md-3 col-6 footer-col">
                    <h6>Platform</h6>
                    <a href="#">How it Works</a>
                    <a href="#">Features</a>
                    <a href="#">Pricing</a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 footer-col">
                    <h6>Company</h6>
                    <a href="#">About Us</a>
                    <a href="#">Careers</a>
                    <a href="#">Campus Partners</a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 footer-col">
                    <h6>Support</h6>
                    <a href="#">Help Center</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© 2024 Study Match. Bridging Academic Excellence.</span>
                <div class="footer-socials d-flex gap-2">
                    <a href="#"><i class="bi bi-globe"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Scroll-triggered fade-up animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    // Stagger siblings slightly
                    const siblings = entry.target.parentElement.querySelectorAll('.fade-up');
                    let delay = 0;
                    siblings.forEach((el, idx) => {
                        if (el === entry.target) delay = idx * 60;
                    });
                    setTimeout(() => entry.target.classList.add('visible'), delay);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
</body>

</html>
