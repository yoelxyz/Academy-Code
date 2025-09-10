<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .hero {
            background-color: #e3d9ea;
            padding: 100px 0;
        }
        .feature {
            background-color:#f8f9fa ;
            padding: 100px 0;
        }
        .feature-box {
            background-color: #e3d9ea;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 100%;
        }
        .cta {
            background-color: #c895d6;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            color: #2c3e50 !important;
        }

        .navbar-brand img {
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            padding: 8px 15px !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #c895d6 !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 10px;
        }

        .dropdown-item {
            padding: 8px 20px;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #c895d6;
            padding-left: 25px;
        }

        .btn-dark {
            background-color: #2c3e50;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            background-color: #c895d6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(200, 149, 214, 0.3);
        }

        /* Fix untuk navbar fixed-top */
        body {
            padding-top: 80px;
        }

        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 20px 0;
            }

            .nav-item {
                margin: 5px 0;
            }

            .btn-dark {
                margin: 10px 0;
            }
        }

        
        .footer {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 60px 0 30px;
        }

        .footer-brand {
            margin-bottom: 20px;
        }

        .footer-brand img {
            height: 40px;
            width: auto;
        }

        .footer-brand span {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffffff;
            margin-left: 10px;
        }

        .footer-description {
            color: #bdc3c7;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: #c895d6;
            color: #ffffff;
            transform: translateY(-3px);
        }

        .footer-title {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: #c895d6;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: #c895d6;
            padding-left: 5px;
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: #bdc3c7;
        }

        .footer-contact li i {
            width: 25px;
            color: #c895d6;
        }

        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .copyright {
            color: #bdc3c7;
            margin: 0;
        }

        .footer-bottom-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }

        .footer-bottom-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-bottom-links a:hover {
            color: #c895d6;
        }

        @media (max-width: 768px) {
            .footer-bottom-links {
                justify-content: center;
                margin-top: 15px;
            }

            .copyright {
                text-align: center;
            }
        }

        /* Call to Action Section Styles */
        .cta-section {
            background-color: #c895d6;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-content {
            color: white;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-description {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .cta-features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 20px;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .feature-item:hover {
            transform: translateX(10px);
        }

        .feature-item i {
            font-size: 1.2rem;
            color: white;
        }

        .feature-item span {
            font-weight: 500;
            color: white;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-daftar {
            background-color: white;
            color: #333;
        }

        .btn-daftar:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-pelajari {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-pelajari:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Features Grid Styles */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .feature-icon i {
            font-size: 1.5rem;
            color: #c895d6;
        }

        .feature-card h3 {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-card p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        /* Responsive Styles */
        @media (max-width: 991px) {
            .cta-section {
                padding: 60px 0;
            }

            .cta-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 15px;
                margin-top: 40px;
            }
        }

        @media (max-width: 768px) {
            .cta-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Features Section Styles */
        .features-section {
            padding: 100px 0;
            background-color: #f8f9fa;
        }

        .section-header {
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .title-underline {
            width: 80px;
            height: 4px;
            background: #c895d6;
            margin: 0 auto;
            border-radius: 2px;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #c895d6;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card.active {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(200, 149, 214, 0.2);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            background: #c895d6;
        }

        .feature-icon i {
            font-size: 1.8rem;
            color: #c895d6;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon i {
            color: white;
        }

        .feature-card h3 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .feature-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stat-item i {
            color: #c895d6;
            font-size: 1.1rem;
        }

        .stat-item span {
            color: #2c3e50;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .feature-link {
            color: #c895d6;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .feature-link:hover {
            color: #a76db7;
            gap: 12px;
            text-decoration: none;
        }

        /* Responsive Styles */
        @media (max-width: 991px) {
            .features-section {
                padding: 60px 0;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .feature-card {
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 1.5rem;
            }

            .feature-card {
                padding: 30px 20px;
            }
        }

        /* Hero Section Styles */footer
        .hero-section {
            background-color: #c895d6;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .hero-description {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 30px;
            line-height: 1.6;
            opacity: 0.9;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 35px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 12px;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #2c3e50;
            margin-top: 5px;
            font-weight: 500;
        }

        .code-window {
            background: #2c3e50;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .window-header {
            background: #34495e;
            padding: 15px;
            display: flex;
            align-items: center;
        }

        .window-buttons {
            display: flex;
            gap: 8px;
            margin-right: 15px;
        }

        .window-buttons span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .window-buttons span:nth-child(1) {
            background: #ff5f57;
        }

        .window-buttons span:nth-child(2) {
            background: #ffbd2e;
        }

        .window-buttons span:nth-child(3) {
            background: #28c940;
        }

        .window-title {
            color: #fff;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .window-content {
            padding: 20px;
        }

        .window-content img {
            border-radius: 4px;
            width: 100%;
            height: auto;
        }

        /* Responsive Styles */
        @media (max-width: 991px) {
            .hero-section {
                padding: 80px 0;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-image {
                margin-top: 40px;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo" class="mr-2" style="height: 40px;">
                <span class="font-weight-bold">AcademyCodes</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kelas_coding') }}">
                            <i class="fas fa-laptop-code mr-1"></i> Kelas Coding
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            <i class="fas fa-info-circle mr-1"></i> Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-question-circle mr-1"></i> Bantuan
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('bantuan') }}">
                                <i class="fas fa-envelope mr-2"></i> Kontak Kami
                            </a>
                            <a class="dropdown-item" href="{{ route('blog') }}">
                                <i class="fas fa-book-reader mr-2"></i> Blog Edukasi
                            </a>
                            <a class="dropdown-item" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login Akun
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('daftar') }}" class="btn btn-dark ml-3">
                            <i class="fas fa-user-plus mr-1"></i> Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Belajar Coding dengan Mudah dan Menyenangkan</h1>
                    <p class="hero-description">
                        AcademyCodes menawarkan platform pembelajaran coding yang interaktif dan menyenangkan. Bergabunglah dengan kami untuk menguasai keterampilan coding yang dibutuhkan di era digital ini.
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">10K+</span>
                            <span class="stat-label">Siswa Aktif</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Kursus</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">4.8</span>
                            <span class="stat-label">Rating</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-image">
                    <div class="code-window">
                        <div class="window-header">
                            <div class="window-buttons">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="window-title">example.html</div>
                        </div>
                        <div class="window-content">
                            <img src="{{ asset('assets/images/index.jpeg') }}" alt="Code Example" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Bagaimana AcademyCodes Membantu Anda Menguasai Keterampilan Pemrograman dengan Mudah</h2>
                <div class="title-underline"></div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3>Langkah-langkah Praktis</h3>
                        <p>Dengan AcademyCodes, Anda dapat belajar coding melalui kelas interaktif dan kuis yang menarik.</p>
                        <div class="feature-stats">
                            <div class="stat-item">
                                <i class="fas fa-book"></i>
                                <span>50+ Modul</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-clock"></i>
                                <span>100+ Jam</span>
                            </div>
                        </div>
                        <a href="{{ route('kelas_coding') }}" class="feature-link">
                            Pelajari <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card active">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3>Kelas Online</h3>
                        <p>Kelas kami mencakup berbagai topik, memungkinkan Anda untuk belajar sesuai minat.</p>
                        <div class="feature-stats">
                            <div class="stat-item">
                                <i class="fas fa-video"></i>
                                <span>200+ Video</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-users"></i>
                                <span>1000+ Siswa</span>
                            </div>
                        </div>
                        <a href="{{ route('daftar') }}" class="feature-link">
                            Daftar <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h3>Uji Pengetahuan</h3>
                        <p>Kuis kami dirancang untuk menguji pemahaman Anda dan meningkatkan keterampilan coding.</p>
                        <div class="feature-stats">
                            <div class="stat-item">
                                <i class="fas fa-puzzle-piece"></i>
                                <span>300+ Kuis</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-trophy"></i>
                                <span>50+ Proyek</span>
                            </div>
                        </div>
                        <a href="#" class="feature-link">
                            Coba <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 cta-content">
                    <h2 class="cta-title">Coba AcademyCodes Sekarang!</h2>
                    <p class="cta-description">Gabung bersama kami dan tingkatkan keterampilan coding Anda dengan kursus interaktif yang menarik.</p>
                    
                    <div class="cta-features">
                        <div class="feature-item">
                            <i class="fas fa-graduation-cap"></i>
                            <span>100+ Kursus Tersedia</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>10.000+ Siswa Aktif</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-star"></i>
                            <span>4.8/5 Rating Kursus</span>
                        </div>
                    </div>

                    <div class="cta-buttons">
                        <a href="{{ route('daftar') }}" class="btn btn-daftar">Daftar</a>
                        <a href="{{ route('kelas_coding') }}" class="btn btn-pelajari">Pelajari</a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <h3>Belajar dari Dasar</h3>
                            <p>Mulai dari konsep dasar hingga tingkat lanjut</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h3>Praktek Langsung</h3>
                            <p>Latihan coding dengan proyek nyata</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h3>Sertifikat Profesional</h3>
                            <p>Dapatkan sertifikat setelah lulus</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Komunitas Aktif</h3>
                            <p>Diskusi dan berbagi dengan sesama</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand d-flex align-items-center mb-3">
                        <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo" class="footer-logo mr-2">
                        <span>AcademyCodes</span>
                    </div>
                    <p class="footer-description">
                        Platform pembelajaran coding terbaik untuk membantu Anda menguasai keterampilan pemrograman dengan kurikulum terstruktur dan mentor berpengalaman.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('kelas_coding') }}">Kelas Coding</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('blog') }}">Blog</a></li>
                    </ul>
                </div>

                <!-- Programs -->
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="footer-title">Program</h5>
                    <ul class="footer-links">
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile Apps</a></li>
                        <li><a href="#">Data Science</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-4 mb-4">
                    <h5 class="footer-title">Hubungi Kami</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jl. Pendidikan No. 123, Jakarta Selatan</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>+62 821-2345-6789</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@academycodes.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="copyright">© 2024 AcademyCodes. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <ul class="footer-bottom-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
            // Data kursus (contoh data)
    const coursesData = [
        {
            id: 1,
            category: 'pemrograman',
            title: 'Panduan Lengkap Pemrograman untuk Pemula',
            description: 'Pelajari dasar-dasar pemrograman dengan kursus ini secara interaktif dan menyenangkan.',
            duration: '5 menit baca',
            image: 'path/to/programming-image.jpg'
        },
        {
            id: 2,
            category: 'desain',
            title: 'Desain Grafis untuk Pemula',
            description: 'Pelajari dasar desain dengan kursus grafis yang menarik dan praktis.',
            duration: '5 menit baca',
            image: 'path/to/design-image.jpg'
        },
        {
            id: 3,
            category: 'data',
            title: 'Analisis Data untuk Bisnis',
            description: 'Pelajari cara menganalisis data untuk pengambilan keputusan yang lebih baik.',
            duration: '5 menit baca',
            image: 'path/to/data-image.jpg'
        },
        // Tambahkan data kursus lainnya di sini
    ];

    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi
        initializeApp();
        
        // Event Listeners untuk filter buttons
        setupFilterButtons();
        
        // Event Listeners untuk search
        setupSearch();
        
        // Event Listeners untuk navigation
        setupNavigation();
    });

    function initializeApp() {
        // Render semua kursus saat halaman pertama dimuat
        renderCourses(coursesData);
        
        // Setup mobile navigation
        setupMobileNav();
    }

    function setupFilterButtons() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                const category = this.textContent.toLowerCase().trim();
                filterCourses(category);
            });
        });
    }

    function filterCourses(category) {
        let filteredCourses;
        
        if (category === 'lihat semua') {
            filteredCourses = coursesData;
        } else {
            const searchTerm = category.replace('kursus ', '');
            filteredCourses = coursesData.filter(course => 
                course.category.toLowerCase().includes(searchTerm)
            );
        }
        
        renderCourses(filteredCourses);
    }

    function renderCourses(courses) {
        const courseGrid = document.querySelector('.course-grid');
        
        // Clear existing courses
        courseGrid.innerHTML = '';
        
        if (courses.length === 0) {
            courseGrid.innerHTML = `
                <div class="no-courses">
                    <p>Tidak ada kursus yang ditemukan.</p>
                </div>
            `;
            return;
        }
        
        // Render each course
        courses.forEach(course => {
            const courseCard = createCourseCard(course);
            courseGrid.appendChild(courseCard);
        });
    }

    function createCourseCard(course) {
        const card = document.createElement('div');
        card.className = 'course-card';
        card.innerHTML = `
            <img src="${course.image}" alt="${course.title}" loading="lazy">
            <div class="course-info">
                <span class="category">${course.category}  ${course.duration}</span>
                <h3>${course.title}</h3>
                <p>${course.description}</p>
                <a href="#" class="read-more" data-course-id="${course.id}">Baca selengkapnya →</a>
            </div>
        `;
        
        // Add click event for the entire card
        card.addEventListener('click', () => {
            navigateToCourseDetail(course.id);
        });
        
        return card;
    }

    function setupSearch() {
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const filteredCourses = coursesData.filter(course => 
                    course.title.toLowerCase().includes(searchTerm) ||
                    course.description.toLowerCase().includes(searchTerm)
                );
                renderCourses(filteredCourses);
            }, 300));
        }
    }

    function setupMobileNav() {
        const menuButton = document.querySelector('.navbar-toggler');
        const navLinks = document.querySelector('.nav-links');
        
        if (menuButton && navLinks) {
            menuButton.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
        }
    }

    function setupNavigation() {
        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    function navigateToCourseDetail(courseId) {
        // Implement navigation to course detail page
        window.location.href = `/detail_kelas.html?id=${courseId}`;
    }

    // Utility Functions
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Animation Functions
    function addLoadingAnimation() {
        const courseGrid = document.querySelector('.course-grid');
        courseGrid.classList.add('loading');
    }

    function removeLoadingAnimation() {
        const courseGrid = document.querySelector('.course-grid');
        courseGrid.classList.remove('loading');
    }

    // Error Handling
    function handleError(error) {
        console.error('Error:', error);
        const courseGrid = document.querySelector('.course-grid');
        courseGrid.innerHTML = `
            <div class="error-message">
                <p>Maaf, terjadi kesalahan. Silakan coba lagi nanti.</p>
            </div>
        `;
    }

    // Lazy Loading Images
    function lazyLoadImages() {
        const images = document.querySelectorAll('img[loading="lazy"]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('loading');
                    observer.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeApp);
    } else {
        initializeApp();
    }
    </script>
</body>
</html>