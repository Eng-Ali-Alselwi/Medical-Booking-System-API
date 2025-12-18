<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\WorkTime;

class WorkTimeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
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

    /**
     * Custom validation for overlapping work times.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $entityType = $this->input('entity_type');
            $entityId = $this->input('entity_id');
            $day = $this->input('day');
            $start = $this->input('start_time');
            $end = $this->input('end_time');
            $ignoreId = $this->route('work_time')?->id ?? null;
            if (WorkTime::hasOverlap($entityType, $entityId, $day, $start, $end, $ignoreId)) {
                $validator->errors()->add('start_time', 'يوجد تداخل في الفترات الزمنية لهذا اليوم ولنفس الكيان.');
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'entity_type.required' => 'نوع الكيان (دكتور أو عيادة) مطلوب.',
            'entity_type.in' => 'نوع الكيان يجب أن يكون doctor أو clinic فقط.',
            'entity_id.required' => 'معرف الكيان مطلوب.',
            'entity_id.integer' => 'معرف الكيان يجب أن يكون رقمًا صحيحًا.',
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