<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type_complaint' => 'required|in:internet,line',
            'type' => 'required|string',
            'preference' => 'required|in:low,high,normal',
            'description' => 'required|string',
            'service_name' => 'required_if:type_complaint,internet|nullable|string',
            'service_number' => 'required_if:type_complaint,line|nullable|string',
        ];
    }


    public function messages()
{
    return [
        'type_complaint.required' => 'حقل نوع الشكوى مطلوب.',
        'type_complaint.in' => 'نوع الشكوى يجب أن يكون إما "internet" أو "line".',

        'type.required' => 'نوع المشكلة مطلوب.',
        'type.string' => 'نوع المشكلة يجب أن يكون نصاً.',

        'preference.required' => 'تحديد الأفضلية مطلوب.',
        'preference.in' => 'الأفضلية يجب أن تكون "low" أو "normal" أو "high".',

        'description.required' => 'الوصف مطلوب.',
        'description.string' => 'الوصف يجب أن يكون نصاً.',

        'service_name.required_if' => 'اسم الخدمة مطلوب عند اختيار نوع الشكوى "internet".',
        'service_name.string' => 'اسم الخدمة يجب أن يكون نصاً.',

        'service_number.required_if' => 'رقم الخدمة مطلوب عند اختيار نوع الشكوى "line".',
        'service_number.string' => 'رقم الخدمة يجب أن يكون نصاً.',
    ];
}

}
