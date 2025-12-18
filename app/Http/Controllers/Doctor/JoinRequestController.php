<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\JoinRequest as JoinRequestForm;
use App\Models\Department;
use App\Models\JoinRequest;
use App\Models\Doctor;
use App\Models\Clinic;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JoinRequestController extends Controller
{
    /**
     * Display join request form
     */
    public function create()
    {
        // Check if user already has a pending or approved join request
        $existingRequest = JoinRequest::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'لديك طلب انضمام مسبق');
        }

        // Check if user is already a doctor
        if (Auth::user()->isDoctor()) {
            return redirect()->route('doctor.dashboard')->with('error', 'أنت طبيب مسجل بالفعل');
        }

        $departments = Department::all();
        return view('doctor.join-request', compact('departments'));
    }

    /**
     * Store join request
     */
    public function store(JoinRequestForm $request)
    {
        // Check if user already has a pending or approved join request
        $existingRequest = JoinRequest::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'لديك طلب انضمام مسبق'
            ], 422);
        }

        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        $joinRequest = JoinRequest::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'تم إرسال طلب الانضمام بنجاح. سيتم مراجعته من قبل الإدارة',
                'data' => $joinRequest
            ], 201);
        }

        return redirect()->route('home')->with('success', 'تم إرسال طلب الانضمام بنجاح. سيتم مراجعته من قبل الإدارة');
    }

    /**
     * Display join request status
     */
    public function status()
    {
        $joinRequest = JoinRequest::where('user_id', Auth::id())
            ->with('department')
            ->latest()
            ->first();

        if (!$joinRequest) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'لا يوجد طلب انضمام لهذا المستخدم.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'clinic_name' => $joinRequest->clinic_name,
                'status' => $joinRequest->status,
            ]
        ]);
    }

    /**
     * Admin: Display all join requests
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', JoinRequest::class);

        $query = JoinRequest::with(['user', 'department'])->notApproved();

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $joinRequests = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $joinRequests
            ]);
        }

        return view('admin.join-requests.index', compact('joinRequests'));
    }

    /**
     * Admin: Show join request details
     */
    public function show($id)
    {
        $joinRequest = JoinRequest::with(['user', 'department'])->findOrFail($id);
        $this->authorize('view', $joinRequest);

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $joinRequest
            ]);
        }

        return view('admin.join-requests.show', compact('joinRequest'));
    }

    /**
     * Admin: Approve join request
     */
    public function approve($id)
    {
        $joinRequest = JoinRequest::with(['user', 'department'])->findOrFail($id);
        $this->authorize('update', $joinRequest);

        if ($joinRequest->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن الموافقة على هذا الطلب'
            ], 422);
        }

        DB::transaction(function () use ($joinRequest) {
            // Update user role to doctor
            $joinRequest->user->update(['role' => 'doctor']);

            // Create doctor profile
            $doctor = Doctor::create([
                'user_id' => $joinRequest->user_id,
                'department_id' => $joinRequest->department_id,
                'years_experience' => 0,
                'amount' => 0,
                'num_patients' => 0,
            ]);

            // Create clinic
            Clinic::create([
                'doctor_id' => $doctor->id,
                'name' => $joinRequest->clinic_name,
                'address' => $joinRequest->clinic_address,
                'phone' => $joinRequest->clinic_phone,
                'bank_account' => $joinRequest->bank_account,
                'department_id' => $joinRequest->department_id,
            ]);

            // Update join request status
            $joinRequest->update([
                'status' => 'approved',
                'reviewed_at' => now(),
            ]);

            // إرسال إشعار للطبيب الجديد
            Notification::create([
                'user_id' => $joinRequest->user_id,
                'title' => 'تمت الموافقة على طلب انضمامك كطبيب',
                'message' => 'تهانينا! تم قبول طلبك وأصبح بإمكانك الآن الدخول كطبيب في النظام.',
                'type' => 'join_request_approved',
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'تم قبول طلب الانضمام بنجاح'
        ]);
    }

    /**
     * Admin: Reject join request
     */
    public function reject($id)
    {
        $joinRequest = JoinRequest::findOrFail($id);
        $this->authorize('update', $joinRequest);

        if ($joinRequest->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن رفض هذا الطلب'
            ], 422);
        }

        $joinRequest->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم رفض طلب الانضمام'
        ]);
    }
}

