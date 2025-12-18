<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class BookingByDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'payment_type' => 'required|in:local,remote',
            'depositor_name' => 'required_if:payment_type,remote|nullable|string|max:255',
            'bank_account_number' => 'required_if:payment_type,remote|nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_name.required' => 'اسم المريض مطلوب',
            'date.required' => 'تاريخ الحجز مطلوب',
            'date.date_format' => 'صيغة التاريخ يجب أن تكون YYYY-MM-DD',
            'date.after_or_equal' => 'لا يمكن الحجز في تاريخ سابق',
            'payment_type.required' => 'نوع الدفع مطلوب',
            'payment_type.in' => 'نوع الدفع يجب أن يكون محلي أو عن بعد',
            'depositor_name.required_if' => 'اسم المودع مطلوب للدفع عن بعد',
            'bank_account_number.required_if' => 'رقم الحساب البنكي مطلوب للدفع عن بعد',
        ];
    }
} 