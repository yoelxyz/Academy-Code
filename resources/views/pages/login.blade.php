<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3d9ea 0%, #c895d6 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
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

        .dropdown-item {
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background-color: #f0e6f4;
            color: #c895d6;
        }

        .btn-dark {
            background-color: #333;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            background-color: #444;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* Updated Container Styles */
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .login-left {
            background: linear-gradient(45deg, #f0e6f4, #fff);
        }

        .btn-login {
            background: linear-gradient(45deg, #c895d6, #b784c5);
            box-shadow: 0 4px 15px rgba(200,149,214,0.3);
        }

        .btn-login:hover {
            background: linear-gradient(45deg, #b784c5, #a673b4);
            box-shadow: 0 6px 20px rgba(200,149,214,0.4);
        }

        .btn-social {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .btn-social:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-social.google {
            background: linear-gradient(45deg, #fff, #f8f9fa);
        }

        .btn-social.facebook {
            background: linear-gradient(45deg, #fff, #f8f9fa);
        }

        /* Login Container Styles */
        .main-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 76px);
            padding: 40px 0;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            display: flex;
        }

        .login-left {
            flex: 1;
            padding: 40px;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .login-left img {
            width: 100%;
            max-width: 350px;
            margin-bottom: 30px;
            border-radius: 10px;
        }

        .login-right {
            flex: 1;
            padding: 50px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h3 {
            color: #333;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .login-header p {
            color: #666;
            font-size: 1rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            color: #555;
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .form-control {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 15px;
            height: auto;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #c895d6;
            box-shadow: 0 0 0 0.2rem rgba(200,149,214,0.25);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 48px;
            cursor: pointer;
            color: #666;
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }

        .remember-me input[type="checkbox"] {
            margin-right: 10px;
            width: 18px;
            height: 18px;
        }

        .remember-me label {
            color: #555;
            font-size: 0.95rem;
            margin: 0;
        }

        .btn-login {
            background: #c895d6;
            color: white;
            padding: 15px;
            border-radius: 12px;
            width: 100%;
            font-weight: 600;
            font-size: 1rem;
            margin-top: 20px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: #b784c5;
            transform: translateY(-2px);
        }

        .social-login {
            margin-top: 30px;
        }

        .social-login p {
            color: #666;
            margin-bottom: 15px;
        }

        .btn-social {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 12px;
            border: 2px solid #eee;
            background: white;
            color: #333;
            font-weight: 500;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-social i {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .btn-social.google i {
            color: #DB4437;
        }

        .btn-social.facebook i {
            color: #4267B2;
        }

        .btn-social:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .login-footer a {
            color: #c895d6;
            font-weight: 500;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 95%;
            }

            .login-left {
                padding: 30px;
            }

            .login-right {
                padding: 30px;
            }

            .login-left img {
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <!-- Updated Navbar -->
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

    <!-- Main Content -->
    <div class="main-container">
        <div class="login-container">
            <div class="login-left">
                <img src="{{ asset('assets/images/ac9.jpg') }}" alt="Login Illustration">
                <h4>Selamat Datang Kembali!</h4>
                <p class="text-muted text-center">Lanjutkan perjalanan belajar coding Anda bersama AcademyCodes</p>
            </div>
            
            <div class="login-right">
                <div class="login-header">
                    <h3>Login ke Akun Anda</h3>
                    <p>Masukkan kredensial Anda untuk mengakses akun</p>
                </div>

                <form id="loginForm" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="Masukkan email Anda">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="Masukkan password">
                        <span class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </span>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-login">
                        <span class="loading-spinner d-none">
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                        </span>
                        Login
                    </button>

                    <div class="social-login">
                        <p class="text-center">Atau login dengan</p>
                        <button type="button" class="btn-social google">
                            <i class="fab fa-google"></i>
                            Google
                        </button>
                        <button type="button" class="btn-social facebook">
                            <i class="fab fa-facebook-f"></i>
                            Facebook
                        </button>
                    </div>
                </form>

                <div class="login-footer">
                    <p class="mb-0">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sekarang</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = this.querySelector('.btn-login');
            const spinner = this.querySelector('.loading-spinner');
            
            button.disabled = true;
            spinner.classList.remove('d-none');
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>