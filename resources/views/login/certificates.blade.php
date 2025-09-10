<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Saya - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #7b5885 0%, #e3d9ea 100%);
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 20px;
            margin-bottom: 30px;
        }

        .user-info {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .user-details h6 {
            margin: 0;
            font-size: 14px;
        }

        .user-details small {
            color: rgba(255,255,255,0.7);
        }

        /* Navigation Styles */
        .nav-menu {
            list-style: none;
            padding: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
        }

        .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            border-left: 4px solid #fff;
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-header img,
            .user-details,
            .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }
        }

        .sidebar {
            height: 100vh;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
            position: fixed;
            width: 250px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .certificate-card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .certificate-card:hover {
            transform: translateY(-5px);
        }
        .certificate-preview {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
        }
        .certificate-preview img {
            width: 100%;
            height: auto;
            transition: transform 0.3s;
        }
        .certificate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .certificate-card:hover .certificate-overlay {
            opacity: 1;
        }
        .achievement-badge {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }
        .stats-card {
            background: linear-gradient(45deg, #7b5885, #7b5885);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
   <!-- Template sidebar yang akan digunakan di semua halaman -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo" style="width: 150px;">
            <div class="user-info">
                <img src="{{ asset('assets/images/avatar.jpg') }}" alt="User Avatar" class="user-avatar">
                <div class="user-details">
                    <h6>John Doe</h6>
                    <small>Premium Member</small>
                </div>
            </div>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('my-courses') }}" class="nav-link">
                    <i class="fas fa-book"></i>
                    <span>Kelas Saya</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('quiz-player') }}" class="nav-link">
                    <i class="fas fa-tasks"></i>
                    <span>Quiz</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('certificate') }}" class="nav-link active">
                    <i class="fas fa-certificate"></i>
                    <span>Sertifikat</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('discussion') }}" class="nav-link">
                    <i class="fas fa-comments"></i>
                    <span>Diskusi</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('settings') }}" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h2>Sertifikat dan Prestasi</h2>
                    <p class="text-muted">Lihat dan kelola sertifikat yang telah Anda peroleh</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <h3>3</h3>
                        <p class="mb-0">Sertifikat Diperoleh</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <h3>250</h3>
                        <p class="mb-0">Poin Pembelajaran</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <h3>5</h3>
                        <p class="mb-0">Badge Prestasi</p>
                    </div>
                </div>
            </div>

            <!-- Certificates Section -->
            <div class="row">
                <!-- Python Certificate -->
                <div class="col-md-6 mb-4">
                    <div class="certificate-card">
                        <div class="certificate-preview">
                            <img src="{{ asset('assets/images/certificates/python-cert.jpg') }}" alt="Python Certificate">
                            <div class="certificate-overlay">
                                <button class="btn btn-light btn-sm mr-2">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5>Python Programming Certificate</h5>
                            <p class="text-muted">Diterbitkan: 15 Februari 2024</p>
                        </div>
                    </div>
                </div>

                <!-- JavaScript Certificate -->
                <div class="col-md-6 mb-4">
                    <div class="certificate-card">
                        <div class="certificate-preview">
                            <img src="{{ asset('assets/images/certificates/js-cert.jpg') }}" alt="JavaScript Certificate">
                            <div class="certificate-overlay">
                                <button class="btn btn-light btn-sm mr-2">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5>JavaScript Essential Training</h5>
                            <p class="text-muted">Selesai pada 5 Februari 2024</p>
                            <small class="text-muted">ID Sertifikat: JS-2024-002</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Achievements Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <h4>Badge Prestasi</h4>
                    <p class="text-muted">Badge yang Anda peroleh dari berbagai pencapaian</p>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <img src="{{ asset('assets/images/badge1.jpg') }}" alt="Quick Learner Badge" class="mx-auto" style="width: 80px;">
                        <h6 class="mt-3">Quick Learner</h6>
                        <small class="text-muted">Menyelesaikan 3 kursus dalam 1 bulan</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <img src="{{ asset('assets/images/badges/perfect-score.png') }}" alt="Perfect Score Badge" class="mx-auto" style="width: 80px;">
                        <h6 class="mt-3">Perfect Score</h6>
                        <small class="text-muted">Mendapat nilai 100 dalam quiz</small>
                    </div>
                </div>
                <!-- Add more achievement badges -->
            </div>
        </div>
    </div>

    <!-- Certificate Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Sertifikat</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="path/to/certificate-large.jpg" alt="Certificate Preview" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary">Download</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is logged in
            const user = checkAuthentication();
            if (!user) {
                window.location.href = '../login.html';
                return;
            }

            // Load user's certificates
            loadCertificates();

            // Setup search and filter functionality
            setupSearchAndFilter();
        });

        // Data sertifikat (contoh)
        const certificatesData = [
            {
                id: 1,
                courseName: "HTML & CSS Fundamental",
                completionDate: "2024-02-15",
                certificateNumber: "AC-HTML-2024-001",
                status: "completed",
                grade: "A",
                imageUrl: "../asset/certificates/html-cert.jpg",
                skills: ["HTML5", "CSS3", "Responsive Design"]
            },
            {
                id: 2,
                courseName: "JavaScript Dasar",
                completionDate: "2024-01-20",
                certificateNumber: "AC-JS-2024-045",
                status: "completed",
                grade: "B+",
                imageUrl: "../asset/certificates/js-cert.jpg",
                skills: ["JavaScript", "DOM Manipulation", "ES6"]
            }
            // Tambahkan data sertifikat lainnya...
        ];

        async function loadCertificates() {
            const certificatesContainer = document.getElementById('certificatesContainer');
            const loadingSpinner = document.getElementById('loadingSpinner');

            try {
                // Show loading state
                loadingSpinner.style.display = 'block';
                certificatesContainer.innerHTML = '';

                // Simulate API call delay
                await new Promise(resolve => setTimeout(resolve, 1000));

                // Render certificates
                certificatesData.forEach(cert => {
                    const certCard = createCertificateCard(cert);
                    certificatesContainer.appendChild(certCard);
                });

            } catch (error) {
                showError('Gagal memuat sertifikat');
                console.error('Error loading certificates:', error);
            } finally {
                loadingSpinner.style.display = 'none';
            }
        }

        function createCertificateCard(cert) {
            const card = document.createElement('div');
            card.className = 'certificate-card';
            card.innerHTML = `
                <div class="certificate-preview">
                    <img src="${cert.imageUrl}" alt="${cert.courseName} Certificate">
                    <div class="certificate-overlay">
                        <button onclick="viewCertificate(${cert.id})" class="btn-view">
                            <i class="fas fa-eye"></i> Lihat
                        </button>
                        <button onclick="downloadCertificate(${cert.id})" class="btn-download">
                            <i class="fas fa-download"></i> Unduh
                        </button>
                    </div>
                </div>
                <div class="certificate-info">
                    <h3>${cert.courseName}</h3>
                    <div class="certificate-meta">
                        <span><i class="far fa-calendar"></i> ${formatDate(cert.completionDate)}</span>
                        <span><i class="fas fa-award"></i> Grade: ${cert.grade}</span>
                    </div>
                    <div class="certificate-number">
                        No. Sertifikat: ${cert.certificateNumber}
                    </div>
                    <div class="skills-tags">
                        ${cert.skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('')}
                    </div>
                </div>
            `;
            return card;
        }

        function setupSearchAndFilter() {
            const searchInput = document.getElementById('searchCertificate');
            const filterSelect = document.getElementById('filterCertificate');

            searchInput.addEventListener('input', debounce(function() {
                filterCertificates();
            }, 300));

            filterSelect.addEventListener('change', function() {
                filterCertificates();
            });
        }

        function filterCertificates() {
            const searchTerm = document.getElementById('searchCertificate').value.toLowerCase();
            const filterValue = document.getElementById('filterCertificate').value;
            const certificatesContainer = document.getElementById('certificatesContainer');

            certificatesContainer.innerHTML = '';

            const filteredCerts = certificatesData.filter(cert => {
                const matchesSearch = cert.courseName.toLowerCase().includes(searchTerm) ||
                                    cert.certificateNumber.toLowerCase().includes(searchTerm);
                const matchesFilter = filterValue === 'all' || cert.status === filterValue;
                return matchesSearch && matchesFilter;
            });

            filteredCerts.forEach(cert => {
                const certCard = createCertificateCard(cert);
                certificatesContainer.appendChild(certCard);
            });
        }

        function viewCertificate(certId) {
            const cert = certificatesData.find(c => c.id === certId);
            if (!cert) return;

            // Create modal for certificate preview
            const modal = document.createElement('div');
            modal.className = 'certificate-modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="close-modal">&times;</span>
                    <img src="${cert.imageUrl}" alt="${cert.courseName} Certificate">
                    <div class="certificate-details">
                        <h2>${cert.courseName}</h2>
                        <p>Diterbitkan pada: ${formatDate(cert.completionDate)}</p>
                        <p>No. Sertifikat: ${cert.certificateNumber}</p>
                    </div>
                    <button onclick="shareCertificate(${cert.id})" class="btn-share">
                        <i class="fas fa-share-alt"></i> Bagikan
                    </button>
                </div>
            `;

            document.body.appendChild(modal);
            modal.querySelector('.close-modal').onclick = () => modal.remove();
        }

        async function downloadCertificate(certId) {
            try {
                const cert = certificatesData.find(c => c.id === certId);
                if (!cert) throw new Error('Certificate not found');

                // Show loading state
                showLoading('Mengunduh sertifikat...');

                // Simulate download delay
                await new Promise(resolve => setTimeout(resolve, 1500));

                // Trigger download
                const link = document.createElement('a');
                link.href = cert.imageUrl;
                link.download = `${cert.courseName.replace(/\s+/g, '_')}_Certificate.pdf`;
                link.click();

                showSuccess('Sertifikat berhasil diunduh!');
            } catch (error) {
                showError('Gagal mengunduh sertifikat');
                console.error('Download error:', error);
            } finally {
                hideLoading();
            }
        }

        function shareCertificate(certId) {
            const cert = certificatesData.find(c => c.id === certId);
            if (!cert) return;

            const shareData = {
                title: `Sertifikat ${cert.courseName}`,
                text: `Saya telah menyelesaikan kursus ${cert.courseName} di AcademyCodes!`,
                url: window.location.origin + cert.imageUrl
            };

            if (navigator.share) {
                navigator.share(shareData)
                    .then(() => showSuccess('Berhasil membagikan!'))
                    .catch(error => console.log('Error sharing:', error));
            } else {
                // Fallback for browsers that don't support Web Share API
                const shareModal = document.createElement('div');
                shareModal.className = 'share-modal';
                shareModal.innerHTML = `
                    <div class="share-options">
                        <button onclick="shareToSocial('linkedin', ${certId})">
                            <i class="fab fa-linkedin"></i> LinkedIn
                        </button>
                        <button onclick="shareToSocial('twitter', ${certId})">
                            <i class="fab fa-twitter"></i> Twitter
                        </button>
                        <button onclick="copyShareLink(${certId})">
                            <i class="fas fa-link"></i> Salin Link
                        </button>
                    </div>
                `;
                document.body.appendChild(shareModal);
            }
        }

        // Utility functions
        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }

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

        // Toast notifications
        function showSuccess(message) {
            // Implement toast notification
        }

        function showError(message) {
            // Implement error notification
        }

        function showLoading(message) {
            // Implement loading indicator
        }

        function hideLoading() {
            // Hide loading indicator
        }
    </script>
</body>
</html>