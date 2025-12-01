<?php


namespace App\Http\Requests;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // أو يمكن تخصيصه حسب صلاحيات المستخدم
    }

    public function rules(): array
    {
        return [
            'user_name' => 'required|string|unique:users,user_name',
            'password' => 'required|string|min:6',
            'job_id' => 'required|in:2,3,4', // Admin, callcenter, HR
        ];
    }

    public function messages(): array
    {
        return [
            'user_name.required' => 'اسم المستخدم مطلوب',
            'user_name.unique' => 'اسم المستخدم مستخدم مسبقًا',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'job_id.required' => 'الوظيفة مطلوبة',
            'job_id.in' => 'نوع الوظيفة غير صالح',
        ];
    }
    

public function failedValidation(Validator $validator)
{
    $response = response()->json([
        'message' => 'البيانات المدخلة غير صالحة',
        'succeeded' => false,
        'data' => $validator->errors(),
    ], 422);

    throw new HttpResponseException($response);
}

}
