<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AcademyCodes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Styles from the original dashboard */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg,  #7b5885 0%, #e3d9ea 100%);
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
            color: #e3d9ea;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 0 20px;
            margin-bottom: 30px;
        }

        .sidebar-header img {
            width: 150px;
            margin-bottom: 15px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #e3d9ea;
            text-decoration: none;
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border-left: 4px solid #fff;
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
        }

        .dashboard-card {
            background: #e3d9ea;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .card-icon i {
            font-size: 24px;
            color: white;
        }

        .bg-primary-gradient {
            background: linear-gradient(45deg, #007bff, #00c6ff);
        }

        .bg-success-gradient {
            background: linear-gradient(45deg, #28a745, #84c93a);
        }

        .bg-info-gradient {
            background: linear-gradient(45deg, #17a2b8, #2bdce3);
        }

        .bg-warning-gradient {
            background: linear-gradient(45deg, #ffc107, #ffeb3b);
        }

        .progress {
            height: 8px;
            margin-top: 10px;
            background-color: #e9ecef;
        }

        .progress-bar {
            border-radius: 4px;
        }

        .custom-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .custom-table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
        }

        .custom-table td {
            vertical-align: middle;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-header img {
                display: none;
            }

            .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('assets/images/ACADEMY.png') }}" alt="Logo">
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link active">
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
                    <i class="fas fa-trophy"></i>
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

    <div class="main-content">
        <div class="page-title">
            <h1>Dashboard</h1>
            <p class="text-muted">Selamat datang kembali, John Doe!</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon bg-primary-gradient">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>5</h3>
                    <p class="text-muted">Kursus Aktif</p>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon bg-success-gradient">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>85%</h3>
                    <p class="text-muted">Progress Belajar</p>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon bg-info-gradient">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>3</h3>
                    <p class="text-muted">Sertifikat</p>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon bg-warning-gradient">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>250</h3>
                    <p class="text-muted">Poin XP</p>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-card mt-4">
            <h5 class="mb-4">Aktivitas Terakhir</h5>
            <div class="table-responsive custom-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Aktivitas</th>
                            <th>Kursus</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Menyelesaikan Quiz</td>
                            <td>Python Fundamental</td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                            </td>
                            <td><span class="badge badge-success">Selesai</span></td>
                            <td>2 jam yang lalu</td>
                        </tr>
                        <tr>
                            <td>Menonton Video</td>
                            <td>JavaScript Essential</td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-primary" style="width: 60%"></div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">Sedang Berjalan</span></td>
                            <td>5 jam yang lalu</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Set tanggal mulai dan akhir berlangganan
        const startDate = new Date();
        const endDate = new Date();
        endDate.setMonth(endDate.getMonth() + 1);

        document.getElementById('startDate').textContent = startDate.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        document.getElementById('endDate').textContent = endDate.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        // Update countdown timer
        function updateCountdown() {
            const now = new Date().getTime();
            const distance = endDate.getTime() - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('countdown').textContent = 
                `${days} hari ${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            if (distance < 0) {
                clearInterval(countdownInterval);
                document.getElementById('countdown').textContent = "Berlangganan Telah Berakhir";
            }
        }

        const countdownInterval = setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
</body>
</html>