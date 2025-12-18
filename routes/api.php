<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Doctor\JoinRequestController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Doctor\AbsenceController;
use App\Http\Controllers\Doctor\WorkTimeController;
use App\Http\Controllers\Secretary\SecretaryController;
use App\Http\Controllers\Patient\PatientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API routes
Route::post("/login", [AuthController::class, "login"]);
Route::post("/register", [AuthController::class, "register"]);
Route::get("/doctors", [DoctorController::class, "index"]);
Route::get("/doctors/{doctor}", [DoctorController::class, "show"]);
Route::get("/departments", [DoctorController::class, "departments"]);
Route::get("/clinics", [DoctorController::class, "clinics"]);

// Protected API routes
Route::middleware("auth:sanctum")->group(function () {
    Route::post("/logout", [AuthController::class, "logout"]);

    //  Get Details User
    Route::get("/user", [AuthController::class, "user"]);

    // Admin API routes
    Route::prefix("admin")->middleware("role:admin")->group(function () {
        Route::get("/dashboard", [AdminController::class, "dashboard"]);
        Route::apiResource("/users", AdminController::class);
        Route::get("/join-requests", [JoinRequestController::class, "index"]);
        Route::post("/join-requests/{id}/approve", [JoinRequestController::class, "approve"]);
        Route::post("/join-requests/{id}/reject", [JoinRequestController::class, "reject"]);

        // إدارة الأطباء من قبل الأدمن
        Route::post('/doctors', [AdminController::class, 'createDoctor']);
        Route::get('/doctors', [AdminController::class, 'listDoctors']);
        Route::get('/doctors/bloked-doctors', [AdminController::class, 'listBannedDoctors']);
        Route::get('/doctors/{doctor}', [AdminController::class, 'showDoctor']); 
        Route::delete('/doctors/{doctor}/block', [AdminController::class, 'banDoctor']);
        Route::put('/doctors/{doctor}/unblock', [AdminController::class, 'restoreDoctor']);
        Route::delete('doctors/{doctor}/force', [AdminController::class, 'forceDeleteDoctor']); 

        // إدارة العيادات من قبل الأدمن
        Route::get('/clinics', [AdminController::class, 'listClinics']);
        Route::get('/clinics/bloked-clinics', [AdminController::class, 'listBannedClinics']);
        Route::get('/clinics/{clinic}', [AdminController::class, 'showClinic']);
        Route::delete('/clinics/{clinic}/block', [AdminController::class, 'banClinic']);
        Route::put('/clinics/{clinic}/unblock', [AdminController::class, 'restoreClinic']);
        Route::delete('/clinics/{clinic}/force', [AdminController::class, 'forceDeleteClinic']);

        // إدارة الأقسام من قبل الأدمن
        Route::post('/departments', [AdminController::class, 'storeDepartment']);
        Route::get('/departments', [AdminController::class, 'listDepartments']);
        Route::get('/departments/{department}', [AdminController::class, 'showDepartment']); 
        Route::put('/departments/{department}', [AdminController::class, 'updateDepartment']); 
        Route::delete('/departments/{department}', [AdminController::class, 'forceDeleteDepartment']); 
    });

    // Doctor API routes
    Route::prefix("doctor")->middleware("role:doctor")->group(function () {
        Route::get("/dashboard", [DoctorController::class, "dashboard"]);
        Route::put("/profile/update-profile", [DoctorController::class, "updateProfile"]);
        Route::post("/profile/upload-image", [DoctorController::class, "uploadImage"]);
        
        Route::get("/bookings", [DoctorController::class, "doctorBookings"]);
        Route::post("/bookings/{booking}/treat", [BookingController::class, "markAsTreated"]);
        Route::put("/bookings/{booking}/update", [BookingController::class, "updateBookingByDoctor"]);
       
        // موافقة الطبيب أو السكرتير على الطلب مع تحديد الوقت
        Route::post('/bookings/{booking}/confirm', [BookingController::class, 'approveBookingWithTime']);
    
        // رفض الطبيب أو السكرتير للطلب
        Route::post('/bookings/{booking}/reject', [BookingController::class, 'declineBookingRequest']);

        //  اوقات عمل الطبيب
        Route::apiResource('work-times', WorkTimeController::class);

        // عرض إشعارات الحجوزات المعلقة للطبيب أو السكرتير
        Route::get('/get-pending-booking-notifications', [BookingController::class, 'pendingBookingNotifications']);
        
        // Absences Routes
        // عادنا ما اختبرت هؤلاء
        Route::apiResource('absences', AbsenceController::class);
        Route::get('doctors/{doctor}/absences', [AbsenceController::class, 'getDoctorAbsences']);
        Route::post('doctors/{doctor}/check-availability', [AbsenceController::class, 'checkAvailability']);

        Route::post('/secretary/create', [DoctorController::class, 'createSecretary']);
        Route::get('/secretary/show', [DoctorController::class, 'showSecretary']);
        Route::put('/secretary/update-credentials', [DoctorController::class, 'updateSecretaryCredentials']);
        Route::delete('/secretary/delete', [DoctorController::class, 'deleteSecretary']);
    });

    // Secretary API routes
    Route::prefix("secretary")->middleware("role:secretary")->group(function () {
        Route::get("/dashboard", [SecretaryController::class, "dashboard"]);
        Route::get("/bookings", [SecretaryController::class, "secretaryBookings"]);
        Route::post("/bookings/{booking}/treat", [SecretaryController::class, "markAsTreated"]);
        // Add more secretary routes here

        Route::get('/get-pending-booking-notifications', [BookingController::class, 'pendingBookingNotifications']);

        Route::get("/bookings", [DoctorController::class, "doctorBookings"]);
        Route::post("/bookings/{booking}/treat", [BookingController::class, "markAsTreated"]);
        Route::put("/bookings/{booking}/update", [BookingController::class, "updateBookingByDoctor"]);
       
        // موافقة الطبيب أو السكرتير على الطلب مع تحديد الوقت
        Route::post('/bookings/{booking}/confirm', [BookingController::class, 'approveBookingWithTime']);
    
        // رفض الطبيب أو السكرتير للطلب
        Route::post('/bookings/{booking}/reject', [BookingController::class, 'declineBookingRequest']);

    });

    // Patient API routes
    Route::prefix("patient")->middleware("role:patient")->group(function () {
        Route::get("/dashboard", [PatientController::class, "dashboard"]);
        Route::apiResource("bookings", BookingController::class);
        Route::post("/bookings/{booking}/rate", [PatientController::class, "rateBooking"]);
        Route::get("/notifications", [PatientController::class, "notifications"]);
        Route::post("/notifications/{notification}/read", [PatientController::class, "markNotificationAsRead"]);
        // Add more patient routes here
    });

    
    Route::post("/join-request", [JoinRequestController::class, "store"]);
    Route::get("/join-request/status", [JoinRequestController::class, "status"]);


    
    //////////////////////////////////////////////////////
    Route::get('/clinics/{clinic}/available-times', [DoctorController::class, 'availableTimesByClinic']);
    Route::get('/doctors/{doctor}/available-times', [DoctorController::class, 'availableTimesByDoctor']);
    
    // طلب حجز يوم معين من قبل المريض
    Route::post('/doctors/{doctor}/request-booking', [BookingController::class, 'requestBookingByDate']);
   
   
    // عرض إشعارات الحجوزات المعلقة للطبيب أو السكرتير
    Route::get('/get-pending-booking-notifications', [BookingController::class, 'pendingBookingNotifications']);

    
    // موافقة الطبيب أو السكرتير على الطلب مع تحديد الوقت
    Route::post('/bookings/{booking}/approve', [BookingController::class, 'approveBookingWithTime']);
    
    // رفض الطبيب أو السكرتير للطلب
    Route::post('/bookings/{booking}/decline', [BookingController::class, 'declineBookingRequest']);

    // عرض إشعارات المستخدم
    Route::get('/user/notifications', [BookingController::class, 'userNotifications']);

    // جلب الأيام المتاحة لتعديل يوم الحجز
    Route::get('/bookings/{booking}/available-edit-dates', [BookingController::class, 'getAvailableDatesForBookingEdit']);
    // طلب تعديل يوم الحجز من قبل المريض
    Route::put('/bookings/{booking}/request-date-change', [BookingController::class, 'requestBookingDateChange']);
    // تعديل بيانات المريض الخاصة بالحجز
    Route::put('/bookings/{booking}/update-patient-data', [BookingController::class, 'updatePatientBookingData']);
    // قبول طلب تغيير اليوم وتحديد الوقت
    Route::post('/bookings/{booking}/approve-date-change', [BookingController::class, 'approveDateChangeRequest']);
    // إلغاء الحجز من قبل المريض
    Route::delete('/bookings/{booking}/cancel-by-patient', [BookingController::class, 'cancelBookingByPatient']);
    // عرض إشعارات الإلغاء المعلقة للطبيب أو السكرتير
    Route::get('/notifications/doctor-secretary', [BookingController::class, 'doctorSecretaryNotifications']);
    // إلغاء الحجز من قبل الطبيب أو السكرتير
    Route::delete('/bookings/{booking}/cancel-by-doctor-secretary', [BookingController::class, 'cancelBookingByDoctorOrSecretary']);

Route::get('/my-bookings', [PatientController::class, 'myBookings']);

});