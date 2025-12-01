<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;

class UpdateProcurementRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:Tender,RFP',
            'submission_date' => 'sometimes|required|date',
            'completion_date' => 'nullable|date|after_or_equal:submission_date',
            'ordering_organization' => 'sometimes|required|string|max:255',
            'publication_date' => 'sometimes|required|date',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'يجب أن يكون الاسم نصًا.',
            'name.max' => 'يجب ألا يتجاوز الاسم 255 حرفًا.',

            'description.required' => 'الوصف مطلوب.',
            'description.string' => 'يجب أن يكون الوصف نصًا.',

            'type.required' => 'نوع الطلب مطلوب.',
            'type.in' => 'يجب أن يكون النوع إما "Tender" أو "RFP".',

            'submission_date.required' => 'تاريخ التسليم مطلوب.',
            'submission_date.date' => 'تاريخ التسليم غير صالح.',

            'completion_date.date' => 'تاريخ الإنجاز غير صالح.',
            'completion_date.after_or_equal' => 'تاريخ الإنجاز يجب أن يكون بعد أو يساوي تاريخ التسليم.',

            'ordering_organization.required' => 'الجهة الطالبة مطلوبة.',
            'ordering_organization.string' => 'يجب أن تكون الجهة الطالبة نصًا.',
            'ordering_organization.max' => 'يجب ألا تتجاوز الجهة الطالبة 255 حرفًا.',

            'publication_date.required' => 'تاريخ النشر مطلوب.',
            'publication_date.date' => 'تاريخ النشر غير صالح.',
        ];
    }
}
