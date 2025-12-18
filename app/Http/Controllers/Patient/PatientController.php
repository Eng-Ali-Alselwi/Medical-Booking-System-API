<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Http\Resources\NotificationResource;
use App\Models\Booking;
use App\Models\Estimation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    /**
     * Patient dashboard data.
     */
    public function dashboard()
    {
        $user = Auth::user();

        $totalBookings = $user->patientBookings()->count();
        $pendingBookings = $user->patientBookings()->where("is_confirmed", false)->whereNull("canceled_by_doctor")->count();
        $confirmedBookings = $user->patientBookings()->where("is_confirmed", true)->where("is_treated", false)->whereNull("canceled_by_doctor")->count();
        $treatedBookings = $user->patientBookings()->where("is_treated", true)->count();
        $canceledBookings = $user->patientBookings()->whereNotNull("canceled_by_doctor")->count();
        $unreadNotifications = $user->notifications()->where("status", "unread")->count();

        return response()->json([
            "status" => "success",
            "data" => [
                "user" => $user,
                "stats" => [
                    "total_bookings" => $totalBookings,
                    "pending_bookings" => $pendingBookings,
                    "confirmed_bookings" => $confirmedBookings,
                    "treated_bookings" => $treatedBookings,
                    "canceled_bookings" => $canceledBookings,
                    "unread_notifications" => $unreadNotifications,
                ],
            ],
        ]);
    }

    /**
     * Rate a booking.
     */
    public function rateBooking(Request $request, Booking $booking)
    {
        $this->authorize("rate", $booking);

        $request->validate([
            "value" => "required|integer|min:1|max:5",
            "comment" => "nullable|string|max:1000",
        ]);

        if (!$booking->is_treated) {
            return response()->json([
                "status" => "error",
                "message" => "لا يمكن تقييم حجز لم يتم علاجه بعد",
            ], 422);
        }

        if ($booking->rating) {
            return response()->json([
                "status" => "error",
                "message" => "تم تقييم هذا الحجز مسبقاً",
            ], 422);
        }

        $estimation = Estimation::create([
            "booking_id" => $booking->id,
            "doctor_id" => $booking->doctor_id,
            "patient_id" => Auth::id(),
            "value" => $request->value,
            "comment" => $request->comment,
        ]);

        return response()->json([
            "status" => "success",
            "message" => "تم التقييم بنجاح",
            "data" => $estimation,
        ]);
    }

    /**
     * Get patient notifications.
     */
    public function notifications(Request $request)
    {
        $notifications = Auth::user()->notifications()->orderBy("created_at", "desc")->paginate(10);

        return NotificationResource::collection($notifications);
    }

    /**
     * Mark notification as read.
     */
    public function markNotificationAsRead(Request $request, \App\Models\Notification $notification)
    {
        $this->authorize("update", $notification);

        $notification->update(["status" => "read", "read_at" => now()]);

        return response()->json([
            "status" => "success",
            "message" => "تم وضع علامة مقروءة للإشعار",
        ]);
    }
public function myBookings(Request $request)
    {
        $bookings = Auth::user()->patientBookings()->with(['doctor', 'clinic'])->orderBy('created_at', 'desc')->get();

        $data = $bookings->map(function ($booking) {
            $arr = $booking->toArray();
            $arr['is_treated'] = (bool) $booking->is_treated;
            return $arr;
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }


}

