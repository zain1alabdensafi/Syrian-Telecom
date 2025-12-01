<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:Administrative',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'email_confirmation' => 'required|same:email',
            'branch' => 'required|in:Damascus,RifDimashq,Aleppo,Homs,Hama,Latakia,Tartus,Idlib,Raqqa,DeirEzzor,AlHasakah,Daraa,Quneitra,Assuwayda',
            'center' => 'required|in:InformationTechnologyManagement,HumanResourcesManagement,CommercialManagement,TechnicalManagement,FinancialManagement,CorporateAffairsManager',
            'phone' => 'required|string|max:20',
            'last_complaint_date' => 'nullable|date',
            'complaint_for' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
        ];
    }
    
    public function messages(): array
    {
        return [
            'type.required' => 'حقل نوع الشكوى مطلوب.',
            'type.in' => 'نوع الشكوى غير صالح.',
            'full_name.required' => 'الاسم الثلاثي مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'email_confirmation.required' => 'تأكيد البريد الإلكتروني مطلوب.',
            'email_confirmation.same' => 'تأكيد البريد الإلكتروني لا يطابق البريد.',
            'branch.required' => 'الفرع مطلوب.',
            'branch.in' => 'قيمة الفرع غير صالحة.',
            'center.required' => 'المركز الهاتفي مطلوب.',
            'center.in' => 'قيمة المركز غير صالحة.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'description.required' => 'وصف الشكوى مطلوب.',
            'description.min' => 'الوصف يجب أن لا يقل عن 10 أحرف.',
        ];
    }
}
