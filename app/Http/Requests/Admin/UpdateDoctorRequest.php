<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $doctorId = $this->route('doctor');
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $doctorId,
            'phone' => 'sometimes|required|string|max:20',
            'password' => 'sometimes|required|string|min:8|confirmed',
            'department_id' => 'sometimes|required|exists:departments,id',
            'years_experience' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
            'amount' => 'sometimes|required|numeric|min:0',
            'clinic_name' => 'sometimes|required|string|max:255',
            'clinic_address' => 'sometimes|required|string|max:255',
            'clinic_phone' => 'sometimes|required|string|max:20',
            'clinic_bank_account' => 'sometimes|required|string|max:50',
            'clinic_description' => 'nullable|string',
            'clinic_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم الطبيب مطلوب',
            'name.string' => 'اسم الطبيب يجب أن يكون نص',
            'name.max' => 'اسم الطبيب لا يمكن أن يتجاوز 255 حرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.string' => 'رقم الهاتف يجب أن يكون نص',
            'phone.max' => 'رقم الهاتف لا يمكن أن يتجاوز 20 حرف',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'كلمة المرور يجب أن تكون نص',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            'department_id.required' => 'القسم مطلوب',
            'department_id.exists' => 'القسم غير موجود',
            'years_experience.required' => 'سنوات الخبرة مطلوبة',
            'years_experience.integer' => 'سنوات الخبرة يجب أن تكون رقم صحيح',
            'years_experience.min' => 'سنوات الخبرة لا يمكن أن تكون سالبة',
            'description.string' => 'الوصف يجب أن يكون نص',
            'amount.required' => 'المبلغ مطلوب',
            'amount.numeric' => 'المبلغ يجب أن يكون رقم',
            'amount.min' => 'المبلغ لا يمكن أن يكون سالب',
            'clinic_name.required' => 'اسم العيادة مطلوب',
            'clinic_name.string' => 'اسم العيادة يجب أن يكون نص',
            'clinic_name.max' => 'اسم العيادة لا يمكن أن يتجاوز 255 حرف',
            'clinic_address.required' => 'عنوان العيادة مطلوب',
            'clinic_address.string' => 'عنوان العيادة يجب أن يكون نص',
            'clinic_address.max' => 'عنوان العيادة لا يمكن أن يتجاوز 255 حرف',
            'clinic_phone.required' => 'هاتف العيادة مطلوب',
            'clinic_phone.string' => 'هاتف العيادة يجب أن يكون نص',
            'clinic_phone.max' => 'هاتف العيادة لا يمكن أن يتجاوز 20 حرف',
            'clinic_bank_account.required' => 'الحساب البنكي للعيادة مطلوب',
            'clinic_bank_account.string' => 'الحساب البنكي للعيادة يجب أن يكون نص',
            'clinic_bank_account.max' => 'الحساب البنكي للعيادة لا يمكن أن يتجاوز 50 حرف',
            'clinic_description.string' => 'وصف العيادة يجب أن يكون نص',
            'clinic_logo.image' => 'شعار العيادة يجب أن يكون صورة',
            'clinic_logo.mimes' => 'شعار العيادة يجب أن يكون من نوع: jpeg, png, jpg, gif, svg',
            'clinic_logo.max' => 'حجم شعار العيادة لا يمكن أن يتجاوز 2 ميجابايت',
            'image.image' => 'صورة الطبيب يجب أن تكون صورة',
            'image.mimes' => 'صورة الطبيب يجب أن تكون من نوع: jpeg, png, jpg, gif, svg',
            'image.max' => 'حجم صورة الطبيب لا يمكن أن يتجاوز 2 ميجابايت',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors()
            ], 422)
        );
    }
} 