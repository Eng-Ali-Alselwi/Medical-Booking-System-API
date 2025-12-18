<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
    ];

    /**
     * Get doctors in this department
     */
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Get clinics in this department
     */
    public function clinics()
    {
        return $this->hasMany(Clinic::class);
    }

    /**
     * Get join requests for this department
     */
    public function joinRequests()
    {
        return $this->hasMany(JoinRequest::class);
    }

    /**
     * Get doctors count
     */
    public function getDoctorsCountAttribute(): int
    {
        return $this->doctors()->count();
    }

    /**
     * Get clinics count
     */
    public function getClinicsCountAttribute(): int
    {
        return $this->clinics()->count();
    }
}

