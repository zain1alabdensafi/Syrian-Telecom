<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentRequest extends FormRequest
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
            'section_id' => 'nullable|exists:sections,id|required_without:subsection_id',
            'subsection_id' => 'nullable|exists:subsections,id|required_without:section_id',

            'paragraph_title' => 'nullable|array',
            'paragraph_title.ar' => 'nullable|string',
            'paragraph_title.en' => 'nullable|string',

            'description' => 'nullable|array',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',

            'location' => 'nullable|array',
            'location.ar' => 'nullable|string',
            'location.en' => 'nullable|string',

            'type_number' => ['nullable', Rule::in(['ServiceNumbers', 'CountryCodes'])],

            'branch' => ['nullable', Rule::in([
                'Damascus', 'Rif Dimashq', 'Aleppo', 'Homs', 'Hama', 'Latakia', 'Tartus', 'Idlib', 
                'Raqqa', 'Deir ez-Zor', 'Hasakah', 'Daraa', 'Quneitra', 'As-Suwayda'
            ])],

            'country' => 'nullable|array',
            'country.ar' => 'nullable|string',
            'country.en' => 'nullable|string',

            'capital' => 'nullable|array',
            'capital.ar' => 'nullable|string',
            'capital.en' => 'nullable|string',

            'callingCodes' => 'nullable|string|regex:/^\d+$/',
            'phone_number' => 'nullable|string|regex:/^\d+$/',
            'email' => 'nullable|email|max:255',
            'work_time' => 'nullable|string',
            'special' => 'nullable|boolean',
            'date' => 'nullable|date',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'section_id.required_without' => 'يجب تحديد القسم إذا لم يتم اختيار قسم فرعي.',
            'section_id.exists' => 'القسم المحدد غير موجود.',
            'subsection_id.required_without' => 'يجب تحديد الجزء الفرعي إذا لم يتم اختيار قسم.',
            'subsection_id.exists' => 'القسم الفرعي المحدد غير موجود.',

            'paragraph_title.array' => 'يجب أن يكون عنوان الفقرة عبارة عن كائن يحتوي على اللغات.',
            'paragraph_title.ar.string' => 'عنوان الفقرة بالعربية يجب أن يكون نصًا.',
            'paragraph_title.en.string' => 'عنوان الفقرة بالإنجليزية يجب أن يكون نصًا.',

            'description.array' => 'الوصف يجب أن يكون كائنًا يحتوي على اللغات.',
            'description.ar.string' => 'الوصف بالعربية يجب أن يكون نصًا.',
            'description.en.string' => 'الوصف بالإنجليزية يجب أن يكون نصًا.',

            'location.array' => 'الموقع يجب أن يكون كائنًا يحتوي على اللغات.',
            'location.ar.string' => 'الموقع بالعربية يجب أن يكون نصًا.',
            'location.en.string' => 'الموقع بالإنجليزية يجب أن يكون نصًا.',

            'type_number.in' => 'الاسم غير مسموح. تأكد من اختيار اسم ضمن القائمة المسموحة.',
            'type_number.string' => 'يحب أن يكون الاسم نصًا.',

            'branch.in' => 'اسم الفرع غير مسموح. تأكد من اختيار اسم ضمن الفئة المسموحة.',
            'branch.string' => 'يحب أن يكون الاسم نصًا.',

            'country.array' => 'الدولة يجب أن تكون كائنًا يحتوي على اللغات.',
            'country.ar' => 'يجب أن يكون البلد باللغة العربية نصًا.',
            'country.en' => 'يجب أن يكون البلد باللغة الإنجليزية نصًا.',

            'capital.array' => 'العاصمة يجب أن تكون كائنًا يحتوي على اللغات.',
            'capital.ar' => 'يجب أن يكون اسم العاصمة باللغة العربية نصًا.',
            'capital.en' => 'يجب أن يكون اسم العاصمة باللغة الإنجليزية نصًا.',

            'callingCodes.string' => 'رمز الاتصال يجب أن يكون نصًا.',
            'callingCodes.regex' => 'رمز الاتصال يجب أن يتطابق مع الأرقام فقط.',
            'phone_number.string' => 'رقم الهاتف يجب أن يكون نصًا.',
            'phone_number.regex' => 'رقم الهاتف يجب أن يتطابق مع الأرقام فقط.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'email.max' => 'البريد الإلكتروني يجب ألا يتجاوز 255 حرفًا.',
            'work_time.string' => 'وقت العمل يجب أن يكون نصًا.',
            'special.boolean' => 'قيمة الحقل "مميز" يجب أن تكون true أو false.',
            'date.date' => 'صيغة التاريخ غير صحيحة.',
        ];
    }
}