<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - Python Functions - AcademyCodes</title>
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

        .quiz-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .question-card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .option-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
            margin-bottom: 10px;
        }
        .option-card:hover {
            border-color: #007bff;
        }
        .option-card.selected {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        .option-card.correct {
            border-color: #28a745;
            background-color: #d4edda;
        }
        .option-card.incorrect {
            border-color: #dc3545;
            background-color: #f8d7da;
        }
        .timer {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .progress {
            height: 10px;
        }
        .feedback-message {
            display: none;
            margin-top: 10px;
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
                <a href="{{ route('quiz-player') }}" class="nav-link active">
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
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="my-courses.html">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Kelas
            </a>
            <div class="ml-auto d-flex align-items-center">
                <div class="timer mr-3">
                    <i class="fas fa-clock mr-2"></i>
                    <span id="time-remaining">14:59</span>
                </div>
                <span class="badge badge-primary p-2">
                    Pertanyaan: <span id="current-question">1</span>/10
                </span>
            </div>
        </div>
    </nav>

    <div class="quiz-container">
        <!-- Quiz Header -->
        <div class="text-center mb-4">
            <h2>Quiz: Python Functions</h2>
            <p class="text-muted">Modul 3 - Functions dan Classes</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress mb-4">
            <div class="progress-bar" role="progressbar" style="width: 10%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
        </div>

        <!-- Question Card -->
        <div class="card question-card">
            <div class="card-body">
                <h5 class="card-title">Pertanyaan 1:</h5>
                <p class="card-text">Manakah dari berikut ini yang merupakan cara yang benar untuk mendefinisikan sebuah function dalam Python?</p>

                <!-- Options -->
                <div class="options-container">
                    <div class="card option-card p-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">A</div>
                            <div>function myFunction():</div>
                        </div>
                    </div>

                    <div class="card option-card p-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">B</div>
                            <div>def myFunction():</div>
                        </div>
                    </div>

                    <div class="card option-card p-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">C</div>
                            <div>func myFunction():</div>
                        </div>
                    </div>

                    <div class="card option-card p-3">
                        <div class="d-flex align-items-center">
                            <div class="mr-3">D</div>
                            <div>define myFunction():</div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Messages -->
                <div class="alert alert-success feedback-message" id="correct-feedback">
                    <i class="fas fa-check-circle mr-2"></i>
                    Benar! def adalah keyword yang digunakan untuk mendefinisikan function di Python.
                </div>
                <div class="alert alert-danger feedback-message" id="incorrect-feedback">
                    <i class="fas fa-times-circle mr-2"></i>
                    Maaf, jawaban Anda kurang tepat. Keyword yang benar adalah def.
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-outline-primary" disabled>
                <i class="fas fa-arrow-left mr-2"></i>
                Sebelumnya
            </button>
            <button class="btn btn-primary" id="check-answer">
                Periksa Jawaban
            </button>
            <button class="btn btn-primary" id="next-question" style="display: none;">
                Selanjutnya
                <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>

        <!-- Quiz Information -->
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Informasi Quiz</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-clock mr-2"></i> Durasi: 15 menit</li>
                    <li><i class="fas fa-question-circle mr-2"></i> Jumlah Soal: 10</li>
                    <li><i class="fas fa-check-circle mr-2"></i> Nilai Minimum: 70</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Data kuis (contoh, seharusnya dari API/database)
        const quizData = {
            id: 1,
            title: "Quiz JavaScript Dasar",
            courseId: 2,
            duration: 30, // dalam menit
            totalQuestions: 10,
            passingScore: 70,
            questions: [
                {
                    id: 1,
                    question: "Apa output dari console.log(typeof [])?",
                    type: "multiple-choice",
                    options: [
                        "array",
                        "object",
                        "undefined",
                        "null"
                    ],
                    correctAnswer: 1, // index dari options
                    explanation: "Array dalam JavaScript adalah tipe object."
                },
                {
                    id: 2,
                    question: "Manakah yang bukan merupakan tipe data primitif dalam JavaScript?",
                    type: "multiple-choice",
                    options: [
                        "string",
                        "number",
                        "array",
                        "boolean"
                    ],
                    correctAnswer: 2,
                    explanation: "Array adalah tipe data non-primitif/reference type."
                }
                // ... more questions
            ]
        };

        let currentQuestionIndex = 0;
        let userAnswers = new Array(quizData.questions.length).fill(null);
        let timeLeft;
        let timerInterval;
        let isQuizSubmitted = false;

        document.addEventListener('DOMContentLoaded', function() {
            initializeQuiz();
            setupEventListeners();
        });

        function initializeQuiz() {
            try {
                showLoading();
                
                // Initialize quiz state
                currentQuestionIndex = 0;
                userAnswers = new Array(quizData.questions.length).fill(null);
                isQuizSubmitted = false;
                
                // Setup quiz info
                document.getElementById('quizTitle').textContent = quizData.title;
                document.getElementById('totalQuestions').textContent = quizData.totalQuestions;
                
                // Start timer
                timeLeft = quizData.duration * 60; // convert to seconds
                startTimer();
                
                // Render first question
                renderQuestion(currentQuestionIndex);
                updateQuestionNavigation();
                
                hideLoading();
            } catch (error) {
                showError('Gagal memuat quiz');
                console.error('Error initializing quiz:', error);
            }
        }

        function renderQuestion(index) {
            const question = quizData.questions[index];
            const container = document.getElementById('questionContainer');
            
            container.innerHTML = `
                <div class="question-header">
                    <span class="question-number">Pertanyaan ${index + 1} dari ${quizData.questions.length}</span>
                    <span class="question-type">${getQuestionTypeLabel(question.type)}</span>
                </div>
                <div class="question-content">
                    <p class="question-text">${question.question}</p>
                    <div class="options-container">
                        ${question.options.map((option, optionIndex) => `
                            <div class="option ${userAnswers[index] === optionIndex ? 'selected' : ''}">
                                <input type="radio" 
                                       name="question${question.id}" 
                                       id="option${optionIndex}"
                                       value="${optionIndex}"
                                       ${userAnswers[index] === optionIndex ? 'checked' : ''}
                                       ${isQuizSubmitted ? 'disabled' : ''}>
                                <label for="option${optionIndex}">${option}</label>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;

            // Add event listeners to options
            const options = container.querySelectorAll('.option');
            options.forEach((option, optionIndex) => {
                option.addEventListener('click', () => selectAnswer(optionIndex));
            });
        }

        function selectAnswer(optionIndex) {
            if (isQuizSubmitted) return;
            
            userAnswers[currentQuestionIndex] = optionIndex;
            updateQuestionNavigation();
            
            // Visual feedback
            document.querySelectorAll('.option').forEach((option, index) => {
                option.classList.toggle('selected', index === optionIndex);
            });
        }

        function updateQuestionNavigation() {
            const container = document.getElementById('questionNavigation');
            container.innerHTML = '';
            
            quizData.questions.forEach((_, index) => {
                const button = document.createElement('button');
                button.className = `question-nav-btn ${index === currentQuestionIndex ? 'current' : ''} 
                                  ${userAnswers[index] !== null ? 'answered' : ''}`;
                button.textContent = index + 1;
                button.onclick = () => navigateToQuestion(index);
                container.appendChild(button);
            });
        }

        function navigateToQuestion(index) {
            if (index >= 0 && index < quizData.questions.length) {
                currentQuestionIndex = index;
                renderQuestion(index);
                updateQuestionNavigation();
            }
        }

        function startTimer() {
            updateTimerDisplay();
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();
                
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    submitQuiz(true); // Auto-submit when time's up
                }
            }, 1000);
        }

        function updateTimerDisplay() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            document.getElementById('timer').textContent = display;
            
            // Visual warning when time is running out
            if (timeLeft <= 300) { // 5 minutes
                document.getElementById('timer').classList.add('warning');
            }
        }

        function submitQuiz(isAutoSubmit = false) {
            if (isQuizSubmitted) return;
            
            // Confirm submission if not auto-submit
            if (!isAutoSubmit) {
                const unanswered = userAnswers.filter(answer => answer === null).length;
                if (unanswered > 0) {
                    if (!confirm(`Anda memiliki ${unanswered} pertanyaan yang belum dijawab. Yakin ingin mengumpulkan?`)) {
                        return;
                    }
                }
            }

            clearInterval(timerInterval);
            isQuizSubmitted = true;

            // Calculate score
            const score = calculateScore();
            const isPassed = score >= quizData.passingScore;

            // Show results
            showResults(score, isPassed);
        }

        function calculateScore() {
            let correctAnswers = 0;
            quizData.questions.forEach((question, index) => {
                if (userAnswers[index] === question.correctAnswer) {
                    correctAnswers++;
                }
            });
            return Math.round((correctAnswers / quizData.questions.length) * 100);
        }

        function showResults(score, isPassed) {
            const resultsContainer = document.getElementById('resultsContainer');
            resultsContainer.innerHTML = `
                <div class="results-card ${isPassed ? 'passed' : 'failed'}">
                    <h3>Hasil Quiz</h3>
                    <div class="score-circle">
                        <span class="score">${score}%</span>
                    </div>
                    <p class="status">${isPassed ? 'Selamat! Anda Lulus' : 'Maaf, Anda Belum Lulus'}</p>
                    <div class="score-details">
                        <p>Nilai Minimum: ${quizData.passingScore}%</p>
                        <p>Waktu Pengerjaan: ${formatTime(quizData.duration * 60 - timeLeft)}</p>
                    </div>
                    <div class="action-buttons">
                        <button onclick="reviewQuiz()" class="btn-review">
                            <i class="fas fa-search"></i> Review Jawaban
                        </button>
                        <button onclick="retakeQuiz()" class="btn-retake" ${isPassed ? 'disabled' : ''}>
                            <i class="fas fa-redo"></i> Coba Lagi
                        </button>
                        <button onclick="returnToCourse()" class="btn-return">
                            <i class="fas fa-arrow-left"></i> Kembali ke Kursus
                        </button>
                    </div>
                </div>
            `;
            resultsContainer.style.display = 'block';
        }

        function reviewQuiz() {
            // Show answers and explanations
            quizData.questions.forEach((question, index) => {
                const userAnswer = userAnswers[index];
                const correctAnswer = question.correctAnswer;
                
                // Add visual feedback for correct/incorrect answers
                document.querySelectorAll(`.option`).forEach((option, optionIndex) => {
                    if (optionIndex === correctAnswer) {
                        option.classList.add('correct');
                    } else if (optionIndex === userAnswer && userAnswer !== correctAnswer) {
                        option.classList.add('incorrect');
                    }
                });
                
                // Show explanation
                const explanationDiv = document.createElement('div');
                explanationDiv.className = 'explanation';
                explanationDiv.innerHTML = `
                    <i class="fas ${userAnswer === correctAnswer ? 'fa-check-circle' : 'fa-times-circle'}"></i>
                    <p>${question.explanation}</p>
                `;
                document.querySelector('.question-content').appendChild(explanationDiv);
            });
        }

        function retakeQuiz() {
            if (confirm('Anda yakin ingin mengulang quiz?')) {
                initializeQuiz();
            }
        }

        function returnToCourse() {
            window.location.href = `course-player.html?id=${quizData.courseId}`;
        }

        // Utility Functions
        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes}m ${remainingSeconds}s`;
        }

        function getQuestionTypeLabel(type) {
            const labels = {
                'multiple-choice': 'Pilihan Ganda',
                'true-false': 'Benar/Salah',
                'matching': 'Mencocokkan'
            };
            return labels[type] || type;
        }

        function showLoading() {
            const loader = document.getElementById('loader');
            if (loader) loader.style.display = 'block';
        }

        function hideLoading() {
            const loader = document.getElementById('loader');
            if (loader) loader.style.display = 'none';
        }

        function showError(message) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.textContent = message;
            document.querySelector('.quiz-container').prepend(alert);
        }
    </script>
</body>
</html>