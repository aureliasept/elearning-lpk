<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\File;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\StudentController; // Untuk CRUD Siswa & List Kelas
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\CourseController;  // Jika masih pakai course/mapel
use App\Http\Controllers\Admin\ProfileController;

// Other Controllers
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboard;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\ModuleController as InstructorModuleController;
use App\Http\Controllers\Instructor\ChapterController as InstructorChapterController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\NewsController as StudentNewsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ROOT & AUTH
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

Route::get('/media/news/{path}', function (string $path) {
    $path = str_replace('..', '', $path);
    $absolutePath = storage_path('app/public/' . $path);

    if (!File::exists($absolutePath)) {
        abort(404);
    }

    return response()->file($absolutePath);
})->where('path', '.*')->name('media.news');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 2. DASHBOARD REDIRECTOR
Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect()->route('login');
    
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'instructor' => redirect()->route('instructor.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default => redirect('/login'),
    };
})->middleware('auth')->name('dashboard');


// 3. GROUP ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Profil Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Manajemen Instruktur (CRUD Lengkap)
    Route::resource('instructors', InstructorController::class);
    
    // Manajemen Berita (CRUD Lengkap)
    Route::resource('news', NewsController::class);

    // Periode Pelatihan / Tahun Ajaran
    Route::resource('academic_years', AcademicYearController::class)->except(['show']);
    Route::patch('academic_years/{academic_year}/set-active', [AcademicYearController::class, 'setActive'])->name('academic_years.set_active');

    // Manajemen Kelas
    Route::get('/classes/reguler', [ClassController::class, 'reguler'])->name('classes.reguler');
    Route::get('/classes/karyawan', [ClassController::class, 'karyawan'])->name('classes.karyawan');

    // Manajemen Siswa (akses via menu kelas)
    Route::resource('students', StudentController::class)->except(['index', 'show']);
    
    // Manajemen Mata Pelajaran/Course (Opsional, jika ada)
    Route::resource('courses', CourseController::class);
});


// 4. GROUP INSTRUCTOR
Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [InstructorDashboard::class, 'index'])->name('dashboard');

    Route::resource('courses', InstructorCourseController::class)->only(['index', 'show']);

    Route::resource('modules', InstructorModuleController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ]);

    Route::resource('chapters', InstructorChapterController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ]);
});


// 5. GROUP STUDENT
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
    // ... route student lainnya

    Route::get('/news', [StudentNewsController::class, 'index'])->name('news.index');
    Route::get('/news/{news:slug}', [StudentNewsController::class, 'show'])->name('news.show');
});