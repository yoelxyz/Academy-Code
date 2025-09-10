<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Saya - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <!-- Gunakan style dari template yang sudah diberikan -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e3d9ea;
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

        .course-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .course-progress {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            margin: 10px 0;
        }

        .course-image {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .course-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            background: rgba(255,255,255,0.9);
        }
    </style>
</head>
<body>
    <!-- Template sidebar yang akan digunakan di semua halaman -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="AcademyCodes Logo">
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
                <a href="{{ route('my-courses') }}" class="nav-link active">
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
                <a href="{{ route('certificate') }}" class="nav-link">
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
        <div class="page-title">
            <h1>Kelas Saya</h1>
            <p class="text-muted">Lanjutkan pembelajaran Anda</p>
        </div>

        <!-- Course Progress Overview -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="card-icon bg-primary-gradient">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h3>5</h3>
                    <p class="text-muted">Kursus Aktif</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="card-icon bg-success-gradient">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>24 Jam</h3>
                    <p class="text-muted">Total Waktu Belajar</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="card-icon bg-info-gradient">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>3</h3>
                    <p class="text-muted">Sertifikat Diperoleh</p>
                </div>
            </div>
        </div>

        <!-- Course List -->
        <div class="row">
            <!-- Python Course -->
            <div class="col-md-4">
                <div class="course-card">
                    <div class="position-relative">
                        <img src="../asset/python.png" class="course-image w-100" alt="Python Course">
                        <span class="course-badge text-success">
                            <i class="fas fa-play-circle"></i> Sedang Berlangsung
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Python untuk Pemula</h5>
                        <p class="text-muted">Progress: 60%</p>
                        <div class="course-progress">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 60%"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> 5/10 jam
                            </small>
                            <a href="{{ route('course-player') }}" class="btn btn-primary btn-sm">
                                Lanjutkan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- JavaScript Course -->
            <div class="col-md-4">
                <div class="course-card">
                    <!-- Similar structure for JavaScript course -->
                </div>
            </div>

            <!-- More courses... -->
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Data kursus yang telah dibeli (contoh, seharusnya dari API/database)
        const myCoursesData = {
            inProgress: [
                {
                    id: 1,
                    title: "HTML & CSS Dasar",
                    description: "Pelajari dasar-dasar HTML dan CSS untuk membangun website.",
                    progress: 65,
                    lastAccessed: "2024-03-10",
                    status: "in-progress",
                    instructor: "John Python",
                    image: "../asset/courses/html-css.jpg",
                    totalModules: 12,
                    completedModules: 8
                },
                {
                    id: 2,
                    title: "JavaScript Dasar",
                    description: "Pelajari fundamental JavaScript untuk web interaktif.",
                    progress: 45,
                    lastAccessed: "2024-03-12",
                    status: "in-progress",
                    instructor: "Jane JavaScript",
                    image: "../asset/courses/javascript.jpg",
                    totalModules: 15,
                    completedModules: 7
                }
            ],
            completed: [
                {
                    id: 3,
                    title: "Git Fundamental",
                    description: "Pelajari version control dengan Git.",
                    progress: 100,
                    completedDate: "2024-02-28",
                    status: "completed",
                    instructor: "Mike Git",
                    image: "../asset/courses/git.jpg",
                    totalModules: 8,
                    completedModules: 8
                }
            ]
        };

        document.addEventListener('DOMContentLoaded', function() {
            initializeMyCourses();
            setupEventListeners();
        });

        function initializeMyCourses() {
            renderCourses('inProgress');
            renderCourses('completed');
            updateStatistics();
        }

        function renderCourses(type) {
            const container = document.getElementById(`${type}Courses`);
            if (!container) return;

            const courses = myCoursesData[type];
            container.innerHTML = '';

            courses.forEach(course => {
                const courseElement = document.createElement('div');
                courseElement.className = 'course-card';
                courseElement.innerHTML = `
                    <div class="course-image">
                        <img src="${course.image}" alt="${course.title}">
                        ${type === 'inProgress' ? `
                            <div class="progress-overlay">
                                <div class="progress-circle" data-progress="${course.progress}">
                                    <span class="progress-text">${course.progress}%</span>
                                </div>
                            </div>
                        ` : ''}
                    </div>
                    <div class="course-content">
                        <h4 class="course-title">${course.title}</h4>
                        <p class="course-description">${course.description}</p>
                        <div class="course-meta">
                            <span class="instructor">
                                <i class="fas fa-user-tie"></i> ${course.instructor}
                            </span>
                            <span class="modules">
                                <i class="fas fa-book"></i> 
                                ${course.completedModules}/${course.totalModules} Modul
                            </span>
                        </div>
                        <div class="course-progress">
                            <div class="progress">
                                <div class="progress-bar" style="width: ${course.progress}%"></div>
                            </div>
                            <div class="progress-stats">
                                <span class="modules-completed">
                                    ${course.completedModules} dari ${course.totalModules} modul selesai
                                </span>
                                ${type === 'inProgress' ? `
                                    <span class="last-accessed">
                                        Terakhir diakses: ${formatDate(course.lastAccessed)}
                                    </span>
                                ` : `
                                    <span class="completion-date">
                                        Selesai pada: ${formatDate(course.completedDate)}
                                    </span>
                                `}
                            </div>
                        </div>
                        <div class="course-actions">
                            ${type === 'inProgress' ? `
                                <button onclick="continueCourse(${course.id})" class="btn btn-primary">
                                    <i class="fas fa-play-circle"></i> Lanjutkan Belajar
                                </button>
                            ` : `
                                <button onclick="reviewCourse(${course.id})" class="btn btn-outline-primary">
                                    <i class="fas fa-star"></i> Beri Ulasan
                                </button>
                                <button onclick="viewCertificate(${course.id})" class="btn btn-success">
                                    <i class="fas fa-certificate"></i> Lihat Sertifikat
                                </button>
                            `}
                            <button onclick="viewCourseDetail(${course.id})" class="btn btn-outline-secondary">
                                <i class="fas fa-info-circle"></i> Detail
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(courseElement);
            });

            // Initialize progress circles for in-progress courses
            if (type === 'inProgress') {
                initializeProgressCircles();
            }
        }

        function initializeProgressCircles() {
            document.querySelectorAll('.progress-circle').forEach(circle => {
                const progress = circle.dataset.progress;
                const radius = 24; // Should match CSS
                const circumference = 2 * Math.PI * radius;
                const offset = circumference - (progress / 100) * circumference;
                
                circle.style.setProperty('--progress-offset', offset);
                circle.style.setProperty('--progress-circumference', circumference);
            });
        }

        function updateStatistics() {
            const stats = {
                totalCourses: myCoursesData.inProgress.length + myCoursesData.completed.length,
                completedCourses: myCoursesData.completed.length,
                inProgressCourses: myCoursesData.inProgress.length,
                averageProgress: calculateAverageProgress()
            };

            document.getElementById('totalCourses').textContent = stats.totalCourses;
            document.getElementById('completedCourses').textContent = stats.completedCourses;
            document.getElementById('inProgressCourses').textContent = stats.inProgressCourses;
            document.getElementById('averageProgress').textContent = `${stats.averageProgress}%`;
        }

        function calculateAverageProgress() {
            const inProgressCourses = myCoursesData.inProgress;
            if (inProgressCourses.length === 0) return 0;

            const totalProgress = inProgressCourses.reduce((sum, course) => sum + course.progress, 0);
            return Math.round(totalProgress / inProgressCourses.length);
        }

        // Action Functions
        function continueCourse(courseId) {
            window.location.href = `course-player.html?id=${courseId}`;
        }

        function reviewCourse(courseId) {
            // Show review modal
            const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
            document.getElementById('reviewCourseId').value = courseId;
            modal.show();
        }

        function viewCertificate(courseId) {
            window.location.href = `certificate.html?id=${courseId}`;
        }

        function viewCourseDetail(courseId) {
            window.location.href = `course-detail.html?id=${courseId}`;
        }

        // Utility Functions
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        function setupEventListeners() {
            // Setup tab switching
            const tabs = document.querySelectorAll('.course-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const type = this.dataset.type;
                    switchTab(type);
                });
            });

            // Setup review form submission
            const reviewForm = document.getElementById('reviewForm');
            if (reviewForm) {
                reviewForm.addEventListener('submit', submitReview);
            }
        }

        function switchTab(type) {
            // Update active tab
            document.querySelectorAll('.course-tab').forEach(tab => {
                tab.classList.toggle('active', tab.dataset.type === type);
            });

            // Show corresponding content
            document.querySelectorAll('.course-section').forEach(section => {
                section.style.display = section.id === `${type}Section` ? 'block' : 'none';
            });
        }

        function submitReview(event) {
            event.preventDefault();
            // Implement review submission logic
            const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
            modal.hide();
        }

        // Error Handling
        function showError(message) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            document.querySelector('.my-courses-container').prepend(alert);
        }
    </script>
</body>
</html>