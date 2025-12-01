<?php

namespace App\Services;

use App\Models\CustomerReview;
use App\Repositories\SubSectionRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SubSectionService
{
    protected $subsectionRepo;

    public function __construct(SubSectionRepository $subsectionRepo)
    {
        $this->subsectionRepo = $subsectionRepo;
    }

public function createSubsection(array $data)
{
    // تحقق من أن القسم يسمح بإضافة أجزاء فرعية
    $section = \App\Models\Section::find($data['section_id']);
    if (!$section) {
        throw new \Exception('القسم غير موجود');
    }

    if ($section->isParent == 0) {
        throw new \Exception('لا يمكن إضافة جزء فرعي لهذا القسم لأنه ليس قسمًا رئيسيًا (isParent = 0)');
    }

    // إنشاء الجزء الفرعي
    return $this->subsectionRepo->create($data);
}


    public function updateSubsection($id, array $data)
    {
        return $this->subsectionRepo->update($id, $data);
    }

    public function deleteSubsection($id)
    {
        $subsection = $this->subsectionRepo->find($id);
        if ($subsection) {
            $subsection->contents()->each(function ($content) {
                $content->mediaContents()->each(function ($mediaContent) {
                    if ($mediaContent->path && Storage::exists($mediaContent->path)) {
                        Storage::delete($mediaContent->path);
                    }
                    $mediaContent->delete();
                });
                $content->delete();
            });
            return $subsection->delete();
        }
        return false;
    }

   public function getAllSubsections($sectionId = null)
{
    $query = $this->subsectionRepo->query(); // بدون with()

    if ($sectionId) {
        $query->where('section_id', $sectionId);
    }

    return $query->select('id', 'section_id', 'subsection_title')->latest()->get();
}


    public function getAllPublicSubsections($sectionId = null)
    {
        $query = $this->subsectionRepo->query()
            ->with('contents.mediaContents')
            ->where('is_active', true);

        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }

        return $query->latest()->get();
    }

    

    public function getSubsection($id)
    {
        return $this->subsectionRepo->find($id);
    }


    public function getPublicSubsection($id)
    {
        return $this->subsectionRepo->query()
            ->with('contents.mediaContents')
            ->where('is_active', true)
            ->find($id);
    }
  public function getSubsectionsBySection($sectionId)
{
    return $this->subsectionRepo->getBySectionId($sectionId);
}

}
//t5