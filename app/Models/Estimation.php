<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estimation extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'booking_id',
        'value',
        'comment',
    ];

    /**
     * الطبيب الذي تم تقييمه
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * المريض الذي أعطى التقييم (مستخدم بنوع "patient")
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * الحجز المرتبط بالتقييم
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
