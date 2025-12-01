<?php

// app/Http/Requests/VoteRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'poll_id' => 'required|integer|exists:polls,id',
            'option' => 'required|string',
            'device_id' => 'required|string|uuid',
        ];
    }

    public function messages(): array
    {
        return [
            'poll_id.required' => 'رقم الاستطلاع مطلوب.',
            'poll_id.exists' => 'الاستطلاع غير موجود.',
            'option.required' => 'الخيار مطلوب.',
            'device_id.required' => 'معرف الجهاز مطلوب.',
            'device_id.uuid' => 'معرف الجهاز غير صالح.',
        ];
    }
}
