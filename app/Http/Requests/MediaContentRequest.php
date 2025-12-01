<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MediaContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'media.*.file' => 'nullable|file|mimes:jpg,jpeg,png,mp4,pdf|max:20480',

            'title' => 'nullable|array',
            'title.ar' => 'nullable|string',
            'title.en' => 'nullable|string',

            'file_for_hr' => 'nullable|array',
            'file_for_hr.*' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
        ];
    }

    public function messages(): array
    {
        return [
            'media.*.file.file'   => 'يجب أن يكون الملف من نوع صالح يمكن تحميله.',
            'media.*.file.mimes'  => 'صيغة الملف غير مدعومة. الصيغ المسموح بها: jpg، jpeg، png، mp4، pdf.',
            'media.*.file.max'    => 'الحد الأقصى لحجم الملف هو 20 ميجابايت.',

            'media.*.url_file.url' => 'يجب أن يكون الرابط الخارجي بصيغة URL صحيحة.',

            'title.ar.string'     => 'يجب أن يكون عنوان النسخة العربية نصًا.',
            'title.en.string'     => 'يجب أن يكون عنوان النسخة الإنجليزية نصًا.',

            'file_for_hr.*.file'   => 'يجب أن يكون ملف الموارد البشرية صالحًا.',
            'file_for_hr.*.mimes'  => 'صيغة الملف غير مسموح بها. الصيغ المسموح بها: pdf، doc، docx.',
            'file_for_hr.*.max'    => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
        ];
    }
}
