<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\CreateSecretaryRequest;
use App\Http\Requests\Doctor\UpdateDoctorProfileRequest;
use App\Http\Requests\Doctor\UpdateSecretaryCredentialsRequest;
use App\Http\Resources\BookingResource;
use App\Http\Resources\ClinicResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\UserResource;
use App\Models\Absence;
use App\Models\Booking;
use App\Models\Clinic;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Secretary;
use App\Models\User;
use App\Models\WorkTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoctorController extends Controller
{
    /**
     * Display a listing of the doctors.
     */
    public function index(Request $request)
    {
        $query = Doctor::with(["user", "department", "clinic"]);

        if ($request->has("department_id")) {
            $query->where("department_id", $request->department_id);
        }

        if ($request->has("search")) {
            $query->where(function ($q) use ($request) {
                $q->whereHas("user", function ($subQ) use ($request) {
                    $subQ->where("name", "like", "%" . $request->search . "%");
                })
                ->orWhere("description", "like", "%" . $request->search . "%");
            });
        }

        $doctors = $query->paginate(10);

        return DoctorResource::collection($doctors);
    }

    /**
     * Display the specified doctor.
     */
    public function show(Doctor $doctor)
    {
        $this->authorize('view', $doctor);
        return new DoctorResource($doctor->load(["user", "department", "clinic", "workTimes", "absences", "ratings.patient"]));
    }

    /**
     * Display a listing of departments.
     */
    public function departments()
    {
        $departments = Department::withCount(["doctors", "clinics"])->get();
        return DepartmentResource::collection($departments);
    }

    /**
     * Display a listing of clinics.
     */
    public function clinics()
    {
        $clinics = Clinic::with(["doctor.user", "department"])->get();
        return ClinicResource::collection($clinics);
    }

    /**
     * Doctor dashboard data.
     */
    public function dashboard()
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(["message" => "Doctor profile not found"], 404);
        }

        $totalBookings = $doctor->bookings()->count();
        $pendingBookings = $doctor->bookings()->where("is_confirmed", false)->whereNull("canceled_by_doctor")->count();
        $confirmedBookings = $doctor->bookings()->where("is_confirmed", true)->where("is_treated", false)->whereNull("canceled_by_doctor")->count();
        $treatedBookings = $doctor->bookings()->where("is_treated", true)->count();
        $canceledBookings = $doctor->bookings()->whereNotNull("canceled_by_doctor")->count();

        return response()->json([
            "status" => "success",
            "data" => [
                "doctor" => new DoctorResource($doctor->load(["user", "department", "clinic"])),
                "stats" => [
                    "total_bookings" => $totalBookings,
                    "pending_bookings" => $pendingBookings,
                    "confirmed_bookings" => $confirmedBookings,
                    "treated_bookings" => $treatedBookings,
                    "canceled_bookings" => $canceledBookings,
                ],
            ],
        ]);
    }

    /**
     * Update doctor profile.
     */
    public function updateProfile(UpdateDoctorProfileRequest $request)
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        if (!$doctor) {
            return response()->json(["message" => "Doctor profile not found"], 404);
        }

        $this->authorize('update', $doctor);

        DB::beginTransaction();
        try {
            // تحديث بيانات المستخدم
            $userData = [];
            if ($request->filled('name')) $userData['name'] = $request->name;
            if ($request->filled('email')) $userData['email'] = $request->email;
            if ($request->filled('password')) $userData['password'] = bcrypt($request->password);
            if (!empty($userData)) {
                $user->update($userData);
                $user->refresh();
            }

            // تحديث بيانات الدكتور
            $doctorData = [];
            if ($request->filled('years_experience')) $doctorData['years_experience'] = $request->years_experience;
            if ($request->filled('amount')) $doctorData['amount'] = $request->amount;
            if ($request->filled('description')) $doctorData['description'] = $request->description;
            if ($request->hasFile('image')) {
                if ($doctor->image) Storage::disk('public')->delete($doctor->image);
                $path = $request->file('image')->store('uploads/doctors', 'public');
                $doctorData['image'] = $path;
            }
            if (!empty($doctorData)) {
                $doctor->update($doctorData);
                $doctor->refresh();
            }

            DB::commit();
            
            // إعادة تحميل البيانات مع العلاقات
            $updatedDoctor = $doctor->load(["user", "department", "clinic"]);
            
            return response()->json([
                "status" => "success",
                "message" => "Profile updated successfully",
                "data" => new DoctorResource($updatedDoctor),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "status" => "error",
                "message" => "An error occurred while updating the profile.",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload doctor image.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            "image" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ]);

        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(["message" => "Doctor profile not found"], 404);
        }

        $this->authorize('update', $doctor);

        if ($doctor->image) {
            Storage::disk("public")->delete($doctor->image);
        }

        $path = $request->file("image")->store("uploads/doctors", "public");
        $doctor->update(["image" => $path]);

        return response()->json([
            "status" => "success",
            "message" => "Image uploaded successfully",
            "data" => new DoctorResource($doctor->load(["user", "department", "clinic"])),
        ]);
    }

    /**
     * Get doctor's bookings.
     */
    public function doctorBookings(Request $request)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json(["message" => "Doctor profile not found"], 404);
        }

        $this->authorize('view', $doctor);

        $query = $doctor->bookings()->with(["patient", "clinic"]);

        if ($request->has("status")) {
            switch ($request->status) {
                case "pending":
                    $query->where("is_confirmed", false)->whereNull("canceled_by_doctor");
                    break;
                case "confirmed":
                    $query->where("is_confirmed", true)->where("is_treated", false)->whereNull("canceled_by_doctor");
                    break;
                case "treated":
                    $query->where("is_treated", true);
                    break;
                case "canceled":
                    $query->whereNotNull("canceled_by_doctor");
                    break;
            }
        }

        $bookings = $query->orderBy("examination_date", "desc")->paginate(10);

        return BookingResource::collection($bookings);
    }

    /**
     * Update secretary's email and password by the assigned doctor only (one to one)
     */
    public function updateSecretaryCredentials(UpdateSecretaryCredentialsRequest $request)
    {
        $doctor = Auth::user()->doctor;
        if (!$doctor) {
            return response()->json(["status" => "error", "message" => "لم يتم العثور على ملف الطبيب"], 404);
        }

        $secretary = $doctor->secretary;
        if (!$secretary) {
            return response()->json(["status" => "error", "message" => "لا يوجد سكرتيرة مرتبطة بهذا الطبيب"], 404);
        }

        $user = $secretary->user;
        if (!$user) {
            return response()->json(["status" => "error", "message" => "لم يتم العثور على حساب المستخدم للسكرتيرة"], 404);
        }

        $data = [];
        if ($request->filled('email')) $data['email'] = $request->email;
        if ($request->filled('password')) $data['password'] = bcrypt($request->password);
        if (!empty($data)) {
            $user->update($data);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث بيانات السكرتيرة بنجاح',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    /**
     * Create a new secretary for the doctor (one to one)
     */
    public function createSecretary(CreateSecretaryRequest $request)
    {
        $doctor = Auth::user()->doctor;
        if (!$doctor) {
            return response()->json(["status" => "error", "message" => "لم يتم العثور على ملف الطبيب"], 404);
        }

        // تحقق من وجود سكرتيرة غير محذوفة نهائياً فقط
        $existingSecretary = $doctor->secretary()->first();
        if ($existingSecretary) {
            return response()->json([
                "status" => "error",
                "message" => "لديك بالفعل سكرتيرة مرتبطة بهذا الحساب. يمكنك تحديث بياناتها بدلاً من إنشاء سكرتيرة جديدة."
            ], 422);
        }

        // إنشاء مستخدم جديد للسكرتيرة
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'secretary',
        ]);

        // إنشاء سجل السكرتيرة وربطه بالطبيب والعيادة
        $secretary = Secretary::create([
            'clinic_id' => $doctor->clinic ? $doctor->clinic->id : null,
            'user_id' => $user->id,
            'doctor_id' => $doctor->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم إضافة السكرتيرة بنجاح',
            'data' => [
                'id' => $secretary->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    /**
     * Delete the secretary of the doctor (one to one)
     */
    public function deleteSecretary()
    {
        $doctor = Auth::user()->doctor;
        if (!$doctor) {
            return response()->json(["status" => "error", "message" => "لم يتم العثور على ملف الطبيب"], 404);
        }

        $secretary = $doctor->secretary;
        if (!$secretary) {
            return response()->json(["status" => "error", "message" => "لا يوجد سكرتيرة مرتبطة بهذا الطبيب"], 404);
        }

        // حذف المستخدم المرتبط بالسكرتيرة نهائياً
        $user = $secretary->user;
        if ($user) {
            $user->forceDelete();
        }
        // حذف سجل السكرتيرة نهائياً
        $secretary->forceDelete();

        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف السكرتيرة بنجاح'
        ]);
    }

    /**
     * Display the secretary assigned to the authenticated doctor.
     */
    public function showSecretary(Request $request)
    {
        $doctor = Auth::user()->doctor;
        if (!$doctor) {
            return response()->json(['message' => 'لم يتم العثور على ملف الطبيب'], 404);
        }
        $secretary = $doctor->secretary()->with('user')->first();
        if (!$secretary) {
            return response()->json(['message' => 'لا يوجد سكرتيرة مرتبطة بهذا الطبيب'], 404);
        }
        if (!$secretary->user) {
            return response()->json(['message' => 'لا يوجد سكرتيرة مرتبطة بهذا الطبيب'], 404);
        }
        return response()->json([
            'id' => $secretary->id,
            'user' => new UserResource($secretary->user),
            'clinic_id' => $secretary->clinic_id,
            'created_at' => $secretary->created_at,
            'updated_at' => $secretary->updated_at,
        ]);
    }

    /**
     * Get available dates for booking by clinic
     */
    public function availableTimesByClinic($clinicId, Request $request)
    {
        $clinic = Clinic::with('doctor')->findOrFail($clinicId);
        $doctor = $clinic->doctor;
        if (!$doctor) {
            return response()->json(['status' => 'error', 'message' => 'لا يوجد طبيب مرتبط بهذه العيادة'], 404);
        }
        return $this->getAvailableDatesForDoctor($doctor, $request);
    }

    /**
     * Get available dates for booking by doctor
     */
    public function availableTimesByDoctor($doctorId, Request $request)
    {
        $doctor = Doctor::findOrFail($doctorId);
        return $this->getAvailableDatesForDoctor($doctor, $request);
    }

    /**
     * Helper to get available dates for a doctor
     */
    private function getAvailableDatesForDoctor($doctor, Request $request)
    {
        $daysToCheck = $request->query('days', 30); // عدد الأيام للأمام (افتراضي 30)
        $availableDates = [];
        $today = Carbon::today();
        $workDays = $doctor->workTimes()->pluck('day')->map(function($d) { return strtolower($d); })->toArray();
        for ($i = 0; $i < $daysToCheck; $i++) {
            $date = $today->copy()->addDays($i);
            $dayName = strtolower($date->format('l'));
            if (!in_array($dayName, $workDays)) {
                continue;
            }
            $isAbsent = $doctor->absences()->where('from_date', '<=', $date->toDateString())->where('to_date', '>=', $date->toDateString())->exists();
            if ($isAbsent) {
                continue;
            }
            $bookedCount = $doctor->bookings()->whereDate('examination_date', $date->toDateString())->whereIn('status', ['pending', 'confirmed', 'treated'])->count();
            if ($bookedCount >= $doctor->num_patients) {
                continue;
            }
            $availableDates[] = [
                'date' => $date->toDateString(),
                'day' => $date->format('l'),
            ];
        }
        return response()->json([
            'status' => 'success',
            'available_dates' => $availableDates
        ]);
    }
}

