<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Player - AcademyCodes</title>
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

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .lesson-list {
            height: calc(100vh - 60px);
            overflow-y: auto;
        }
        .lesson-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .lesson-item:hover {
            background-color: #f8f9fa;
        }
        .lesson-item.active {
            background-color: #e9ecef;
            border-left: 4px solid #7b5885;
        }
        .notes-section {
            height: 300px;
            overflow-y: auto;
        }
        .comment-section {
            max-height: 400px;
            overflow-y: auto;
        }
        .resource-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .resource-item i {
            margin-right: 10px;
        }

        .quiz-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background-color: #f8f9fa;
            border-left: 4px solid #ffc107;
            margin: 8px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quiz-item:hover {
            background-color: #e9ecef;
        }

        .quiz-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-info i {
            color: #ffc107;
            font-size: 1.2em;
        }

        .btn-quiz {
            padding: 6px 12px;
            background-color: #ffc107;
            border: none;
            border-radius: 4px;
            color: #000;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .btn-quiz:hover {
            background-color: #e0a800;
        }

        .btn-quiz i {
            margin-right: 5px;
        }

        .btn-quiz {
            padding: 8px 16px;
            background-color: #7b5885 ;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-quiz:hover {
            background-color: #7b5885  ;
        }

        .quiz-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background-color: #f8f9fa;
            border-left: 4px solid #7b5885  ;
            margin: 8px 0;
        }

        .quiz-item.locked {
            opacity: 0.7;
            border-left-color: #6c757d;
        }

        .quiz-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-info i {
            color: #7b5885  ;
        }

        .quiz-locked {
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .module-progress {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .module-item {
            background: white;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .module-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .module-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .lessons-list {
            padding: 10px 0;
        }

        .lesson-item {
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .lesson-item:hover {
            background-color: #f8f9fa;
        }

        .lesson-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quiz-item {
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-left: 4px solid #7b5885 ;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .quiz-item.locked {
            border-left-color: #6c757d;
            opacity: 0.7;
        }

        .quiz-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quiz-info i {
            color: #007bff;
            font-size: 1.2em;
        }

        .btn-quiz {
            padding: 8px 16px;
            background-color: #7b5885;
            color: white;
            border: none;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-quiz:hover {
            background-color: #7b5885 ;
            color: white;
            text-decoration: none;
        }

        .quiz-locked {
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .module-progress {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #6c757d;
        }

        /* Daftar Pelajaran Container */
        .daftar-pelajaran {
            padding: 25px;
            background: #f8f9fa;
            border-radius: 12px;
        }

        .daftar-pelajaran h4 {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
        }

        /* Modul Styling */
        .modul {
            background: white;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .modul:last-child {
            margin-bottom: 0;
        }

        .modul-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
        }

        .modul-header h5 {
            margin: 0;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Pelajaran List */
        .pelajaran-list {
            padding: 15px 0;
        }

        .pelajaran-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: background-color 0.2s;
            cursor: pointer;
        }

        .pelajaran-item:hover {
            background-color: #f8f9fa;
        }

        .pelajaran-item i {
            font-size: 1.1em;
            width: 24px;
            text-align: center;
        }

        .pelajaran-item .status {
            margin-left: auto;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
        }

        /* Quiz Item Styling */
        .quiz-item {
            margin: 15px 25px;
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #7b5885;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .quiz-item.locked {
            border-left-color: #6c757d;
            opacity: 0.7;
        }

        .quiz-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quiz-info i {
            color: #7b5885 ;
            font-size: 1.2em;
        }

        /* Quiz Button */
        .btn-quiz {
            padding: 8px 16px;
            background-color: #7b5885;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        .btn-quiz:hover {
            background-color: #7b5885;
            transform: translateY(-1px);
        }

        .btn-quiz i {
            font-size: 1.1em;
        }

        /* Status Indicators */
        .selesai .status {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .sedang-berjalan .status {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .terkunci .status {
            background-color: #f5f5f5;
            color: #757575;
        }

        /* Quiz Locked Message */
        .quiz-locked {
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9em;
            padding: 8px 12px;
            background-color: #e9ecef;
            border-radius: 4px;
        }

        /* Icons */
        .selesai i {
            color: #2e7d32;
        }

        .sedang-berjalan i {
            color: #7b5885 ;
        }

        .terkunci i {
            color: #757575;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .daftar-pelajaran {
                padding: 15px;
            }

            .modul-header {
                padding: 15px 20px;
            }

            .pelajaran-item {
                padding: 12px 20px;
            }

            .quiz-item {
                margin: 12px 20px;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('my-courses') }}">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
            <div class="ml-auto">
                <span class="badge badge-primary p-2">Progress: 60%</span>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Video Player Section -->
            <div class="col-md-8 p-0">
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/example" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>

                <!-- Video Information -->
                <div class="p-4">
                    <h3>Functions dan Classes dalam Python</h3>
                    <p class="text-muted">Modul 3 - Pelajaran 2</p>
                    
                    <!-- Tabs for Content -->
                    <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview">Ringkasan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes">Catatan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="resources-tab" data-toggle="tab" href="#resources">Materi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="discussion-tab" data-toggle="tab" href="#discussion">Diskusi</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview">
                            <h5>Deskripsi</h5>
                            <p>Dalam pelajaran ini, kita akan mempelajari konsep dasar functions dan classes dalam Python. 
                               Anda akan belajar cara membuat function, parameter, return value, dan object-oriented programming dasar.</p>
                            
                            <h5>Objektif Pembelajaran</h5>
                            <ul>
                                <li>Memahami konsep function dalam Python</li>
                                <li>Membuat dan menggunakan function dengan parameter</li>
                                <li>Mengerti konsep return value</li>
                                <li>Pengenalan class dan object</li>
                            </ul>
                        </div>

                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes">
                            <div class="notes-section">
                                <div class="form-group">
                                    <textarea class="form-control" rows="10" placeholder="Ketik catatan Anda di sini..."></textarea>
                                </div>
                                <button class="btn btn-primary">Simpan Catatan</button>
                            </div>
                        </div>

                        <!-- Resources Tab -->
                        <div class="tab-pane fade" id="resources">
                            <div class="resource-item">
                                <i class="fas fa-file-pdf"></i>
                                <a href="#">Slide Presentasi - Functions.pdf</a>
                            </div>
                            <div class="resource-item">
                                <i class="fas fa-file-code"></i>
                                <a href="#">Contoh Kode - Functions.py</a>
                            </div>
                            <div class="resource-item">
                                <i class="fas fa-file-alt"></i>
                                <a href="#">Latihan Soal.pdf</a>
                            </div>
                        </div>

                        <!-- Discussion Tab -->
                        <div class="tab-pane fade" id="discussion">
                            <div class="comment-section">
                                <!-- Comment Form -->
                                <div class="mb-4">
                                    <textarea class="form-control mb-2" rows="3" placeholder="Tulis pertanyaan atau komentar..."></textarea>
                                    <button class="btn btn-primary">Kirim</button>
                                </div>

                                <!-- Comments -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2 text-muted">John Doe • 2 jam yang lalu</h6>
                                        <p class="card-text">Bagaimana cara terbaik untuk menggunakan *args dan **kwargs dalam function?</p>
                                        <a href="#" class="card-link">Balas</a>
                                        <a href="#" class="card-link">Suka</a>
                                    </div>
                                </div>

                                <div class="card mb-3 ml-4">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-2 text-muted">Instruktur • 1 jam yang lalu</h6>
                                        <p class="card-text">*args digunakan untuk passing multiple arguments sebagai tuple, 
                                           sedangkan **kwargs untuk passing multiple keyword arguments sebagai dictionary.</p>
                                        <a href="#" class="card-link">Balas</a>
                                        <a href="#" class="card-link">Suka</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lesson List Section -->
            <div class="col-md-4 bg-light p-0">
                <div class="lesson-list">
                    <div class="p-3 bg-dark text-white">
                        <h5 class="mb-0">Daftar Pelajaran</h5>
                    </div>
                    
                    <!-- Module 1 -->
                    <div class="module-section">
                        <div class="p-3 bg-secondary text-white">
                            <h6 class="mb-0">Modul 1: Pengenalan Python</h6>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            1.1 Instalasi Python
                            <span class="badge badge-success float-right">Selesai</span>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            1.2 Python Basic Syntax
                            <span class="badge badge-success float-right">Selesai</span>
                        </div>
                        <div class="quiz-item">
                            <div class="quiz-info">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz Modul 1</span>
                            </div>
                            <button onclick="startQuiz(1)" class="btn-quiz">
                                <i class="fas fa-play-circle"></i> Mulai Quiz
                            </button>
                        </div>
                    </div>

                    <!-- Module 2 -->
                    <div class="module-section">
                        <div class="p-3 bg-secondary text-white">
                            <h6 class="mb-0">Modul 2: Variabel dan Tipe Data</h6>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            2.1 Numbers dan Strings
                            <span class="badge badge-success float-right">Selesai</span>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            2.2 Lists dan Tuples
                            <span class="badge badge-success float-right">Selesai</span>
                        </div>
                        <div class="quiz-item">
                            <div class="quiz-info">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz Modul 2</span>
                            </div>
                            <button onclick="startQuiz(2)" class="btn-quiz">
                                <i class="fas fa-play-circle"></i> Mulai Quiz
                            </button>
                        </div>
                    </div>

                    <!-- Module 3 -->
                    <div class="module-section">
                        <div class="p-3 bg-secondary text-white">
                            <h6 class="mb-0">Modul 3: Functions dan Classes</h6>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            3.1 Pengenalan Functions
                            <span class="badge badge-success float-right">Selesai</span>
                        </div>
                        <div class="lesson-item active">
                            <i class="fas fa-play-circle text-primary mr-2"></i>
                            3.2 Advanced Functions
                            <span class="badge badge-primary float-right">Sedang Berjalan</span>
                        </div>
                        <div class="lesson-item">
                            <i class="fas fa-lock text-muted mr-2"></i>
                            3.3 Classes dan Objects
                            <span class="badge badge-secondary float-right">Terkunci</span>
                        </div>
                        <div class="quiz-item locked">
                            <div class="quiz-info">
                                <i class="fas fa-question-circle"></i>
                                <span>Quiz Modul 3</span>
                            </div>
                            <span class="quiz-locked">
                                <i class="fas fa-lock"></i> Selesaikan semua materi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Next/Previous Lesson Navigation -->
    <nav class="navbar fixed-bottom navbar-light bg-light">
        <div class="container-fluid">
            <a href="#" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Pelajaran Sebelumnya
            </a>
            <a href="#" class="btn btn-primary">
                Pelajaran Selanjutnya <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </nav>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>