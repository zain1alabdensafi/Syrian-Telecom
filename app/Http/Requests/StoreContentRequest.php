<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContentRequest extends FormRequest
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

        'file_for_hr' => 'nullable|array',
        'file_for_hr.*' => 'required|file|mimes:pdf,doc,docx,txt|max:5120',

        'title' => 'nullable|array',
        'title.ar' => 'nullable|string',
        'title.en' => 'nullable|string',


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

        'branch' => ['nullable',Rule::in([
        'Damascus',
        'Rif Dimashq',
        'Aleppo',
        'Homs',
        'Hama',
        'Latakia',
        'Tartus',
        'Idlib',
        'Raqqa',
        'Deir ez-Zor',
        'Hasakah',
        'Daraa',
        'Quneitra',
        'As-Suwayda'])],

        'country' => 'nullable|array',
        'capital' => 'nullable|array',

        'callingCodes' => 'nullable|string|regex:/^\d+$/',
        
        'special' => 'nullable|boolean',
        'date' => 'nullable|date',
        'phone_number' => 'nullable|string',
        'email' => 'nullable|email',
        'work_time' => 'nullable|string',

        'media' => 'nullable|array',
        'media.*' => 'required|file|mimes:jpg,jpeg,png,gif,bmp,webp,mp4,mov,avi,mkv,wmv',
        'type' => 'nullable|string',
    ];
}
public function messages(): array
{
    return [
        'section_id.required_without' => 'يجب تحديد القسم إذا لم يتم اختيار قسم فرعي.',
        'section_id.exists' => 'القسم المحدد غير موجود.',

        'subsection_id.required_without' => 'يجب تحديد القسم الفرعي إذا لم يتم اختيار قسم.',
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

        'type_number.string' => 'يحب أن يكون الاسم نصا',
        'type_number.in' => 'الاسم غير مسموح. تأكد من اختيار اسم ضمن القائمة المسموحة',

        'branch.string' => 'يحب أن يكون الاسم نصا',
        'branch.in' => 'اسم الفرع غير مسموح. تأكد من اختار اسم ضمن الفائمة المسموحة',

        'country.array' => 'الدولة يجب أن تكون كائنًا يحتوي على اللغات.',
        'capital.array' => 'العاصمة يجب أن تكون كائنًا يحتوي على اللغات.',

        'callingCodes.string' => 'رمز الاتصال يجب أن يكون نصا.',
        'special.boolean' => 'قيمة الحقل "مميز" يجب أن تكون true أو false.',
        'date.date' => 'صيغة التاريخ غير صحيحة.',
        'phone_number.string' => 'رقم الهاتف يجب أن يكون نصًا.',
        'email.email' => 'البريد الإلكتروني غير صالح.',
        'work_time.string' => 'وقت العمل يجب أن يكون نصا.',

        'media.array' => 'الوسائط يجب أن تكون على شكل مصفوفة.',
        'media.*.file' => 'كل عنصر في الوسائط يجب أن يكون ملفًا.',
        'media.*.mimes' => 'يجب أن تكون الملفات من نوع: jpg، jpeg، png، mp4، أو pdf.',
        'media.*.max' => 'أقصى حجم مسموح للملف هو 5 ميغابايت.',
        
        'file_for_hr.array' => 'الملفات الإدارية يجب أن تكون على شكل مصفوفة.',
        'file_for_hr.*.file' => 'كل ملف إداري يجب أن يكون من نوع ملف.',
        'file_for_hr.*.mimes' => 'يسمح فقط بالملفات من الأنواع: pdf, doc, docx, txt.',
        'file_for_hr.*.max' => 'الحد الأقصى لحجم الملف الإداري هو 10 ميغابايت.',



    ];
}


}
//t5