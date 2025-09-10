<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - AcademyCodes</title>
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
        .profile-header {
            background: linear-gradient(45deg, #7b5885 0%, #e3d9ea 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
        }
        .settings-card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .nav-pills .nav-link {
            color: #495057;
            padding: 15px 20px;
        }
        .nav-pills .nav-link.active {
            background-color: #7b5885;
        }
        .form-group label {
            font-weight: 500;
        }
        .social-link {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid #e3d9ea;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .social-link i {
            font-size: 20px;
            margin-right: 10px;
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
                <a href="{{ route('settings') }}" class="nav-link active">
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
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="../asset/avatar.jpg" alt="Profile Picture" class="profile-avatar">
                    </div>
                    <div class="col">
                        <h2>John Doe</h2>
                        <p class="mb-0">john.doe@email.com</p>
                        <small>Bergabung sejak Januari 2024</small>
                    </div>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card settings-card">
                        <div class="card-body p-0">
                            <div class="nav flex-column nav-pills" role="tablist">
                                <a class="nav-link active" data-toggle="pill" href="#profile">
                                    <i class="fas fa-user mr-2"></i> Profil
                                </a>
                                <a class="nav-link" data-toggle="pill" href="#account">
                                    <i class="fas fa-cog mr-2"></i> Akun
                                </a>
                                <a class="nav-link" data-toggle="pill" href="#notification">
                                    <i class="fas fa-bell mr-2"></i> Notifikasi
                                </a>
                                <a class="nav-link" data-toggle="pill" href="#billing">
                                    <i class="fas fa-credit-card mr-2"></i> Pembayaran
                                </a>
                                <a class="nav-link" data-toggle="pill" href="#privacy">
                                    <i class="fas fa-shield-alt mr-2"></i> Privasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- Profile Settings -->
                        <div class="tab-pane fade show active" id="profile">
                            <div class="card settings-card">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Profil</h5>
                                    <form>
                                        <div class="form-group">
                                            <label>Foto Profil</label>
                                            <div class="d-flex align-items-center">
                                                <img src="path/to/profile.jpg" alt="Current Profile" 
                                                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                                                <div class="ml-3">
                                                    <button type="button" class="btn btn-outline-primary btn-sm">
                                                        Ganti Foto
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm ml-2">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nama Depan</label>
                                                    <input type="text" class="form-control" value="John">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nama Belakang</label>
                                                    <input type="text" class="form-control" value="Doe">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Bio</label>
                                            <textarea class="form-control" rows="3">Seorang pembelajar yang antusias dalam bidang programming.</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Lokasi</label>
                                            <input type="text" class="form-control" value="Jakarta, Indonesia">
                                        </div>
                                        <div class="form-group">
                                            <label>Website</label>
                                            <input type="url" class="form-control" value="https://johndoe.com">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Account Settings -->
                        <div class="tab-pane fade" id="account">
                            <div class="card settings-card">
                                <div class="card-body">
                                    <h5 class="card-title">Pengaturan Akun</h5>
                                    <form>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control" value="john.doe@email.com">
                                        </div>
                                        <div class="form-group">
                                            <label>Username</label>
                                            <input type="text" class="form-control" value="johndoe">
                                        </div>
                                        <div class="form-group">
                                            <label>Password Lama</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Password Baru</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="tab-pane fade" id="notification">
                            <div class="card settings-card">
                                <div class="card-body">
                                    <h5 class="card-title">Pengaturan Notifikasi</h5>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="emailNotif" checked>
                                        <label class="custom-control-label" for="emailNotif">
                                            Notifikasi Email
                                        </label>
                                        <small class="form-text text-muted">
                                            Terima update kursus dan pengumuman penting melalui email
                                        </small>
                                    </div>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="pushNotif">
                                        <label class="custom-control-label" for="pushNotif">
                                            Notifikasi Push
                                        </label>
                                        <small class="form-text text-muted">
                                            Terima notifikasi langsung di browser Anda
                                        </small>
                                    </div>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="marketingNotif" checked>
                                        <label class="custom-control-label" for="marketingNotif">
                                            Penawaran Marketing
                                        </label>
                                        <small class="form-text text-muted">
                                            Terima informasi tentang promo dan penawaran khusus
                                        </small>
                                    </div>
                                    <button class="btn btn-primary">Simpan Preferensi</button>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Settings -->
                        <div class="tab-pane fade" id="billing">
                            <div class="card settings-card">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Pembayaran</h5>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Status Langganan: Premium (Aktif hingga 31 Desember 2024)
                                    </div>
                                    
                                    <h6 class="mt-4">Metode Pembayaran</h6>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fab fa-cc-visa fa-2x mr-2"></i>
                                                    **** **** **** 1234
                                                </div>
                                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-outline-primary">
                                        <i class="fas fa-plus mr-2"></i>
                                        Tambah Metode Pembayaran
                                    </button>
                                    
                                    <h6 class="mt-4">Riwayat Transaksi</h6>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Deskripsi</th>
                                                    <th>Jumlah</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>01/01/2024</td>
                                                    <td>Langganan Premium</td>
                                                    <td>Rp 999.000</td>
                                                    <td><span class="badge badge-success">Berhasil</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Privacy Settings -->
                        <div class="tab-pane fade" id="privacy">
                            <div class="card settings-card">
                                <div class="card-body">
                                    <h5 class="card-title">Pengaturan Privasi</h5>
                                    <div class="form-group">
                                        <label>Visibilitas Profil</label>
                                        <select class="form-control">
                                            <option>Publik</option>
                                            <option>Hanya Teman</option>
                                            <option>Private</option>
                                        </select>
                                    </div>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="showProgress" checked>
                                        <label class="custom-control-label" for="showProgress">
                                            Tampilkan Progress Belajar
                                        </label>
                                    </div>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="showAchievements" checked>
                                        <label class="custom-control-label" for="showAchievements">
                                            Tampilkan Badge dan Pencapaian
                                        </label>
                                    </div>
                                    <button class="btn btn-primary">Simpan Pengaturan</button>
                                    
                                    <hr>
                                    
                                    <h6 class="mt-4">Hapus Akun</h6>
                                    <p class="text-muted">
                                        Menghapus akun akan menghapus semua data dan tidak dapat dikembalikan.
                                    </p>
                                    <button class="btn btn-danger">
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Hapus Akun Saya
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadUserProfile();
            setupEventListeners();
        });

        // Data profil pengguna (contoh, seharusnya dari API/database)
        const userData = {
            personalInfo: {
                name: "John Doe",
                email: "john@example.com",
                phone: "081234567890",
                birthDate: "1995-05-15",
                address: "Jl. Contoh No. 123",
                bio: "Seorang pembelajar yang antusias dalam bidang web development."
            },
            education: {
                level: "S1",
                institution: "Universitas Contoh",
                major: "Teknik Informatika",
                graduationYear: "2020"
            },
            social: {
                github: "johndoe",
                linkedin: "john-doe",
                website: "www.johndoe.com"
            },
            preferences: {
                emailNotification: true,
                courseUpdates: true,
                discussionAlerts: true,
                language: "id",
                theme: "light"
            }
        };

        function loadUserProfile() {
            try {
                showLoading();
                
                // Simulate API call
                setTimeout(() => {
                    // Load Personal Info
                    document.getElementById('fullName').value = userData.personalInfo.name;
                    document.getElementById('email').value = userData.personalInfo.email;
                    document.getElementById('phone').value = userData.personalInfo.phone;
                    document.getElementById('birthDate').value = userData.personalInfo.birthDate;
                    document.getElementById('address').value = userData.personalInfo.address;
                    document.getElementById('bio').value = userData.personalInfo.bio;

                    // Load Education Info
                    document.getElementById('educationLevel').value = userData.education.level;
                    document.getElementById('institution').value = userData.education.institution;
                    document.getElementById('major').value = userData.education.major;
                    document.getElementById('graduationYear').value = userData.education.graduationYear;

                    // Load Social Links
                    document.getElementById('github').value = userData.social.github;
                    document.getElementById('linkedin').value = userData.social.linkedin;
                    document.getElementById('website').value = userData.social.website;

                    // Load Preferences
                    document.getElementById('emailNotification').checked = userData.preferences.emailNotification;
                    document.getElementById('courseUpdates').checked = userData.preferences.courseUpdates;
                    document.getElementById('discussionAlerts').checked = userData.preferences.discussionAlerts;
                    document.getElementById('language').value = userData.preferences.language;
                    document.getElementById('theme').value = userData.preferences.theme;

                    hideLoading();
                }, 1000);

            } catch (error) {
                showError('Gagal memuat data profil');
                console.error('Error loading profile:', error);
                hideLoading();
            }
        }

        function setupEventListeners() {
            // Profile Image Upload
            const profileImageInput = document.getElementById('profileImage');
            if (profileImageInput) {
                profileImageInput.addEventListener('change', handleProfileImageUpload);
            }

            // Form Submissions
            const forms = {
                'personalInfoForm': updatePersonalInfo,
                'educationForm': updateEducation,
                'socialLinksForm': updateSocialLinks,
                'preferencesForm': updatePreferences,
                'passwordForm': updatePassword
            };

            Object.entries(forms).forEach(([formId, handler]) => {
                const form = document.getElementById(formId);
                if (form) {
                    form.addEventListener('submit', handler);
                }
            });

            // Real-time validation
            setupFormValidation();
        }

        async function handleProfileImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            try {
                // Validate file
                if (!file.type.startsWith('image/')) {
                    throw new Error('Please upload an image file');
                }
                if (file.size > 5 * 1024 * 1024) { // 5MB limit
                    throw new Error('Image size should be less than 5MB');
                }

                showLoading();

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImagePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);

                // Simulate upload
                await new Promise(resolve => setTimeout(resolve, 1500));
                showSuccess('Profile image updated successfully');

            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        async function updatePersonalInfo(event) {
            event.preventDefault();
            
            try {
                showLoading();
                const formData = new FormData(event.target);
                
                // Validate data
                const name = formData.get('fullName');
                if (name.length < 3) {
                    throw new Error('Name must be at least 3 characters long');
                }

                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Update local data
                userData.personalInfo = {
                    name: formData.get('fullName'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    birthDate: formData.get('birthDate'),
                    address: formData.get('address'),
                    bio: formData.get('bio')
                };

                showSuccess('Personal information updated successfully');
            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        async function updateEducation(event) {
            event.preventDefault();
            
            try {
                showLoading();
                const formData = new FormData(event.target);
                
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Update local data
                userData.education = {
                    level: formData.get('educationLevel'),
                    institution: formData.get('institution'),
                    major: formData.get('major'),
                    graduationYear: formData.get('graduationYear')
                };

                showSuccess('Education information updated successfully');
            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        async function updateSocialLinks(event) {
            event.preventDefault();
            
            try {
                showLoading();
                const formData = new FormData(event.target);
                
                // Validate URLs
                const website = formData.get('website');
                if (website && !isValidUrl(website)) {
                    throw new Error('Please enter a valid website URL');
                }

                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Update local data
                userData.social = {
                    github: formData.get('github'),
                    linkedin: formData.get('linkedin'),
                    website: formData.get('website')
                };

                showSuccess('Social links updated successfully');
            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        async function updatePreferences(event) {
            event.preventDefault();
            
            try {
                showLoading();
                const formData = new FormData(event.target);
                
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Update local data
                userData.preferences = {
                    emailNotification: formData.get('emailNotification') === 'on',
                    courseUpdates: formData.get('courseUpdates') === 'on',
                    discussionAlerts: formData.get('discussionAlerts') === 'on',
                    language: formData.get('language'),
                    theme: formData.get('theme')
                };

                showSuccess('Preferences updated successfully');
                
                // Apply theme if changed
                applyTheme(formData.get('theme'));
            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        async function updatePassword(event) {
            event.preventDefault();
            
            try {
                showLoading();
                const formData = new FormData(event.target);
                
                // Validate passwords
                const currentPassword = formData.get('currentPassword');
                const newPassword = formData.get('newPassword');
                const confirmPassword = formData.get('confirmPassword');

                if (newPassword !== confirmPassword) {
                    throw new Error('New passwords do not match');
                }
                if (newPassword.length < 8) {
                    throw new Error('Password must be at least 8 characters long');
                }

                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 1000));

                showSuccess('Password updated successfully');
                event.target.reset();
            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        // Utility Functions
        function setupFormValidation() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                const inputs = form.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    input.addEventListener('input', validateInput);
                });
            });
        }

        function validateInput(event) {
            const input = event.target;
            const value = input.value;
            
            switch(input.type) {
                case 'email':
                    input.setCustomValidity(
                        isValidEmail(value) ? '' : 'Please enter a valid email address'
                    );
                    break;
                case 'tel':
                    input.setCustomValidity(
                        isValidPhone(value) ? '' : 'Please enter a valid phone number'
                    );
                    break;
                case 'url':
                    input.setCustomValidity(
                        isValidUrl(value) ? '' : 'Please enter a valid URL'
                    );
                    break;
            }
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function isValidPhone(phone) {
            return /^\+?[\d\s-]{10,}$/.test(phone);
        }

        function isValidUrl(url) {
            try {
                new URL(url);
                return true;
            } catch {
                return false;
            }
        }

        function showLoading() {
            const loader = document.getElementById('loader');
            if (loader) loader.style.display = 'block';
        }

        function hideLoading() {
            const loader = document.getElementById('loader');
            if (loader) loader.style.display = 'none';
        }

        function showSuccess(message) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show';
            alert.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            document.querySelector('.settings-container').prepend(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 3000);
        }

        function showError(message) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            document.querySelector('.settings-container').prepend(alert);
        }

        function applyTheme(theme) {
            document.body.className = theme;
            localStorage.setItem('theme', theme);
        }
    </script>
</body>
</html>