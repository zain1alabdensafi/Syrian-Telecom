<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Repositories\JobApplicationRepository;
use App\Traits\CleanEmptyAttributesTrait;

class JobApplicationService
{
    protected $repo;
    use CleanEmptyAttributesTrait;

    public function __construct(JobApplicationRepository $repo)
    {
        $this->repo = $repo;
    }

    
      public function list()
    {
        $applications = $this->repo->all(); // نضيفها الآن
        
        return $applications->map(fn($item) => $this->cleanModelAttributes($item));
    }

    public function show($id)
    {
        $application = $this->repo->find($id); // بها media مسبقًا
        
        return $this->cleanModelAttributes($application);
    }

  public function create(array $data)
{
    // استخراج الميديا من البيانات
    $mediaFiles = [];

    if (isset($data['cv'])) {
        $mediaFiles['cv'] = $data['cv'];
        unset($data['cv']);
    }

    if (isset($data['profile_photo'])) {
        $mediaFiles['profile_photo'] = $data['profile_photo'];
        unset($data['profile_photo']);
    }

    if (isset($data['certificates'])) {
        $mediaFiles['certificates'] = $data['certificates'];
        unset($data['certificates']);
    }

    // إنشاء الطلب
    $application = $this->repo->create($data);

    // إرفاق الميديا إن وُجدت
    if (!empty($mediaFiles)) {
        $this->repo->attachMedia($application, $mediaFiles);
    }

    return $application->load('media');
}


protected function normalizeJsonFields(array $data): array
{
    foreach (['academic_qualification', 'skills', 'work_experience', 'trainings'] as $field) {
        if (isset($data[$field]) && is_string($data[$field])) {
            $decoded = json_decode($data[$field], true);
            $data[$field] = $decoded ?? [];
        }
    }

    return $data;
}


public function update($id, array $data)
{
    $application = $this->repo->find($id);
    $data = $this->formatJsonFields($data);
    return $this->repo->update($application, $data);
}

protected function formatJsonFields(array $data): array
{
    $jsonFields = ['academic_qualification', 'skills', 'work_experience', 'trainings'];

    foreach ($jsonFields as $field) {
        if (isset($data[$field]) && is_array($data[$field])) {
            $data[$field] = json_encode(array_values($data[$field])); // تأكد أنها مصفوفة مرتبة
        }
    }

    return $data;
}


    public function delete($id)
    {
        $application = $this->repo->find($id);
        return $this->repo->delete($application);
    }
}
/*
   "academic_qualification": {
    "specialization": "Computer Science",
    "date_enrollment": "2010-09-01" ,
    "date_graduation": "2014-06-30" ,
    "academic_certificate":\ "Bachelor's Degree",
    "school_college_university": "Tech University",
    "place": "USA"
    },
 */