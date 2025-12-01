<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMultipleContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // يمكنك تخصيص صلاحيات التعديل هنا إذا لزم الأمر
    }

    public function rules(): array
    {
        return [
            'section_id' => 'nullable|exists:sections,id',
            'subsection_id' => 'nullable|exists:sub_sections,id',

            'paragraph_title.ar' => 'nullable|string',
            'paragraph_title.en' => 'nullable|string',

            'description.ar' => 'nullable|string',
            'description.en' => 'nullable|string',

            'location.ar' => 'nullable|string',
            'location.en' => 'nullable|string',

            'country.ar' => 'nullable|string',
            'country.en' => 'nullable|string',

            'capital.ar' => 'nullable|string',
            'capital.en' => 'nullable|string',

            'branch' => 'nullable|in:local,international',
            'type_number' => 'nullable|in:one,two,three',

            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,bmp,webp,mp4,mov,avi,mkv,wmv|max:51200',

            'items' => 'nullable|array',
            'items.*.title.ar' => 'nullable|string',
            'items.*.title.en' => 'nullable|string',
            'items.*.file_for_hr.*' => 'nullable|file|mimes:pdf,doc,docx,txt|max:51200',
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.exists' => 'القسم المحدد غير موجود.',
            'subsection_id.exists' => 'القسم الفرعي المحدد غير موجود.',
            'media.*.mimes' => 'يجب أن تكون ملفات الوسائط من نوع: صور أو فيديوهات مدعومة.',
            'items.*.file_for_hr.*.mimes' => 'يجب أن تكون ملفات HR من نوع PDF, DOC, DOCX أو TXT.',
        ];
    }
}
