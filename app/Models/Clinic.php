<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clinic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'department_id',
        'name',
        'address',
        'phone',
        'logo',
        'bank_account',
        'description',
    ];

    /**
     * Get the doctor that owns this clinic.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class)->withTrashed();
    }

    /**
     * Get the department this clinic belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
