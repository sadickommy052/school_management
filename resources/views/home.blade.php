<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Student Result & Ranking System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            color: #2d3748;
        }
        
        /* ========================================
           NAVBAR
        ======================================== */
        .navbar {
            background: #ffffff !important;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
            padding: 12px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: #2d3748 !important;
        }
        
        .navbar-brand i {
            color: #4e8df5;
        }
        
        .navbar .nav-link {
            color: #4a5568 !important;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }
        
        .navbar .nav-link:hover {
            color: #4e8df5 !important;
        }
        
        .btn-login-nav {
            background: #4e8df5;
            color: #fff !important;
            padding: 8px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-login-nav:hover {
            background: #3a7bd5;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(78, 141, 245, 0.3);
        }
        
        /* ========================================
           HERO SECTION
        ======================================== */
        .hero {
            padding: 120px 0 80px;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .hero h1 {
            font-size: 3.2rem;
            font-weight: 800;
            color: #1a1a2e;
            line-height: 1.2;
        }
        
        .hero h1 .highlight {
            background: linear-gradient(135deg, #4e8df5, #6f42c1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero .lead {
            font-size: 1.2rem;
            color: #6c757d;
            line-height: 1.8;
            margin-top: 20px;
        }
        
        .hero .btn-group {
            margin-top: 35px;
            gap: 15px;
        }
        
        .btn-hero-primary {
            background: linear-gradient(135deg, #4e8df5, #6f42c1);
            color: #fff;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(78, 141, 245, 0.35);
            color: #fff;
        }
        
        .btn-hero-secondary {
            background: #f8f9fa;
            color: #2d3748;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-hero-secondary:hover {
            background: #e9ecef;
            transform: translateY(-3px);
            color: #2d3748;
        }
        
        .hero-image {
            text-align: center;
        }
        
        .hero-image i {
            font-size: 12rem;
            color: #4e8df5;
            opacity: 0.15;
        }
        
        /* ========================================
           FEATURES SECTION
        ======================================== */
        .features-section {
            padding: 80px 0;
            background: #f8f9fa;
        }
        
        .features-section .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a2e;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .features-section .section-subtitle {
            text-align: center;
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 50px;
        }
        
        .feature-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px 30px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
            border: 1px solid #f0f2f5;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border-color: #4e8df5;
        }
        
        .feature-card .icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(78, 141, 245, 0.1), rgba(111, 66, 193, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: #4e8df5;
        }
        
        .feature-card h5 {
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 12px;
        }
        
        .feature-card p {
            color: #6c757d;
            font-size: 0.95rem;
            margin: 0;
            line-height: 1.6;
        }
        
        /* ========================================
           FOOTER
        ======================================== */
        .footer {
            background: #1a1a2e;
            color: rgba(255, 255, 255, 0.7);
            padding: 40px 0;
        }
        
        .footer .footer-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
        }
        
        .footer .footer-brand i {
            color: #4e8df5;
        }
        
        .footer p {
            margin: 0;
            font-size: 0.9rem;
        }
        
        .footer .social-links a {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1.2rem;
            margin-left: 20px;
            transition: color 0.3s ease;
        }
        
        .footer .social-links a:hover {
            color: #4e8df5;
        }
        
        /* ========================================
           RESPONSIVE
        ======================================== */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-image i {
                font-size: 8rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 100px 0 60px;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero .btn-group {
                flex-direction: column;
                align-items: center;
            }
            
            .features-section .section-title {
                font-size: 2rem;
            }
            
            .btn-hero-primary,
            .btn-hero-secondary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- ========================================
    NAVBAR
    ======================================== -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-graduation-cap me-2"></i>{{ config('app.name') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-login-nav" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========================================
    HERO SECTION
    ======================================== -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>
                        Student Result & <br>
                        <span class="highlight">Ranking</span> Management System
                    </h1>
                    <p class="lead">
                        A comprehensive platform for managing student academic results, 
                        performance tracking, and ranking.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('login') }}" class="btn-hero-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="#features" class="btn-hero-secondary">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image d-none d-lg-block">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
    FEATURES SECTION
    ======================================== -->
    <section class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Why Choose Us?</h2>
            <p class="section-subtitle">Everything you need to manage student results and rankings efficiently</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5>Performance Tracking</h5>
                        <p>Track student performance with detailed analytics and progress reports.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h5>Ranking System</h5>
                        <p>Automated ranking system based on student performance and grades.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>Result Management</h5>
                        <p>Efficiently manage and publish student results with ease.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5>User Roles</h5>
                        <p>Support for Admin, Teacher, and Student roles with different permissions.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-print"></i>
                        </div>
                        <h5>Print Reports</h5>
                        <p>Generate and print professional result reports and transcripts.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>Secure & Reliable</h5>
                        <p>Built with security best practices to protect student data.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
    FOOTER
    ======================================== -->
    <footer class="footer" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-brand">
                        <i class="fas fa-graduation-cap me-2"></i>{{ config('app.name') }}
                    </div>
                    <p class="mt-2">Student Result & Ranking Management System</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                    <p class="mt-2">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>