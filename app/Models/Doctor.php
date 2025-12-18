<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'years_experience',
        'description',
        'amount',
        'num_patients',
        'image',
        'department_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user that owns the doctor profile
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the department this doctor belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the clinic owned by this doctor
     */
    public function clinic()
    {
        return $this->hasOne(Clinic::class)->withTrashed();
    }

    /**
     * Get the secretary assigned to this doctor
     */
    public function secretary()
    {
        return $this->hasOne(Secretary::class)->withTrashed();
    }

    /**
     * Get bookings for this doctor
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get work times for this doctor
     */
    public function workTimes()
    {
        return $this->hasMany(WorkTime::class, 'entity_id')->where('entity_type', 'doctor');
    }

    /**
     * Get absences for this doctor
     */
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    /**
     * Get ratings received by this doctor
     */
    public function ratings()
    {
        return $this->hasMany(Estimation::class);
    }

    /**
     * Get average rating for this doctor
     */
    public function getAverageRatingAttribute(): float
    {
        return $this->ratings()->avg('value') ?? 0;
    }

    /**
     * Get total ratings count
     */
    public function getTotalRatingsAttribute(): int
    {
        return $this->ratings()->count();
    }

    /**
     * Get confirmed bookings count
     */
    public function getConfirmedBookingsCountAttribute(): int
    {
        return $this->bookings()->where('is_confirmed', true)->count();
    }

    /**
     * Get treated bookings count
     */
    public function getTreatedBookingsCountAttribute(): int
    {
        return $this->bookings()->where('is_treated', true)->count();
    }

    /**
     * Get pending bookings count
     */
    public function getPendingBookingsCountAttribute(): int
    {
        return $this->bookings()->where('is_confirmed', false)->count();
    }

    /**
     * Update patient count
     */
    public function updatePatientCount(): void
    {
        $this->update([
            'num_patients' => $this->bookings()->where('is_treated', true)->distinct('patient_id')->count()
        ]);
    }

    /**
     * Check if doctor is available at given time
     */
    public function isAvailableAt(\DateTime $dateTime): bool
    {
        $dayName = $dateTime->format('l');
        $time = $dateTime->format('H:i:s');
        $date = $dateTime->format('Y-m-d');

        // Check work times
        $workTime = $this->workTimes()
            ->where('day', $dayName)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>=', $time)
            ->exists();

        if (!$workTime) {
            return false;
        }

        // Check absences
        $absence = $this->absences()
            ->where('from_date', '<=', $date)
            ->where('to_date', '>=', $date)
            ->where(function ($query) use ($time) {
                $query->whereNull('from_time')
                    ->orWhere(function ($q) use ($time) {
                        $q->where('from_time', '<=', $time)
                          ->where('to_time', '>=', $time);
                    });
            })
            ->exists();

        return !$absence;
    }
}

