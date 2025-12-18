<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\WorkTimeStoreRequest;
use App\Http\Requests\Doctor\WorkTimeUpdateRequest;
use App\Models\WorkTime;
use Illuminate\Http\Request;

class WorkTimeController extends Controller
{
    // عرض جميع أوقات العمل لكيان محدد
    public function index()
    {
        $user = auth()->user();
        if ($user->hasRole('doctor') && $user->doctor) {
            $doctorId = $user->doctor->id;
        } elseif ($user->hasRole('secretary') && $user->secretary) {
            $doctorId = $user->secretary->doctor_id;
        } else {
            return response()->json(['message' => 'غير مصرح'], 403);
        }
        $workTimes = WorkTime::where('entity_type', 'doctor')
            ->where('entity_id', $doctorId)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();
        return response()->json($workTimes);
    }

    // إضافة فترة عمل جديدة
    public function store(WorkTimeStoreRequest $request)
    {
        $user = auth()->user();
        if ($user->hasRole('doctor') && $user->doctor) {
            $entityType = 'doctor';
            $entityId = $user->doctor->id;
        } elseif ($user->hasRole('secretary') && $user->secretary) {
            $entityType = 'doctor';
            $entityId = $user->secretary->doctor_id;
        } else {
            return response()->json(['message' => 'غير مصرح'], 403);
        }
        $this->authorize('create', [WorkTime::class, $entityType, $entityId]);
        $data = $request->validated();
        $data['entity_type'] = $entityType;
        $data['entity_id'] = $entityId;
        $workTime = WorkTime::create($data);
        return response()->json([
            'message' => 'تمت إضافة فترة العمل بنجاح.',
            'data' => $workTime
        ], 201);
    }

    // عرض فترة عمل واحدة
    public function show(WorkTime $workTime)
    {
        return response()->json($workTime);
    }

    // تعديل فترة عمل
    public function update(WorkTimeUpdateRequest $request, WorkTime $workTime)
    {
        $this->authorize('update', $workTime);
        $data = $request->validated();

        // أكمل القيم الناقصة من السجل الأصلي
        if (!isset($data['start_time'])) {
            $data['start_time'] = $workTime->start_time;
        }
        if (!isset($data['end_time'])) {
            $data['end_time'] = $workTime->end_time;
        }
        if (!isset($data['day'])) {
            $data['day'] = $workTime->day;
        }

        $workTime->update($data);
        $workTime->refresh();

        return response()->json([
            'message' => 'تم تعديل فترة العمل بنجاح.',
            'data' => $workTime
        ]);
    }

    // حذف فترة عمل
    public function destroy(WorkTime $workTime)
    {
        $this->authorize('delete', $workTime);
        $workTime->delete();
        return response()->json(['message' => 'تم حذف فترة العمل بنجاح.']);
    }
} 