<?php

use App\Http\Controllers\Admin\ClassSessionController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PayrollController as AdminPayrollController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Mentor\DashboardController as MentorDashboardController;
use App\Http\Controllers\Parent\DashboardController as ParentDashboardController;
use App\Http\Controllers\Mentor\PayrollController as MentorPayrollController;
use App\Http\Controllers\Parent\PaymentController as ParentPaymentController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\PublicStudentCheckController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Authentication ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});

// ── Shared QR Scanner (Admin & Mentor) ─────────────────────────────────────
Route::middleware(['auth', 'role:admin,mentor'])->prefix('scanner')->name('scanner.')->group(function () {
    Route::get('/', [ScannerController::class, 'index'])->name('index');
    Route::post('/scan', [ScannerController::class, 'scan'])->name('scan');
    Route::post('/sessions/{classSession}/complete', [ScannerController::class, 'completeSession'])->name('sessions.complete');
});

// ── Admin Routes ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/scheduler/run-session-check', function () {
        Artisan::call('sessions:notify-ended', ['--sync' => true, '--force' => true]);

        return back()->with('success', trim(Artisan::output()));
    })->name('scheduler.run-session-check');

    Route::resource('students', StudentController::class)->except(['show']);
    Route::get('students/{student}/print-card', [StudentController::class, 'printCard'])->name('students.print-card');
    Route::post('students/{student}/reissue-card', [StudentController::class, 'reissueCard'])->name('students.reissue-card');

    Route::resource('guardians', GuardianController::class)->except(['show']);
    Route::resource('subjects', SubjectController::class)->except(['show']);
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('class-sessions', ClassSessionController::class)->except(['show']);
    Route::patch('class-sessions/{classSession}/status', [ClassSessionController::class, 'updateStatus'])->name('class-sessions.status');

    // Laporan & Rekap
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
});

// ── Mentor Routes ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', [MentorDashboardController::class, 'index'])->name('dashboard');
    Route::post('/sessions/{classSession}/start', [MentorDashboardController::class, 'startSession'])->name('sessions.start');
    Route::post('/sessions/{classSession}/complete', [MentorDashboardController::class, 'completeSession'])->name('sessions.complete');
    Route::post('/sessions/{classSession}/manual-attendance', [MentorDashboardController::class, 'manualAttendance'])->name('sessions.manual-attendance');
    Route::post('/sessions/{classSession}/notes', [MentorDashboardController::class, 'saveSessionNote'])->name('sessions.notes.save');
});
// ── Public Quick QR Check ──────────────────────────────────────────────────
Route::get('/cek-siswa/{qr_code}', [PublicStudentCheckController::class, 'show'])->name('public.check-student');

// ── Parent Routes ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-status', [ParentDashboardController::class, 'liveStatus'])->name('live-status');
    Route::get('/students/{student}/transcript', [ParentDashboardController::class, 'transcript'])->name('students.transcript');
    Route::post('/notifications/{notification}/read', [ParentDashboardController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [ParentDashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
});

// ── Student Routes ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
});

// Di dalam grup admin (prefix 'admin', name 'admin.'):
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [AdminPaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/generate-monthly', [AdminPaymentController::class, 'generateMonthly'])->name('payments.generate-monthly');
    Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/payrolls', [AdminPayrollController::class, 'index'])->name('payrolls.index');
    Route::post('/payrolls', [AdminPayrollController::class, 'store'])->name('payrolls.store');
    Route::patch('/payrolls/{payroll}/disburse', [AdminPayrollController::class, 'disburse'])->name('payrolls.disburse');

    // Di dalam grup mentor (prefix 'mentor', name 'mentor.'):
    Route::get('/payrolls', [MentorPayrollController::class, 'index'])->name('payrolls.index');

    // Di dalam grup parent (prefix 'parent', name 'parent.'):
    Route::get('/payments', [ParentPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/submit', [ParentPaymentController::class, 'submit'])->name('payments.submit');

// ── Finance & Payroll Routes ───────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/generate-monthly', [\App\Http\Controllers\Admin\PaymentController::class, 'generateMonthly'])->name('payments.generate-monthly');
    Route::patch('/payments/{payment}/verify', [\App\Http\Controllers\Admin\PaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/payrolls', [\App\Http\Controllers\Admin\PayrollController::class, 'index'])->name('payrolls.index');
    Route::post('/payrolls', [\App\Http\Controllers\Admin\PayrollController::class, 'store'])->name('payrolls.store');
    Route::patch('/payrolls/{payroll}/disburse', [\App\Http\Controllers\Admin\PayrollController::class, 'disburse'])->name('payrolls.disburse');
});

Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/payrolls', [\App\Http\Controllers\Mentor\PayrollController::class, 'index'])->name('payrolls.index');
});

Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/payments', [\App\Http\Controllers\Parent\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/submit', [\App\Http\Controllers\Parent\PaymentController::class, 'submit'])->name('payments.submit');
});
