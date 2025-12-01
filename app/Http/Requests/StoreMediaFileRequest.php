<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.job_announcement_id' => 'required|exists:job_announcements,id',
            'items.*.title_media' => 'nullable|array',
            'items.*.title_media.ar' => 'nullable|string',
            'items.*.title_media.en' => 'nullable|string',
            'items.*.file' => 'required|array|min:1',
            'items.*.file.*' => 'required|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,mp4',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'يجب إدخال عنصر واحد على الأقل.',
            'items.array' => 'يجب أن تكون العناصر على شكل مصفوفة.',
            'items.*.job_announcement_id.required' => 'معرّف إعلان الوظيفة مطلوب.',
            'items.*.job_announcement_id.exists' => 'إعلان الوظيفة غير موجود.',
            'items.*.title_media.required' => 'عنوان الوسائط مطلوب.',
            'items.*.title_media.ar.required' => 'العنوان بالعربية مطلوب.',
            'items.*.title_media.en.required' => 'العنوان بالإنجليزية مطلوب.',
            'items.*.file.required' => 'الملف مطلوب.',
            'items.*.file.array' => 'الملفات يجب أن تكون على شكل مصفوفة.',
            'items.*.file.*.file' => 'يجب أن يكون كل ملف من نوع ملف صالح.',
            'items.*.file.*.mimes' => 'الملفات المسموحة: pdf, doc, docx, txt, jpg, jpeg, png.',
        ];
    }
}
