<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // عدل هذا حسب صلاحيات المستخدم
        return true;
    }

    public function rules(): array
    {
        return [
            // علاقات اختيارية
            'section_id' => ['nullable', 'exists:sections,id'],
            'subsection_id' => ['nullable', 'exists:subsections,id'],

            // الحقول متعددة اللغات (كـ JSON أو أجزاء منها)
            'paragraph_title' => ['nullable', 'array'],
            'paragraph_title.ar' => ['nullable', 'string'],
            'paragraph_title.en' => ['nullable', 'string'],

            'location' => ['nullable', 'array'],
            'location.ar' => ['nullable', 'string'],
            'location.en' => ['nullable', 'string'],

            'country' => ['nullable', 'array'],
            'country.ar' => ['nullable', 'string'],
            'country.en' => ['nullable', 'string'],

            'capital' => ['nullable', 'array'],
            'capital.ar' => ['nullable', 'string'],
            'capital.en' => ['nullable', 'string'],

            'description' => ['nullable', 'array'],
            'description.ar' => ['nullable', 'string'],
            'description.en' => ['nullable', 'string'],

            // الحقول العادية
            'special' => ['nullable', 'boolean'],
            'date' => ['nullable', 'date'],
            'branch' => ['nullable', 'in:Damascus,RifDimashq,Aleppo,Homs,Hama,Latakia,Tartus,Idlib,Raqqa,DeirEzzor,AlHasakah,Daraa,Quneitra,Assuwayda'],
            'type_number' => ['nullable', 'in:ServiceNumbers,CountryCodes'],
            'callingCodes' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'work_time' => ['nullable', 'string'],
        ];
    }

    
    public function messages(): array
    {
        return [
            // رسائل مخصصة إن رغبت
            'email.email' => 'يجب إدخال بريد إلكتروني صالح.',
            'branch.in' => 'الفرع المحدد غير صالح.',
            'type_number.in' => 'نوع الرقم غير صالح.',
        ];
    }

}
