<?php

namespace App\Repositories;

use App\Models\JobApplication;

class JobApplicationRepository
{
    public function all()
    {
         return JobApplication::with('media')->latest()->get();
    }

    public function find($id)
    {
        return JobApplication::with('media')->findOrFail($id);
    }

    
    public function update(JobApplication $application, array $data)
    {
        $application->update($data);
        return $application;
    }

    public function delete(JobApplication $application)
    {
        return $application->delete();
    }
    
    public function create(array $data)
    {
        return JobApplication::create($data);
    }
public function attachMedia(JobApplication $application, array $media)
{
    if (isset($media['cv']) && $media['cv']) {
        $this->storeFile($application, $media['cv'], 'cv');
    }

    if (isset($media['profile_photo']) && $media['profile_photo']) {
        $this->storeFile($application, $media['profile_photo'], 'profile_photo');
    }

    if (isset($media['certificates']) && is_array($media['certificates'])) {
        foreach ($media['certificates'] as $certificate) {
            if ($certificate) {
                $this->storeFile($application, $certificate, 'certificate');
            }
        }
    }
}

private function storeFile(JobApplication $application, $file, string $fileType)
{
    $path = $file->store('public/uploads/applications');
    $url = asset('storage/uploads/applications/' . basename($path));

    $application->media()->create([
        'file_type' => $fileType,
        'file' => $url,
    ]);
}


private function detectFileType(string $extension, string $originalName): string
{
    if (in_array($extension, ['pdf', 'doc', 'docx']) && str_contains($originalName, 'cv')) {
        return 'cv';
    }

    if (in_array($extension, ['jpg', 'jpeg', 'png']) && str_contains($originalName, 'profile')) {
        return 'profile_photo';
    }

    return 'certificate';
}

}
