<?php
// app/Repositories/JobAnnouncementRepository.php
namespace App\Repositories;

use App\Models\JobAnnouncement;
use App\Models\MediaFile;
use Illuminate\Support\Facades\DB;

class JobAnnouncementRepository 
{
    // app/Repositories/JobAnnouncementRepository.php

public function all(?string $lang = null, ?string $search = null, ?int $jobAnnouncementId = null)
{
    $query = JobAnnouncement::with(['mediaFiles'])->latest();

    if ($jobAnnouncementId) {
        $query->where('id', $jobAnnouncementId);
    }

    if ($search && $lang) {
        // فلترة حسب عنوان الوسائط المترجم
        $query->whereHas('mediaFiles', function ($q) use ($search, $lang) {
            $q->where("title_media->{$lang}", 'LIKE', "%{$search}%");
        });
    }

    return $query->get();
}


    public function find($id)
    {
        return JobAnnouncement::with('mediaFiles')->findOrFail($id);
    }

    public function create(array $data)
    {
        return JobAnnouncement::create($data);
    }

    public function update($id, array $data)
    {
        $announcement = $this->find($id);
        $announcement->update($data);
        return $announcement;
    }

    public function delete($id)
    {
        $announcement = $this->find($id);
        return $announcement->delete();
    }

    public function createWithMedia(array $data): JobAnnouncement
{
    return DB::transaction(function () use ($data) {
        $mediaItems = $data['media_items'] ?? [];
        unset($data['media_items']);

        $announcement = JobAnnouncement::create($data);

        foreach ($mediaItems as $item) {
            foreach ($item['file'] as $uploadedFile) {
                $extension = $uploadedFile->getClientOriginalExtension();
                $path = $uploadedFile->store('media', 'public');

                MediaFile::create([
                    'job_announcement_id' => $announcement->id,
                    'title_media' => $item['title_media'] ?? [],
                    'type' => $this->detectMediaType($extension),
                    'file' => asset('storage/' . $path),
                ]);
            }
        }

        return $announcement;
    });
}

private function detectMediaType(string $extension): string
{
    $extension = strtolower($extension);

    return match (true) {
        in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']) => 'image',
        in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv']) => 'video',
        in_array($extension, ['pdf', 'doc', 'docx', 'txt']) => 'document',
        default => 'other',
    };
}

public function updateStatus(int $id, int $status)
{
    $announcement = $this->find($id);
    $announcement->status = $status;
    $announcement->save();

    return $announcement;
}


}
