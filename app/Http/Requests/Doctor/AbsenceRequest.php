<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class AbsenceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled in the controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after_or_equal:from_date',
            'from_time' => 'nullable|date_format:H:i',
            'to_time' => 'nullable|date_format:H:i|after:from_time',
            'reason' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'from_date.required' => 'The from date field is required.',
            'from_date.date' => 'The from date must be a valid date.',
            'from_date.after_or_equal' => 'The from date must be today or a future date.',
            'to_date.required' => 'The to date field is required.',
            'to_date.date' => 'The to date must be a valid date.',
            'to_date.after_or_equal' => 'The to date must be equal to or after the from date.',
            'from_time.date_format' => 'The from time must be in HH:MM format.',
            'to_time.date_format' => 'The to time must be in HH:MM format.',
            'to_time.after' => 'The to time must be after the from time.',
            'reason.max' => 'The reason may not be greater than 1000 characters.',
        ];
    }
} 