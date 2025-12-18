<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateDoctorRequest;
use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Resources\ClinicListResource;
use App\Http\Resources\ClinicResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\DoctorDetailResource;
use App\Http\Resources\DoctorListResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\UserResource;
use App\Models\Booking;
use App\Models\Clinic;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Admin dashboard data.
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalDoctors = User::where("role", "doctor")->count();
        $totalPatients = User::where("role", "patient")->count();
        $totalSecretaries = User::where("role", "secretary")->count();
        $totalAdmins = User::where("role", "admin")->count();
        $totalTreatedCases = Booking::where('is_treated', true)->count();

        return response()->json([
            "status" => "success",
            "data" => [
                "total_users" => $totalUsers,
                "total_doctors" => $totalDoctors,
                "total_patients" => $totalPatients,
                "total_secretaries" => $totalSecretaries,
                "total_admins" => $totalAdmins,
                "total_treated_cases" => $totalTreatedCases,
            ],
        ]);
    }

    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $this->authorize("viewAny", User::class);

        $query = User::query();

        if ($request->has("role")) {
            $query->where("role", $request->role);
        }

        if ($request->has("search")) {
            $query->where(function ($q) use ($request) {
                $q->where("name", "like", "%" . $request->search . "%")
                    ->orWhere("email", "like", "%" . $request->search . "%");
            });
        }

        $users = $query->paginate(10);

        return UserResource::collection($users);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(CreateUserRequest $request)
    {
        $this->authorize("create", User::class);

        $data = $request->validated();
        $data["password"] = Hash::make($data["password"]);

        $user = User::create($data);

        return response()->json([
            "status" => "success",
            "message" => "User created successfully",
            "data" => new UserResource($user),
        ], 201);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $this->authorize("view", $user);

        return new UserResource($user);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize("update", $user);

        $data = $request->validated();

        if (isset($data["password"])) {
            $data["password"] = Hash::make($data["password"]);
        }

        $user->update($data);

        return response()->json([
            "status" => "success",
            "message" => "User updated successfully",
            "data" => new UserResource($user->fresh()),
        ]);
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize("delete", $user);

        $user->delete();

        return response()->json([
            "status" => "success",
            "message" => "تم حذف المستخدم بنجاح",
        ]);
    }

    /**
     * Create a new doctor (by admin)
     */
    public function createDoctor(CreateDoctorRequest $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            // إنشاء المستخدم للطبيب
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
            ]);

            // إنشاء ملف الطبيب
            $image = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image')->store('uploads/doctors', 'public');
            }

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'department_id' => $validated['department_id'],
                'years_experience' => $validated['years_experience'],
                'description' => $validated['description'] ?? null,
                'amount' => $validated['amount'],
                'num_patients' => 0,
                'image' => $image
            ]);

            // رفع شعار العيادة إذا وجد
            $logoPath = null;
            if ($request->hasFile('clinic_logo')) {
                $logoPath = $request->file('clinic_logo')->store('uploads/clinics', 'public');
            }

            // إنشاء العيادة للطبيب
            $clinic = Clinic::create([
                'doctor_id' => $doctor->id,
                'department_id' => $validated['department_id'],
                'name' => $validated['clinic_name'],
                'address' => $validated['clinic_address'],
                'phone' => $validated['clinic_phone'],
                'bank_account' => $validated['clinic_bank_account'],
                'logo' => $logoPath,
                'description' => $validated['clinic_description'] ?? null,
            ]);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'تم إضافة الطبيب بنجاح',
                'data' => [
                    'doctor' => new DoctorResource($doctor),
                    'user' => $user,
                    'clinic' => new ClinicResource($clinic),
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة الطبيب',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض جميع الأطباء
     */
    public function listDoctors(Request $request)
    {
        $this->authorize('viewAny', Doctor::class);
        $doctors = Doctor::with(['user', 'clinic', 'secretary'])
        ->whereHas('user', function($q) { $q->where('role', 'doctor'); })
        ->paginate(10);
        return DoctorListResource::collection($doctors);
    }

    /**
     * عرض الأطباء المحظورين فقط (soft deleted)
     */
    public function listBannedDoctors(Request $request)
    {
        $this->authorize('viewAny', Doctor::class);
        $doctors = Doctor::onlyTrashed()
            ->with(['user' => function($q){ $q->withTrashed(); }, 'clinic' => function($q){ $q->withTrashed(); }, 'secretary' => function($q){ $q->withTrashed(); }])
            ->whereHas('user', function($q) { $q->withTrashed()->where('role', 'doctor'); })
            ->paginate(10);
        return DoctorListResource::collection($doctors);
    }

    /**
     * عرض بيانات طبيب معين
     */
    public function showDoctor(Doctor $doctor)
    {
        $this->authorize('view', $doctor);
        $doctor->load(['user', 'clinic', 'secretary']);
        return new DoctorDetailResource($doctor);
    }

    /**
     * حظر طبيب (softDelete) مع حظر العيادة والسكرتيرة المرتبطين به
     */
    public function banDoctor(Doctor $doctor)
    {
        $this->authorize('delete', $doctor);
        DB::transaction(function () use ($doctor) {
            $doctor->delete();
            if ($doctor->clinic) {
                $doctor->clinic->delete();
            }
            if ($doctor->secretary) {
                $doctor->secretary->delete();
            }
            if ($doctor->user) {
                $doctor->user->delete();
            }
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم حظر الطبيب والعيادة والسكرتيرة المرتبطين به.'
        ]);
    }

    /**
     * حذف طبيب نهائيًا (forceDelete) مع حذف العيادة والسكرتيرة المرتبطين به نهائيًا
     */
    public function forceDeleteDoctor(Doctor $doctor)
    {
        $this->authorize('forceDelete', $doctor);
        DB::transaction(function () use ($doctor) {
            if ($doctor->clinic) {
                $doctor->clinic->forceDelete();
            }
            if ($doctor->secretary) {
                $doctor->secretary->forceDelete();
            }
            if ($doctor->user) {
                $doctor->user->forceDelete();
            }
            $doctor->forceDelete();
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف الطبيب والعيادة والسكرتيرة المرتبطين به نهائيًا.'
        ]);
    }

    /**
     * حذف مستخدم نهائيًا (forceDelete)
     */
    public function forceDeleteUser(User $user)
    {
        $this->authorize('forceDelete', $user);
        $user->forceDelete();
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف المستخدم نهائيًا.'
        ]);
    }

    /**
     * عرض جميع العيادات
     */
    public function listClinics(Request $request)
    {
        $this->authorize('viewAny', Clinic::class);
        $clinics = Clinic::with(['doctor', 'department'])->paginate(10);
        return ClinicListResource::collection($clinics);
    }

    /**
     * عرض العيادات المحظورة فقط (soft deleted)
     */
    public function listBannedClinics(Request $request)
    {
        $this->authorize('viewAny', Clinic::class);
        $clinics = Clinic::onlyTrashed()
            ->with(['doctor' => function($q){ $q->withTrashed(); }, 'department'])
            ->paginate(10);
        return \App\Http\Resources\ClinicListResource::collection($clinics);
    }

    /**
     * عرض بيانات عيادة معينة
     */
    public function showClinic(Clinic $clinic)
    {
        $this->authorize('view', $clinic);
        $clinic->load(['doctor', 'department']);
        return new ClinicResource($clinic);
    }

    /**
     * حظر عيادة (softDelete) مع حظر الطبيب والسكرتيرة المرتبطين بها
     */
    public function banClinic(Clinic $clinic)
    {
        $this->authorize('delete', $clinic);
        DB::transaction(function () use ($clinic) {
            $clinic->delete();
            if ($clinic->doctor) {
                $clinic->doctor->delete();
                if ($clinic->doctor->secretary) {
                    $clinic->doctor->secretary->delete();
                }
                if ($clinic->doctor->user) {
                    $clinic->doctor->user->delete();
                }
            }
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم حظر العيادة والطبيب والسكرتيرة المرتبطين بها.'
        ]);
    }

    /**
     * حذف عيادة نهائيًا (forceDelete) مع حذف الطبيب والسكرتيرة المرتبطين بها نهائيًا
     */
    public function forceDeleteClinic(Clinic $clinic)
    {
        $this->authorize('forceDelete', $clinic);
        DB::transaction(function () use ($clinic) {
            if ($clinic->doctor) {
                if ($clinic->doctor->secretary) {
                    $clinic->doctor->secretary->forceDelete();
                }
                if ($clinic->doctor->user) {
                    $clinic->doctor->user->forceDelete();
                }
                $clinic->doctor->forceDelete();
            }
            $clinic->forceDelete();
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف العيادة والطبيب والسكرتيرة المرتبطين بها نهائيًا.'
        ]);
    }

    /**
     * فك حظر عيادة (restore) مع استعادة الطبيب والسكرتيرة المرتبطين بها
     */
    public function restoreClinic($clinicId)
    {
        $clinic = \App\Models\Clinic::withTrashed()->with(['doctor' => function($q){ $q->withTrashed(); }])->findOrFail($clinicId);
        $this->authorize('restore', $clinic);
        DB::transaction(function () use ($clinic) {
            if ($clinic->doctor) {
                if ($clinic->doctor->user) {
                    $clinic->doctor->user->restore();
                }
                $clinic->doctor->restore();
                if ($clinic->doctor->secretary) {
                    $clinic->doctor->secretary->restore();
                }
            }
            $clinic->restore();
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم فك حظر العيادة وكل ما يرتبط بها.'
        ]);
    }

    /**
     * إضافة قسم جديد
     */
    public function storeDepartment(Request $request)
    {
        $this->authorize('create', Department::class);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $department = Department::create($data);
        return response()->json([
            'status' => 'success',
            'message' => 'تم إضافة القسم بنجاح.',
            'data' => new DepartmentResource($department)
        ], 201);
    }

    /**
     * تعديل بيانات قسم
     */
    public function updateDepartment(Request $request, \App\Models\Department $department)
    {
        $this->authorize('update', $department);
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $department->update($data);
        return response()->json([
            'status' => 'success',
            'message' => 'تم تعديل بيانات القسم بنجاح.',
            'data' => new \App\Http\Resources\DepartmentResource($department->fresh())
        ]);
    }

    /**
     * حذف قسم نهائيًا (forceDelete)
     */
    public function forceDeleteDepartment(\App\Models\Department $department)
    {
        $this->authorize('forceDelete', $department);
        $department->forceDelete();
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف القسم نهائيًا.'
        ]);
    }

    /**
     * عرض بيانات قسم معين
     */
    public function showDepartment(\App\Models\Department $department)
    {
        $this->authorize('view', $department);
        return new \App\Http\Resources\DepartmentResource($department);
    }

    /**
     * عرض جميع الأقسام
     */
    public function listDepartments(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Department::class);
        $departments = \App\Models\Department::paginate(10);
        return \App\Http\Resources\DepartmentListResource::collection($departments);
    }

    /**
     * فك حظر طبيب (restore) مع استعادة العيادة والسكرتيرة والمستخدم المرتبطين به
     */
    public function restoreDoctor($doctorId)
    {
        $doctor = Doctor::withTrashed()->with(['clinic', 'secretary', 'user'])->findOrFail($doctorId);
        $this->authorize('restore', $doctor);
        DB::transaction(function () use ($doctor) {
            if ($doctor->user) {
                $doctor->user->restore();
            }
            $doctor->restore();
            if ($doctor->clinic) {
                $doctor->clinic->restore();
            }
            if ($doctor->secretary) {
                $doctor->secretary->restore();
            }
        });
        return response()->json([
            'status' => 'success',
            'message' => 'تم فك حظر الطبيب وكل ما يرتبط به.'
        ]);
    }
}

