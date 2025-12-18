<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\AbsenceRequest;
use App\Models\Absence;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class AbsenceController extends Controller
{
    /**
     * Display a listing of absences for the authenticated doctor.
     */
    public function index(): JsonResponse
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Doctor profile not found'
            ], 404);
        }

        $this->authorize('view', $doctor);

        $absences = $doctor->absences()
            ->orderBy('from_date', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $absences
        ]);
    }

    /**
     * Store a newly created absence.
     */
    public function store(AbsenceRequest $request): JsonResponse
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Doctor profile not found'
            ], 404);
        }

        $this->authorize('update', $doctor);

        // Check for overlapping absences
        $overlappingAbsence = $doctor->absences()
            ->where(function ($query) use ($request) {
                $query->whereBetween('from_date', [$request->from_date, $request->to_date])
                    ->orWhereBetween('to_date', [$request->from_date, $request->to_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('from_date', '<=', $request->from_date)
                            ->where('to_date', '>=', $request->to_date);
                    });
            })
            ->first();

        if ($overlappingAbsence) {
            return response()->json([
                'status' => 'error',
                'message' => 'There is already an absence scheduled for this period'
            ], 422);
        }

        $absence = $doctor->absences()->create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Absence added successfully',
            'data' => $absence
        ], 201);
    }

    /**
     * Display the specified absence.
     */
    public function show(Absence $absence): JsonResponse
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Doctor profile not found'
            ], 404);
        }

        $this->authorize('view', $doctor);

        // Ensure the absence belongs to the authenticated doctor
        if ($absence->doctor_id !== $doctor->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access to absence'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => $absence
        ]);
    }

    /**
     * Update the specified absence.
     */
    public function update(AbsenceRequest $request, Absence $absence): JsonResponse
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Doctor profile not found'
            ], 404);
        }

        $this->authorize('update', $doctor);

        // Ensure the absence belongs to the authenticated doctor
        if ($absence->doctor_id !== $doctor->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access to absence'
            ], 403);
        }

        // Check for overlapping absences (excluding current record)
        $overlappingAbsence = $doctor->absences()
            ->where('id', '!=', $absence->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('from_date', [$request->from_date, $request->to_date])
                    ->orWhereBetween('to_date', [$request->from_date, $request->to_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('from_date', '<=', $request->from_date)
                            ->where('to_date', '>=', $request->to_date);
                    });
            })
            ->first();

        if ($overlappingAbsence) {
            return response()->json([
                'status' => 'error',
                'message' => 'There is already an absence scheduled for this period'
            ], 422);
        }

        $absence->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Absence updated successfully',
            'data' => $absence->fresh()
        ]);
    }

    /**
     * Remove the specified absence.
     */
    public function destroy(Absence $absence): JsonResponse
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Doctor profile not found'
            ], 404);
        }

        $this->authorize('update', $doctor);

        // Ensure the absence belongs to the authenticated doctor
        if ($absence->doctor_id !== $doctor->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access to absence'
            ], 403);
        }

        $absence->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Absence deleted successfully'
        ]);
    }

    /**
     * Get absences for a specific doctor (for patients/secretaries).
     */
    public function getDoctorAbsences(Doctor $doctor): JsonResponse
    {
        $this->authorize('view', $doctor);

        $absences = $doctor->absences()
            ->where('from_date', '>=', now()->toDateString())
            ->orderBy('from_date')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $absences
        ]);
    }

    /**
     * Check if doctor is available on a specific date.
     */
    public function checkAvailability(Request $request, Doctor $doctor): JsonResponse
    {
        $this->authorize('view', $doctor);

        $request->validate([
            'date' => 'required|date|after_or_equal:today'
        ]);

        $date = $request->date;
        $dayOfWeek = date('l', strtotime($date));

        // Check if doctor has work time on this day
        $workTime = $doctor->workTimes()
            ->where('day', $dayOfWeek)
            ->first();

        if (!$workTime) {
            return response()->json([
                'status' => 'success',
                'available' => false,
                'reason' => 'Doctor does not work on this day'
            ]);
        }

        // Check if doctor has absence on this date
        $absence = $doctor->absences()
            ->where('from_date', '<=', $date)
            ->where('to_date', '>=', $date)
            ->first();

        if ($absence) {
            return response()->json([
                'status' => 'success',
                'available' => false,
                'reason' => 'Doctor is absent on this date',
                'absence' => $absence
            ]);
        }

        return response()->json([
            'status' => 'success',
            'available' => true,
            'work_time' => $workTime
        ]);
    }
} 