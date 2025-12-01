<?php
// app/Services/JobAnnouncementService.php
namespace App\Services;


use Illuminate\Support\Facades\DB;
use App\Models\MediaFile;
use App\Repositories\JobAnnouncementRepository;


class JobAnnouncementService
{
    
    protected $jobAnnouncementRepository;

    public function __construct(JobAnnouncementRepository $repo)
    {
        $this->jobAnnouncementRepository = $repo;
    }

     public function list(?string $lang = null, ?string $search = null, ?int $jobAnnouncementId = null)
{
    $items = $this->jobAnnouncementRepository->all($lang, $search, $jobAnnouncementId);
    return $items->map(fn($item) => $this->transform($item, $lang));
}


    public function show($id, ?string $lang = null)
    {
        $item = $this->jobAnnouncementRepository->find($id);
        return $this->transformForShow($item, $lang);
    }

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            $mediaFiles = $data['media_files'] ?? [];
            unset($data['media_files']);

            $announcement = $this->jobAnnouncementRepository->create($data);

            foreach ($mediaFiles as $fileData) {
                $path = $fileData['file']->store('job_announcements', 'public');
                MediaFile::create([
                    'job_announcement_id' => $announcement->id,
                    'type' => $fileData['type'] ?? null,
                    'file' => $path,
                ]);
            }

            return $announcement;
        });
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $mediaFiles = $data['media_files'] ?? [];
            unset($data['media_files']);

            $announcement = $this->jobAnnouncementRepository->update($id, $data);

            foreach ($mediaFiles as $fileData) {
                $path = $fileData['file']->store('job_announcements', 'public');
                MediaFile::create([
                    'job_announcement_id' => $announcement->id,
                    'type' => $fileData['type'] ?? null,
                    'file' => $path,
                ]);
            }

            return $announcement;
        });
    }

    public function delete($id)
    {
        return $this->jobAnnouncementRepository->delete($id);
    }

    public function createWithMedia(array $data)
{
    return $this->jobAnnouncementRepository->createWithMedia($data);
}

public function updateStatus($id, int $status)
{
    return $this->jobAnnouncementRepository->updateStatus($id,  $status);
}


///Helper Method 
    
        protected function transform($item, ?string $lang = null)
{
    return [
        'id' => $item->id,
        'title' => $lang ? $item->getTranslation('title', $lang) : $item->getTranslations('title'),
        'description' => $lang ? $item->getTranslation('description', $lang) : $item->getTranslations('description'),
        'governorate' => $item->governorate,
        'start_date' => $item->start_date,
        'end_date' => $item->end_date,
        'status'=> $item->status,
        'created_at' => $item->created_at,
        'updated_at' => $item->updated_at,
        'media_files' => $item->mediaFiles->map(function ($media) use ($lang) {
            return [
                'id' => $media->id,
                'job_announcement_id' => $media->job_announcement_id,
                'title_media' => $lang ? ($media->getTranslation('title_media', $lang, false) ?? null) : $media->getTranslations('title_media'),
                'type' => $media->type,
                'file' => $media->file,
                'created_at' => $media->created_at,
                'updated_at' => $media->updated_at,
            ];
        }),
    ];
}

protected function transformForShow($item, ?string $lang = null): array
{
    return [
        'id' => $item->id,
        'title' => $lang ? (string) $item->getTranslation('title', $lang) : $item->getTranslations('title'),
        'description' => $lang ? (string) $item->getTranslation('description', $lang) : $item->getTranslations('description'),
        'governorate' => $item->governorate,
        'start_date' => $item->start_date instanceof \Carbon\Carbon ? $item->start_date->toDateString() : $item->start_date,
        'end_date' => $item->end_date instanceof \Carbon\Carbon ? $item->end_date->toDateString() : $item->end_date,
        'status'=> $item->status,
        'created_at' => $item->created_at instanceof \Carbon\Carbon ? $item->created_at->toISOString() : $item->created_at,
        'updated_at' => $item->updated_at instanceof \Carbon\Carbon ? $item->updated_at->toISOString() : $item->updated_at,
        'media_files' => $item->mediaFiles->map(function ($media) use ($lang) {
            return [
                'id' => $media->id,
                'job_announcement_id' => $media->job_announcement_id,
                'title_media' => $lang ? (string) $media->getTranslation('title_media', $lang, false) : $media->getTranslations('title_media'),
                'type' => $media->type,
                'file' => $media->file,
                'created_at' => $media->created_at instanceof \Carbon\Carbon ? $media->created_at->toISOString() : $media->created_at,
                'updated_at' => $media->updated_at instanceof \Carbon\Carbon ? $media->updated_at->toISOString() : $media->updated_at,
            ];
        })->values()->all(),
    ];
}


}
