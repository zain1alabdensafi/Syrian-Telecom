<?php

// app/Http/Requests/UpdatePollRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => 'sometimes|required|array',
            'question.*' => 'required|string',
            'options' => 'sometimes|required|array|min:2',
            'options.*' => 'required|string',
            'active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'حقل السؤال مطلوب عند التعديل.',
            'options.required' => 'الخيارات مطلوبة.',
            'options.min' => 'يجب إدخال خيارين على الأقل.',
        ];
    }
}
