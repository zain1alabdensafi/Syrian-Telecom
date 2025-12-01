<?php
namespace App\Services;

use App\Repositories\MediaPageRepository;
use App\Repositories\PageRepository;
use Illuminate\Support\Facades\Storage;

class MediaPageService {
    protected $mediaPageRepo;
    protected $pageRepo;

    public function __construct(MediaPageRepository $mediaPageRepo, PageRepository $pageRepo) {
        $this->mediaPageRepo = $mediaPageRepo;
        $this->pageRepo = $pageRepo;
    }

    public function addMediaToPage($pageId, $files) {
    $mediaData = [];

    foreach ($files as $file) {
       

        // رفع الملف
        $path = $file->store('public/uploads/pages');
        $fileUrl = asset('storage/uploads/pages/' . basename($path));

        // استخرج نوع الملف تلقائيًا
        $mime = $file->getMimeType();
        $type = $this->detectFileType($mime);

        $mediaData[] = [
            'page_id' => $pageId,
            'type' => $type,
            'file' => $fileUrl,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    $this->mediaPageRepo->createMultiple($mediaData);

    return $mediaData;
}


    public function deleteMedia($pageId, $id)
{
    // تحقق من وجود الصفحة
    $page = $this->pageRepo->find($pageId);
    if (!$page) {
        throw new \Exception('الصفحة غير موجودة');
    }

    $media = $this->mediaPageRepo->find($id);

    if (!$media) {
        throw new \Exception('الوسائط غير موجودة');
    }

    // حذف الملف من التخزين
    if ($media->file) {
        Storage::delete(str_replace(asset('storage'), 'public', $media->file));
    }

    // حذف السجل من قاعدة البيانات
    return $this->mediaPageRepo->delete($id);
}


    public function getMediaByPage($pageId) {
    $page = $this->pageRepo->find($pageId);
    if (!$page) {
        throw new \Exception('الصفحة غير موجودة');
    }

    return $this->mediaPageRepo->getByPage($pageId);
}

public function updateMedia($id, $pageId, $file)
{
    // تحقق من وجود الصفحة
    $page = $this->pageRepo->find($pageId);
    if (!$page) {
        throw new \Exception('الصفحة غير موجودة');
    }

    // تحقق من وجود الوسائط
    $media = $this->mediaPageRepo->find($id);
    if (!$media) {
        throw new \Exception('الوسائط غير موجودة');
    }

    // حذف الملف القديم إن وجد
    if ($media->file) {
        Storage::delete(str_replace(asset('storage'), 'public', $media->file));
    }

    // رفع الملف الجديد
    $path = $file->store('public/uploads/pages');
    $fileUrl = asset('storage/uploads/pages/' . basename($path));

    // استخراج نوع الملف تلقائيًا
    $mime = $file->getMimeType();
    $type = $this->detectFileType($mime);

    // تحديث البيانات في قاعدة البيانات
    $this->mediaPageRepo->update($id, [
        'type' => $type,
        'file' => $fileUrl,
    ]);

    // إرجاع البيانات المحدثة
    return [
        'type' => $type,
        'file' => $fileUrl,
    ];
}

protected function detectFileType(string $mime): string
{
    if (str_starts_with($mime, 'image/')) {
        return 'image';
    } elseif (str_starts_with($mime, 'video/')) {
        return 'video';
    } elseif (str_starts_with($mime, 'audio/')) {
        return 'audio';
    } elseif ($mime === 'application/pdf') {
        return 'pdf';
    } elseif (str_contains($mime, 'msword') || str_contains($mime, 'officedocument')) {
        return 'document';
    }

    return 'other';
}



}
//t