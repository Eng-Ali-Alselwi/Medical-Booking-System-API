<?php

namespace App\Http\Controllers\Secretary;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SecretaryController extends Controller
{
    /**
     * Secretary dashboard data.
     */
    public function dashboard()
    {
        $secretary = Auth::user()->secretary;

        if (!$secretary) {
            return response()->json(["message" => "لم يتم العثور على ملف السكرتير"], 404);
        }

        $doctor = $secretary->doctor;

        if (!$doctor) {
            return response()->json(["message" => "لم يتم العثور على الطبيب المرتبط"], 404);
        }

        $totalBookings = $doctor->bookings()->count();
        $pendingBookings = $doctor->bookings()->where("is_confirmed", false)->whereNull("canceled_by_doctor")->count();
        $confirmedBookings = $doctor->bookings()->where("is_confirmed", true)->where("is_treated", false)->whereNull("canceled_by_doctor")->count();
        $treatedBookings = $doctor->bookings()->where("is_treated", true)->count();
        $canceledBookings = $doctor->bookings()->whereNotNull("canceled_by_doctor")->count();

        return response()->json([
            "status" => "success",
            "data" => [
                "secretary" => $secretary,
                "doctor" => $doctor->load(["user", "department", "clinic"]),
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
     * Get secretary's assigned doctor's bookings.
     */
    public function secretaryBookings(Request $request)
    {
        $secretary = Auth::user()->secretary;

        if (!$secretary) {
            return response()->json(["message" => "لم يتم العثور على ملف السكرتير"], 404);
        }

        $doctor = $secretary->doctor;

        if (!$doctor) {
            return response()->json(["message" => "لم يتم العثور على الطبيب المرتبط"], 404);
        }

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
     * Confirm booking payment by secretary
     */
    public function confirmPayment($id)
    {
        $booking = Booking::findOrFail($id);
        $this->authorize('update', $booking);

        // تحقق من أن الحجز يخص الطبيب المرتبط بالسكرتير
        $secretary = Auth::user()->secretary;
        if (!$secretary || !$booking->doctor || $booking->doctor->secretary->id !== $secretary->id) {
            // تسجيل محاولة غير مصرح بها
            $booking->logAction('unauthorized_confirm', Auth::id(), 'Secretary tried to confirm booking not assigned to their doctor');
            return response()->json([
                'status' => 'error',
                'message' => 'ليس لديك صلاحية لتأكيد هذا الحجز'
            ], 403);
        }

        if ($booking->is_confirmed) {
            return response()->json([
                'status' => 'error',
                'message' => 'الحجز مؤكد مسبقاً'
            ], 422);
        }

        $booking->confirm(Auth::id());
        // إرسال إشعار
        // يمكن استدعاء Notification هنا إذا لزم الأمر
        return response()->json([
            'status' => 'success',
            'message' => 'تم تأكيد الدفع بنجاح'
        ]);
    }

    /**
     * Mark booking as treated by secretary
     */
    public function markAsTreated($id)
    {
        $booking = Booking::findOrFail($id);
        $this->authorize('update', $booking);

        $secretary = Auth::user()->secretary;
        if (!$secretary || !$booking->doctor || $booking->doctor->secretary->id !== $secretary->id) {
            $booking->logAction('unauthorized_treat', Auth::id(), 'Secretary tried to treat booking not assigned to their doctor');
            return response()->json([
                'status' => 'error',
                'message' => 'ليس لديك صلاحية لتعديل هذا الحجز'
            ], 403);
        }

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
        // إرسال إشعار
        return response()->json([
            'status' => 'success',
            'message' => 'تم وضع علامة اكتمال العلاج بنجاح'
        ]);
    }

    /**
     * Cancel booking by secretary
     */
    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        $this->authorize('delete', $booking);

        $secretary = Auth::user()->secretary;
        if (!$secretary || !$booking->doctor || $booking->doctor->secretary->id !== $secretary->id) {
            $booking->logAction('unauthorized_cancel', Auth::id(), 'Secretary tried to cancel booking not assigned to their doctor');
            return response()->json([
                'status' => 'error',
                'message' => 'ليس لديك صلاحية لإلغاء هذا الحجز'
            ], 403);
        }

        if ($booking->is_treated || $booking->canceled_by_doctor) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا يمكن إلغاء هذا الحجز'
            ], 422);
        }

        $booking->cancel(Auth::id());
        // إرسال إشعار
        return response()->json([
            'status' => 'success',
            'message' => 'تم إلغاء الحجز بنجاح'
        ]);
    }
}

