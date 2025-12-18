<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookingByDateRequest;
use App\Http\Requests\Booking\BookingRequest;
use App\Http\Requests\Booking\UpdateBookingByDoctorRequest;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Clinic;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    /**
     * Store new booking
     */
    public function store(BookingRequest $request)
    {
        $data = $request->validated();
        $data['patient_id'] = Auth::id();
        $data['booking_date'] = now()->toDateString();
        $data['status'] = 'pending';
        // لا يتم تحديد وقت، فقط يوم
        // التحقق من توفر الطبيب في هذا اليوم
        $doctor = Doctor::findOrFail($data['doctor_id']);
        $date = $data['examination_date'];
        $dayName = \Carbon\Carbon::parse($date)->format('l');
        // تحقق من وجود ساعات عمل
        $hasWorkTime = $doctor->workTimes()->where('day', $dayName)->exists();
        if (!$hasWorkTime) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطبيب لا يعمل في هذا اليوم'
            ], 422);
        }
        // تحقق من الغيابات
        $isAbsent = $doctor->absences()->where('from_date', '<=', $date)->where('to_date', '>=', $date)->exists();
        if ($isAbsent) {
            return response()->json([
                'status' => 'error',
                'message' => 'الطبيب في إجازة في هذا اليوم'
            ], 422);
        }
        // تحقق من عدد المرضى اليومي
        $bookedCount = $doctor->bookings()->whereDate('examination_date', $date)->whereIn('status', ['pending', 'confirmed', 'treated'])->count();
        if ($bookedCount >= $doctor->num_patients) {
            return response()->json([
                'status' => 'error',
                'message' => 'تم الوصول للحد الأقصى لعدد المرضى لهذا اليوم'
            ], 422);
        }
        // إنشاء الحجز
        $booking = Booking::create($data);
        $booking->logAction('created', Auth::id());
        // إشعار الطبيب/السكرتير
        $this->sendBookingNotification($booking, 'new_booking');
        // إشعار المريض
        $booking->patient->user->notifications()->create([
            'title' => 'تم استلام طلب الحجز',
            'message' => 'تم استلام طلب الحجز الخاص بك. سيتم إعلامك بالتأكيد النهائي ووقت الموعد عند موافقة الطبيب أو السكرتير.',
            'type' => 'booking',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'تم استلام طلب الحجز بنجاح. سيتم إعلامك بالتأكيد النهائي ووقت الموعد عند موافقة الطبيب أو السكرتير.',
            'data' => $booking->load(['doctor.user', 'clinic'])
        ], 201);
    }

    /**
     * Display booking details
     */
    public function show($id)
    {
        $booking = Booking::with(['doctor.user', 'patient', 'clinic', 'logs.user'])->findOrFail($id);
        $this->authorize('view', $booking);

        return response()->json([
            'status' => 'success',
            'data' => $booking
        ]);
    }

    /**
     * Update booking
     */
    public function update(BookingRequest $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $this->authorize('update', $booking);

        if ($booking->is_treated || $booking->canceled_by_doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن تعديل هذا الحجز'
            ], 422);
        }

        $data = $request->validated();
        
        // Check doctor availability for new time
        if (isset($data['examination_date'])) {
            $examinationDateTime = new \DateTime($data['examination_date']);
            
            if (!$booking->doctor->isAvailableAt($examinationDateTime)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الطبيب غير متاح في هذا الوقت'
                ], 422);
            }

            // Check for existing booking at the same time
            $existingBooking = Booking::where('doctor_id', $booking->doctor_id)
                ->where('examination_date', $data['examination_date'])
                ->where('id', '!=', $booking->id)
                ->where('is_confirmed', true)
                ->whereNull('canceled_by_doctor')
                ->first();

            if ($existingBooking) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'يوجد حجز مؤكد في هذا الوقت'
                ], 422);
            }
        }

        $booking->update($data);
        $booking->logAction('updated', Auth::id());

        // Send notification about booking update
        $this->sendBookingNotification($booking, 'booking_updated');

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث الحجز بنجاح',
            'data' => $booking->fresh()->load(['doctor.user', 'clinic'])
        ]);
    }

    /**
     * Mark booking as treated
     */
    public function markAsTreated($id)
    {
        $booking = Booking::findOrFail($id);
        $this->authorize('update', $booking);

        if (!$booking->is_confirmed) {
            return response()->json([
                'status' => 'error',
                'message' => 'يجب تأكيد الحجز أولاً'
            ], 422);
        }

        if ($booking->is_treated) {
            return response()->json([
                'status' => 'error',
                'message' => 'تم وضع علامة العلاج مسبقاً'
            ], 422);
        }

        $booking->markAsTreated(Auth::id());

        // Send notification to patient for rating
        $this->sendBookingNotification($booking, 'treatment_completed');

        return response()->json([
            'status' => 'success',
            'message' => 'تم وضع علامة اكتمال العلاج بنجاح'
        ]);
    }

    /**
     * Update booking by doctor
     */
    public function updateBookingByDoctor(UpdateBookingByDoctorRequest $request, $id)
    {
        $booking = Booking::with(['doctor.user', 'patient.user', 'clinic'])->findOrFail($id);
        
        // التحقق من أن الطبيب يملك هذا الحجز
        if ($booking->doctor->user_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بتعديل هذا الحجز'
            ], 403);
        }

        // التحقق من حالة الحجز
        if ($booking->is_treated || $booking->canceled_by_doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن تعديل هذا الحجز'
            ], 422);
        }

        $data = $request->validated();
        $oldDate = $booking->examination_date;
        
        // التحقق من توفر الطبيب في الوقت الجديد
        if (isset($data['examination_date'])) {
            $examinationDateTime = new \DateTime($data['examination_date']);
            
            if (!$booking->doctor->isAvailableAt($examinationDateTime)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الطبيب غير متاح في هذا الوقت'
                ], 422);
            }

            // التحقق من عدم وجود حجز آخر في نفس الوقت
            $existingBooking = Booking::where('doctor_id', $booking->doctor_id)
                ->where('examination_date', $data['examination_date'])
                ->where('id', '!=', $booking->id)
                ->where('is_confirmed', true)
                ->whereNull('canceled_by_doctor')
                ->first();

            if ($existingBooking) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'يوجد حجز مؤكد في هذا الوقت'
                ], 422);
            }
        }

        // تحديث الحجز
        $booking->update($data);
        $booking->logAction('updated_by_doctor', auth()->id());

        // إرسال إشعار للمريض
        $this->sendBookingUpdateNotification($booking, $oldDate);

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث الحجز بنجاح',
            'data' => $booking->fresh()->load(['doctor.user', 'patient.user', 'clinic'])
        ]);
    }

    /**
     * طلب حجز يوم معين من قبل المريض
     */

    public function requestBookingByDate(BookingByDateRequest $request, $doctorId)
    {
        $doctor = Doctor::findOrFail($doctorId);
        $user = Auth::user();
        $examinationDate = $request->examination_date;
        $dayName = Carbon::parse($examinationDate)->format('l');
        $hasWorkTime = $doctor->workTimes()->where('day', $dayName)->exists();
        if (!$hasWorkTime) {
            return response()->json(['status' => 'error', 'message' => 'الطبيب لا يعمل في هذا اليوم'], 422);
        }
        $isAbsent = $doctor->absences()->where('from_date', '<=', $examinationDate)->where('to_date', '>=', $examinationDate)->exists();
        if ($isAbsent) {
            return response()->json(['status' => 'error', 'message' => 'الطبيب في إجازة في هذا اليوم'], 422);
        }
        $bookedCount = $doctor->bookings()->whereDate('examination_date', $examinationDate)->whereIn('status', ['pending', 'confirmed', 'treated'])->count();
        if ($bookedCount >= $doctor->num_patients) {
            return response()->json(['status' => 'error', 'message' => 'تم الوصول للحد الأقصى لعدد المرضى لهذا اليوم'], 422);
        }
        $booking = Booking::create([
            'doctor_id' => $doctor->id,
            'clinic_id' => $doctor->clinic ? $doctor->clinic->id : null,
            'patient_id' => $user->id,
            'patient_name' => $request->patient_name,
            'examination_date' => $examinationDate,
            'booking_date' => now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'is_confirmed' => false,
            'is_treated' => false,
            'payment_type' => $request->payment_type,
            'depositor_name' => $request->payment_type === 'remote' ? $request->depositor_name : null,
            'bank_account_number' => $request->payment_type === 'remote' ? $request->bank_account_number : null,
        ]);

        $booking->logAction('created', $user->id);
        if ($doctor->secretary) {
            $doctor->secretary->user->notifications()->create([
                'title' => 'طلب حجز جديد',
                'message' => 'لديك طلب حجز جديد من المريض '.$request->patient_name.' في يوم '.$examinationDate,
                'type' => 'booking',
                'status' => 'unread',
                'sent_at' => now(),
            ]);
        }
        $doctor->user->notifications()->create([
            'title' => 'طلب حجز جديد',
            'message' => 'لديك طلب حجز جديد من المريض '.$request->patient_name.' في يوم '.$examinationDate,
            'type' => 'booking',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'تم إرسال طلب الحجز بنجاح وسيتم إعلامك عند الموافقة أو الرفض. سيتم تحديد وقت الجلسة من قبل الطبيب أو السكرتير لاحقاً.',
            'data' => [
                'id' => $booking->id,
                'doctor_id' => $booking->doctor_id,
                'clinic_id' => $booking->clinic_id,
                'patient_id' => $booking->patient_id,
                'patient_name' => $booking->patient_name,
                'patient_phone' => $user->phone,
                'patient_email' => $user->email,
                'examination_date' => $booking->examination_date,
                'booking_date' => $booking->booking_date,
                'status' => $booking->status,
                'is_confirmed' => $booking->is_confirmed,
                'is_treated' => $booking->is_treated,
                'payment_type' => $booking->payment_type,
                'depositor_name' => $booking->depositor_name,
                'bank_account_number' => $booking->bank_account_number,
            ]
        ], 201);
    }

    /**
     * موافقة الطبيب أو السكرتير على الطلب مع تحديد الوقت
     */

    public function approveBookingWithTime(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $user = Auth::user();
        $doctor = $booking->doctor;
        $isDoctor = $user->id === $doctor->user_id;
        $isSecretary = $doctor->secretary && $user->id === $doctor->secretary->user_id;
        if (!$isDoctor && !$isSecretary) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح لك بالموافقة على هذا الحجز'], 403);
        }
        if ($booking->status !== 'pending' || $booking->is_confirmed) {
            return response()->json(['status' => 'error', 'message' => 'لا يمكن الموافقة على حجز غير معلق'], 422);
        }
        $request->validate([
            'examination_time' => 'required|date_format:H:i',
        ]);
        // تأكد أن التاريخ بدون وقت
        $dateOnly = Carbon::parse($booking->examination_date)->format('Y-m-d');
        $examinationDateTime = $dateOnly . ' ' . $request->examination_time;
        $dayName = Carbon::parse($dateOnly)->format('l');
        $workTime = $doctor->workTimes()->where('day', $dayName)
            ->where('start_time', '<=', $request->examination_time)
            ->where('end_time', '>', $request->examination_time)
            ->first();
        if (!$workTime) {
            return response()->json(['status' => 'error', 'message' => 'الوقت خارج ساعات عمل الطبيب في هذا اليوم'], 422);
        }
        $exists = $doctor->bookings()->where('examination_date', $examinationDateTime)
            ->where('status', 'confirmed')->exists();
        if ($exists) {
            return response()->json(['status' => 'error', 'message' => 'يوجد حجز مؤكد في هذا الوقت'], 422);
        }
        $booking->update([
            'examination_date' => $examinationDateTime,
            'is_confirmed' => true,
            'status' => 'confirmed',
        ]);
        $booking->logAction('confirmed', $user->id);
        $clinicOrDoctor = $booking->clinic ? $booking->clinic->name : $doctor->user->name;
        $sessionTime = $examinationDateTime;
        $msg = 'تمت الموافقة على طلب الحجز الخاص بك ('.$clinicOrDoctor.')، وقت الجلسة الخاص بك سيكون ('.$sessionTime.')';
        // إشعار Notification
        $booking->patient->notifications()->create([
            'title' => 'تمت الموافقة على طلب الحجز',
            'message' => $msg,
            'type' => 'booking',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        // إشعار Email (اختياري)
        // Mail::to($booking->patient->email)->send(...)
        return response()->json([
            'status' => 'success',
            'message' => 'تمت الموافقة على الحجز وتحديد الوقت بنجاح',
            'data' => $booking->fresh()
        ]);
    }
    /**
     * رفض الطبيب أو السكرتير للطلب
     */
    public function declineBookingRequest(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $user = Auth::user();
        $doctor = $booking->doctor;
        $isDoctor = $user->id === $doctor->user_id;
        $isSecretary = $doctor->secretary && $user->id === $doctor->secretary->user_id;
        if (!$isDoctor && !$isSecretary) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح لك برفض هذا الحجز'], 403);
        }
        if ($booking->status !== 'pending' || $booking->is_confirmed) {
            return response()->json(['status' => 'error', 'message' => 'لا يمكن رفض حجز غير معلق'], 422);
        }
        $booking->update([
            'is_confirmed' => false,
            'status' => 'canceled',
        ]);
        $booking->logAction('canceled', $user->id);
        $clinicOrDoctor = $booking->clinic ? $booking->clinic->name : $doctor->user->name;
        $msg = 'تم رفض طلب الحجز الخاص بك على ('.$clinicOrDoctor.')';
        // إشعار Notification
        $booking->patient->notifications()->create([
            'title' => 'تم رفض طلب الحجز',
            'message' => $msg,
            'type' => 'booking',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        // إشعار Email (اختياري)
        // Mail::to($booking->patient->email)->send(...)
        return response()->json([
            'status' => 'success',
            'message' => 'تم رفض الحجز بنجاح',
            'data' => $booking->fresh()
        ]);
    }

    /**
     * عرض إشعارات الحجوزات المعلقة للطبيب أو السكرتير
     */

    public function pendingBookingNotifications(Request $request)
    {
        $user = Auth::user();
        if ($user->role === 'doctor') {
            $doctor = $user->doctor;
            if (!$doctor) {
                return response()->json(['status' => 'error', 'message' => 'لا يوجد ملف طبيب مرتبط بهذا المستخدم'], 404);
            }
            $pendingBookings = $doctor->bookings()
                ->where('status', 'pending')
                ->where('is_confirmed', false)
                ->orderBy('booking_date', 'asc')
                ->get();
        } elseif ($user->role === 'secretary') {
            $secretary = $user->secretary;
            if (!$secretary || !$secretary->doctor) {
                return response()->json(['status' => 'error', 'message' => 'لا يوجد طبيب مرتبط بهذا السكرتير'], 404);
            }
            $pendingBookings = $secretary->doctor->bookings()
                ->where('status', 'pending')
                ->where('is_confirmed', false)
                ->orderBy('booking_date', 'asc')
                ->get();
        } else {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح لك بعرض هذه الإشعارات'], 403);
        }
        $result = $pendingBookings->map(function($booking) {
            return [
                'booking_id' => $booking->id,
                'patient_name' => $booking->patient_name,
                'booking_date' => $booking->booking_date->format('Y-m-d H:i:s'),
                'examination_date' => optional($booking->examination_date)->format('Y-m-d'), // إضافة تاريخ الفحص
                'patient_phone' => optional($booking->patient)->phone,
                'patient_email' => optional($booking->patient)->email,
                'depositor_name' => $booking->payment_type === 'remote' ? $booking->depositor_name : null,
                'bank_account_number' => $booking->payment_type === 'remote' ? $booking->bank_account_number : null,
            ];
        });
        return response()->json([
            'status' => 'success',
            'pending_bookings' => $result
        ]);
    }
    /**
     * Send booking notification
     */
    private function sendBookingNotification(Booking $booking, string $type)
    {
        $notifications = [];

        switch ($type) {
            case 'new_booking':
                $notifications[] = [
                    'user_id' => $booking->doctor->user_id,
                    'title' => 'حجز جديد',
                    'message' => "حجز جديد من المريض {$booking->patient->name}",
                    'type' => 'system',
                ];
                
                if ($booking->doctor->secretary) {
                    $notifications[] = [
                        'user_id' => $booking->doctor->secretary->user_id,
                        'title' => 'حجز جديد',
                        'message' => "حجز جديد من المريض {$booking->patient->name}",
                        'type' => 'system',
                    ];
                }
                break;

            case 'booking_confirmed':
                $notifications[] = [
                    'user_id' => $booking->patient_id,
                    'title' => 'تأكيد الحجز',
                    'message' => 'تم تأكيد حجزك بنجاح',
                    'type' => 'system',
                ];
                break;

            case 'booking_canceled':
                $notifications[] = [
                    'user_id' => $booking->patient_id,
                    'title' => 'إلغاء الحجز',
                    'message' => 'تم إلغاء حجزك',
                    'type' => 'system',
                ];
                break;

            case 'treatment_completed':
                $notifications[] = [
                    'user_id' => $booking->patient_id,
                    'title' => 'اكتمال العلاج',
                    'message' => 'تم اكتمال العلاج. يرجى تقييم الطبيب',
                    'type' => 'system',
                ];
                break;
        }

        foreach ($notifications as $notificationData) {
            Notification::create($notificationData);
        }
    }

    /**
     * Send booking update notification to patient
     */
    private function sendBookingUpdateNotification(Booking $booking, $oldDate)
    {
        // إنشاء إشعار في قاعدة البيانات
        Notification::create([
            'user_id' => $booking->patient_id,
            'title' => 'تحديث الحجز',
            'message' => "تم تحديث حجزك من قبل الطبيب {$booking->doctor->user->name}",
            'type' => 'booking_update',
            'data' => json_encode([
                'booking_id' => $booking->id,
                'old_date' => $oldDate,
                'new_date' => $booking->examination_date,
                'doctor_name' => $booking->doctor->user->name,
                'clinic_name' => $booking->clinic->name,
            ])
        ]);

        // إرسال بريد إلكتروني للمريض
        try {
            Mail::send('emails.booking-updated', [
                'patient' => $booking->patient->user,
                'doctor' => $booking->doctor->user,
                'clinic' => $booking->clinic,
                'booking' => $booking,
                'oldDate' => $oldDate,
            ], function ($message) use ($booking) {
                $message->to($booking->patient->user->email)
                        ->subject('تحديث الحجز - ' . $booking->clinic->name);
            });
        } catch (\Exception $e) {
            // تسجيل الخطأ في السجلات
            Log::error('فشل في إرسال بريد تحديث الحجز: ' . $e->getMessage());
        }
    }

    /**
     * Get available future dates for editing a booking (excluding current booking from count)
     */
    public function getAvailableDatesForBookingEdit($bookingId)
    {
        $booking = Booking::with('doctor')->findOrFail($bookingId);
        $doctor = $booking->doctor;
        $daysToCheck = 30;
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
            // استثنِ الحجز الحالي من العد
            $bookedCount = $doctor->bookings()
                ->whereDate('examination_date', $date->toDateString())
                ->whereIn('status', ['pending', 'confirmed', 'treated'])
                ->where('id', '!=', $booking->id)
                ->count();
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

    /**
     * طلب تعديل يوم الحجز من قبل المريض
     */
    public function requestBookingDateChange(Request $request, $bookingId)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);
        $booking = Booking::with(['doctor', 'doctor.secretary', 'patient'])->findOrFail($bookingId);
        $doctor = $booking->doctor;
        $date = Carbon::parse($request->date)->toDateString();
        $dayName = strtolower(Carbon::parse($date)->format('l'));
        $workDays = $doctor->workTimes()->pluck('day')->map(function($d) { return strtolower($d); })->toArray();
        if (!in_array($dayName, $workDays)) {
            return response()->json(['status' => 'error', 'message' => 'الطبيب لا يعمل في هذا اليوم'], 422);
        }
        $isAbsent = $doctor->absences()->where('from_date', '<=', $date)->where('to_date', '>=', $date)->exists();
        if ($isAbsent) {
            return response()->json(['status' => 'error', 'message' => 'الطبيب في إجازة في هذا اليوم'], 422);
        }
        $bookedCount = $doctor->bookings()
            ->whereDate('examination_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'treated'])
            ->where('id', '!=', $booking->id)
            ->count();
        if ($bookedCount >= $doctor->num_patients) {
            return response()->json(['status' => 'error', 'message' => 'تم الوصول للحد الأقصى لعدد المرضى لهذا اليوم'], 422);
        }
        // تحديث الحجز: إعادة تعيين اليوم الجديد، وتعليق الحجز، وإتاحة الوقت السابق، وتفعيل فلاغ التغيير
        $oldDate = $booking->booking_date;
        $booking->update([
            'booking_date' => $date,
            'status' => 'pending',
            'is_confirmed' => false,
            'examination_date' => null,
        ]);
        $patientName = $booking->patient ? $booking->patient->name : 'مريض';
        $notificationMsg = "قام المستخدم ($patientName) بطلب تعديل الحجز من تاريخ ($oldDate) الى تاريخ ($date) يمكنكم الان الموافقة على الطلب وتحديد الوقت";
        // إشعار للطبيب
        Notification::create([
            'user_id' => $doctor->user_id,
            'title' => 'طلب تعديل يوم الحجز',
            'message' => $notificationMsg,
            'type' => 'booking_date_change_request',
        ]);
        // إشعار للسكرتير
        if ($doctor->secretary) {
            Notification::create([
                'user_id' => $doctor->secretary->user_id,
                'title' => 'طلب تعديل يوم الحجز',
                'message' => $notificationMsg,
                'type' => 'booking_date_change_request',
            ]);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'تم ارسال طلب التعديل يجب عليك الانتظار للموافقة على الطلب ولتحديد الوقت المناسب',
            'data' => [
                'booking_id' => $booking->id,
                'new_booking_date' => $date,
                'is_date_changed' => true,
            ]
        ]);
    }

    /**
     * تعديل بيانات المريض الخاصة بالحجز (بدون تعديل تاريخ الجلسة)
     */
    public function updatePatientBookingData(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        // تحقق أن المستخدم هو صاحب الحجز أو لديه صلاحية
        if ($booking->patient_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بتعديل بيانات هذا الحجز'
            ], 403);
        }
        $validated = $request->validate([
            'patient_name' => 'sometimes|string|max:255',
            'payment_type' => 'sometimes|in:local,remote',
        ]);

        $updateData = [
            'status' => 'pending',
            'is_confirmed' => false,
            'is_treated' => false,
        ];

        if ($request->has('patient_name')) {
            $updateData['patient_name'] = $request->patient_name;
        }
        if ($request->has('payment_type')) {
            $updateData['payment_type'] = $request->payment_type;
            if ($request->payment_type === 'remote') {
                if (!$request->filled('depositor_name') || !$request->filled('bank_account_number')) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'يجب إدخال اسم المودع ورقم الحساب البنكي عند اختيار الدفع عن بعد'
                    ], 422);
                }
                $updateData['depositor_name'] = $request->depositor_name;
                $updateData['bank_account_number'] = $request->bank_account_number;
            } else {
                $updateData['depositor_name'] = null;
                $updateData['bank_account_number'] = null;
            }
        }

        $booking->update($updateData);
        return response()->json([
            'status' => 'success',
            'message' => 'تم تعديل بيانات الحجز بنجاح',
            'data' => $booking->fresh()
        ]);
    }

    public function userNotifications(Request $request)
    {
        $user = Auth::user();
        $notifications = $user->notifications()->orderBy('sent_at', 'desc')->get(['id', 'title', 'message', 'type', 'status', 'sent_at', 'read_at']);
        return response()->json([
            'status' => 'success',
            'notifications' => $notifications
        ]);
    }

    // قبول طلب تغيير اليوم وتحديد الوقت
    public function approveDateChangeRequest(Request $request, $bookingId)
    {
        $request->validate([
            'examination_time' => 'required|date_format:H:i',
        ]);
        $booking = Booking::with(['doctor', 'patient'])->findOrFail($bookingId);
        $user = Auth::user();
        $doctor = $booking->doctor;
        $isDoctor = $user->id === $doctor->user_id;
        $isSecretary = $doctor->secretary && $user->id === $doctor->secretary->user_id;
        if (!$isDoctor && !$isSecretary) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح لك بالموافقة على هذا الطلب'], 403);
        }
        if ($booking->status !== 'pending' || $booking->examination_date !== null) {
            return response()->json(['status' => 'error', 'message' => 'لا يمكن الموافقة على طلب غير معلق أو تم تحديد وقته مسبقاً'], 422);
        }
        // استخراج التاريخ فقط من booking_date
        $date = \Carbon\Carbon::parse($booking->booking_date)->toDateString();
        $dayName = \Carbon\Carbon::parse($date)->format('l');
        $workTime = $doctor->workTimes()->where('day', $dayName)
            ->where('start_time', '<=', $request->examination_time)
            ->where('end_time', '>', $request->examination_time)
            ->first();
        if (!$workTime) {
            return response()->json(['status' => 'error', 'message' => 'الوقت خارج ساعات عمل الطبيب في هذا اليوم'], 422);
        }
        $exists = $doctor->bookings()
            ->where('examination_date', $date.' '.$request->examination_time)
            ->where('status', 'confirmed')->exists();
        if ($exists) {
            return response()->json(['status' => 'error', 'message' => 'يوجد حجز مؤكد في هذا الوقت'], 422);
        }
        $booking->update([
            'examination_date' => $date.' '.$request->examination_time,
            'is_confirmed' => true,
            'status' => 'confirmed',
        ]);

        // إشعار للمريض
        // تنسيق الوقت والتاريخ للرسالة
        $formattedTime = $request->examination_time;
        $formattedDate = $date;
        $msg = 'تمت الموافقة على طلب تغيير يوم الحجز الخاص بك، وقت الجلسة الجديد (' . $formattedTime . ') بتاريخ (' . $formattedDate . ')';
        $booking->patient->notifications()->create([
            'title' => 'تمت الموافقة على تغيير يوم الحجز',
            'message' => $msg,
            'type' => 'booking',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'تمت الموافقة على تغيير يوم الحجز وتحديد الوقت بنجاح',
            'data' => $booking->fresh()
        ]);
    }

    // إلغاء الحجز من قبل المريض
    public function cancelBookingByPatient(Request $request, $bookingId)
    {
        $booking = Booking::with(['doctor', 'doctor.secretary', 'patient'])->findOrFail($bookingId);
        // تحقق أن المستخدم هو صاحب الحجز
        if ($booking->patient_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بإلغاء هذا الحجز'
            ], 403);
        }
        $doctor = $booking->doctor;
        $patientName = $booking->patient ? $booking->patient->name : 'مريض';
        $date = $booking->examination_date ? \Carbon\Carbon::parse($booking->examination_date)->format('Y-m-d') : ($booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') : '---');
        $time = $booking->examination_date ? \Carbon\Carbon::parse($booking->examination_date)->format('H:i') : ($booking->examination_time ?? '---');
        $patientDisplayName = $booking->patient_name ?? $patientName;
        $msg = "قام ($patientDisplayName) بالغاء الحجز الخاص به والذي كان في تاريخ ($date) والوقت ($time)";
        // إشعار للطبيب
        Notification::create([
            'user_id' => $doctor->user_id,
            'title' => 'إلغاء حجز من المريض',
            'message' => $msg,
            'type' => 'booking_canceled_by_patient',
            'status' => 'unread',
            'sent_at' => now(),
        ]);
        // إشعار للسكرتير
        if ($doctor->secretary) {
            Notification::create([
                'user_id' => $doctor->secretary->user_id,
                'title' => 'إلغاء حجز من المريض',
                'message' => $msg,
                'type' => 'booking_canceled_by_patient',
                'status' => 'unread',
                'sent_at' => now(),
            ]);
        }
        $booking->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'تم إلغاء الحجز بنجاح'
        ]);
    }

    // عرض الإشعارات للطبيب أو السكرتير
    public function doctorSecretaryNotifications(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['doctor', 'secretary'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بعرض هذه الإشعارات'
            ], 403);
        }
        $notifications = $user->notifications()->orderBy('sent_at', 'desc')->get(['id', 'title', 'message', 'type', 'status', 'sent_at', 'read_at']);
        return response()->json([
            'status' => 'success',
            'notifications' => $notifications
        ]);
    }

    // حذف حجز من قبل الطبيب أو السكرتير مع إشعار المريض
    public function cancelBookingByDoctorOrSecretary(Request $request, $bookingId)
    {
        $booking = Booking::with(['doctor', 'doctor.secretary', 'patient'])->withTrashed()->findOrFail($bookingId);
        $user = Auth::user();
        $doctor = $booking->doctor;
        $isDoctor = $user->id === $doctor->user_id;
        $isSecretary = $doctor->secretary && $user->id === $doctor->secretary->user_id;
        if (!$isDoctor && !$isSecretary) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بحذف هذا الحجز'
            ], 403);
        }
        $patient = $booking->patient;
        $patientDisplayName = $booking->patient_name ?? ($patient ? $patient->name : 'مريض');
        $date = $booking->examination_date ? \Carbon\Carbon::parse($booking->examination_date)->format('Y-m-d') : ($booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') : '---');
        $time = $booking->examination_date ? \Carbon\Carbon::parse($booking->examination_date)->format('H:i') : ($booking->examination_time ?? '---');
        $msg = "تم إلغاء حجزك من قبل الطبيب/السكرتير، والذي كان في تاريخ ($date) والوقت ($time)";
        // إشعار للمريض
        if ($patient) {
            $patient->notifications()->create([
                'title' => 'تم إلغاء الحجز',
                'message' => $msg,
                'type' => 'booking_canceled_by_doctor_or_secretary',
                'status' => 'unread',
                'sent_at' => now(),
            ]);
        }
        // سجل عملية الإلغاء باسم المستخدم الحالي
        $booking->logAction('canceled', $user->id);
        $booking->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف الحجز بنجاح'
        ]);
    }
}

