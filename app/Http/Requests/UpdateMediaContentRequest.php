<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaContentRequest extends FormRequest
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
            // إما media أو file_for_hr أو مجرد title فقط
            'media'        => 'nullable|file|mimes:jpg,jpeg,png,gif,bmp,webp,mp4,mov,avi,mkv,wmv',
            'file_for_hr'  => 'nullable|file|mimes:pdf,doc,docx,txt',
            'title'        => 'nullable|array',

            // تحقق أن لا يُرسل media و file_for_hr معًا
            'media'        => 'required_without_all:file_for_hr,title',
            'file_for_hr'  => 'required_without_all:media,title',
            'title'        => 'required_without_all:media,file_for_hr',
        ];
    }

    public function messages()
    {
        return [
            'media.required_without_all'       => 'يجب رفع ملف صورة/فيديو أو إدخال عنوان أو ملف HR.',
            'file_for_hr.required_without_all' => 'يجب رفع ملف HR أو صورة أو إدخال عنوان.',
            'title.required_without_all'       => 'يرجى إدخال عنوان أو رفع ملف وسائط.',
        ];
    }
}
