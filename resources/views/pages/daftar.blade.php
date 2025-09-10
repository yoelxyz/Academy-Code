<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* Navbar Styles */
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

        /* Hero Section Styles */
        .hero-section {
            background: linear-gradient(135deg, #f6f0ff 0%, #e3d9ea 100%);
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('{{ asset("assets/images/pattern.png") }}') repeat;
            opacity: 0.1;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
            animation: fadeInUp 1s ease;
        }

        .hero-section p {
            font-size: 1.2rem;
            color: #666;
            max-width: 800px;
            margin: 0 auto 30px;
            line-height: 1.8;
            animation: fadeInUp 1s ease 0.2s;
        }

        /* Package Section Styles */
        .package-section {
            padding: 80px 0;
            background-color: #ffffff;
        }

        .package-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            max-width: 600px;
            margin: 0 auto;
        }

        .package-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #c895d6, #9b6bb3);
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .package-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .package-price {
            font-size: 3rem;
            font-weight: 800;
            color: #c895d6;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }

        .package-price::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #c895d6;
            border-radius: 2px;
        }

        .package-features {
            list-style: none;
            padding: 0;
            margin: 30px 0;
        }

        .package-features li {
            padding: 15px 0;
            color: #666;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .package-features li:last-child {
            border-bottom: none;
        }

        .package-features i {
            color: #c895d6;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .btn-daftar {
            background: linear-gradient(90deg, #c895d6, #9b6bb3);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-daftar:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(200, 149, 214, 0.4);
            color: white;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Benefits Section */
        .benefits-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .benefit-card {
            text-align: center;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .benefit-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #c895d6, #9b6bb3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
        }

        .benefit-title {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .benefit-description {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>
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
        <h1>Mulai Perjalanan Coding Anda</h1>
        <p>Bergabunglah dengan ribuan siswa yang telah sukses belajar coding bersama AcademyCodes. Dapatkan akses ke materi berkualitas dan bimbingan dari mentor berpengalaman.</p>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="benefit-title">Belajar dari Mana Saja</h3>
                    <p class="benefit-description">Akses materi pembelajaran kapan saja dan di mana saja melalui platform online kami.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="benefit-title">Mentor Berpengalaman</h3>
                    <p class="benefit-description">Dapatkan bimbingan langsung dari praktisi industri yang berpengalaman.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="benefit-title">Sertifikat Keahlian</h3>
                    <p class="benefit-description">Dapatkan sertifikat resmi setelah menyelesaikan program pembelajaran.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Package Section -->
<section class="package-section">
    <div class="container">
        <div class="package-card">
            <h2 class="package-title">Paket All Access</h2>
            <div class="package-price">Rp 10.000.000</div>
            <ul class="package-features">
                <li><i class="fas fa-check-circle"></i> Akses ke semua kelas dasar hingga lanjutan</li>
                <li><i class="fas fa-check-circle"></i> Kuis interaktif untuk setiap materi</li>
                <li><i class="fas fa-check-circle"></i> Dukungan mentor berpengalaman</li>
                <li><i class="fas fa-check-circle"></i> Sertifikat kelulusan</li>
                <li><i class="fas fa-check-circle"></i> Update materi berkala</li>
                <li><i class="fas fa-check-circle"></i> Akses forum diskusi</li>
                <li><i class="fas fa-check-circle"></i> Proyek praktik nyata</li>
            </ul>
            <a href="{{ route('checkout') }}" class="btn-daftar">
                <i class="fas fa-graduation-cap mr-2"></i>Daftar Sekarang
            </a>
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

<!-- CSS untuk footer -->
<style>
    .footer {
        background-color: #2c3e50;
        color: #ffffff;
        padding: 60px 0 30px;
        margin-top: 0;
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

    /* Fix untuk space kosong */
    .package-section {
        padding-bottom: 60px;
        margin-bottom: 0;
    }

    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1;
    }
</style>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>