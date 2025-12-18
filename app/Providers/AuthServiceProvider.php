<?php

namespace App\Providers;

use App\Models\Absence;
use App\Models\Admin;
use App\Models\Booking;
use App\Models\BookingLog;
use App\Models\Clinic;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Estimation;
use App\Models\JoinRequest;
use App\Models\Notification;
use App\Models\Secretary;
use App\Models\User;
use App\Models\WorkTime;
use App\Policies\AbsencePolicy;
use App\Policies\AdminPolicy;
use App\Policies\BookingLogPolicy;
use App\Policies\BookingPolicy;
use App\Policies\ClinicPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\DoctorPolicy;
use App\Policies\EstimationPolicy;
use App\Policies\JoinRequestPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\SecretaryPolicy;
use App\Policies\UserPolicy;
use App\Policies\WorkTimePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Doctor::class => DoctorPolicy::class,
        Clinic::class => ClinicPolicy::class,
        Booking::class => BookingPolicy::class,
        Department::class => DepartmentPolicy::class,
        Secretary::class => SecretaryPolicy::class,
        Admin::class => AdminPolicy::class,
        JoinRequest::class => JoinRequestPolicy::class,
        Estimation::class => EstimationPolicy::class,
        Absence::class => AbsencePolicy::class,
        WorkTime::class => WorkTimePolicy::class,
        BookingLog::class => BookingLogPolicy::class,
        Notification::class => NotificationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}


