<?php
namespace App\Services;

use App\Models\Content;
use App\Repositories\ContentRepository;

use App\Traits\CleanResponseTrait;
use App\Traits\HideNullAttributes;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ContentService {
    use HideNullAttributes;
    protected $contentRepo;

    public function __construct(ContentRepository $contentRepo) {
        $this->contentRepo = $contentRepo;
    }


   public function store(array $data)
{
    // منطق الربط بين section وsub_section
    if (!empty($data['subsection_id'])) {
        $data['section_id'] = null;
    } elseif (!empty($data['section_id'])) {
        $data['subsection_id'] = null;
    }

    return $this->contentRepo->create($data);
}



public function updateContentFieldsOnly(int $contentId, array $newData)
{
    try {
        $content = Content::findOrFail($contentId);

        $translatableFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

        $finalData = [];

        foreach ($newData as $key => $value) {
            if (in_array($key, $translatableFields)) {
                // دمج البيانات القديمة مع الجديدة للحقل متعدد اللغات
                $oldValue = is_array($content->{$key}) ? $content->{$key} : ['ar' => '', 'en' => ''];
                $merged = array_merge($oldValue, $value);
                $finalData[$key] = $merged;
            } else {
                $finalData[$key] = $value;
            }
        }

        $content->update($finalData);

        return $content->refresh();
    } catch (\Throwable $e) {
        Log::error('فشل في تعديل الحقول الفردية للمحتوى', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        throw new \Exception('حدث خطأ أثناء تعديل المحتوى.');
    }
}


public function deleteContent($id)
{
    $content = $this->contentRepo->find($id);

    if ($content) {
        $content->mediaContents()->each(function ($mediaContent) {
            // التحقق من وجود مسار وعدم كونه null قبل محاولة الحذف
            if ($mediaContent->path && Storage::exists($mediaContent->path)) {
                Storage::delete($mediaContent->path);
            }

            $mediaContent->delete();
        });

        $content->delete(); // حذف المحتوى نفسه

        return true; // تم الحذف بنجاح
    }

    return false; // المحتوى غير موجود
}



    // في ContentService
public function getContent($id)
{
    return $this->contentRepo->find($id); // يجب أن يرجع Eloquent model
}

public function getAllContents()
{
    return $this->contentRepo->all(); // يجب أن يرجع collection من models
}

public function getContentsBysubsectionTitle($subsectionTitle)
{
    return $this->contentRepo->getBysubsectionTitle($subsectionTitle);
}


  public function store1(array $data)
    {
        if (!empty($data['sub_section_id'])) {
            $data['section_id'] = null;
        } elseif (!empty($data['section_id'])) {
            $data['subsection_id'] = null;
        }

        return $this->contentRepo->create1($data);
    }

   public function getAll(string $lang = null, $sectionId = null, $subsectionId = null, $typeNumber = null, $search = null)
{
    return $this->contentRepo->getAll($lang, $sectionId, $subsectionId, $typeNumber, $search);
}




public function getContentsByTypeEnum(string $type, string $lang = null, $typeNumber = null, $branch = null, $search = null)
{
    return $this->contentRepo->getContentsByTypeEnum($type, $lang, $typeNumber, $branch, $search);
}


}
//t5