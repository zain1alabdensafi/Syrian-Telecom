<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerReviewRequest extends FormRequest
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
            
            'type' => 'required|in:Internet,Waiting,SpecialRate,Yasham Card',
            'opinion' => 'required|string',
        ];
    }

      public function messages(): array
    {
        return [


            'type.required'          => 'نوع الخدمة مطلوب.',
            'type.in'                => 'نوع الخدمة غير صالح. القيم المسموح بها: Internet, Waiting, SpecialRate, Yasham Card.',

            'opinion.required'       => 'حقل الرأي مطلوب.',
            'opinion.string'         => 'الرأي يجب أن يكون نصاً.',
        ];
    }
}
