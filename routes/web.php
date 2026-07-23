<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\ClassController as AdminClassController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\MarkController as AdminMarkController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AssignmentController as AdminAssignmentController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\MarkController as TeacherMarkController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Teacher\ClassController as TeacherClassController;
use App\Http\Controllers\Teacher\ImportController;
use App\Http\Controllers\Teacher\ResultController as TeacherResultController;
use App\Http\Controllers\Teacher\ExcelUploadController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\MarkController as StudentMarkController;
use App\Http\Controllers\Student\ReportController as StudentReportController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\StudentMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// HOME ROUTE
// ============================================
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        } else {
            return redirect()->route('student.dashboard');
        }
    }
    return view('home');
})->name('home');

// ============================================
// AUTHENTICATION ROUTES
// ============================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Registration
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Password Reset
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================
// ADMIN ROUTES (Prefix: /admin, Name: admin.)
// ============================================
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    
    // ==========================================
    // DASHBOARD
    // ==========================================
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // ==========================================
    // PROFILE
    // ==========================================
    Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');
    
    // ==========================================
    // STUDENT MANAGEMENT
    // ==========================================
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/export', [AdminStudentController::class, 'export'])->name('export');
        Route::get('/export-pdf', [AdminStudentController::class, 'exportPdf'])->name('export-pdf');
        Route::put('/{student}/activate', [AdminStudentController::class, 'activate'])->name('activate');
        Route::put('/{student}/deactivate', [AdminStudentController::class, 'deactivate'])->name('deactivate');
        Route::put('/{student}/restore', [AdminStudentController::class, 'restore'])->name('restore');
        Route::put('/{student}/reset-password', [AdminStudentController::class, 'resetPassword'])->name('reset-password');
        Route::get('/check-admission', [AdminStudentController::class, 'checkAdmission'])->name('check-admission');
        Route::post('/bulk-delete', [AdminStudentController::class, 'bulkDelete'])->name('bulk-delete');
        Route::post('/bulk-activate', [AdminStudentController::class, 'bulkActivate'])->name('bulk-activate');
        Route::post('/bulk-deactivate', [AdminStudentController::class, 'bulkDeactivate'])->name('bulk-deactivate');
        Route::get('/trash', [AdminStudentController::class, 'trash'])->name('trash');
        Route::delete('/trash/empty', [AdminStudentController::class, 'emptyTrash'])->name('trash.empty');
        Route::put('/trash/{student}/restore', [AdminStudentController::class, 'restoreFromTrash'])->name('trash.restore');
        Route::delete('/trash/{student}/force-delete', [AdminStudentController::class, 'forceDelete'])->name('trash.force-delete');
    });
    
    Route::resource('students', AdminStudentController::class);
    
    // ==========================================
    // TEACHER MANAGEMENT
    // ==========================================
    Route::prefix('teachers')->name('teachers.')->group(function () {
        Route::get('/export', [AdminTeacherController::class, 'export'])->name('export');
        Route::put('/{teacher}/activate', [AdminTeacherController::class, 'activate'])->name('activate');
        Route::put('/{teacher}/deactivate', [AdminTeacherController::class, 'deactivate'])->name('deactivate');
        Route::put('/{teacher}/reset-password', [AdminTeacherController::class, 'resetPassword'])->name('reset-password');
        Route::get('/trash', [AdminTeacherController::class, 'trash'])->name('trash');
        Route::put('/trash/{teacher}/restore', [AdminTeacherController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{teacher}/force-delete', [AdminTeacherController::class, 'forceDelete'])->name('trash.force-delete');
    });
    
    Route::resource('teachers', AdminTeacherController::class);
    
    // ==========================================
    // CLASS MANAGEMENT
    // ==========================================
    Route::prefix('classes')->name('classes.')->group(function () {
        Route::get('/export', [AdminClassController::class, 'export'])->name('export');
        Route::get('/{class}/students', [AdminClassController::class, 'getStudents'])->name('students');
        Route::post('/{class}/add-student', [AdminClassController::class, 'addStudent'])->name('add-student');
        Route::delete('/{class}/remove-student/{student}', [AdminClassController::class, 'removeStudent'])->name('remove-student');
        Route::get('/trash', [AdminClassController::class, 'trash'])->name('trash');
        Route::put('/trash/{class}/restore', [AdminClassController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{class}/force-delete', [AdminClassController::class, 'forceDelete'])->name('trash.force-delete');
    });
    
    Route::resource('classes', AdminClassController::class);
    
    // ==========================================
    // SUBJECT MANAGEMENT
    // ==========================================
    Route::prefix('subjects')->name('subjects.')->group(function () {
        Route::get('/export', [AdminSubjectController::class, 'export'])->name('export');
        Route::get('/trash', [AdminSubjectController::class, 'trash'])->name('trash');
        Route::put('/trash/{subject}/restore', [AdminSubjectController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{subject}/force-delete', [AdminSubjectController::class, 'forceDelete'])->name('trash.force-delete');
    });
    
    Route::resource('subjects', AdminSubjectController::class);
    
    // ==========================================
    // TEACHER-SUBJECT ASSIGNMENT (ASSIGNMENTS)
    // ==========================================
    Route::prefix('assignments')->name('assignments.')->group(function () {
        // Main views
        Route::get('/', [AdminAssignmentController::class, 'index'])->name('index');
        Route::get('/create', [AdminAssignmentController::class, 'create'])->name('create');
        Route::post('/', [AdminAssignmentController::class, 'store'])->name('store');
        
        // Single assignment operations
        Route::get('/{id}', [AdminAssignmentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminAssignmentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminAssignmentController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminAssignmentController::class, 'destroy'])->name('destroy');
        
        // AJAX endpoints
        Route::get('/teacher/{teacher}/assignments', [AdminAssignmentController::class, 'teacherAssignments'])->name('teacher.assignments');
        Route::get('/class/{class}', [AdminAssignmentController::class, 'classAssignments'])->name('class');
        
        // Export
        Route::get('/export', [AdminAssignmentController::class, 'export'])->name('export');
        
        // Toggle status
        Route::post('/{id}/toggle-status', [AdminAssignmentController::class, 'toggleStatus'])->name('toggle-status');
    });
    
    // ==========================================
    // MARK MANAGEMENT
    // ==========================================
    Route::prefix('marks')->name('marks.')->group(function () {
        Route::get('/export', [AdminMarkController::class, 'export'])->name('export');
        Route::get('/export-pdf', [AdminMarkController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/class/{class}', [AdminMarkController::class, 'classMarks'])->name('class');
        Route::get('/student/{student}', [AdminMarkController::class, 'studentMarks'])->name('student');
        Route::get('/subject/{subject}', [AdminMarkController::class, 'subjectMarks'])->name('subject');
        Route::post('/bulk-store', [AdminMarkController::class, 'bulkStore'])->name('bulk-store');
        Route::post('/bulk-update', [AdminMarkController::class, 'bulkUpdate'])->name('bulk-update');
        Route::get('/trash', [AdminMarkController::class, 'trash'])->name('trash');
        Route::put('/trash/{mark}/restore', [AdminMarkController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{mark}/force-delete', [AdminMarkController::class, 'forceDelete'])->name('trash.force-delete');
    });
    
    Route::resource('marks', AdminMarkController::class);
    
    // ==========================================
    // REPORT MANAGEMENT
    // ==========================================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::post('/generate', [AdminReportController::class, 'generate'])->name('generate');
        Route::get('/student/{student}', [AdminReportController::class, 'studentReport'])->name('student');
        Route::get('/class/{class}', [AdminReportController::class, 'classReport'])->name('class');
        Route::get('/subject/{subject}', [AdminReportController::class, 'subjectReport'])->name('subject');
        Route::get('/performance', [AdminReportController::class, 'performanceReport'])->name('performance');
        Route::get('/export', [AdminReportController::class, 'export'])->name('export');
        Route::get('/export-pdf', [AdminReportController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/download/{filename}', [AdminReportController::class, 'download'])->name('download');
    });
});

// ============================================
// TEACHER ROUTES (Prefix: /teacher, Name: teacher.)
// ============================================
Route::middleware(['auth', TeacherMiddleware::class])->prefix('teacher')->name('teacher.')->group(function () {
    
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [TeacherDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [TeacherDashboardController::class, 'updateProfile'])->name('profile.update');
    
    Route::prefix('classes')->name('classes.')->group(function () {
        Route::get('/', [TeacherClassController::class, 'index'])->name('index');
        Route::get('/{class}', [TeacherClassController::class, 'show'])->name('show');
        Route::get('/{class}/add-student', [TeacherClassController::class, 'addStudentForm'])->name('add-student-form');
        Route::post('/{class}/add-student', [TeacherClassController::class, 'addStudent'])->name('add-student');
        Route::delete('/{class}/remove-student/{student}', [TeacherClassController::class, 'removeStudent'])->name('remove-student');
        Route::get('/{class}/students', [TeacherClassController::class, 'getStudents'])->name('students');
        Route::get('/{class}/export', [TeacherClassController::class, 'export'])->name('export');
        Route::get('/{class}/attendance', [TeacherClassController::class, 'attendance'])->name('attendance');
        Route::post('/{class}/attendance', [TeacherClassController::class, 'storeAttendance'])->name('attendance.store');
    });
    
    Route::prefix('marks')->name('marks.')->group(function () {
        Route::get('/', [TeacherMarkController::class, 'index'])->name('index');
        Route::get('/create', [TeacherMarkController::class, 'create'])->name('create');
        Route::post('/', [TeacherMarkController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TeacherMarkController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TeacherMarkController::class, 'update'])->name('update');
        Route::delete('/{id}', [TeacherMarkController::class, 'destroy'])->name('destroy');
        Route::get('/view', [TeacherMarkController::class, 'view'])->name('view');
        Route::get('/class-view', [TeacherMarkController::class, 'viewClassMarks'])->name('class-view');
        Route::get('/subject/{subject}', [TeacherMarkController::class, 'subjectMarks'])->name('subject');
        Route::get('/student/{student}', [TeacherMarkController::class, 'studentMarks'])->name('student');
        Route::get('/export', [TeacherMarkController::class, 'export'])->name('export');
        Route::get('/export-pdf', [TeacherMarkController::class, 'exportPdf'])->name('export-pdf');
        Route::post('/bulk-store', [TeacherMarkController::class, 'bulkStore'])->name('bulk-store');
        Route::post('/bulk-update', [TeacherMarkController::class, 'bulkUpdate'])->name('bulk-update');
    });
    
    // ==========================================
    // IMPORT ROUTES
    // ==========================================
    Route::prefix('import')->name('import.')->group(function () {
        Route::get('/', [ImportController::class, 'index'])->name('index');
        Route::get('/download', [ImportController::class, 'download'])->name('download');
        Route::get('/download-sample', [ImportController::class, 'downloadSample'])->name('download-sample');
        Route::post('/upload', [ImportController::class, 'upload'])->name('upload');
        Route::get('/history', [ImportController::class, 'history'])->name('history');
        Route::get('/{import}/status', [ImportController::class, 'status'])->name('status');
        Route::delete('/{import}', [ImportController::class, 'destroy'])->name('destroy');
    });
    
    // ==========================================
    // EXCEL UPLOAD ROUTES (NEW)
    // ==========================================
    Route::prefix('excel')->name('excel.')->group(function () {
        Route::get('/upload', [ExcelUploadController::class, 'index'])->name('upload');
        Route::get('/download', [ExcelUploadController::class, 'downloadTemplate'])->name('download');
        Route::get('/export-results', [ExcelUploadController::class, 'exportResults'])->name('export-results');
        Route::post('/upload', [ExcelUploadController::class, 'upload'])->name('upload.post');
        Route::get('/history', [ExcelUploadController::class, 'history'])->name('history');
    });
    
    // ==========================================
    // RESULTS ROUTES
    // ==========================================
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [TeacherResultController::class, 'index'])->name('index');
        Route::get('/class', [TeacherResultController::class, 'viewClassResults'])->name('class');
        Route::get('/student', [TeacherResultController::class, 'viewStudentResults'])->name('student');
        Route::get('/print', [TeacherResultController::class, 'printResults'])->name('print');
        Route::get('/generate', [TeacherResultController::class, 'generateForm'])->name('generate');
        Route::post('/generate', [TeacherResultController::class, 'generate'])->name('generate.post');
        Route::get('/{result}', [TeacherResultController::class, 'show'])->name('show');
        Route::get('/{result}/print', [TeacherResultController::class, 'print'])->name('print.single');
        Route::get('/{result}/download', [TeacherResultController::class, 'download'])->name('download');
        Route::delete('/{result}', [TeacherResultController::class, 'destroy'])->name('destroy');
        Route::get('/export', [TeacherResultController::class, 'export'])->name('export');
        Route::get('/export-pdf', [TeacherResultController::class, 'exportPdf'])->name('export-pdf');
    });
    
    // ==========================================
    // REPORTS ROUTES
    // ==========================================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [TeacherReportController::class, 'index'])->name('index');
        Route::get('/class/{class}', [TeacherReportController::class, 'classReport'])->name('class');
        Route::get('/subject/{subject}', [TeacherReportController::class, 'subjectReport'])->name('subject');
        Route::get('/student/{student}', [TeacherReportController::class, 'studentReport'])->name('student');
        Route::get('/performance', [TeacherReportController::class, 'performanceReport'])->name('performance');
        Route::get('/export', [TeacherReportController::class, 'export'])->name('export');
        Route::get('/export-pdf', [TeacherReportController::class, 'exportPdf'])->name('export-pdf');
    });
});

// ============================================
// STUDENT ROUTES (Prefix: /student, Name: student.)
// ============================================
Route::middleware(['auth', StudentMiddleware::class])->prefix('student')->name('student.')->group(function () {
    
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
    
    Route::prefix('marks')->name('marks.')->group(function () {
        Route::get('/', [StudentMarkController::class, 'index'])->name('index');
        Route::get('/subject/{subject}', [StudentMarkController::class, 'subject'])->name('subject');
        Route::get('/term/{term}', [StudentMarkController::class, 'term'])->name('term');
        Route::get('/class/{class}', [StudentMarkController::class, 'classMarks'])->name('class');
        Route::get('/export', [StudentMarkController::class, 'export'])->name('export');
        Route::get('/export-pdf', [StudentMarkController::class, 'exportPdf'])->name('export-pdf');
    });
    
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [StudentMarkController::class, 'results'])->name('index');
        Route::get('/{result}', [StudentMarkController::class, 'showResult'])->name('show');
        Route::get('/{result}/print', [StudentMarkController::class, 'printResult'])->name('print');
        Route::get('/{result}/download', [StudentMarkController::class, 'downloadResult'])->name('download');
    });
    
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [StudentReportController::class, 'index'])->name('index');
        Route::get('/download', [StudentReportController::class, 'download'])->name('download');
        Route::get('/performance', [StudentReportController::class, 'performance'])->name('performance');
        Route::get('/transcript', [StudentReportController::class, 'transcript'])->name('transcript');
        Route::get('/transcript/download', [StudentReportController::class, 'downloadTranscript'])->name('transcript.download');
    });
});