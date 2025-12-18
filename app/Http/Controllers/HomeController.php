<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    public function index()
    {
        if (App::environment('local')) {
            // استخدم Eloquent مباشرة في بيئة التطوير
            $doctors = \App\Models\Doctor::with(['user', 'clinic'])->inRandomOrder()->limit(8)->get();
            $clinics = \App\Models\Clinic::with(['doctor.user'])->inRandomOrder()->limit(8)->get();
            $departments = \App\Models\Department::withCount('doctors')->inRandomOrder()->limit(8)->get();
        } else {
            // في الإنتاج استخدم الـ API
            $doctors = Http::get(url('/api/doctors'))->json('data') ?? [];
            $clinics = Http::get(url('/api/clinics'))->json('data') ?? [];
            $departments = Http::get(url('/api/departments'))->json('data') ?? [];
        }

        return view('home', [
            'doctors' => $doctors,
            'clinics' => $clinics,
            'departments' => $departments,
        ]);
    }

    /**
     * Display all doctors
     */
    public function doctors(Request $request)
    {
        $query = Doctor::with(['user', 'department', 'clinic']);

        // Filter by department
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }

        // Filter by rating
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'top_rated':
                    $query->withAvg('ratings', 'value')
                          ->orderByDesc('ratings_avg_value')
                          ->limit(5);
                    break;
                case 'most_bookings':
                    $query->withCount(['bookings' => function ($q) {
                        $q->where('is_treated', true);
                    }])->orderByDesc('bookings_count')->limit(5);
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $doctors = $query->paginate(20);
        $departments = Department::all();

        return view('doctors.index', compact('doctors', 'departments'));
    }

    /**
     * Display all clinics
     */
    public function clinics(Request $request)
    {
        $query = Clinic::with(['doctor.user', 'department']);

        // Filter by department
        if ($request->has('department') && $request->department) {
            $query->where('department_id', $request->department);
        }

        // Filter by rating
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'top_rated':
                    $query->whereHas('doctor', function ($q) {
                        $q->withAvg('ratings', 'value')
                          ->orderByDesc('ratings_avg_value');
                    })->limit(5);
                    break;
                case 'most_bookings':
                    $query->whereHas('doctor', function ($q) {
                        $q->withCount(['bookings' => function ($subQ) {
                            $subQ->where('is_treated', true);
                        }])->orderByDesc('bookings_count');
                    })->limit(5);
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $clinics = $query->paginate(20);
        $departments = Department::all();

        return view('clinics.index', compact('clinics', 'departments'));
    }

    /**
     * Display all departments
     */
    public function departments()
    {
        $departments = Department::withCount(['doctors', 'clinics'])
            ->orderBy('name')
            ->paginate(20);

        return view('departments.index', compact('departments'));
    }

    /**
     * Display doctor details
     */
    public function doctorDetails($id)
    {
        $doctor = Doctor::with(['user', 'department', 'clinic', 'workTimes', 'ratings.patient'])
            ->findOrFail($id);

        return view('doctors.show', compact('doctor'));
    }

    /**
     * Display clinic details
     */
    public function clinicDetails($id)
    {
        $clinic = Clinic::with(['doctor.user', 'department', 'doctor.workTimes', 'doctor.ratings.patient'])
            ->findOrFail($id);

        return view('clinics.show', compact('clinic'));
    }
}

