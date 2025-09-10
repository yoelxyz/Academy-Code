<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - AcademyCodes</title>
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

        .btn-dark:hover {
            background-color: #444;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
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

        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .contact-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }

        .contact-info {
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .contact-icon {
            width: 24px;
            margin-right: 15px;
            color: #333;
        }

        .contact-details h5 {
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .contact-details p {
            margin-bottom: 5px;
            color: #666;
        }

        .contact-details a {
            color: #007bff;
            text-decoration: none;
        }

        .contact-details a:hover {
            text-decoration: underline;
        }

        .contact-image {
            width: 100%;
            height: 300px;
            background-color: #ddd;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-form-section {
            padding: 60px 0;
            margin-bottom: 0;
        }

        .contact-form {
            background: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 5px;
            padding: 12px;
            border: 1px solid #ddd;
        }

        textarea.form-control {
            min-height: 150px;
        }

        .form-check {
            margin: 20px 0;
        }

        .btn-submit {
            background-color: #000;
            color: #fff;
            padding: 10px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: blue;
            color: white;
        }

                /* Styling untuk FAQ */
        .faq-item {
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .faq-question {
            padding: 15px;
            cursor: pointer;
            position: relative;
            background: #f9f9f9;
        }

        .faq-answer {
            padding: 0 15px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        /* Form styling */
        .error {
            border-color: #ff0000;
        }

        .error-message {
            color: #ff0000;
            font-size: 0.8em;
            margin-top: 5px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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

        /* Category filter buttons */
        .filter-btn {
            padding: 8px 15px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
        }

        .filter-btn.active {
            background: #007bff;
            color: white;
        }

        /* Animation classes */
        .help-category {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease-out;
        }

        .help-category.visible {
            opacity: 1;
            transform: translateY(0);
        }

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

        .container:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .contact-section {
            margin-bottom: 0;
            padding-bottom: 40px;
        }
    </style>
</head>
<body>
    <!-- Navbar with Dropdown -->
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
    <!-- Contact Info Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-info">
                        <p class="text-uppercase mb-2">Hubungi</p>
                        <h2 class="mb-4">Kontak Kami</h2>
                        <p class="mb-5">Kami siap membantu Anda dengan pertanyaan Anda.</p>

                        <!-- Email Contact -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="far fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Email</h5>
                                <p>Kirim email kepada kami</p>
                                <a href="mailto:hello@academycodes.com">hello@academycodes.com</a>
                            </div>
                        </div>

                        <!-- Phone Contact -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Telepon</h5>
                                <p>Hubungi kami kapan saja</p>
                                <a href="tel:+62 823 3456 7890">+62 823 3456 7890</a>
                            </div>
                        </div>

                        <!-- Office Contact -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Kantor</h5>
                                <p>Jl. Contoh No. 123, Jakarta 10100</p>
                                <a href="#">Dapatkan Petunjuk ></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-image">
                        <img src="{{ asset('assets/images/contact.jpg') }}" alt="Contact Image" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="contact-form text-center">
                <p class="text-uppercase mb-2">Hubungi</p>
                <h2 class="mb-4">Kontak Kami</h2>
                <p class="mb-5">Kami siap menjawab pertanyaan Anda.</p>

                <form>
                    <div class="form-group text-left">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>

                    <div class="form-group text-left">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>

                    <div class="form-group text-left">
                        <label for="message">Pesan</label>
                        <textarea class="form-control" id="message" rows="5" placeholder="Ketik pesan Anda..." required></textarea>
                    </div>

                    <div class="form-check text-left">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">Saya setuju dengan Syarat</label>
                    </div>

                    <button type="submit" class="btn btn-submit">Kirim</button>
                </form>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
    // 1. FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const answer = question.nextElementSibling;
            const icon = question.querySelector('.faq-icon');
            
            // Toggle answer visibility
            answer.style.maxHeight = answer.style.maxHeight ? null : answer.scrollHeight + "px";
            question.classList.toggle('active');
            icon.textContent = icon.textContent === '+' ? '-' : '+';
        });
    });

    // 2. Search FAQ functionality
    function searchFAQ() {
        const searchInput = document.getElementById('faq-search').value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

            if (question.includes(searchInput) || answer.includes(searchInput)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // 3. Help Form Validation and Submission
    function validateHelpForm(event) {
        event.preventDefault();
        
        const name = document.getElementById('help-name');
        const email = document.getElementById('help-email');
        const category = document.getElementById('help-category');
        const message = document.getElementById('help-message');
        
        // Reset error states
        clearErrors();
        
        let isValid = true;
        
        // Validate each field
        if (!name.value.trim()) {
            showError(name, 'Nama harus diisi');
            isValid = false;
        }
        
        if (!isValidEmail(email.value)) {
            showError(email, 'Email tidak valid');
            isValid = false;
        }
        
        if (category.value === '') {
            showError(category, 'Pilih kategori bantuan');
            isValid = false;
        }
        
        if (!message.value.trim()) {
            showError(message, 'Pesan harus diisi');
            isValid = false;
        }
        
        if (isValid) {
            submitHelpForm();
        }
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showError(element, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        element.parentNode.appendChild(errorDiv);
        element.classList.add('error');
    }

    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(error => error.remove());
        document.querySelectorAll('.error').forEach(element => element.classList.remove('error'));
    }

    function submitHelpForm() {
        // Show loading spinner
        const submitButton = document.querySelector('#help-submit');
        submitButton.innerHTML = '<span class="spinner"></span> Mengirim...';
        submitButton.disabled = true;
        
        // Simulate form submission (replace with actual API call)
        setTimeout(() => {
            showSuccessMessage();
            resetForm();
            submitButton.innerHTML = 'Kirim';
            submitButton.disabled = false;
        }, 1500);
    }

    function showSuccessMessage() {
        const successMessage = document.createElement('div');
        successMessage.className = 'success-message';
        successMessage.textContent = 'Pesan bantuan Anda telah terkirim. Kami akan merespons segera.';
        
        const form = document.querySelector('#help-form');
        form.parentNode.insertBefore(successMessage, form);
        
        // Remove success message after 5 seconds
        setTimeout(() => {
            successMessage.remove();
        }, 5000);
    }

    function resetForm() {
        document.getElementById('help-form').reset();
    }

    // 4. Category Filter
    function filterHelpTopics(category) {
        const topics = document.querySelectorAll('.help-topic');
        
        topics.forEach(topic => {
            if (category === 'all' || topic.dataset.category === category) {
                topic.style.display = 'block';
            } else {
                topic.style.display = 'none';
            }
        });
        
        // Update active filter button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.category === category);
        });
    }

    // 5. Live Chat Widget Toggle (if applicable)
    function toggleChatWidget() {
        const chatWidget = document.querySelector('.chat-widget');
        chatWidget.classList.toggle('open');
    }

    // 6. Page Load Animations
    document.addEventListener('DOMContentLoaded', () => {
        // Animate help categories
        const categories = document.querySelectorAll('.help-category');
        categories.forEach((category, index) => {
            setTimeout(() => {
                category.classList.add('visible');
            }, index * 100);
        });
    });

    // 7. Feedback System
    function submitFeedback(helpful) {
        const feedbackSection = document.querySelector('.feedback-section');
        const message = helpful ? 'Terima kasih atas feedback Anda!' : 'Maaf artikel ini kurang membantu. Kami akan meningkatkan kontennya.';
        
        feedbackSection.innerHTML = `<p class="feedback-message">${message}</p>`;
    }
    </script>

    <!-- Tambahkan footer sebelum closing body tag -->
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
</body>
</html>