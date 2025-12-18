<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpdateSecretaryCredentialsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isDoctor();
    }

    public function rules(): array
    {
        $doctor = auth()->user()->doctor;
        $secretary = $doctor ? $doctor->secretary : null;
        $userId = $secretary && $secretary->user ? $secretary->user->id : null;
        return [
            'email' => 'sometimes|required|email|unique:users,email' . ($userId ? (',' . $userId) : ''),
            'password' => 'sometimes|required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'message' => 'خطأ في التحقق من البيانات',
            'errors' => $validator->errors(),
        ], 422);
        throw new ValidationException($validator, $response);
    }
} 