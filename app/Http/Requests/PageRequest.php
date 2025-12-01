<?php

namespace App\Http\Requests;

use App\Enums\PageTitleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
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
    $pageId = $this->route('id'); // لجعل الـ unique يتجاهل السجل الحالي عند التعديل

    return [
        'page_title' => [
            'required',
            Rule::in(PageTitleEnum::values()), // التحقق أنه من الـ Enum
            Rule::unique('pages', 'page_title')->ignore($pageId),
        ],
    ];
}

public function messages(): array
{
    return [
        'page_title.required' => 'عنوان الصفحة مطلوب.',
        'page_title.string' => 'عنوان الصفحة يجب أن يكون نصاً.',
        'page_title.in' => 'عنوان الصفحة غير مسموح. القيم المتاحة هي: Syrian Telecom، Personal، Business، Citizen Service Center.',
    ];
}

}
//t1