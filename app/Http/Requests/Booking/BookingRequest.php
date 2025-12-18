<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'doctor_id' => 'required|exists:doctors,id',
            'clinic_id' => 'required|exists:clinics,id',
            'examination_date' => 'required|date_format:Y-m-d|after:now',
            'payment_type' => 'required|in:local,remote',
            'depositor_name' => 'required_if:payment_type,remote|string|max:255',
            'bank_account_number' => 'required_if:payment_type,remote|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'doctor_id.required' => 'يجب اختيار الطبيب',
            'doctor_id.exists' => 'الطبيب المحدد غير موجود',
            'clinic_id.required' => 'يجب اختيار العيادة',
            'clinic_id.exists' => 'العيادة المحددة غير موجودة',
            'examination_date.required' => 'تاريخ الفحص مطلوب',
            'examination_date.date' => 'تاريخ الفحص غير صحيح',
            'examination_date.after' => 'تاريخ الفحص يجب أن يكون في المستقبل',
            'examination_date.date_format' => 'يجب اختيار يوم فقط (YYYY-MM-DD) بدون وقت',
            'payment_type.required' => 'نوع الدفع مطلوب',
            'payment_type.in' => 'نوع الدفع يجب أن يكون محلي أو عن بعد',
            'depositor_name.required_if' => 'اسم المودع مطلوب للدفع عن بعد',
            'depositor_name.max' => 'اسم المودع يجب أن يكون أقل من 255 حرف',
            'bank_account_number.required_if' => 'رقم الحساب البنكي مطلوب للدفع عن بعد',
            'bank_account_number.max' => 'رقم الحساب البنكي يجب أن يكون أقل من 255 حرف',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $response = response()->json([
            'message' => 'Validation Error',
            'errors' => $validator->errors(),
        ], 422);
        throw new \Illuminate\Validation\ValidationException($validator, $response);
    }
}

