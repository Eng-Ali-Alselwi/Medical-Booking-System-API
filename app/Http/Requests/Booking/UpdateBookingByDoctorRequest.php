<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingByDoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'doctor';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'examination_date' => 'sometimes|required|date|after:now',
            'notes' => 'nullable|string|max:1000',
            'status' => 'sometimes|required|in:pending,confirmed,canceled',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'examination_date.required' => 'تاريخ الفحص مطلوب',
            'examination_date.date' => 'تاريخ الفحص غير صحيح',
            'examination_date.after' => 'تاريخ الفحص يجب أن يكون في المستقبل',
            'notes.string' => 'الملاحظات يجب أن تكون نص',
            'notes.max' => 'الملاحظات يجب أن تكون أقل من 1000 حرف',
            'status.required' => 'حالة الحجز مطلوبة',
            'status.in' => 'حالة الحجز يجب أن تكون: في الانتظار، مؤكد، أو ملغي',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $response = response()->json([
            'message' => 'خطأ في التحقق من البيانات',
            'errors' => $validator->errors(),
        ], 422);
        throw new \Illuminate\Validation\ValidationException($validator, $response);
    }
} 