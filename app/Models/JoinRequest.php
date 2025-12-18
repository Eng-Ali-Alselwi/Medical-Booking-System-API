<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'clinic_name',
        'clinic_phone',
        'clinic_address',
        'bank_account',
        'status',
        'reviewed_at',
    ];

    // علاقة المستخدم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // علاقة القسم
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function scopeNotApproved($query)
    {
        return $query->where('status', '!=', 'approved');
    }
}