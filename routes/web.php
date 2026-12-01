<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Public\StudentController;
use App\Http\Controllers\Perpus\PerpusController;
use App\Http\Controllers\Perpus\UserController;
use App\Http\Controllers\Perpus\CertificateController;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [StudentController::class, 'index'])->name('home');

Route::post('/cek-nilai', [StudentController::class, 'checkScore'])
    ->name('student.check');

Route::get('/preview-sertifikat/{npm}', [StudentController::class, 'previewCertificate'])
    ->name('student.preview');

Route::post('/download-sertifikat/{npm}', [StudentController::class, 'downloadCertificate'])
    ->name('student.download');

Route::post('/submit-complaint', [StudentController::class, 'submitComplaint'])
    ->name('student.complaint');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.store');
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD BERSAMA PERPUS & USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'checkrole:perpus,user'])
    ->get('/dashboard', [PerpusController::class, 'dashboard'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE SEMUA USER LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/profile/edit', [UserController::class, 'editProfile'])
        ->name('profile.edit');

    Route::put('/profile', [UserController::class, 'updateProfile'])
        ->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| ROUTE BERSAMA PERPUS & USER
|--------------------------------------------------------------------------
| Bisa diakses role perpus dan user:
| - Dashboard
| - Data Mahasiswa
| - Upload Pendaftar
| - Validasi Mahasiswa
| - Aduan Mahasiswa
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'checkrole:perpus,user'])
    ->prefix('perpus')
    ->name('perpus.')
    ->group(function () {

        /*
        |-----------------------------
        | Dashboard
        |-----------------------------
        */

        Route::get('/dashboard', [PerpusController::class, 'dashboard'])
            ->name('dashboard');


        /*
        |-----------------------------
        | Students
        |-----------------------------
        */

        Route::get('/students', [PerpusController::class, 'studentsList'])
            ->name('students.index');

        Route::get('/students/import', [PerpusController::class, 'importStudentsForm'])
            ->name('students.import.form');

        Route::post('/students/import', [PerpusController::class, 'importStudents'])
            ->name('students.import');

        Route::get('/students/validation', [PerpusController::class, 'studentsValidation'])
            ->name('students.validation');

        Route::patch('/students/{id}/update-validation', [PerpusController::class, 'updateStudentValidation'])
            ->name('students.update-validation');

        Route::post('/students/validation/save', [PerpusController::class, 'saveValidation'])
            ->name('students.validation.save');

        Route::post('/students/process', [PerpusController::class, 'saveAndProcess'])
            ->name('students.process');

        Route::post('/students/{npm}/send-revision', [PerpusController::class, 'sendRevision'])
            ->name('students.send-revision');

        Route::put('/students/{id}', [PerpusController::class, 'updateStudent'])
            ->name('students.update');

        Route::post('/students/update-validation-bulk', [PerpusController::class, 'updateValidationBulk'])
            ->name('students.update-validation-bulk');

        Route::post('/students/{id}/submit', [PerpusController::class, 'submitStudentToScores'])
            ->name('students.submit');

        Route::post('/students/delete-class-students', [PerpusController::class, 'deleteClassStudents'])
            ->name('students.deleteClassStudents');

        Route::post('/students/delete-class-event', [PerpusController::class, 'deleteClassEvent'])
            ->name('students.deleteClassEvent');


        /*
        |-----------------------------
        | Complaints
        |-----------------------------
        */

        Route::get('/complaints', [PerpusController::class, 'complaints'])
            ->name('complaints.index');

        Route::post('/complaints/{id}/resolve', [PerpusController::class, 'resolveComplaint'])
            ->name('complaints.resolve');

        Route::get('/complaints/{id}/edit', [PerpusController::class, 'editComplaint'])
            ->name('complaints.edit');

        Route::put('/complaints/{id}', [PerpusController::class, 'updateComplaint'])
            ->name('complaints.update');
    });


/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS PERPUS
|--------------------------------------------------------------------------
| Hanya role perpus:
| - Registrasi Akun
| - Edit Sertifikat
| - Laporan Bulanan
| - Import Scores
| - Submissions
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'checkrole:perpus'])
    ->prefix('perpus')
    ->name('perpus.')
    ->group(function () {

        /*
        |-----------------------------
        | Profile
        |-----------------------------
        */

        Route::put('/profile', [UserController::class, 'updateProfile'])
            ->name('profile.update');


        /*
        |-----------------------------
        | Users / Registrasi Akun
        |-----------------------------
        */

        Route::post('/users/{id}/approve', [UserController::class, 'approve'])
            ->name('users.approve');

        Route::post('/users/{id}/reject', [UserController::class, 'reject'])
            ->name('users.reject');

        Route::resource('users', UserController::class);


        /*
        |-----------------------------
        | Scores
        |-----------------------------
        */

        Route::get('/scores/import', [PerpusController::class, 'importScoresForm'])
            ->name('scores.import.form');

        Route::post('/scores/import', [PerpusController::class, 'importScores'])
            ->name('scores.import');
        
        Route::post('/class-sessions', [PerpusController::class, 'storeClassSession'])
            ->name('class-sessions.store');
      
        Route::delete('/class-sessions/{sesi}', [PerpusController::class, 'deleteClassSession'])
            ->name('class-sessions.delete');

        /*
        |-----------------------------
        | Submissions
        |-----------------------------
        */

        Route::get('/submissions', [PerpusController::class, 'submissions'])
            ->name('submissions.index');

        Route::get('/submissions/{id}', [PerpusController::class, 'showSubmission'])
            ->name('submissions.show');

        Route::post('/submissions/{id}/approve', [PerpusController::class, 'approveSubmission'])
            ->name('submissions.approve');

        Route::post('/submissions/{id}/reject', [PerpusController::class, 'rejectSubmission'])
            ->name('submissions.reject');


        /*
        |-----------------------------
        | Certificates / Edit Sertifikat
        |-----------------------------
        */

        Route::get('/certificates', [CertificateController::class, 'index'])
            ->name('certificates.index');

        Route::get('/certificates/download/{npm}', [CertificateController::class, 'download'])
            ->name('certificates.download');

        Route::post('/certificates/settings', [CertificateController::class, 'updateSettings'])
            ->name('certificates.settings');
        
        Route::post('/certificates/reset-numbers', [CertificateController::class, 'resetCertificateNumbers'])
            ->name('certificates.resetNumbers');

        Route::post('/certificates/templates/upload', [CertificateController::class, 'uploadTemplate'])
            ->name('certificates.templates.upload');

        Route::post('/certificates/templates/use', [CertificateController::class, 'useTemplate'])
            ->name('certificates.templates.use');

        Route::delete('/certificates/templates/delete', [CertificateController::class, 'deleteTemplate'])
            ->name('certificates.templates.delete');
        
       Route::get('/certificates/template-preview', [CertificateController::class, 'templatePreview'])
            ->name('certificates.template.preview');


        /*
        |-----------------------------
        | Reports / Laporan Bulanan
        |-----------------------------
        */

        Route::get('/reports', [PerpusController::class, 'reports'])
            ->name('reports.index');

        Route::post('/reports', [PerpusController::class, 'exportreports'])
            ->name('reports.export');
    });