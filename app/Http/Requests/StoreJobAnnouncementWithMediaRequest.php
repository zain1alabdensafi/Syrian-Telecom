<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobAnnouncementWithMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|array',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',

            'description' => 'nullable|array',
            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',

            'governorate' => 'required|in:Damascus,Rif Dimashq,Aleppo,Homs,Hama,Latakia,Tartus,Idlib,Raqqa,Deir ez-Zor,Hasakah,Daraa,Quneitra,As-Suwayda',

            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|boolean',

            'media_items' => 'nullable|array',
            'media_items.*.title_media' => 'nullable|array',
            'media_items.*.title_media.ar' => 'nullable|string',
            'media_items.*.title_media.en' => 'nullable|string',
            'media_items.*.file' => 'required|array|min:1',
            'media_items.*.file.*' => 'required|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,mp4|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'حقل العنوان مطلوب.',
            'title.ar.required' => 'الترجمة العربية للعنوان مطلوبة.',
            'title.en.required' => 'الترجمة الإنجليزية للعنوان مطلوبة.',

            'governorate.required' => 'يجب اختيار المحافظة.',
            'governorate.in' => 'المحافظة المحددة غير صالحة.',

            'start_date.required' => 'تاريخ البداية مطلوب.',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد أو يساوي تاريخ البداية.',
            'status.required' => 'حالة الإعلان مطلوبة اذا كان له طلب تقديم وظيفة ام لا',

            'media_items.array' => 'الوسائط يجب أن تكون على شكل مصفوفة.',
            'media_items.*.file.required' => 'الملف مطلوب لكل عنصر من الوسائط.',
            'media_items.*.file.*.file' => 'كل ملف يجب أن يكون ملفًا صالحًا.',
            'media_items.*.file.*.mimes' => 'الملفات المسموحة: pdf, doc, docx, txt, jpg, jpeg, png, mp4.',
        ];
    }
}
