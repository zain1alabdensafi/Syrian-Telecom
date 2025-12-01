<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\SubSectionTitleEnum;

class SubSectionRequest extends FormRequest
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
        $subSectionId = $this->route('id'); // يفترض أنك تمرر ID عند التعديل

        return [
            'subsection_title' => [
                'required',
                Rule::in(SubSectionTitleEnum::values()),
                Rule::unique('subsections', 'subsection_title')
                    ->where(function ($query) {
                        return $query->where('section_id', $this->input('section_id'));
                    })
                    ->ignore($subSectionId),
            ],
            'section_id' => ['required', 'exists:sections,id'],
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
            'subsection_title.required' => 'عنوان الجزء الفرعي مطلوب.',
            'subsection_title.in' => 'عنوان الجزء الفرعي غير مسموح. تأكد من اختيار عنوان من القائمة المسموح بها.',
            'subsection_title.unique' => 'هذا العنوان مستخدم بالفعل في نفس القسم.',
            'section_id.required' => 'رقم القسم مطلوب.',
            'section_id.exists' => 'القسم المحدد غير موجود.',
        ];
    }
}
