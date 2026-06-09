<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $profile->full_name ?? 'Portfolio' }} - Portfolio Profesional</title>
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap-theme-litera.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/custom-style.css') }}" />
    <style>
        :root {
            color-scheme: dark;
            font-family: 'Inter', sans-serif;
            background-color: #050816;
            color: #f8fbff;
        }
        body {
            background: #060a1c;
            color: #e6ecff;
        }
        .navbar, .footer {
            background: rgba(8, 13, 34, 0.96);
            backdrop-filter: blur(14px);
        }
        .navbar .nav-link {
            color: rgba(255,255,255,.85);
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #7dd3fc;
        }
        html {
            scroll-behavior: smooth;
        }
        .hero-section {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.08), transparent 20%),
                        radial-gradient(circle at 90% 20%, rgba(236, 72, 153, 0.08), transparent 18%),
                        linear-gradient(135deg, #07111f 0%, #152a55 40%, #07111f 100%);
        }
        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 15% 20%, rgba(255,255,255,.08), transparent 30%),
                              radial-gradient(circle at 85% 80%, rgba(125,211,252,.07), transparent 28%);
            pointer-events: none;
        }
        .hero-content {
            max-width: 680px;
            position: relative;
            z-index: 1;
            animation: fadeInUp .9s ease both;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .7rem 1.2rem;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            font-size: .9rem;
            margin-bottom: 1.5rem;
            letter-spacing: .05em;
            animation: glowPulse 3.5s ease-in-out infinite;
        }
        .hero-title {
            font-size: clamp(3rem, 6vw, 5rem);
            line-height: 1.03;
            font-weight: 800;
            letter-spacing: -.04em;
            margin-bottom: 1rem;
            animation: slideInDown .9s ease both;
        }
        .hero-subtitle {
            color: #cbd5e1;
            font-size: 1.15rem;
            max-width: 720px;
            opacity: .92;
            animation: fadeInUp .9s .15s ease both;
        }
        .btn-gradient {
            background: linear-gradient(90deg, #38bdf8, #7c3aed);
            border: none;
            box-shadow: 0 18px 40px rgba(56,189,248,.12);
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
        }
        .btn-border-light {
            border-color: rgba(255,255,255,.18) !important;
        }
        .modern-text {
            color: #c8d1e0;
        }
        .section {
            padding: 5rem 0;
            animation: fadeInUp .9s ease both;
        }
        .section-title {
            margin-bottom: 1.5rem;
            letter-spacing: .24em;
            text-transform: uppercase;
            font-size: .85rem;
            color: #7dd3fc;
        }
        .section-heading {
            font-size: 2.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
        }
        .section-heading::after {
            content: '';
            display: block;
            width: 90px;
            height: 4px;
            border-radius: 999px;
            background: linear-gradient(90deg, #38bdf8, #7c3aed);
            margin-top: .8rem;
        }
        .glass-card {
            background: rgba(11, 18, 35, 0.9);
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 30px 80px rgba(0,0,0,.16);
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
            backdrop-filter: blur(16px);
        }
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: rgba(125,211,252,.28);
            box-shadow: 0 35px 95px rgba(0,0,0,.22);
        }
        .progress {
            height: 12px;
            background: rgba(255,255,255,.08);
            border-radius: 999px;
            overflow: hidden;
        }
        .progress-bar {
            background-image: linear-gradient(90deg,#38bdf8,#7c3aed);
        }
        .timeline-item {
            position: relative;
            padding-left: 2.5rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0.65rem;
            top: 0.25rem;
            width: 0.9rem;
            height: 0.9rem;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 0 0.2rem rgba(56,189,248,.18);
        }
        .section-bg {
            background: rgba(3, 10, 31, 0.96);
            border-top: 1px solid rgba(255,255,255,.06);
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .footer {
            padding: 3rem 0;
            color: #9fb7cf;
        }
        .footer a {
            color: #cbd5e1;
        }
        .footer a:hover {
            color: #7dd3fc;
        }
        .avatar-frame {
            border: 3px solid rgba(56, 189, 248, .18);
            background: linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.05));
            border-radius: 2rem;
            overflow: hidden;
            max-width: 360px;
            box-shadow: 0 24px 80px rgba(0,0,0,.22);
        }
        .testimonial-card {
            border: none;
            background: rgba(12, 18, 41, 0.92);
        }
        .testimonial-card .card-body {
            padding: 2rem;
        }
        .testimonial-stars i {
            color: #fbbf24;
        }
        .post-card img,
        .project-card img,
        .certificate-card img {
            object-fit: cover;
        }
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.12);
            transition: all .25s ease;
        }
        .social-link:hover {
            transform: translateY(-3px);
            border-color: #7dd3fc;
            color: #7dd3fc;
        }
        .hero-visual {
            position: relative;
            max-width: 420px;
            margin: 0 auto;
        }
        .hero-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform: translateY(-10px);
            pointer-events: none;
            overflow: visible;
        }
        .hero-avatar-shadow {
            position: relative;
            max-width: 320px;
            margin: 0 auto;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 40px 90px rgba(56,189,248,.12);
            z-index: 1;
        }
        .hero-visual .blob {
            transform-origin: center;
            animation: floatBlob 10s ease-in-out infinite alternate;
        }
        .hero-visual .blob-1 { animation-delay: 0s; }
        .hero-visual .blob-2 { animation-delay: 1.2s; }
        .hero-visual .blob-3 { animation-delay: 0.4s; }
        .reveal {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
            transition: opacity .8s ease, transform .8s ease;
            will-change: opacity, transform;
        }
        .reveal.reveal-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .reveal-left {
            transform: translateX(-40px) scale(0.98);
        }
        .reveal-right {
            transform: translateX(40px) scale(0.98);
        }
        @keyframes floatBlob {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(8px, -12px) scale(1.05); }
            100% { transform: translate(-6px, 6px) scale(1); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes glowPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(56,189,248,.16); }
            50% { box-shadow: 0 0 0 14px rgba(56,189,248,0); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
        <div class="container-fluid py-3">
            <!-- a class="navbar-brand fw-bold" href="#hero"> PORTFOLIO</a -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                    <li class="nav-item"><a class="btn btn-outline-info ms-lg-3" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section id="hero" class="hero-section d-flex align-items-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 reveal reveal-left">
                        <span class="hero-badge">Professional Portfolio</span>
                        <h1 class="hero-title">{{ $profile->full_name ?? 'Nama Lengkap' }}</h1>
                        <p class="hero-subtitle">{{ $profile->profession ?? 'Profesi' }} dengan pengalaman membangun solusi web modern, cepat, dan efektif.</p>
                        <div class="d-flex gap-3 flex-wrap mt-4">
                            <a href="#contact" class="btn btn-gradient btn-lg text-white">Hubungi Saya</a>
                            <a href="#projects" class="btn btn-border-light btn-outline-light btn-lg">Lihat Portfolio</a>
                        </div>
                        <div class="mt-5 text-muted modern-text">
                            <p class="mb-1"><strong>Alamat:</strong> {{ $profile->address ?? '-' }}</p>
                            <p class="mb-1"><strong>Telepon:</strong> {{ $profile->phone ?? '-' }}</p>
                            <p class="mb-0"><strong>Website:</strong> <a class="text-info" href="{{ $profile->website ?? '#' }}" target="_blank">{{ $profile->website ?? '-' }}</a></p>
                        </div>
                    </div>
                    <div class="col-lg-5 offset-lg-1 text-center mt-5 mt-lg-0 reveal reveal-right">
                        <div class="hero-visual">
                            <svg viewBox="0 0 450 450" preserveAspectRatio="xMidYMid meet" class="hero-svg">
                                <defs>
                                    <linearGradient id="heroGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#7dd3fc" stop-opacity=".55" />
                                        <stop offset="100%" stop-color="#8b5cf6" stop-opacity=".25" />
                                    </linearGradient>
                                </defs>
                                <circle cx="120" cy="110" r="90" fill="url(#heroGradient)" class="blob blob-1" />
                                <circle cx="330" cy="180" r="60" fill="rgba(236,72,153,.18)" class="blob blob-2" />
                                <path d="M80 340 C 140 280, 240 360, 320 310 C 380 280, 370 380, 280 390 C 200 400, 120 360, 80 340 Z" fill="rgba(59,130,246,.16)" class="blob blob-3" />
                            </svg>
                            <div class="avatar-frame mx-auto hero-avatar-shadow">
                                <img src="{{ asset('uploads/' . ($profile->photo ?? '')) }}" alt="Profil" class="img-fluid w-100" onerror="this.src='{{ asset('images/no-image-available.png') }}'" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="section section-bg reveal">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <p class="section-title">About</p>
                        <h2 class="section-heading">Tentang Saya</h2>
                        <p class="lead">{{ $profile->about_me ?? 'Deskripsi singkat tentang diri Anda...' }}</p>
                    </div>
                    <div class="col-lg-6">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="glass-card p-4 h-100">
                                    <h5 class="mb-2">Alamat</h5>
                                    <p class="text-muted">{{ $profile->address ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="glass-card p-4 h-100">
                                    <h5 class="mb-2">Telepon</h5>
                                    <p class="text-muted">{{ $profile->phone ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="glass-card p-4 h-100">
                                    <h5 class="mb-2">Website</h5>
                                    <p class="text-muted"><a class="text-info" href="{{ $profile->website ?? '#' }}" target="_blank">{{ $profile->website ?? '-' }}</a></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="glass-card p-4 h-100">
                                    <h5 class="mb-2">Profesi</h5>
                                    <p class="text-muted">{{ $profile->profession ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="section reveal">
            <div class="container">
                <p class="section-title text-center">Skills</p>
                <h2 class="section-heading text-center">Keahlian Utama</h2>
                <div class="row gy-4">
                    @foreach($skills as $skill)
                        <div class="col-md-6">
                            <div class="glass-card p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <h5 class="mb-1">{{ $skill->skill_name }}</h5>
                                        <small class="text-muted">Level: {{ $skill->skill_level }}%</small>
                                    </div>
                                    @if(!empty($skill->icon))
                                        <i class="{{ $skill->icon }} fa-2x text-info"></i>
                                    @endif
                                </div>
                                <div class="progress rounded-pill">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $skill->skill_level }}%" aria-valuenow="{{ $skill->skill_level }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="experience" class="section section-bg reveal">
            <div class="container">
                <p class="section-title text-center">Experience</p>
                <h2 class="section-heading text-center">Pengalaman Kerja</h2>
                <div class="row gy-4">
                    @foreach($experiences as $experience)
                        <div class="col-lg-6">
                            <div class="glass-card p-4 h-100">
                                <div class="timeline-item">
                                    <h5 class="mb-1">{{ $experience->position }}</h5>
                                    <p class="text-info mb-1">{{ $experience->company_name }}</p>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }} — {{ $experience->is_current ? 'Present' : ( $experience->end_date ? \Carbon\Carbon::parse($experience->end_date)->format('M Y') : 'Present' ) }}</small>
                                    <p class="mt-3 text-muted">{{ $experience->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="education" class="section reveal">
            <div class="container">
                <p class="section-title text-center">Education</p>
                <h2 class="section-heading text-center">Pendidikan</h2>
                <div class="row gy-4">
                    @foreach($educations as $education)
                        <div class="col-lg-6">
                            <div class="glass-card p-4 h-100">
                                <h5 class="mb-1">{{ $education->institution }}</h5>
                                <p class="text-info mb-1">{{ $education->degree }} — {{ $education->major }}</p>
                                <small class="text-muted">{{ $education->start_year }} — {{ $education->end_year }}</small>
                                <p class="mt-3 text-muted">{{ $education->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="projects" class="section section-bg reveal">
            <div class="container">
                <p class="section-title text-center">Projects</p>
                <h2 class="section-heading text-center">Portfolio</h2>
                <div class="row gy-4">
                    @foreach($projects as $project)
                        <div class="col-md-6 col-xl-4">
                            <div class="card project-card glass-card h-100 overflow-hidden">
                                <img src="{{ asset('uploads/' . ($project->thumbnail ?? '')) }}" class="card-img-top" alt="{{ $project->title }}" onerror="this.src='{{ asset('images/no-image-available.png') }}'" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $project->title }}</h5>
                                    <p class="text-info small mb-2">{{ $project->project_type }}</p>
                                    <p class="card-text text-muted">{{ $project->short_description }}</p>
                                    <p class="small text-muted mb-3">{{ $project->technologies }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if(!empty($project->project_url))
                                            <a href="{{ $project->project_url }}" target="_blank" class="btn btn-sm btn-outline-info">Live</a>
                                        @endif
                                        @if(!empty($project->github_url))
                                            <a href="{{ $project->github_url }}" target="_blank" class="btn btn-sm btn-outline-secondary">GitHub</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="certificates" class="section reveal">
            <div class="container">
                <p class="section-title text-center">Certificates</p>
                <h2 class="section-heading text-center">Sertifikasi</h2>
                <div class="row gy-4">
                    @foreach($certificates as $certificate)
                        <div class="col-md-6 col-xl-4">
                            <div class="card certificate-card glass-card h-100">
                                <img src="{{ asset('uploads/' . ($certificate->image ?? '')) }}" class="card-img-top" alt="{{ $certificate->certificate_name }}" onerror="this.src='{{ asset('images/no-image-available.png') }}'" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $certificate->certificate_name }}</h5>
                                    <p class="text-info small mb-2">{{ $certificate->issuer }}</p>
                                    <p class="text-muted mb-0">Diterbitkan: {{ $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('F Y') : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="testimonials" class="section section-bg reveal">
            <div class="container">
                <p class="section-title text-center">Testimonials</p>
                <h2 class="section-heading text-center">Apa Kata Klien</h2>
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($testimonials as $index => $testimonial)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="card testimonial-card mx-auto" style="max-width: 840px;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="rounded-circle bg-info text-white overflow-hidden d-flex align-items-center justify-content-center" style="width:72px;height:72px;">
                                                <img src="{{ asset('uploads/' . ($testimonial->photo ?? '')) }}" alt="{{ $testimonial->client_name }}" class="img-fluid" style="width:72px;height:72px;object-fit:cover;" onerror="this.src='{{ asset('images/no-image-available.png') }}'" />
                                            </div>
                                            <div>
                                                <h5 class="mb-0">{{ $testimonial->client_name }}</h5>
                                                <small class="text-muted">{{ $testimonial->company_name }}</small>
                                            </div>
                                        </div>
                                        <p class="text-muted">"{{ $testimonial->testimonial }}"</p>
                                        <div class="testimonial-stars">
                                            @for($i=0; $i<5; $i++)
                                                <i class="{{ $i < $testimonial->rating ? 'fas fa-star' : 'far fa-star' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <section id="blog" class="section reveal">
            <div class="container">
                <p class="section-title text-center">Blog</p>
                <h2 class="section-heading text-center">Tulisan Terbaru</h2>
                <div class="row gy-4">
                    @foreach($blogs as $blog)
                        <div class="col-md-6 col-xl-4">
                            <div class="card post-card glass-card h-100">
                                <img src="{{ asset('uploads/' . ($blog->featured_image ?? '')) }}" class="card-img-top" alt="{{ $blog->title }}" onerror="this.src='{{ asset('images/no-image-available.png') }}'" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $blog->title }}</h5>
                                    <p class="text-info small mb-2">{{ $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('d M Y') : '-' }}</p>
                                    <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 120) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contact" class="section section-bg reveal">
            <div class="container">
                <p class="section-title text-center">Contact</p>
                <h2 class="section-heading text-center">Hubungi via WhatsApp</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="glass-card p-5 text-center">
                            <p class="lead">Untuk konsultasi gratis atau penawaran layanan, silahkan klik tombol WhatsApp di bawah ini.</p>
                            @if($whatsappPhone)
                                <a href="https://wa.me/{{ $whatsappPhone }}" target="_blank" class="btn btn-success btn-lg px-5">
                                    <i class="fab fa-whatsapp me-2"></i>Hubungi via WhatsApp
                                </a>
                                <p class="mt-3 text-muted">Nomor : {{ $contactPhone }}</p>
                            @else
                                <p class="text-muted">Nomor WhatsApp belum tersedia. Silakan perbarui nomor di profil pengguna.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ $profile->full_name ?? 'Portfolio' }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    @foreach($socials as $social)
                        <a href="{{ $social->url }}" target="_blank" class="social-link ms-2" aria-label="{{ $social->platform }}">
                            <i class="{{ $social->icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.querySelectorAll('a.nav-link[href^="#"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('reveal-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.18 });

        document.querySelectorAll('.reveal').forEach(el => {
            revealObserver.observe(el);
        });
    </script>
</body>
</html>
