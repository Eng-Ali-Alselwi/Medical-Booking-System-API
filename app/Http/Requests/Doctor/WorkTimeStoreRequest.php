<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\WorkTime;

class WorkTimeStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'day' => 'required|in:السبت,الأحد,الاثنين,الثلاثاء,الأربعاء,الخميس,الجمعة',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'note' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'day.required' => 'حقل اليوم مطلوب.',
            'day.in' => 'اليوم يجب أن يكون أحد أيام الأسبوع بالعربية.',
            'start_time.required' => 'حقل وقت البداية مطلوب.',
            'start_time.date_format' => 'صيغة وقت البداية يجب أن تكون على الشكل HH:MM.',
            'end_time.required' => 'حقل وقت النهاية مطلوب.',
            'end_time.date_format' => 'صيغة وقت النهاية يجب أن تكون على الشكل HH:MM.',
            'end_time.after' => 'وقت النهاية يجب أن يكون بعد وقت البداية.',
            'note.string' => 'الملاحظات يجب أن تكون نصية.',
            'status.in' => 'حالة الفترة يجب أن تكون نشطة أو غير نشطة.',
        ];
    }
} 