<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class JoinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && !auth()->user()->isDoctor();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'department_id' => 'required|exists:departments,id',
            'clinic_name' => 'required|string|max:255',
            'clinic_phone' => 'required|string|max:20',
            'clinic_address' => 'required|string|max:1000',
            'bank_account' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'department_id.required' => 'يجب اختيار القسم الطبي',
            'department_id.exists' => 'القسم الطبي المحدد غير موجود',
            'clinic_name.required' => 'اسم العيادة مطلوب',
            'clinic_name.max' => 'اسم العيادة يجب أن يكون أقل من 255 حرف',
            'clinic_phone.required' => 'رقم هاتف العيادة مطلوب',
            'clinic_phone.max' => 'رقم هاتف العيادة يجب أن يكون أقل من 20 رقم',
            'clinic_address.required' => 'عنوان العيادة مطلوب',
            'clinic_address.max' => 'عنوان العيادة يجب أن يكون أقل من 1000 حرف',
            'bank_account.max' => 'رقم الحساب البنكي يجب أن يكون أقل من 255 حرف',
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

