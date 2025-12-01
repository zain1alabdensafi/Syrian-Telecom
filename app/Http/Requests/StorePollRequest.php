<?php

// app/Http/Requests/StorePollRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // يمكنك ضبط صلاحيات لاحقًا
    }

    public function rules(): array
    {
        return [
            'question' => 'required|array',
            'question.en' => 'required|string',
            'question.ar' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'active' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'حقل السؤال مطلوب.',
            'question.en.required' => 'حقل السؤال بالإنجليزية مطلوب.',
            'question.ar.required' => 'حقل السؤال بالعربية مطلوب.',
            'options.required' => 'يجب إدخال خيارات.',
            'options.min' => 'يجب إدخال خيارين على الأقل.',
            'options.*.required' => 'كل خيار يجب أن يحتوي على نص.',
        ];
    }
}
