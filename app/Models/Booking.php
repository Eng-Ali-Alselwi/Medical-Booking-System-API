<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'clinic_id',
        'booking_date',
        'examination_date',
        'payment_date',
        'payment_type',
        'is_confirmed',
        'is_treated',
        'canceled_by_doctor',
        'depositor_name',
        'bank_account_number',
        'retriever_name',
        'retriever_account',
        'status',
        'patient_name',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'examination_date' => 'datetime',
        'payment_date' => 'datetime',
        'canceled_by_doctor' => 'datetime',
        'is_confirmed' => 'boolean',
        'is_treated' => 'boolean',
    ];

    /**
     * Get the doctor for this booking
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the patient for this booking
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the clinic for this booking
     */
    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    /**
     * Get the rating for this booking
     */
    public function rating()
    {
        return $this->hasOne(Estimation::class);
    }

    /**
     * Get booking logs
     */
    public function logs()
    {
        return $this->hasMany(BookingLog::class);
    }

    /**
     * Get booking status
     */
    public function getStatusAttribute(): string
    {
        if ($this->canceled_by_doctor) {
            return 'canceled';
        }
        
        if ($this->is_treated) {
            return 'treated';
        }
        
        if ($this->is_confirmed) {
            return 'confirmed';
        }
        
        return 'pending';
    }

    /**
     * Get status in Arabic
     */
    public function getStatusArabicAttribute(): string
    {
        return match($this->status) {
            'pending' => 'في الانتظار',
            'confirmed' => 'مؤكد',
            'treated' => 'تم العلاج',
            'canceled' => 'ملغي',
            default => 'غير محدد'
        };
    }

    /**
     * هل الحجز معلق؟
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }
    /**
     * هل الحجز مؤكد؟
     */
    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }
    /**
     * هل الحجز مرفوض؟
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if booking can be canceled
     */
    public function canBeCanceled(): bool
    {
        return !$this->is_treated && !$this->canceled_by_doctor;
    }

    /**
     * Check if booking can be confirmed
     */
    public function canBeConfirmed(): bool
    {
        return !$this->is_confirmed && !$this->is_treated && !$this->canceled_by_doctor;
    }

    /**
     * Check if booking can be marked as treated
     */
    public function canBeMarkedAsTreated(): bool
    {
        return $this->is_confirmed && !$this->is_treated && !$this->canceled_by_doctor;
    }

    /**
     * Log booking action
     */
    public function logAction(string $action, int $userId, ?string $notes = null): void
    {
        $this->logs()->create([
            'user_id' => $userId,
            'action' => $action,
            'notes' => $notes,
            'created_at' => now(),
        ]);
    }

    /**
     * Confirm booking
     */
    public function confirm(int $userId): void
    {
        $this->update([
            'is_confirmed' => true,
            'payment_date' => now(),
        ]);
        
        $this->logAction('confirmed', $userId);
    }

    /**
     * Mark as treated
     */
    public function markAsTreated(int $userId): void
    {
        $this->update(['is_treated' => true]);
        $this->logAction('treated', $userId);
        
        // Update doctor's patient count
        $this->doctor->updatePatientCount();
    }

    /**
     * Cancel booking
     */
    public function cancel(int $userId, ?string $reason = null): void
    {
        $this->update(['canceled_by_doctor' => now()]);
        $this->logAction('canceled', $userId, $reason);
    }
}

