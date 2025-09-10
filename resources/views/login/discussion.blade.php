<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi - AcademyCodes</title>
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
            color: #e3d9ea;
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
            color: #e3d9ea;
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
            color: #e3d9ea;
            padding-top: 20px;
            position: fixed;
            width: 250px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .discussion-card {
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.2s;
        }
        .discussion-card:hover {
            transform: translateY(-2px);
        }
        .tag {
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 12px;
            margin-right: 5px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        .search-bar {
            background-color: #e3d9ea;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .filter-section {
            background-color: #e3d9ea;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .comment-section {
            max-height: 300px;
            overflow-y: auto;
        }
        .reply-form {
            display: none;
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
                <a href="{{ route('discussion') }}" class="nav-link active">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Forum Diskusi</h2>
                <button class="btn btn-primary" data-toggle="modal" data-target="#newDiscussionModal">
                    <i class="fas fa-plus mr-2"></i>Buat Diskusi Baru
                </button>
            </div>

            <!-- Search and Filter -->
            <div class="row">
                <div class="col-md-8">
                    <div class="search-bar">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari diskusi...">
                            <div class="input-group-append">
                                <button class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="filter-section">
                        <h6>Filter</h6>
                        <select class="form-control mb-2">
                            <option>Semua Kategori</option>
                            <option>Python</option>
                            <option>JavaScript</option>
                            <option>HTML/CSS</option>
                        </select>
                        <select class="form-control">
                            <option>Terbaru</option>
                            <option>Terpopuler</option>
                            <option>Belum Terjawab</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Discussion List -->
            <div class="discussion-list">
                <!-- Discussion Card 1 -->
                <div class="card discussion-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <img src="../asset/avatar.jpg" alt="User Avatar" class="user-avatar mr-2">
                                <div>
                                    <h6 class="mb-0">John Doe</h6>
                                    <small class="text-muted">2 jam yang lalu</small>
                                </div>
                            </div>
                            <div>
                                <span class="tag bg-primary text-white">Python</span>
                                <span class="badge badge-success">Terjawab</span>
                            </div>
                        </div>
                        <h5 class="card-title">
                            <a href="#" data-toggle="collapse" data-target="#discussion1">
                                Bagaimana cara menggunakan list comprehension di Python?
                            </a>
                        </h5>
                        <div class="collapse" id="discussion1">
                            <p class="card-text">Saya masih bingung dengan konsep list comprehension di Python. 
                                Bisakah someone menjelaskan dengan contoh sederhana?</p>
                            
                            <!-- Comments Section -->
                            <div class="comment-section mt-3">
                                <div class="card mb-2">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <img src="path/to/avatar2.jpg" alt="Instructor Avatar" 
                                                     class="user-avatar mr-2" style="width: 30px; height: 30px;">
                                                <div>
                                                    <h6 class="mb-0">Jane Smith <span class="badge badge-info">Instruktur</span></h6>
                                                    <small class="text-muted">1 jam yang lalu</small>
                                                </div>
                                            </div>
                                            <div class="text-success">
                                                <i class="fas fa-check-circle"></i> Jawaban Terbaik
                                            </div>
                                        </div>
                                        <p class="mt-2">List comprehension adalah cara singkat untuk membuat list berdasarkan list yang sudah ada.
                                           Contoh: `new_list = [x*2 for x in old_list]`</p>
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-sm btn-outline-primary mr-2">
                                                <i class="fas fa-thumbs-up"></i> 15
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary reply-btn">
                                                Balas
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reply Form -->
                            <div class="reply-form mt-3">
                                <textarea class="form-control mb-2" rows="2" placeholder="Tulis balasan..."></textarea>
                                <button class="btn btn-primary btn-sm">Kirim Balasan</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <i class="fas fa-comment-alt mr-1"></i> 5 Balasan
                                <i class="fas fa-eye ml-3 mr-1"></i> 120 Dilihat
                            </div>
                            <button class="btn btn-outline-primary btn-sm">
                                Ikuti Diskusi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- More discussion cards... -->
            </div>
        </div>
    </div>

    <!-- New Discussion Modal -->
    <div class="modal fade" id="newDiscussionModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Diskusi Baru</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Judul</label>
                            <input type="text" class="form-control" placeholder="Masukkan judul diskusi">
                        </div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <select class="form-control">
                                <option>Python</option>
                                <option>JavaScript</option>
                                <option>HTML/CSS</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea class="form-control" rows="5" placeholder="Jelaskan pertanyaan atau topik diskusi Anda..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Tags</label>
                            <input type="text" class="form-control" placeholder="Pisahkan dengan koma">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary">Buat Diskusi</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Toggle reply form
        $('.reply-btn').click(function() {
            $(this).closest('.card-body').find('.reply-form').toggle();
        });
    </script>
    <script>
        // Data diskusi (contoh, seharusnya dari API/database)
        const discussionData = {
            topics: [
                {
                    id: 1,
                    title: "Bantuan dengan CSS Flexbox",
                    course: "HTML & CSS Dasar",
                    author: "John Doe",
                    date: "2024-03-15",
                    content: "Saya mengalami kesulitan dengan alignment di flexbox. Bagaimana cara...",
                    replies: 3,
                    views: 15,
                    tags: ["css", "flexbox", "layout"],
                    solved: true
                },
                {
                    id: 2,
                    title: "Error saat menggunakan async/await",
                    course: "JavaScript Dasar",
                    author: "Jane Smith",
                    date: "2024-03-14",
                    content: "Ketika mencoba menggunakan async/await, saya mendapat error...",
                    replies: 5,
                    views: 23,
                    tags: ["javascript", "async", "error-handling"],
                    solved: false
                }
            ]
        };

        document.addEventListener('DOMContentLoaded', function() {
            initializeDiscussion();
            setupEventListeners();
        });

        function initializeDiscussion() {
            renderTopics();
            setupSearch();
            setupFilters();
        }

        function renderTopics(topics = discussionData.topics) {
            const container = document.getElementById('discussionTopics');
            container.innerHTML = '';

            topics.forEach(topic => {
                const topicElement = document.createElement('div');
                topicElement.className = 'discussion-topic';
                topicElement.innerHTML = `
                    <div class="topic-header">
                        <div class="topic-title">
                            <h4>
                                ${topic.solved ? '<span class="badge badge-success">Solved</span>' : ''}
                                <a href="#" onclick="viewTopic(${topic.id})">${topic.title}</a>
                            </h4>
                            <div class="topic-meta">
                                <span class="course">${topic.course}</span>
                                <span class="author">oleh ${topic.author}</span>
                                <span class="date">${formatDate(topic.date)}</span>
                            </div>
                        </div>
                        <div class="topic-stats">
                            <span class="replies">
                                <i class="fas fa-comments"></i> ${topic.replies} replies
                            </span>
                            <span class="views">
                                <i class="fas fa-eye"></i> ${topic.views} views
                            </span>
                        </div>
                    </div>
                    <div class="topic-tags">
                        ${topic.tags.map(tag => `
                            <span class="tag" onclick="filterByTag('${tag}')">${tag}</span>
                        `).join('')}
                    </div>
                `;
                container.appendChild(topicElement);
            });
        }

        function setupSearch() {
            const searchInput = document.getElementById('searchDiscussion');
            if (!searchInput) return;

            searchInput.addEventListener('input', debounce(function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const filteredTopics = discussionData.topics.filter(topic => 
                    topic.title.toLowerCase().includes(searchTerm) ||
                    topic.content.toLowerCase().includes(searchTerm) ||
                    topic.tags.some(tag => tag.toLowerCase().includes(searchTerm))
                );
                renderTopics(filteredTopics);
            }, 300));
        }

        function setupFilters() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const filter = this.dataset.filter;
                    filterTopics(filter);
                    
                    // Update active filter
                    filterButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        }

        function filterTopics(filter) {
            let filteredTopics = [...discussionData.topics];

            switch(filter) {
                case 'solved':
                    filteredTopics = filteredTopics.filter(topic => topic.solved);
                    break;
                case 'unsolved':
                    filteredTopics = filteredTopics.filter(topic => !topic.solved);
                    break;
                case 'my-topics':
                    // Assuming we have current user info
                    const currentUser = "John Doe"; // Get from auth
                    filteredTopics = filteredTopics.filter(topic => topic.author === currentUser);
                    break;
                case 'recent':
                    filteredTopics.sort((a, b) => new Date(b.date) - new Date(a.date));
                    break;
                // Add more filters as needed
            }

            renderTopics(filteredTopics);
        }

        function filterByTag(tag) {
            const filteredTopics = discussionData.topics.filter(topic => 
                topic.tags.includes(tag)
            );
            renderTopics(filteredTopics);
        }

        function viewTopic(topicId) {
            const topic = discussionData.topics.find(t => t.id === topicId);
            if (!topic) return;

            // Show topic detail modal or navigate to detail page
            const modal = new bootstrap.Modal(document.getElementById('topicDetailModal'));
            document.getElementById('modalTopicTitle').textContent = topic.title;
            document.getElementById('modalTopicContent').innerHTML = `
                <div class="topic-detail">
                    <div class="topic-author">
                        <img src="../assets/avatars/default.png" alt="${topic.author}" class="avatar">
                        <div class="author-info">
                            <h6>${topic.author}</h6>
                            <span>${formatDate(topic.date)}</span>
                        </div>
                    </div>
                    <div class="topic-content">
                        ${topic.content}
                    </div>
                </div>
            `;
            modal.show();
        }

        function createNewTopic() {
            const modal = new bootstrap.Modal(document.getElementById('newTopicModal'));
            modal.show();
        }

        function submitNewTopic(event) {
            event.preventDefault();
            
            const form = event.target;
            const newTopic = {
                id: discussionData.topics.length + 1,
                title: form.title.value,
                course: form.course.value,
                content: form.content.value,
                author: "Current User", // Get from auth
                date: new Date().toISOString(),
                replies: 0,
                views: 0,
                tags: form.tags.value.split(',').map(tag => tag.trim()),
                solved: false
            };

            // In real app, send to server
            discussionData.topics.unshift(newTopic);
            renderTopics();
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('newTopicModal'));
            modal.hide();
            form.reset();
        }

        // Utility Functions
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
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
            document.querySelector('.discussion-container').prepend(alert);
        }
    </script>
</body>
</html>