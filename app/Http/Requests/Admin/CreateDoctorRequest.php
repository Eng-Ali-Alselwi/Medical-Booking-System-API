<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class CreateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        // يسمح فقط للأدمن
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'department_id' => 'required|exists:departments,id',
            'years_experience' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',

            // بيانات العيادة
            'clinic_name' => 'required|string|max:255',
            'clinic_address' => 'required|string|max:255',
            'clinic_phone' => 'required|string|max:20',
            'clinic_bank_account' => 'required|string|max:50',
            'clinic_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'clinic_description' => 'nullable',
        ] ;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الطبيب مطلوب',
            'email.required' => 'البريد الإلكتروني للطبيب مطلوب',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'phone.required' => 'رقم الهاتف للطبيب مطلوب',
            'password.required' => 'كلمة المرور للطبيب مطلوبة',
            'department_id.required' => 'القسم الطبي مطلوب',
            'department_id.exists' => 'القسم غير موجود',
            'years_experience.required' => 'سنوات الخبرة مطلوبة',
            'amount.required' => 'قيمة الكشف مطلوبة',
            'clinic_name.required' => 'اسم العيادة مطلوب',
            'clinic_address.required' => 'عنوان العيادة مطلوب',
            'clinic_phone.required' => 'هاتف العيادة مطلوب',
            'clinic_bank_account.required' => 'رقم حساب العيادة مطلوب',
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