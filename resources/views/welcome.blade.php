<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="KUET Alumni Network — Connect with thousands of Khulna University of Engineering & Technology graduates. Build careers, find mentors, and give back to your community.">
    <title>KUET Alumni Network — Connect. Grow. Give Back.</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <style>
        :root {
            --green: #16a34a;
            --green-dark: #15803d;
            --green-light: #f0fdf4;
            --green-muted: #dcfce7;
            --text: #0f172a;
            --muted: #475569;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: var(--text); background: #fff; margin: 0; }

        /* ── Hero ── */
        .hero-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 40%, #fff 100%);
            padding: 5rem 0 4rem;
            position: relative; overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute; top: -80px; right: -80px;
            width: 380px; height: 380px;
            border-radius: 50%;
            background: rgba(22,163,74,.06);
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: #dcfce7; color: var(--green);
            border-radius: 20px; padding: .3rem 1rem;
            font-size: .8rem; font-weight: 600;
            margin-bottom: 1.25rem;
        }
        .hero-badge span { width: 6px; height: 6px; border-radius: 50%; background: var(--green); display: inline-block; }
        .hero-headline {
            font-size: clamp(2.25rem, 5vw, 3.25rem);
            font-weight: 800;
            line-height: 1.13;
            letter-spacing: -.02em;
            color: var(--text);
            margin-bottom: 1.25rem;
        }
        .hero-headline em { color: var(--green); font-style: normal; }
        .hero-sub {
            font-size: 1.05rem; color: var(--muted);
            max-width: 540px; line-height: 1.7; margin-bottom: 2rem;
        }
        .btn-hero-primary {
            background: var(--green); border: none; color: #fff;
            font-weight: 600; padding: .75rem 1.75rem;
            border-radius: 10px; font-size: .95rem;
            transition: background .2s, transform .15s, box-shadow .15s;
            text-decoration: none; display: inline-block;
        }
        .btn-hero-primary:hover {
            background: var(--green-dark); color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22,163,74,.3);
        }
        .btn-hero-outline {
            background: transparent; border: 1.5px solid var(--border);
            color: var(--text); font-weight: 600;
            padding: .75rem 1.75rem; border-radius: 10px;
            font-size: .95rem; transition: all .2s;
            text-decoration: none; display: inline-block;
        }
        .btn-hero-outline:hover { border-color: var(--green); color: var(--green); background: var(--green-light); }

        .hero-image-wrap {
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.12);
        }
        .hero-image-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .hero-image-placeholder {
            width: 100%; height: 360px;
            background: linear-gradient(135deg, #bbf7d0, #86efac);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            flex-direction: column; gap: 1rem;
        }

        /* ── Stats bar ── */
        .stats-bar {
            background: #fff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 2rem 0;
        }
        .stat-item { text-align: center; padding: .5rem 1rem; }
        .stat-item .num {
            font-size: 2rem; font-weight: 800;
            color: var(--green); line-height: 1;
        }
        .stat-item .lbl {
            font-size: .82rem; color: var(--muted);
            font-weight: 500; margin-top: .25rem;
        }
        .stat-divider {
            width: 1px; background: var(--border); align-self: stretch;
            margin: .25rem 0;
        }

        /* ── Section base ── */
        .section-py { padding: 5rem 0; }
        .section-label {
            font-size: .78rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .1em;
            color: var(--green); margin-bottom: .5rem;
        }
        .section-title {
            font-size: clamp(1.6rem, 3vw, 2.25rem);
            font-weight: 800; letter-spacing: -.02em;
            color: var(--text); margin-bottom: 1rem;
        }
        .section-sub { color: var(--muted); font-size: 1rem; line-height: 1.7; max-width: 580px; margin: 0 auto; }

        /* ── Feature cards ── */
        .feature-card {
            border: 1px solid var(--border); border-radius: 14px;
            padding: 2rem 1.5rem;
            background: #fff;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,.08);
            border-color: var(--green);
        }
        .feature-icon {
            width: 52px; height: 52px; border-radius: 12px;
            background: var(--green-muted); color: var(--green);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.25rem;
        }
        .feature-card h5 { font-weight: 700; font-size: 1rem; margin-bottom: .6rem; }
        .feature-card p  { font-size: .875rem; color: var(--muted); line-height: 1.65; margin-bottom: 1rem; }
        .feature-link {
            font-size: .83rem; font-weight: 600; color: var(--green);
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .3rem;
        }
        .feature-link:hover { color: var(--green-dark); }

        /* ── About section ── */
        .about-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
        }
        .about-pill {
            background: rgba(22,163,74,.15); color: #86efac;
            border-radius: 20px; padding: .3rem 1rem;
            font-size: .78rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em;
            display: inline-block; margin-bottom: 1rem;
        }
        .about-section .section-title { color: #f8fafc; }
        .about-section p { color: #94a3b8; line-height: 1.8; }
        .about-feature {
            display: flex; align-items: flex-start; gap: 1rem;
            padding: .75rem 0; border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .about-feature:last-child { border-bottom: none; }
        .about-feature-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(22,163,74,.15); color: #86efac;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .about-feature h6 { font-weight: 600; font-size: .9rem; color: #f1f5f9; margin-bottom: .2rem; }
        .about-feature p  { font-size: .82rem; color: #64748b; margin: 0; }

        /* ── CTA Banner ── */
        .cta-section {
            background: linear-gradient(135deg, var(--green) 0%, var(--green-dark) 100%);
            border-radius: 20px; padding: 4rem 2rem;
            text-align: center; color: #fff;
            position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: ''; position: absolute; top: -60px; right: -60px;
            width: 250px; height: 250px; border-radius: 50%;
            background: rgba(255,255,255,.07); pointer-events: none;
        }
        .cta-section::after {
            content: ''; position: absolute; bottom: -40px; left: -40px;
            width: 180px; height: 180px; border-radius: 50%;
            background: rgba(255,255,255,.05); pointer-events: none;
        }
        .cta-section h2 { font-size: clamp(1.75rem, 4vw, 2.5rem); font-weight: 800; margin-bottom: .75rem; }
        .cta-section p  { opacity: .85; font-size: 1rem; max-width: 520px; margin: 0 auto 2rem; }
        .btn-cta-light {
            background: #fff; color: var(--green);
            font-weight: 700; padding: .75rem 2rem;
            border-radius: 10px; text-decoration: none;
            transition: transform .15s, box-shadow .15s;
            display: inline-block; border: none;
        }
        .btn-cta-light:hover { color: var(--green-dark); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.15); }
        .btn-cta-outline {
            background: transparent; border: 1.5px solid rgba(255,255,255,.5);
            color: #fff; font-weight: 600; padding: .75rem 2rem;
            border-radius: 10px; text-decoration: none; transition: all .2s;
            display: inline-block;
        }
        .btn-cta-outline:hover { background: rgba(255,255,255,.12); color: #fff; border-color: #fff; }

        /* ── What we offer grid ── */
        .offer-card {
            padding: 1.5rem; border-radius: 12px;
            border: 1px solid var(--border); background: #fff;
            transition: border-color .2s, box-shadow .2s;
        }
        .offer-card:hover { border-color: var(--green); box-shadow: 0 4px 16px rgba(0,0,0,.06); }
        .offer-card h6 { font-weight: 700; font-size: .9rem; margin: .75rem 0 .4rem; }
        .offer-card p  { font-size: .82rem; color: var(--muted); margin: 0; line-height: 1.6; }
    </style>
</head>
<body>
    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- ═══════════════════════════════════ HERO ═══════════════════════════════════ --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-12 col-lg-6">
                    <div class="hero-badge">
                        <span></span> KUET Alumni Network
                    </div>
                    <h1 class="hero-headline">
                        Connect.<br><em>Grow.</em><br>Give Back.
                    </h1>
                    <p class="hero-sub">
                        Empowering the KUET community through career connections, college growth, and intentional impact — built for all KUET engineering graduates.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">Go to Dashboard</a>
                            <a href="{{ route('alumni.index') }}" class="btn-hero-outline">Browse Directory</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-hero-primary">Join the Network</a>
                            <a href="{{ route('login') }}" class="btn-hero-outline">Sign In</a>
                        @endauth
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="hero-image-placeholder">
                        <svg width="80" height="80" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span style="color:#16a34a; font-weight:700; font-size:1.1rem;">KUET Alumni Network</span>
                        <span style="color:#86efac; font-size:.85rem;">Engineering Excellence Since Establishment</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════ STATS ═══════════════════════════════════ --}}
    <section class="stats-bar">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-0">
                <div class="stat-item">
                    <div class="num">15K+</div>
                    <div class="lbl">Alumni Members</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item">
                    <div class="num">1.2K+</div>
                    <div class="lbl">Job Listings</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item">
                    <div class="num">50+</div>
                    <div class="lbl">Active Events</div>
                </div>
                <div class="stat-divider d-none d-md-block"></div>
                <div class="stat-item">
                    <div class="num">800+</div>
                    <div class="lbl">Knowledge Articles</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════ FEATURES ═══════════════════════════════════ --}}
    <section class="section-py">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Building a Stronger Community</div>
                <h2 class="section-title">Everything You Need to Thrive</h2>
                <p class="section-sub">Discover tools and connections that help you grow your career and give back to the KUET community.</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h5>Professional Networking</h5>
                        <p>Discover and connect with KUET graduates across industries. Build meaningful relationships that advance your career and expand your influence.</p>
                        <a href="{{ route('alumni.index') }}" class="feature-link">
                            Learn More
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h5>Career Opportunities</h5>
                        <p>Access hundreds of job listings posted by KUET alumni companies. Get mentorship from senior engineers guiding your path to career excellence.</p>
                        <a href="{{ route('jobs.index') }}" class="feature-link">
                            Learn More
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h5>Knowledge Sharing</h5>
                        <p>The alumni knowledge hub is filled with valuable technical articles, career advice, and research. Share your expertise and discover other KUET alumni insights.</p>
                        <a href="{{ route('knowledge.index') }}" class="feature-link">
                            Learn More
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════ WHAT WE OFFER ═══════════════════════════════════ --}}
    <section class="section-py" style="background:#f8fafc;">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">What We Offer</div>
                <h2 class="section-title">Comprehensive Tools & Resources</h2>
                <p class="section-sub">Purpose-built features for every member of the KUET alumni ecosystem.</p>
            </div>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="offer-card">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h6>Alumni Directory</h6>
                        <p>Find KUET graduates by department, batch, or location with live search.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="offer-card">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h6>Events</h6>
                        <p>Attend networking events, tech talks, and reunions organised by alumni.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="offer-card">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h6>Mentorship</h6>
                        <p>Students connect directly with verified KUET alumni for career guidance.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="offer-card">
                        <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;color:#16a34a;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <h6>Discussions</h6>
                        <p>Engage with the community on technical topics, career advice, and beyond.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════ ABOUT ═══════════════════════════════════ --}}
    <section id="about" class="section-py about-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="about-pill">About the Network</div>
                    <h2 class="section-title" style="color:#f8fafc;">
                        Connecting Thousands of<br>KUET Graduates Worldwide
                    </h2>
                    <p style="color:#94a3b8; line-height:1.8; margin-bottom:1.5rem;">
                        The KUET Alumni Network is a platform purpose-built to unite graduates of Khulna University of Engineering & Technology. Whether you're seeking career opportunities, looking to give back through mentorship, or simply staying connected with batchmates — this is your home.
                    </p>
                    <p style="color:#64748b; font-size:.9rem; line-height:1.8;">
                        We have been bringing together alumni across all departments — Civil, CSE, EEE, Mechanical, and more — fostering a collaborative community that champions engineering excellence.
                    </p>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="ps-lg-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            </div>
                            <div>
                                <h6>Verified Alumni Profiles</h6>
                                <p>All alumni undergo an admin verification process to ensure an authentic, trusted directory.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h6>Career Opportunities</h6>
                                <p>Alumni post exclusive job opportunities directly to the KUET community — roles often not listed elsewhere.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h6>Student–Alumni Mentorship</h6>
                                <p>Current KUET students can request mentorship from verified alumni, building real-world guidance relationships.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h6>Events & Reunions</h6>
                                <p>From online seminars to in-person reunions, the events calendar keeps the community engaged year-round.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <h6>Knowledge Hub</h6>
                                <p>Alumni share technical articles, research, and career insights that benefit the entire engineering community.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════ CTA BANNER ═══════════════════════════════════ --}}
    <section class="section-py">
        <div class="container">
            <div class="cta-section">
                <h2>Ready to Join Your Fellow Alumni?</h2>
                <p>
                    Join thousands of KUET graduates worldwide. Register today to connect, explore career opportunities, and find your next mentor or mentee from KUET's engineering family.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3" style="position:relative;z-index:1;">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-cta-light">Go to Dashboard</a>
                        <a href="{{ route('alumni.index') }}" class="btn-cta-outline">Browse Directory</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-cta-light">Register Now</a>
                        <a href="{{ route('alumni.index') }}" class="btn-cta-outline">Browse Directory</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    @include('layouts.footer')

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
