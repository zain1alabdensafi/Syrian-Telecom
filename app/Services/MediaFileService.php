<?php
// app/Services/MediaFileService.php

namespace App\Services;

use App\Repositories\MediaFileRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaFileService
{
    protected $mediaRepo;

    public function __construct(MediaFileRepository $mediaRepo)
    {
        $this->mediaRepo = $mediaRepo;
    }

    public function list(?string $lang = null)
    {
        $items = $this->mediaRepo->all();
        return $items->map(fn($item) => $this->transform($item, $lang));
    }

    public function show($id, ?string $lang = null)
    {
        $item = $this->mediaRepo->find($id);
        return $this->transform($item, $lang);
    }

    public function store(array $data)
    {
        $createdItems = [];

        foreach ($data['items'] as $item) {

        foreach ($item['file'] as $uploadedFile) {
        $extension = $uploadedFile->getClientOriginalExtension();
        $path = $uploadedFile->store('media', 'public');

        $created=$this->mediaRepo->create([
            'job_announcement_id' => $item['job_announcement_id'],
            'title_media' => $item['title_media'] ?? [],
            'type' => $this->detectMediaType($extension),
            'file' => asset('storage/' . $path),
        ]);
        $createdItems[] = $this->transform($created);
    }
}

        return $createdItems;
    }

    // app/Services/MediaFileService.php

public function update($id, array $data)
{
    $media = $this->mediaRepo->find($id); // ID هو معرف الوسائط

    // إذا تم رفع ملفات جديدة
    if (!empty($data['file'])) {
        foreach ($data['file'] as $uploadedFile) {

            // حذف الملف القديم إن وجد
            if ($media->file) {
                $oldPath = str_replace(asset('storage/') . '/', '', $media->file);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // رفع الملف الجديد
            $extension = $uploadedFile->getClientOriginalExtension();
            $path = $uploadedFile->store('media', 'public');

            $media->file = asset('storage/' . $path);
            $media->type = $this->detectMediaType($extension);
        }
    }

    

    if (!empty($data['title_media'])) {
        $media->setTranslations('title_media', $data['title_media']);
    }

    $media->save();

    return $this->transform($media);
}



    public function delete($id)
    {
        return $this->mediaRepo->delete($id);
    }

    protected function transform($item, ?string $lang = null)
    {
        return [
            'id' => $item->id,
            'title_media' => $lang ? ($item->getTranslation('title_media', $lang, false) ?? null) : $item->getTranslations('title_media'),
            'type' => $item->type,
            'file' => $item->file,
            'created_at' => $item->created_at,
            'updated_at' => $item->updated_at,
        ];
    }

    private function detectMediaType(string $extension): string
    {
        $extension = strtolower($extension);

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
            return 'image';
        } elseif (in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv'])) {
            return 'video';
        } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'txt'])) {
            return 'document';
        }

        return 'other';
    }
}
