<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\PatientRegistrationController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\PatientAppointmentController;
use App\Http\Controllers\AppointmentStatusController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminSignupController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\CustomerServiceController;
use App\Http\Controllers\doctor\DoctorDashboardController;
use App\Http\Controllers\doctor\DoctorAppointmentController;
use App\Http\Controllers\doctor\CompletedAppointmentsController;
use App\Http\Controllers\doctor\DoctorAvailabilityController;
use App\Http\Controllers\PatientNotificationController;
use App\Http\Controllers\doctor\DoctorProfileController;
use App\Http\Controllers\admin\AdminPatientAppointmentsController;
use App\Http\Controllers\admin\AdminMedicalRecordsController;
use App\Http\Controllers\admin\AdminReviewsController;
use App\Http\Controllers\admin\AdminDoctorsController;
use App\Http\Controllers\admin\AdminDoctorCategoriesController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminAppointmentStatisticsController;
use App\Http\Controllers\Admin\AdminLogsController;


Route::get('/', function () {
    return redirect()->route('login');
});
// Laravel Breeze routes
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth',])->name('dashboard');         //verified

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Custom login and registration
Route::get('/patient-doctor/login', function () {
    return view('auth.login');
})->name('custom.login.page');

Route::post('/patient-doctor/login', [LoginController::class, 'login'])
    ->name('custom.login');

Route::post('/patient-doctor/register', [PatientRegistrationController::class, 'register'])
    ->name('custom.register');

Route::post('/patient-doctor/verify', [VerificationController::class, 'verify'])
    ->name('custom.verify');

Route::get('/patient-doctor/verify', function () {
    return redirect()->route('custom.login.page');
});

// Patient dashboard
Route::get('/patients/dashboard', [PatientDashboardController::class, 'index'])
    ->name('patients.dashboard-patient');

// Doctor dashboard

Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])
    ->name('doctor.dashboard-doctor');

Route::post('/doctor/logout', [DoctorDashboardController::class, 'logout'])
    ->name('doctor.logout');

Route::get('/doctor/appointments', [DoctorAppointmentController::class, 'index'])->name('doctor.appointments');
Route::post('/doctor/appointments', [DoctorAppointmentController::class, 'update'])->name('doctor.appointments.update');


Route::get('/doctor/completed-appointments', [CompletedAppointmentsController::class, 'index'])
    ->name('doctor.completed-appointments');

    Route::get('/doctor/notifications', [DoctorDashboardController::class, 'notifications'])
    ->name('doctor.notifications');

Route::get('/patients/book-appointment', [PatientAppointmentController::class, 'create'])
    ->name('patient.book-appointment');

Route::post('/patients/book-appointment', [PatientAppointmentController::class, 'store'])
    ->name('patient.book-appointment.store');

Route::get('/patients/appointment-slots', [PatientAppointmentController::class, 'getAvailableSlotsApi'])
    ->name('appointments.slots');

    // Doctor availability

    Route::get('/doctor/availability', [DoctorAvailabilityController::class, 'index'])
        ->name('doctor.availability');

    Route::post('/doctor/availability', [DoctorAvailabilityController::class, 'save'])
        ->name('doctor.availability.save');
    
        
Route::get('/doctor/profile', [DoctorProfileController::class, 'show'])
    ->name('doctor.doctor-profile');

Route::post('/doctor/profile/upload', [DoctorProfileController::class, 'upload'])
    ->name('doctor.profile.upload');

/*
--------------------------------------------------------------------------
| Patient Appointment Status / History
|--------------------------------------------------------------------------
| AppointmentStatusController handles history, cancellation and rescheduling.
| Keep these route names unique. Do not add another route named
| patient.appointment-status elsewhere in this file.
*/
Route::get('/patients/appointment-status', [AppointmentStatusController::class, 'index'])
    ->name('patient.appointment-status');

Route::post('/patients/appointment-cancel', [AppointmentStatusController::class, 'cancel'])
    ->name('patient.appointment.cancel');

Route::post('/patients/appointment-reschedule', [AppointmentStatusController::class, 'requestReschedule'])
    ->name('patient.appointment.reschedule');

Route::post('/patients/reschedule-approve', [AppointmentStatusController::class, 'approveReschedule'])
    ->name('patient.appointment.approve-reschedule');

Route::post('/patients/reschedule-reject', [AppointmentStatusController::class, 'rejectReschedule'])
    ->name('patient.appointment.reject-reschedule');

// Patient profile
Route::get('/patients/profile', [PatientProfileController::class, 'index'])
    ->name('patient.profile');

Route::post('/patients/profile-picture', [PatientProfileController::class, 'updateProfilePicture'])
    ->name('patient.profile-picture.update');

// Custom logout - clear OTP login session
Route::post('/logout', function () {
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('custom.login.page')
        ->with('success', 'You have been successfully logged out.');
})->name('custom.logout');

Route::post('/patient-doctor/resend', [
    VerificationController::class,
    'resend'
])->name('custom.resend');

// Admin login
Route::get('/admin/login', [AdminLoginController::class, 'create'])
    ->name('admin.admin-login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/signup', [AdminSignupController::class, 'store'])
    ->name('admin.signup.submit');

// Admin dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard-admin');

Route::get('/admin/logout', [AdminDashboardController::class, 'logout'])
    ->name('admin.logout');

Route::get('/admin/admin-patient-appointments', [AdminPatientAppointmentsController::class, 'index'])
    ->name('admin.admin-patient-appointments');

Route::get('/admin/admin-medical-records', [AdminMedicalRecordsController::class, 'index'])
    ->name('admin.admin-medical-records');

Route::get('/admin/admin-logs', [AdminLogsController::class, 'index'])
    ->name('admin.admin-logs');

Route::get('/admin/manage-doctors', [AdminDoctorsController::class, 'index'])
    ->name('admin.admin-manage-doctors');

Route::get('/admin/manage-doctors', [AdminDoctorsController::class, 'index'])
    ->name('admin.doctors.index');

Route::post('/admin/manage-doctors', [AdminDoctorsController::class, 'store'])
    ->name('admin.doctors.store');

Route::put('/admin/manage-doctors', [AdminDoctorsController::class, 'update'])
    ->name('admin.doctors.update');

Route::delete('/admin/manage-doctors/{id}', [AdminDoctorsController::class, 'destroy'])
    ->name('admin.doctors.destroy');

Route::post('/admin/manage-doctors/{id}/toggle-status', [AdminDoctorsController::class, 'toggleStatus'])
    ->name('admin.doctors.toggle-status');

Route::get('/admin/manage-doctors/{id}/profile', [AdminDoctorsController::class, 'showProfile'])
    ->name('admin.doctors.show-profile');
Route::post('/admin/manage-doctors/{id}/profile/upload', [AdminDoctorsController::class, 'uploadProfilePicture'])
    ->name('admin.doctors.upload-profile-picture');

Route::get('/admin/manage-doctors/{id}/appointments', [AdminDoctorsController::class, 'showAppointments'])
    ->name('admin.doctors.show-appointments');

Route::get('/admin/doctor-appointment-details', [AdminDoctorsController::class, 'doctorAppointmentDetails']
)->name('admin.doctor-appointment-details');

// Patient reviews
Route::get('/patient/reviews', [ReviewController::class, 'index'])
    ->name('patient.reviews');

Route::post('/patient/reviews', [ReviewController::class, 'store'])
    ->name('patient.reviews.store');

// Patient medical records
Route::get('/patient/medical-records', [MedicalRecordController::class, 'index'])
    ->name('patients.medical-records');

Route::get('/admin/reviews', [AdminReviewsController::class, 'index'])
    ->name('admin.reviews');


Route::get('/admin/manage-doctor-categories', [AdminDoctorCategoriesController::class, 'index'])
    ->name('admin.doctor-categories.index');

Route::post('/admin/manage-doctor-categories', [AdminDoctorCategoriesController::class, 'store'])
    ->name('admin.doctor-categories.store');

Route::put('/admin/manage-doctor-categories/{id}', [AdminDoctorCategoriesController::class, 'update'])
    ->name('admin.doctor-categories.update');

Route::delete('/admin/manage-doctor-categories/{id}', [AdminDoctorCategoriesController::class, 'destroy'])
    ->name('admin.doctor-categories.destroy');

Route::post('/admin/manage-doctor-categories/{id}/toggle-status', [AdminDoctorCategoriesController::class, 'toggleStatus'])
    ->name('admin.doctor-categories.toggle-status');

Route::get('/patient/notifications', [
    PatientAppointmentController::class,
    'notifications'
])->name('patient.notifications');

Route::post('/patient/notifications/mark-read', [
    PatientAppointmentController::class,
    'markNotificationAsRead'
])->name('patient.notifications.mark-read');

Route::post('/patient/notifications/mark-all-read', [
    PatientAppointmentController::class,
    'markAllNotificationsAsRead'
])->name('patient.notifications.mark-all-read');

Route::get('/patient/notifications/unread-count', [
    PatientAppointmentController::class,
    'getUnreadNotificationCount'
])->name('patient.notifications.unread-count');

Route::get('/patient/notifications/new', [
    PatientAppointmentController::class,
    'getNewNotifications'
])->name('patient.notifications.new');

// Patient Customer Service
Route::get('/patient/customer-service', [CustomerServiceController::class, 'index'])
    ->name('patient.customer-service');

Route::get(
    '/patient/available-slots',
    [PatientAppointmentController::class, 'getAvailableSlotsApi']
)->name('patient.available-slots');


Route::middleware(['web'])->group(function () {
    Route::get('/admin/appointments', [AdminAppointmentController::class, 'index'])
        ->name('admin.appointments');
    Route::post('/admin/appointments', [AdminAppointmentController::class, 'update'])
        ->name('admin.appointments.update');
Route::get('/admin/appointment-statistics', [AdminAppointmentStatisticsController::class, 'index'])
       ->name('admin.appointment-statistics');


});

require __DIR__ . '/auth.php';
