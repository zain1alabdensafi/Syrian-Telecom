<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // علاقات أساسية
            'job_announcement_id' => 'required|exists:job_announcements,id',
            

            // بيانات شخصية
            'full_name' => 'required|string|max:255',
            'national_id' => 'required|string|max:20',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'fixed_line' => 'nullable|string|max:20',
            'family_status' => 'nullable|in:single,married,Engaged,Other',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',

            // المؤهلات العلمية
            'academic_qualification' => 'nullable|array',
            'academic_qualification.*.specialization' => 'nullable_with:academic_qualification|string|max:255',
            'academic_qualification.*.date_enrollment' => 'nullable|date',
            'academic_qualification.*.date_graduation' => 'nullable|date',
            'academic_qualification.*.academic_certificate' => 'nullable|string|max:255',
            'academic_qualification.*.school_college_university' => 'nullable|string|max:255',
            'academic_qualification.*.place' => 'nullable|string|max:255',

            // المهارات
            'skills' => 'nullable|array',
            'skills.*.english_level' => 'nullable|string|max:255',
            'skills.*.computer_skills' => 'nullable|string|max:255',
            'skills.*.additional_skills' => 'nullable|string|max:255',

            // الخبرات
            'work_experience' => 'nullable|array',
            'work_experience.*.job_title' => 'nullable|string|max:255',
            'work_experience.*.company' => 'nullable|string|max:255',
            'work_experience.*.department' => 'nullable|string|max:255',
            'work_experience.*.from_time' => 'nullable|date',
            'work_experience.*.end_time' => 'nullable|date',

            // التدريبات
            'trainings' => 'nullable|array',
            'trainings.*.title' => 'nullable|string|max:255',
            'trainings.*.duration' => 'nullable|string|max:255',
            'trainings.*.organization' => 'nullable|string|max:255',
            'trainings.*.date_of_training' => 'nullable|date',
            'trainings.*.department' => 'nullable|string|max:255',

            // أخرى
            'articles' => 'nullable|string',
            'activities' => 'nullable|string',

            // ملفات التقديم (CV وصورة شخصية)
             'cv' => 'required|file|mimes:pdf',
             'profile_photo' => 'required|image|mimes:jpg,jpeg,png',
             'certificates.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png',
        ];
    }

    public function messages(): array
    {
        return [
            'job_announcement_id.required' => 'رقم الإعلان مطلوب.',
            'job_announcement_id.exists' => 'الإعلان غير موجود.',

            'full_name.required' => 'الاسم الكامل مطلوب.',
            'national_id.required' => 'الرقم الوطني مطلوب.',
            'application_files.required' => 'يجب إرفاق السيرة الذاتية والصورة الشخصية.',
            'application_files.size' => 'يجب إرفاق ملفين فقط: سيرة ذاتية وصورة شخصية.',
            'application_files.*.file_type.required' => 'نوع الملف مطلوب.',
            'application_files.*.file_type.in' => 'نوع الملف يجب أن يكون إما "cv" أو "personal_photo".',
            'application_files.*.file.required' => 'الملف مطلوب.',
            'application_files.*.file.file' => 'يجب أن يكون المرفق ملفًا.',
            'application_files.*.file.max' => 'الملف يجب ألا يتجاوز 10 ميغابايت.',
        ];
    }
}
