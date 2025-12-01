<?php
namespace App\Services;

use App\Models\MediaContent;
use App\Repositories\ContentRepository;
use App\Repositories\MediaContentRepository;
use App\Repositories\PageRepository;
use App\Repositories\SectionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MediaContentService {
    protected $mediaContentRepo;
    protected $pageRepo;
    protected $sectionRepo;
    protected $contentRepo;

    public function __construct(
        MediaContentRepository $mediaContentRepo,
        PageRepository $pageRepo,
        SectionRepository $sectionRepo,
        ContentRepository $contentRepo
    ) {
        $this->mediaContentRepo = $mediaContentRepo;
        $this->pageRepo = $pageRepo;
        $this->sectionRepo = $sectionRepo;
        $this->contentRepo = $contentRepo;
    }
   
    public function addMediaToContent($contentId, $mediaFiles = [], array $titleTranslations = [], array $filesForHR = [])
{
    $content = $this->contentRepo->find($contentId);
    if (!$content) {
        throw new \Exception('المحتوى غير موجود');
    }

    $mediaData = [];

    // 1. تخزين media[] كل ملف في سطر لوحده بدون title
    foreach ($mediaFiles as $file) {
        if (!$file) continue;

        $extension = strtolower($file->getClientOriginalExtension());
        $mediaType = $this->detectMediaType($extension);

        $path = $file->store('public/uploads/contents');
        $fileUrl = asset('storage/uploads/contents/' . basename($path));

        $mediaData[] = [
            'content_id' => $contentId,
            'type' => $mediaType,
            'file' => $fileUrl,
            'files_for_hr' => null,
            'title' => null, // 🚫 لا يتم تخزين العنوان مع media
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // 2. تخزين file_for_hr[] كل ملف في سطر لوحده مع title
    foreach ($filesForHR as $fileForHR) {
        if (!$fileForHR) continue;

        $extension = strtolower($fileForHR->getClientOriginalExtension());
        $mediaType = $this->detectMediaType($extension);

        $path = $fileForHR->store('public/uploads/hr');
        $fileForHRUrl = asset('storage/uploads/hr/' . basename($path));

        $mediaData[] = [
            'content_id' => $contentId,
            'type' => $mediaType,
            'file' => null,
            'files_for_hr' => $fileForHRUrl,
            'title' => $titleTranslations, // ✅ يتم تخزين العنوان فقط مع file_for_hr
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // 3. حفظ البيانات
    foreach ($mediaData as $media) {
        $this->mediaContentRepo->create($media);
    }

    return $mediaData;
    }

// الدالة المساعدة تبقى كما هي
    private function detectMediaType(string $extension): string
    {
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
            return 'image';
        } elseif (in_array($extension, ['mp4', 'mov', 'avi', 'mkv', 'wmv'])) {
            return 'video';
        } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'txt'])) {
            return 'document';
        }
        return 'other';
    }


    public function deleteMedia($id)
    {
        $media = $this->mediaContentRepo->find($id);

        if ($media) {
            // حذف الملف من التخزين فقط هنا
            Storage::delete(str_replace(asset('storage'), 'public', $media->file));

            // حذف من قاعدة البيانات عبر الريبو
            return $this->mediaContentRepo->delete($id);
        }

        return false;
    }

    public function getAllMedia()
    {
        return $this->mediaContentRepo->all();
    }


public function updateMedia($id, $mediaFile = null, $titleTranslations = [], $fileForHR = null)
{
    $media = $this->mediaContentRepo->find($id);
    if (!$media) {
        throw new \Exception('الميديا غير موجودة');
    }

    // 🔁 تأكد أن mediaFile و fileForHR هما ملفات مفردة وليسا مصفوفة
    if (is_array($mediaFile)) {
        $mediaFile = $mediaFile[0] ?? null;
    }

    if (is_array($fileForHR)) {
        $fileForHR = $fileForHR[0] ?? null;
    }

    // تعديل العنوان فقط
    if (!$mediaFile && !$fileForHR && !empty($titleTranslations)) {
        return $this->mediaContentRepo->update($id, [
            'title' => $titleTranslations,
        ]);
    }

    // حذف الملف السابق إن وجد
    if ($media->file) {
        Storage::delete(str_replace(asset('storage'), 'public', $media->file));
    }
    if ($media->files_for_hr) {
        Storage::delete(str_replace(asset('storage'), 'public', $media->files_for_hr));
    }

    // تعديل بناءً على نوع الملف
    if ($mediaFile instanceof \Illuminate\Http\UploadedFile) {
    $extension = strtolower($mediaFile->getClientOriginalExtension());
    $mediaType = $this->detectMediaType($extension);
    $path = $mediaFile->store('public/uploads/contents');
    $fileUrl = asset('storage/uploads/contents/' . basename($path));

    return $this->mediaContentRepo->update($id, [
        'file' => $fileUrl,
        'files_for_hr' => null,
        'title' => [], // ⛔️ حذف العنوان إذا تم تعديلها إلى صورة أو فيديو
        'type' => $mediaType,
    ]);
}


    if ($fileForHR instanceof \Illuminate\Http\UploadedFile) {
        $extension = strtolower($fileForHR->getClientOriginalExtension());
        $mediaType = $this->detectMediaType($extension);
        $path = $fileForHR->store('public/uploads/hr');
        $fileUrl = asset('storage/uploads/hr/' . basename($path));

        return $this->mediaContentRepo->update($id, [
            'files_for_hr' => $fileUrl,
            'file' => null,
            'title' => $titleTranslations,
            'type' => $mediaType,
        ]);
    }

    return null;
}


     public function getMediaByContentId($contentId)
{
    // التحقق من وجود المحتوى مع العلاقات المطلوبة
    $content = $this->contentRepo->find1($contentId);
    if (!$content) {
        throw new \Exception('المحتوى غير موجود');
    }

    // نحصل على الوسائط المرتبطة من العلاقة
    return $content->mediaContents; // ✅ بدلاً من استعلام منفصل
}




// public function storeWithMedia(array $data, ?array $mediaFiles = [])
// {
//     try {
//         // منطق تحديد العلاقة بين القسم والقسم الفرعي
//         if (!empty($data['subsection_id'])) {
//             $data['section_id'] = null;
//         } elseif (!empty($data['section_id'])) {
//             $data['subsection_id'] = null;
//         }
        
//         return $this->contentRepo->storeWithMedia($data, $mediaFiles);
//     } catch (\Throwable $e) {
//         Log::error('فشل في تخزين المحتوى والوسائط', [
//             'error' => $e->getMessage(),
//             'trace' => $e->getTraceAsString(),
//         ]);

//         throw new \Exception('حدث خطأ أثناء إنشاء المحتوى أو الوسائط.');
//     }
// }
public function storeWithMedia(array $data, ?array $mediaFiles = [])
{
    try {
        // منطق تفريغ القسم أو القسم الفرعي
        if (!empty($data['subsection_id'])) {
            $data['section_id'] = null;
        } elseif (!empty($data['section_id'])) {
            $data['subsection_id'] = null;
        }

        return $this->contentRepo->storeWithMedia($data, $mediaFiles);
    } catch (\Throwable $e) {
        Log::error('فشل في تخزين المحتوى والوسائط', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        throw new \Exception('حدث خطأ أثناء إنشاء المحتوى أو الوسائط.');
    }
}


public function storeWithMultipleHRFiles(array $data, ?array $mediaFiles = [], array $items = [])
{
    try {
        if (!empty($data['subsection_id'])) {
            $data['section_id'] = null;
        } elseif (!empty($data['section_id'])) {
            $data['subsection_id'] = null;
        }

        return $this->contentRepo->storeWithMultipleHRFiles($data, $mediaFiles, $items);
    } catch (\Throwable $e) {
        Log::error('فشل في تخزين المحتوى مع ملفات HR متعددة', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        throw new \Exception('حدث خطأ أثناء إنشاء المحتوى أو الوسائط.');
    }
}


public function updateWithMultipleHRFiles(int $contentId, array $data, array $mediaFiles = [], array $items = [])
{
    try {
        if (!empty($data['subsection_id'])) {
            $data['section_id'] = null;
        } elseif (!empty($data['section_id'])) {
            $data['subsection_id'] = null;
        }

        return $this->contentRepo->updateWithMultipleHRFiles($contentId, $data, $mediaFiles, $items);
    } catch (\Throwable $e) {
        Log::error('فشل في تعديل المحتوى مع ملفات HR متعددة', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        throw new \Exception('حدث خطأ أثناء تعديل المحتوى أو الوسائط.');
    }
}


}

//t5