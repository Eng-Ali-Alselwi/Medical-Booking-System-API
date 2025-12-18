<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get("/doctors", [HomeController::class, "doctors"])->name("doctors");
Route::get("/clinics", [HomeController::class, "clinics"])->name("clinics");
Route::get("/departments", [HomeController::class, "departments"])->name("departments");

// Authentication routes
Route::middleware("guest")->group(function () {
    Route::get('/login', function() {
        return view('auth.login');
    })->name('login');
    Route::post("/login", [AuthController::class, "webLogin"])->name("login.post");
    Route::post("/register", [AuthController::class, "webRegister"])->name("register.post");
});

// routes/web.php
Route::get('/admin/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

Route::middleware("auth")->group(function () {
    Route::post("/logout", [AuthController::class, "webLogout"])->name("logout");
    
    // User Profile
    Route::get("/profile", \App\Livewire\User\Profile::class)->name("profile");

    // File Upload
    Route::get("/upload", \App\Livewire\File\Upload::class)->name("file.upload");

    // Booking Management
    Route::middleware("role:admin,doctor,secretary")->group(function () {
        Route::get("/bookings", \App\Livewire\Booking\Manage::class)->name("bookings.manage");
    });

    // Role-based dashboard routes
    Route::middleware("role:admin")->group(function () {
        // Route::get("/admin/dashboard", \App\Livewire\Admin\Dashboard::class)->name("admin.dashboard");
        Route::get("/admin/join-requests", \App\Livewire\Admin\JoinRequests::class)->name("admin.join-requests");
    });
    
    Route::middleware("role:doctor")->group(function () {
        Route::get("/doctor/dashboard", \App\Livewire\Doctor\Dashboard::class)->name("doctor.dashboard");
        Route::get("/doctor/absences", \App\Livewire\Doctor\Absences::class)->name("doctor.absences");
        Route::get("/doctor/ratings", \App\Livewire\Doctor\Ratings::class)->name("doctor.ratings");
    });
    
    Route::middleware("role:secretary")->group(function () {
        Route::get("/secretary/dashboard", \App\Livewire\Secretary\Dashboard::class)->name("secretary.dashboard");
    });
    
    Route::middleware("role:patient")->group(function () {
        Route::get("/patient/dashboard", function () {
            return view("patient.dashboard");
        })->name("patient.dashboard");
    });
});

// Email verification routes
Route::middleware("auth")->group(function () {
    Route::get("/email/verify", function () {
        return view("auth.verify-email");
    })->name("verification.notice");
    
    Route::get("/email/verify/{id}/{hash}", function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect("/")->with("success", "تم تأكيد البريد الإلكتروني بنجاح");
    })->middleware(["signed"])->name("verification.verify");
    
    Route::post("/email/verification-notification", function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with("message", "تم إرسال رابط التأكيد");
    })->middleware(["throttle:6,1"])->name("verification.send");
});


