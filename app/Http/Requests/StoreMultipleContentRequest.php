<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMultipleContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // أو تحقق من صلاحية المستخدم إن لزم
    }

    public function rules(): array
    {
        return [
            // ✅ قواعد المحتوى الأساسي
            'section_id'       => 'nullable|exists:sections,id|required_without:subsection_id',
            'subsection_id'    => 'nullable|exists:subsections,id|required_without:section_id',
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
        'country.ar' => 'nullable|string',
        'country.en' => 'nullable|string',

        'capital' => 'nullable|array',
        'capital.ar' => 'nullable|string',
        'capital.en' => 'nullable|string',

        'callingCodes' => 'nullable|string|regex:/^\d+$/',
        
        'special' => 'nullable|boolean',
        'date' => 'nullable|date',
        'phone_number' => 'nullable|string',
        'email' => 'nullable|email',
        'work_time' => 'nullable|string',

            // ✅ ملفات media[] المشتركة (صور/فيديو)
            'media'             => 'nullable|array',
            'media.*'           => 'file|mimes:jpg,jpeg,png,gif,bmp,webp,mp4,mov,avi,mkv,wmv',

            // ✅ عناصر items[] الخاصة بـ HR
            'items'                      => 'nullable|array',
            'items.*.title'             => 'required|array',
            'items.*.title.ar'          => 'required|string|max:255',
            'items.*.title.en'          => 'required|string|max:255',
            'items.*.file_for_hr'       => 'required|array',
            'items.*.file_for_hr.*'     => 'file|mimes:pdf,doc,docx,txt',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.required_without' => 'يجب تحديد القسم أو القسم الفرعي.',
            'subsection_id.required_without' => 'يجب تحديد القسم أو القسم الفرعي.',
            'items.*.title.ar.required' => 'يجب إدخال عنوان الملف (عربي) لكل عنصر.',
            'items.*.title.en.required' => 'يجب إدخال عنوان الملف (إنجليزي) لكل عنصر.',
            'items.*.file_for_hr.required' => 'يجب رفع ملف واحد على الأقل لكل عنصر HR.',
        ];
    }
}
