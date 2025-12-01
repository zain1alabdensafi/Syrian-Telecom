<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\SectionTitleEnum;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // تمكين التفويض
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    $sectionId = $this->route('id'); // إذا كان تعديل

    return [
        'section_title' => [
            'required',
            Rule::in(SectionTitleEnum::values()), // تأكد أنه من القيم المسموح بها
            Rule::unique('sections', 'section_title')->ignore($sectionId), // تحقق من التفرد على مستوى الجدول
        ],
        'page_id' => ['required', 'exists:pages,id'],
        'isParent' => ['boolean'],
    ];
}

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
{
    return [
        'section_title.required' => 'عنوان القسم مطلوب.',
        'section_title.in' => 'عنوان القسم غير مسموح. تأكد من اختيار عنوان من القائمة المسموح بها.',
        'section_title.unique' => 'هذا العنوان مستخدم بالفعل في قسم آخر.',
        'page_id.required' => 'رقم الصفحة مطلوب.',
        'page_id.exists' => 'الصفحة غير موجودة.',
    ];
}

}
