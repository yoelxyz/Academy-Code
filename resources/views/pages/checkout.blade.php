<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AcademyCodes</title>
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

        /* Form Styles */
        .checkout-section {
            padding: 40px 0;
            background-color: #f8f9fa;
        }

        .checkout-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .checkout-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }

        /* Dropdown Styles */
        select.form-control {
            height: 45px;
            padding: 0 12px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 1em;
            padding-right: 40px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        select.form-control option {
            padding: 10px;
        }

        .btn-checkout {
            background-color: #e3d9ea;
            color: black;
            padding: 15px 40px;
            border-radius: 30px;
            font-size: 1.1rem;
            border: none;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-checkout:hover {
            background-color: #0056b3;
            color: white;
        }

        .required-field::after {
            content: "*";
            color: red;
            margin-left: 4px;
        }

        /* Form styling */
        .error {
            border-color: #dc3545;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.8em;
            margin-top: 5px;
        }

        /* Success message */
        .success-message {
            text-align: center;
            padding: 40px;
        }

        .success-message i {
            color: #28a745;
            font-size: 48px;
            margin-bottom: 20px;
        }

        /* Payment method sections */
        .payment-form {
            display: none;
            margin-top: 15px;
        }

        /* Quantity controls */
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
        }

        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Price summary */
        .price-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .price-total {
            border-top: 2px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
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

    <!-- Checkout Form -->
    <section class="checkout-section">
        <div class="container checkout-container">
            <form id="checkoutForm" action="{{ route('success') }}" method="POST">
                @csrf
                <div class="checkout-form">
                    <h2 class="mb-4">Informasi Pembayaran</h2>

                    <div class="form-group">
                        <label class="form-label required-field">Nama Lengkap</label>
                        <input type="text" class="form-control" id="fullName" name="fullName" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required-field">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required-field">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <select class="form-control">
                            <option value="" disabled selected>Pilih Pendidikan</option>
                            <option value="sma">SMA/SMK</option>
                            <option value="d3">Diploma (D3)</option>
                            <option value="s1">Sarjana (S1)</option>
                            <option value="s2">Magister (S2)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pengalaman Coding</label>
                        <select class="form-control">
                            <option value="" disabled selected>Pilih Pengalaman</option>
                            <option value="beginner">Pemula (0-1 tahun)</option>
                            <option value="intermediate">Menengah (1-3 tahun)</option>
                            <option value="advanced">Mahir (3+ tahun)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" rows="4" placeholder="Tuliskan catatan tambahan jika ada..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label required-field">Pilih Metode Pembayaran</label>
                        <select class="form-control" name="paymentMethod" required>
                            <option value="" disabled selected>Pilih Metode</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="credit">Kartu Kredit</option>
                            <option value="ewallet">E-Wallet</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-checkout mt-4" id="checkout-submit">
                        Lanjutkan ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        document.getElementById('checkoutForm').addEventListener('submit', function(event) {
            event.preventDefault();
            
            let isValid = true;
            const requiredFields = ['fullName', 'email', 'phone'];
            
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    showError(input, 'Field ini wajib diisi');
                    isValid = false;
                }
            });

            if (isValid) {
                const submitButton = document.getElementById('checkout-submit');
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner"></span> Processing...';
                this.submit();
            }
        });

        function showError(element, message) {
            clearErrors();
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback d-block';
            errorDiv.textContent = message;
            element.parentNode.appendChild(errorDiv);
            element.classList.add('is-invalid');
        }

        function clearErrors() {
            document.querySelectorAll('.invalid-feedback').forEach(error => error.remove());
            document.querySelectorAll('.is-invalid').forEach(element => element.classList.remove('is-invalid'));
        }
    </script>
</body>
</html>