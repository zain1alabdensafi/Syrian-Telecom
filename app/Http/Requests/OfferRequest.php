<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfferRequest extends FormRequest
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
   public function rules()
{
    return [
        'type_offer' => 'required|in:FixedLinePhone,Internet,TarassulTv',
        'service_id' => 'nullable|exists:services,id',
        'name_offer' => 'required|array',
        'name_offer.ar' => 'required|string',
        'name_offer.en' => 'required|string',
        'description' => 'required|array',
        'description.ar' => 'required|string',
        'description.en' => 'required|string',
        'valid_until' => 'required|date',
        'price' => 'required|numeric',
        'files.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi',
    ];
}


 public function messages()
{
    return [
        'type_offer.required' => 'نوع العرض مطلوب.',
        'type_offer.in' => 'نوع العرض يجب أن يكون إما: خط ثابت، إنترنت، أو تراسل TV.',

        'service_id.exists' => 'الخدمة المحددة غير موجودة.',

        'name_offer.required' => 'حقل اسم العرض مطلوب.',
        'name_offer.array' => 'اسم العرض يجب أن يكون بشكل مصفوفة.',
        'name_offer.ar.required' => 'اسم العرض باللغة العربية مطلوب.',
        'name_offer.ar.string' => 'اسم العرض باللغة العربية يجب أن يكون نصاً.',
        'name_offer.en.required' => 'اسم العرض باللغة الإنجليزية مطلوب.',
        'name_offer.en.string' => 'اسم العرض باللغة الإنجليزية يجب أن يكون نصاً.',

        'description.required' => 'حقل الوصف مطلوب.',
        'description.array' => 'الوصف يجب أن يكون بشكل مصفوفة.',
        'description.ar.required' => 'الوصف باللغة العربية مطلوب.',
        'description.ar.string' => 'الوصف باللغة العربية يجب أن يكون نصاً.',
        'description.en.required' => 'الوصف باللغة الإنجليزية مطلوب.',
        'description.en.string' => 'الوصف باللغة الإنجليزية يجب أن يكون نصاً.',

        'valid_until.required' => 'تاريخ الانتهاء مطلوب.',
        'valid_until.date' => 'تاريخ الانتهاء يجب أن يكون تاريخاً صحيحاً.',

        'price.required' => 'السعر مطلوب.',
        'price.numeric' => 'السعر يجب أن يكون رقماً.',

        'files.*.file' => 'كل ملف يجب أن يكون من نوع ملف صالح.',
        'files.*.mimes' => 'الملفات يجب أن تكون بصيغ: jpg، jpeg، png، mp4، mov، أو avi.',
    ];
}
}
