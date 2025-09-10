<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background-color: #e3d9ea;
            padding: 80px 0;
        }

        .about-section {
            background-color: #7b5885;
            padding: 80px 0;
        }

        .method-section {
            background-color: #e3d9ea;
            padding: 80px 0;
        }

        .team-section {
            background-color: #e3d9ea;
            padding: 80px 0;
        }

        .team-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .team-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .social-links a {
            color: #333;
            margin: 0 10px;
            text-decoration: none;
        }

        .social-links a:hover {
            color: #007bff;
        }

        .newsletter-section {
            background-color: #FFB4B4;
            padding: 50px 0;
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

        .btn-custom {
            margin: 10px;
            padding: 8px 20px;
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

                /* Animasi untuk elemen yang muncul saat di-scroll */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease-out;
        }

        .animate-on-scroll.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Styling untuk back to top button */
        #backToTop {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 99;
            cursor: pointer;
            padding: 15px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            border: none;
        }

        /* Dark mode styles */
        .dark-mode {
            background-color: #1a1a1a;
            color: #ffffff;
        }

        /* Lazy loading image transition */
        img {
            transition: opacity 0.3s ease-in;
        }

        img.loaded {
            opacity: 1;
        }

        /* Hero Section Styles */
        .hero-section {
            background: linear-gradient(135deg, #f6f0ff 0%, #e3d9ea 100%);
            padding: 120px 0 80px;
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
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            from { background-position: 0 0; }
            to { background-position: 100% 100%; }
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 25px;
            animation: fadeInUp 1s ease;
            position: relative;
        }

        .hero-section p {
            font-size: 1.2rem;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            animation: fadeInUp 1s ease 0.2s;
        }

        /* About Section Styles */
        .about-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .about-section h5 {
            color: #c895d6;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
            animation: fadeInLeft 1s ease;
        }

        .about-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
            animation: fadeInLeft 1s ease 0.2s;
        }

        .about-section p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 30px;
            animation: fadeInLeft 1s ease 0.4s;
        }

        .about-section img {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: transform 0.5s ease;
            animation: fadeInRight 1s ease;
        }

        .about-section img:hover {
            transform: translateY(-10px);
        }

        /* Method Section Styles */
        .method-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f6f0ff 0%, #e3d9ea 100%);
            position: relative;
        }

        .method-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease;
        }

        .method-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .method-card img {
            height: 120px;
            margin-bottom: 25px;
            transition: transform 0.5s ease;
        }

        .method-card:hover img {
            transform: scale(1.1);
        }

        .method-card h4 {
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .method-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Team Section Styles */
        .team-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        .team-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease;
        }

        .team-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #c895d6, #9b6bb3);
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .team-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 5px solid #f6f0ff;
            transition: transform 0.5s ease;
        }

        .team-card:hover img {
            transform: scale(1.1);
        }

        .team-card h4 {
            color: #2c3e50;
            font-size: 1.3rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .team-card .text-muted {
            color: #c895d6 !important;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .social-links {
            margin-top: 20px;
        }

        .social-links a {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #f6f0ff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #c895d6;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #c895d6;
            color: white;
            transform: translateY(-3px);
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

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Custom Button Styles */
        .btn-custom {
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 10px;
        }

        .btn-outline-dark {
            border: 2px solid #2c3e50;
            color: #2c3e50;
        }

        .btn-outline-dark:hover {
            background: #2c3e50;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(44, 62, 80, 0.2);
        }

        .btn-dark {
            background: #2c3e50;
            border: none;
        }

        .btn-dark:hover {
            background: #c895d6;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(200, 149, 214, 0.3);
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
            <h1>Belajar Koding Mudah</h1>
            <p>AcademyCodes bertujuan untuk membuat pembelajaran koding menjadi lebih mudah dan menyenangkan bagi semua.</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5>Inovatif</h5>
                    <h2>Sejarah dan Visi AcademyCodes</h2>
                    <p>AcademyCodes didirikan untuk menjawab kebutuhan pembelajaran coding yang efektif. Dengan pendekatan inovatif, kami bertujuan untuk memberdayakan setiap individu dalam dunia teknologi.</p>
                    <button class="btn btn-outline-dark btn-custom">Pelajari</button>
                    <button class="btn btn-dark btn-custom">Gabung</button>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('assets/images/ac1.jpg') }}" alt="About Us" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Method Section -->
    <section class="method-section text-center">
        <div class="container">
            <h2>Metode Belajar Coding yang Efektif</h2>
            <p>AcademyCodes menggunakan pendekatan yang interaktif dan praktis untuk mengajarkan coding. Dengan materi yang dirancang khusus, siswa dapat belajar dengan cara yang menyenangkan dan mudah dipahami.</p>
            
            <div class="row mt-5">
                <div class="col-md-4">
                    <img src="{{ asset('assets/images/java-removebg-preview.png') }}" alt="Method 1" class="img-fluid mb-3">
                    <h4>Pendekatan Pembelajaran yang Menarik</h4>
                    <p>Kami mengutamakan teori dan praktik dalam setiap kelas.</p>
                </div>
                <div class="col-md-4">
                    <img src="{{ asset('assets/images/ac6-removebg-preview.png') }}" alt="Method 2" class="img-fluid mb-3">
                    <h4>Kelas yang Disesuaikan untuk Setiap Siswa</h4>
                    <p>Materi kami dirancang untuk memenuhi berbagai tingkat kemampuan.</p>
                </div>
                <div class="col-md-4">
                    <img src="{{ asset('assets/images/java-removebg-preview.png') }}" alt="Method 3" class="img-fluid mb-3">
                    <h4>Ujian dan Penilaian untuk Kemajuan Siswa</h4>
                    <p>Kami menyediakan kuis untuk mengukur pemahaman siswa.</p>
                </div>
            </div>
            <button class="btn btn-outline-dark btn-custom">Pelajari</button>
            <button class="btn btn-dark btn-custom">Daftar</button>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section text-center">
        <div class="container">
            <h2>Tim Kami</h2>
            <p>Kami adalah tim pengajar yang berpengalaman dan berdedikasi.</p>
            
            <div class="row mt-5">
                <!-- Team Member 1 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/darrell.jpg') }}" alt="Darrel">
                        <h4>Darrel Jeremy</h4>
                        <p class="text-muted">Pengajar Utama</p>
                        <p>Memiliki 10 tahun pengalaman dalam pengajaran pemrograman dan pengembangan web.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Team Member 2 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/joel.jpg') }}" alt="Joel">
                        <h4>Joel Axl Wewengkang</h4>
                        <p class="text-muted">Instruktur Senior</p>
                        <p>Ahli dalam bahasa pemrograman Python dan pengembangan aplikasi.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Team Member 3 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/rici.jpg') }}" alt="Richie">
                        <h4>Vincent Richie Coadry</h4>
                        <p class="text-muted">Mentor Digital</p>
                        <p>Berpengalaman dalam pengajaran desain UI/UX dan pengembangan web.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Team Member 4 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/roben.jpg') }}" alt="Robben">
                        <h4>Robben Setiadi</h4>
                        <p class="text-muted">Pengembang Software</p>
                        <p>Spesialis dalam pengembangan aplikasi mobile dan backend.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Team Member 5 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/yoel.jpg') }}" alt="Yoel">
                        <h4>Yoel Hizkia Yacob</h4>
                        <p class="text-muted">Koordinator Program</p>
                        <p>Mengelola program pembelajaran dan pengembangan kurikulum.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Team Member 6 -->
                <div class="col-md-4">
                    <div class="team-card">
                        <img src="{{ asset('assets/images/taura.jpg') }}" alt="Taura">
                        <h4>Taura Aydinarafa Khairan</h4>
                        <p class="text-muted">Asisten Pengajar</p>
                        <p>Membantu dalam pengajaran dan bimbingan siswa di kelas.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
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
        // JavaScript functions here
    </script>
</body>
</html>