<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobAnnouncementRequest extends FormRequest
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

        'media_files' => 'nullable|array',
        'media_files.*.type' => 'nullable|string',
        'media_files.*.file' => 'required|file|max:10240',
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
    ];
}


}
