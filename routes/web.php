<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\QuizController;

/*
|--------------------------------------------------------------------------
| Public Routes (Sebelum Login)
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/kelas-coding', 'kelasCoding')->name('kelas_coding');
    Route::get('/quiz', 'quiz')->name('quiz');
    Route::get('/daftar-quiz', 'daftarQuiz')->name('daftar_quiz');
    Route::get('/bantuan', 'bantuan')->name('bantuan');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/login', 'login')->name('login');
    Route::get('/daftar', 'daftar')->name('daftar');
});

// Auth Routes
Route::get('/login', [PageController::class, 'login'])
    ->name('login')
    ->middleware('guest');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/daftar', [PageController::class, 'daftar'])->name('daftar');
Route::get('/login-akun', [PageController::class, 'loginAkun'])->name('login_akun');

// Password Routes
Route::get('/password/confirm', [PageController::class, 'confirm'])->name('password.confirm');
Route::get('/password/email', [PageController::class, 'email'])->name('password.email');
Route::get('/password/reset', [PageController::class, 'reset'])->name('password.reset');
Route::get('/email/verify', [PageController::class, 'verify'])->name('verification.notice');

// Kelas Coding Routes
Route::get('/kelas-coding', [PageController::class, 'kelasCoding'])->name('kelas_coding');
Route::get('/detail-kelas', [PageController::class, 'detailKelas'])->name('detail_kelas');
Route::get('/daftar-kelas', [PageController::class, 'daftarKelas'])->name('daftar_kelas');

// Quiz Routes
Route::get('/quiz', [PageController::class, 'quiz'])->name('quiz');
Route::get('/daftar-quiz', [PageController::class, 'daftarQuiz'])->name('daftar_quiz');


// Bantuan Routes
Route::get('/bantuan', [PageController::class, 'bantuan'])->name('bantuan');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/about', [PageController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| Member Routes (Setelah Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // My Courses
    Route::prefix('my')->group(function () {
        Route::get('/courses', [CourseController::class, 'myCourses'])->name('my.courses');
        Route::get('/courses/{slug}', [CourseController::class, 'watchCourse'])->name('my.courses.watch');
        Route::post('/courses/{slug}/complete', [CourseController::class, 'markAsComplete'])->name('my.courses.complete');
    });
    
    // Quiz Member
    Route::prefix('quiz')->group(function () {
        Route::get('/dashboard', [QuizController::class, 'index'])->name('quiz.index');
        Route::get('/{slug}', [QuizController::class, 'start'])->name('quiz.start');
        Route::post('/{slug}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
        Route::get('/results/{id}', [QuizController::class, 'results'])->name('quiz.results');
    });
    
    // Pembelian Course
    Route::prefix('checkout')->group(function () {
        Route::get('/course/{slug}', [CourseController::class, 'checkout'])->name('checkout.course');
        Route::post('/course/{slug}/process', [CourseController::class, 'process'])->name('checkout.process');
        Route::get('/success', [CourseController::class, 'success'])->name('checkout.success');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Opsional - Jika Ada Panel Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Course Management
    Route::resource('courses', AdminCourseController::class);
    
    // Blog Management
    Route::resource('blogs', AdminBlogController::class);
    
    // Quiz Management
    Route::resource('quizzes', AdminQuizController::class);
    
    // User Management
    Route::resource('users', AdminUserController::class);
});

/*
|--------------------------------------------------------------------------
| API Routes (Opsional - Jika Ada Fitur Ajax)
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {
    Route::post('/quiz/check-answer', [QuizController::class, 'checkAnswer']);
    Route::post('/course/track-progress', [CourseController::class, 'trackProgress']);
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('index');


// Pages Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/bantuan', [PageController::class, 'bantuan'])->name('bantuan');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');
Route::get('/daftar-quiz', [PageController::class, 'daftarQuiz'])->name('daftar_quiz');
Route::get('/daftar', [PageController::class, 'daftar'])->name('daftar');
Route::get('/kelas-coding', [PageController::class, 'kelasCoding'])->name('kelas_coding');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/quiz', [PageController::class, 'quiz'])->name('quiz');
Route::get('/success', [PageController::class, 'success'])->name('success');


// Login Area Routes
Route::prefix('login')->group(function () {
    Route::get('/certificates', [PageController::class, 'certificates'])->name('certificates');
    Route::get('/course-player', [PageController::class, 'coursePlayer'])->name('course-player');
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/discussion', [PageController::class, 'discussion'])->name('discussion');
    Route::get('/my-courses', [PageController::class, 'myCourses'])->name('my_courses');
    Route::get('/profile-settings', [PageController::class, 'profileSettings'])->name('profile_settings');
    Route::get('/quiz-player', [PageController::class, 'quizPlayer'])->name('quiz_player');
    Route::get('/sidebar', [PageController::class, 'sidebarTemplate'])->name('sidebar');
});

// Rute untuk checkout
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');

// Rute untuk success
Route::post('/success', [PageController::class, 'success'])->name('success');

// Rute untuk dashboard
Route::get('/login/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

// Rute untuk halaman di folder login
Route::get('/login/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/login/my-courses', [PageController::class, 'myCourses'])->name('my-courses');
Route::get('/login/quiz-player', [PageController::class, 'quizPlayer'])->name('quiz-player');
Route::get('/login/profile-settings', [PageController::class, 'settings'])->name('settings');
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/login/certificate', [PageController::class, 'certificate'])->name('certificate');
Route::get('/login/discussion', [PageController::class, 'discussion'])->name('discussion');
Route::get('/login/settings', [PageController::class, 'settings'])->name('settings');
