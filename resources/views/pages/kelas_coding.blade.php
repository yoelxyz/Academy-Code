<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Coding - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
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
        /* Filter Section */
       .filter-section {
            padding: 20px 0;
            background-color: #f8f9fa;
            margin-bottom: 30px;
        }

        .filter-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Search Box Styles */
        .search-wrapper {
            flex: 1;
            min-width: 300px;
        }

        .search-box {
            position: relative;
            max-width: 500px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: white;
        }.search-box input:focus {
            border-color: #c895d6;
            box-shadow: 0 0 0 3px rgba(200, 149, 214, 0.1);
            outline: none;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        /* Filter Buttons Styles */
        .filter-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            background-color: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            color: #333;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            border-color: #c895d6;
            color: #c895d6;
        }

        .filter-btn i {
            font-size: 0.9rem;
        }

        /* Dropdown Styles */
        .filter-dropdown .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 10px;
            min-width: 200px;
            margin-top: 10px;
        }

        .filter-dropdown .dropdown-item {
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .filter-dropdown .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #c895d6;
            transform: translateX(5px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .filter-wrapper {
                flex-direction: column;
                align-items: stretch;
            }
            .search-wrapper {
                width: 100%;
            }

            .filter-buttons {
                justify-content: space-between;
            }

            .filter-btn {
                flex: 1;
                justify-content: center;
            }
        }


        /* Classes Grid */
        .classes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .class-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .class-card:hover {
            transform: translateY(-5px);
        }

        .class-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .class-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .class-level {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
        }

        .class-content {
            padding: 20px;
        }

        .class-category {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .class-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .class-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .class-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .class-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .price {
            font-weight: bold;
            color: #c895d6;
        }

        .rating {
            color: #ffc107;
        }

        .btn-enroll {
            width: 100%;
            padding: 10px;
            background: #c895d6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-enroll:hover {
            background: #b784c5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .classes-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-section {
                padding: 15px;
            }
        }

        .course-container {
            padding: 80px 0;
            background-color: #f8f9fa;
        }

        .course-header {
            margin-bottom: 50px;
        }

        .course-header h2 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 15px;
        }

        .course-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .course-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .course-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .course-card:hover .course-image img {
            transform: scale(1.1);
        }

        .course-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(200, 149, 214, 0.9);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .course-content {
            padding: 20px;
        }

        .course-category {
            color: #c895d6;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .course-title {
            font-size: 1.25rem;
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .course-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .course-topics {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .topic-tag {
            background: #f0e6f4;
            color: #c895d6;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
        }

        .course-meta {
            padding: 15px 20px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .course-stats {
            display: flex;
            gap: 15px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #666;
            font-size: 0.9rem;
        }

        .course-price {
            font-weight: 600;
            color: #c895d6;
            font-size: 1.1rem;
        }

        .enroll-button {
            width: 100%;
            padding: 15px;
            background: #c895d6;
            color: white;
            border: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .enroll-button:hover {
            background: #b784c5;
        }

        @media (max-width: 768px) {
            .course-header h2 {
                font-size: 2rem;
            }
        }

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
            background-color: #c895d6;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            padding: 8px 15px !important;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #007bff !important;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            color: #333;
            transition: background-color 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #007bff;
        }

        .dropdown-item.active {
            background-color: #007bff;
            color: white;
        }

        .btn-dark {
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 20px 0;
            }
            
            .btn-dark {
                margin: 10px 0;
                width: 100%;
                text-align: center;
            }
            
            .dropdown-menu {
                border: none;
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            
            .dropdown-item {
                padding-left: 30px;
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

    <!-- Filters Section -->
   <div class="filter-section">
    <div class="container">
        <div class="filter-wrapper">
            <!-- Search Bar -->
            <div class="search-wrapper">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari kelas coding...">
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="filter-buttons">
                <!-- Level Filter -->
                <div class="dropdown filter-dropdown">
                    <button class="btn filter-btn" type="button" data-toggle="dropdown">
                        <i class="fas fa-layer-group"></i>
                        Level
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Pemula</a>
                        <a class="dropdown-item" href="#">Menengah</a>
                        <a class="dropdown-item" href="#">Lanjutan</a>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="dropdown filter-dropdown">
                    <button class="btn filter-btn" type="button" data-toggle="dropdown">
                        <i class="fas fa-th-large"></i>
                        Kategori
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Web Development</a>
                        <a class="dropdown-item" href="#">Mobile Development</a>
                        <a class="dropdown-item" href="#">Data Science</a>
                        <a class="dropdown-item" href="#">UI/UX Design</a>
                    </div>
                </div>

                <!-- Sort Filter -->
                <div class="dropdown filter-dropdown">
                    <button class="btn filter-btn" type="button" data-toggle="dropdown">
                        <i class="fas fa-sort"></i>
                        Urutkan
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Terbaru</a>
                        <a class="dropdown-item" href="#">Terpopuler</a>
                        <a class="dropdown-item" href="#">Harga Tertinggi</a>
                        <a class="dropdown-item" href="#">Harga Terendah</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Classes Grid -->
    <div class="container">
        <div class="classes-grid">
            <!-- Classes will be dynamically inserted here -->
        </div>
    </div>

    <div class="course-container">
        <div class="container">
            <!-- Header Section -->
            <div class="course-header text-center">
                <h2>Pilih Kelas Coding Anda</h2>
                <p>Temukan kelas yang sesuai dengan minat dan level kemampuan Anda</p>
            </div>

            <!-- Course Grid -->
            <div class="row">
                <!-- Course Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/full-stack-web-developer.jpg') }}" alt="Web Development">
                            <span class="course-badge">Bestseller</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Web Development</div>
                            <h3 class="course-title">Full Stack Web Development</h3>
                            <p class="course-description">
                                Pelajari pengembangan web dari dasar hingga mahir dengan HTML, CSS, JavaScript, dan PHP.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">HTML</span>
                                <span class="topic-tag">CSS</span>
                                <span class="topic-tag">JavaScript</span>
                                <span class="topic-tag">PHP</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>12 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>1.2k Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 2.500.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Course Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/android_app.jpg') }}" alt="Mobile Development">
                            <span class="course-badge">Terpopuler</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Mobile Development</div>
                            <h3 class="course-title">Android App Development</h3>
                            <p class="course-description">
                                Kuasai pengembangan aplikasi Android dengan Kotlin dan Android Studio.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Kotlin</span>
                                <span class="topic-tag">Android</span>
                                <span class="topic-tag">UI/UX</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>10 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>850 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 3.000.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Course Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/data_science.jpg') }}" alt="Data Science">
                            <span class="course-badge">Baru</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Data Science</div>
                            <h3 class="course-title">Data Science & Analytics</h3>
                            <p class="course-description">
                                Pelajari analisis data dan machine learning menggunakan Python, Pandas, NumPy, dan scikit-learn untuk mengolah big data.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Python</span>
                                <span class="topic-tag">ML</span>
                                <span class="topic-tag">SQL</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>14 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>500 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 4.000.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 3: UI/UX Design -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/ui_ux.jpg') }}" alt="UI/UX Design">
                            <span class="course-badge">Popular</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">UI/UX Design</div>
                            <h3 class="course-title">UI/UX Design Masterclass</h3>
                            <p class="course-description">
                                Pelajari desain antarmuka dan pengalaman pengguna dengan tools modern.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Figma</span>
                                <span class="topic-tag">Adobe XD</span>
                                <span class="topic-tag">Prototyping</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>8 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>750 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 2.800.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 4: Python Programming -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/python_program.jpg') }}" alt="Python Programming">
                            <span class="course-badge">Bestseller</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Programming</div>
                            <h3 class="course-title">Python Programming</h3>
                            <p class="course-description">
                                Kuasai bahasa pemrograman Python dari dasar hingga advanced.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Python</span>
                                <span class="topic-tag">Django</span>
                                <span class="topic-tag">Flask</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>10 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>1.5k Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 2.200.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 5: iOS Development -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/ios_develop.jpg') }}" alt="iOS Development">
                            <span class="course-badge">New</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Mobile Development</div>
                            <h3 class="course-title">iOS App Development</h3>
                            <p class="course-description">
                                Belajar membuat aplikasi iOS dengan Swift dan SwiftUI.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Swift</span>
                                <span class="topic-tag">SwiftUI</span>
                                <span class="topic-tag">Xcode</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>12 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>450 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 3.500.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 6: Machine Learning -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/machine_learning.jpg') }}" alt="Machine Learning">
                            <span class="course-badge">Advanced</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Artificial Intelligence</div>
                            <h3 class="course-title">Machine Learning Fundamentals</h3>
                            <p class="course-description">
                                Pelajari dasar-dasar machine learning dan implementasinya.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">TensorFlow</span>
                                <span class="topic-tag">PyTorch</span>
                                <span class="topic-tag">Neural Networks</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>16 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>300 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 4.500.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 7: Cloud Computing -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/cloud_computing.jpg') }}" alt="Cloud Computing">
                            <span class="course-badge">Hot</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Cloud Computing</div>
                            <h3 class="course-title">Cloud Computing Fundamentals</h3>
                            <p class="course-description">
                                Pelajari dasar-dasar cloud computing, arsitektur cloud, dan implementasinya.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Cloud Architecture</span>
                                <span class="topic-tag">DevOps</span>
                                <span class="topic-tag">Virtualization</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>8 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>600 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 3.200.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 8: Game Development -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/game_development.jpg') }}" alt="Game Development">
                            <span class="course-badge">Featured</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Game Development</div>
                            <h3 class="course-title">Unity Game Development</h3>
                            <p class="course-description">
                                Buat game 2D dan 3D dengan Unity Engine.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Unity</span>
                                <span class="topic-tag">C#</span>
                                <span class="topic-tag">Game Design</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>14 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>400 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 3.800.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 9: Cybersecurity -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/cyber_security.jpg') }}" alt="Cybersecurity">
                            <span class="course-badge">Premium</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Cybersecurity</div>
                            <h3 class="course-title">Ethical Hacking</h3>
                            <p class="course-description">
                                Pelajari keamanan siber dan teknik ethical hacking.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Security</span>
                                <span class="topic-tag">Networking</span>
                                <span class="topic-tag">Penetration Testing</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>12 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>350 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 4.200.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>

                <!-- Kelas 10: Blockchain -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('assets/images/blockchain.jpg') }}" alt="Blockchain">
                            <span class="course-badge">Advanced</span>
                        </div>
                        <div class="course-content">
                            <div class="course-category">Blockchain</div>
                            <h3 class="course-title">Blockchain Development</h3>
                            <p class="course-description">
                                Pelajari pengembangan aplikasi blockchain dan smart contracts.
                            </p>
                            <div class="course-topics">
                                <span class="topic-tag">Ethereum</span>
                                <span class="topic-tag">Solidity</span>
                                <span class="topic-tag">Web3</span>
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                                    <i class="far fa-clock"></i>
                                    <span>10 Minggu</span>
                                </div>
                                <div class="stat-item">
                                    <i class="far fa-user"></i>
                                    <span>200 Siswa</span>
                                </div>
                            </div>
                            <div class="course-price">Rp 4.800.000</div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Template untuk course card -->
    <template id="courseCardTemplate">
        <div class="col-md-6 col-lg-4">
                    <div class="course-card">
                        <div class="course-image">
                    <img src="{{ asset('assets/images/course1.jpg') }}" alt="Course 1" class="course-image mb-3">
                    <span class="course-badge"></span>
                        </div>
                        <div class="course-content">
                    <div class="course-category"></div>
                    <h3 class="course-title"></h3>
                    <p class="course-description"></p>
                            <div class="course-topics">
                        <!-- Topic tags will be inserted here -->
                            </div>
                        </div>
                        <div class="course-meta">
                            <div class="course-stats">
                                <div class="stat-item">
                            <i class="fas fa-user"></i>
                            <span class="instructor"></span>
                                </div>
                                <div class="stat-item">
                            <i class="fas fa-clock"></i>
                            <span class="duration"></span>
                                </div>
                        <div class="stat-item">
                            <i class="fas fa-star"></i>
                            <span class="rating"></span>
                            </div>
                    </div>
                    <div class="course-price"></div>
                        </div>
                        <button class="enroll-button">Daftar Sekarang</button>
                    </div>
                </div>
    </template>

    
    <!-- Tambahkan footer sebelum closing body tag -->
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

    <script>
        // Data kelas coding
        const codingClasses = [
            {
                id: 1,
                category: 'web',
                level: 'pemula',
                title: 'Fundamental Web Development',
                description: 'Pelajari dasar-dasar HTML5, CSS3, dan JavaScript untuk membangun website modern. Kursus ini mencakup responsive design, flexbox, dan CSS Grid.',
                duration: '8 minggu',
                price: 'Rp 1.500.000',
                instructor: 'Sarah Johnson',
                image: '{{ asset('assets/images/web-fundamental.jpg') }}"',
                rating: 4.8,
                students: 1500,
                topics: ['HTML5', 'CSS3', 'JavaScript Dasar', 'Responsive Design']
            },
            {
                id: 2,
                category: 'mobile',
                level: 'menengah',
                title: 'Android Development dengan Kotlin',
                description: 'Kuasai pengembangan aplikasi Android modern menggunakan Kotlin. Belajar Android Studio, Material Design, dan integrasi API.',
                duration: '10 minggu',
                price: 'Rp 2.000.000',
                instructor: 'Alex Rahman',
                image: 'asset/android-dev.jpg',
                rating: 4.7,
                students: 1200,
                topics: ['Kotlin', 'Android Studio', 'Material Design', 'REST API']
            },
            {
                id: 3,
                category: 'data',
                level: 'lanjutan',
                title: 'Data Science & Machine Learning',
                description: 'Pelajari analisis data dan machine learning menggunakan Python, Pandas, NumPy, dan scikit-learn untuk mengolah big data.',
                duration: '12 minggu',
                price: 'Rp 2.500.000',
                instructor: 'Dr. Michael Chen',
                image: 'asset/data-science.jpg',
                rating: 4.9,
                students: 800,
                topics: ['Python', 'Pandas', 'Machine Learning', 'Data Visualization']
            },
            {
                id: 4,
                category: 'web',
                level: 'menengah',
                title: 'Full Stack JavaScript Development',
                description: 'Bangun aplikasi web lengkap dengan Node.js, Express, dan React. Termasuk pembelajaran MongoDB dan RESTful API.',
                duration: '12 minggu',
                price: 'Rp 2.300.000',
                instructor: 'David Wilson',
                image: 'asset/fullstack-js.jpg',
                rating: 4.6,
                students: 950,
                topics: ['Node.js', 'Express', 'React', 'MongoDB']
            },
            {
                id: 5,
                category: 'mobile',
                level: 'pemula',
                title: 'iOS Development dengan Swift',
                description: 'Mulai karir sebagai iOS developer dengan belajar Swift dan XCode. Buat aplikasi iOS yang menarik dan fungsional.',
                duration: '10 minggu',
                price: 'Rp 2.200.000',
                instructor: 'Emma Swift',
                image: 'asset/ios-dev.jpg',
                rating: 4.7,
                students: 700,
                topics: ['Swift', 'XCode', 'iOS Design Patterns', 'UIKit']
            },
            {
                id: 6,
                category: 'web',
                level: 'lanjutan',
                title: 'Cloud Computing dengan AWS',
                description: 'Pelajari arsitektur cloud dan implementasi layanan AWS untuk aplikasi skala besar. Termasuk sertifikasi AWS.',
                duration: '8 minggu',
                price: 'Rp 3.000.000',
                instructor: 'Robert Cloud',
                image: 'asset/aws-cloud.jpg',
                rating: 4.8,
                students: 600,
                topics: ['AWS Services', 'Cloud Architecture', 'DevOps', 'Serverless']
            },
            {
                id: 7,
                category: 'data',
                level: 'menengah',
                title: 'Business Intelligence & Visualization',
                description: 'Kuasai teknik visualisasi data dan business intelligence menggunakan Tableau dan Power BI.',
                duration: '6 minggu',
                price: 'Rp 1.800.000',
                instructor: 'Lisa Anderson',
                image: 'asset/bi-visual.jpg',
                rating: 4.5,
                students: 850,
                topics: ['Tableau', 'Power BI', 'Data Analysis', 'Dashboard Design']
            },
            {
                id: 8,
                category: 'web',
                level: 'pemula',
                title: 'UI/UX Design Fundamentals',
                description: 'Pelajari prinsip desain UI/UX dan implementasinya menggunakan Figma dan Adobe XD untuk web dan mobile.',
                duration: '8 minggu',
                price: 'Rp 1.700.000',
                instructor: 'Nina Design',
                image: 'asset/uiux-design.jpg',
                rating: 4.9,
                students: 1100,
                topics: ['UI Design', 'UX Research', 'Figma', 'Adobe XD']
            },
            {
                id: 9,
                category: 'mobile',
                level: 'lanjutan',
                title: 'Cross-Platform Development dengan Flutter',
                description: 'Buat aplikasi mobile untuk iOS dan Android sekaligus menggunakan Flutter dan Dart.',
                duration: '10 minggu',
                price: 'Rp 2.400.000',
                instructor: 'Mark Flutter',
                image: 'asset/flutter-dev.jpg',
                rating: 4.7,
                students: 750,
                topics: ['Flutter', 'Dart', 'Material Design', 'State Management']
            },
            {
                id: 10,
                category: 'data',
                level: 'lanjutan',
                title: 'Big Data Engineering',
                description: 'Pelajari teknologi big data seperti Hadoop, Spark, dan teknik data warehousing untuk skala enterprise.',
                duration: '12 minggu',
                price: 'Rp 2.800.000',
                instructor: 'Dr. Data Smith',
                image: 'asset/big-data.jpg',
                rating: 4.8,
                students: 500,
                topics: ['Hadoop', 'Spark', 'Data Warehousing', 'ETL']
            }
        ];

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            initializeClassesPage();
        });

        function initializeClassesPage() {
            renderClasses(codingClasses);
            setupFilters();
            setupSearch();
            setupSorting();
        }

        // ... [Semua fungsi JavaScript yang ada di versi sebelumnya] ...

        function renderCourses(courses) {
            const courseList = document.getElementById('courseList');
            const template = document.getElementById('courseCardTemplate');
            
            courseList.innerHTML = '';
            
            courses.forEach(course => {
                const clone = template.content.cloneNode(true);
                
                // Set image and basic info
                clone.querySelector('img').src = course.image;
                clone.querySelector('img').alt = course.title;
                clone.querySelector('.course-badge').textContent = course.level;
                clone.querySelector('.course-category').textContent = course.category;
                clone.querySelector('.course-title').textContent = course.title;
                clone.querySelector('.course-description').textContent = course.description;
                
                // Set course meta
                clone.querySelector('.instructor').textContent = course.instructor;
                clone.querySelector('.duration').textContent = course.duration;
                clone.querySelector('.rating').textContent = `${course.rating} (${course.students} siswa)`;
                clone.querySelector('.course-price').textContent = course.price;
                
                // Add topics
                const topicsContainer = clone.querySelector('.course-topics');
                course.topics.forEach(topic => {
                    const topicTag = document.createElement('span');
                    topicTag.className = 'topic-tag';
                    topicTag.textContent = topic;
                    topicsContainer.appendChild(topicTag);
                });
                
                // Add click handler
                clone.querySelector('.enroll-button').addEventListener('click', () => {
                    enrollCourse(course.id);
                });
                
                courseList.appendChild(clone);
            });
        }

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderCourses(codingClasses);
        });

    </script>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>