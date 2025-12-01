<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_media' => 'sometimes|array',
            'title_media.ar' => 'nullable|string',
            'title_media.en' => 'nullable|string',
            'file' => 'sometimes|array',
            'file.*' => 'file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,mp4',
        ];
    }

    public function messages(): array
    {
        return [
            'job_announcement_id.exists' => 'الوظيفة المحددة غير موجودة.',
            'title_media.array' => 'حقل العنوان يجب أن يكون من نوع JSON.',
            'file.*.file' => 'الملف المرفق غير صالح.',
            'file.*.mimes' => 'نوع الملف غير مدعوم.',
        ];
    }
}
