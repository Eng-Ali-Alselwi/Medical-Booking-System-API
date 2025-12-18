<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WorkTime extends Model
{
    use HasFactory;
    protected $fillable = [
        'entity_type',
        'entity_id',
        'day',
        'start_time',
        'end_time',
        'note',
        'status',
    ];

    // علاقة ديناميكية مع doctor أو clinic
    public function entity()
    {
        return $this->morphTo(null, 'entity_type', 'entity_id');
    }

    // Accessor لليوم بالعربية (لا حاجة للتحويل لأن التخزين بالعربية)
    public function getDayNameAttribute()
    {
        return $this->day;
    }

    // Accessor لتنسيق وقت البداية
    public function getStartTimeAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    // Accessor لتنسيق وقت النهاية
    public function getEndTimeAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    // دالة لفحص التداخل الزمني لنفس الكيان ونفس اليوم
    public static function hasOverlap($entityType, $entityId, $day, $start, $end, $ignoreId = null)
    {
        $query = self::where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->where('day', $day)
            ->where(function($q) use ($start, $end) {
                $q->whereBetween('start_time', [$start, $end])
                  ->orWhereBetween('end_time', [$start, $end])
                  ->orWhere(function($q2) use ($start, $end) {
                      $q2->where('start_time', '<', $start)
                         ->where('end_time', '>', $end);
                  });
            });
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        return $query->exists();
    }
}
