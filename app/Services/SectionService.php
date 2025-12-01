<?php

namespace App\Services;

use App\Repositories\SectionRepository;

class SectionService
{
    protected $sectionRepository;

    public function __construct(SectionRepository $sectionRepository)
    {
        $this->sectionRepository = $sectionRepository;
    }

   public function getAll($pageId = null)
{
    return $this->sectionRepository->all($pageId);
}

    public function getById($id)
    {
        return $this->sectionRepository->find($id);
    }

    public function create(array $data)
    {
        return $this->sectionRepository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->sectionRepository->update($id, $data);
    }

    public function delete($id)
{
    $section = $this->sectionRepository->find($id);

    // أولاً نحذف الـ SubSections إذا وجدت
    if ($section->subsection()->exists()) {
        foreach ($section->subsection as $subSections) {
            // حذف المحتوى التابع لكل SubSection
            foreach ($subSections->contents as $content) {
                // حذف الوسائط المرتبطة بالمحتوى
                $content->mediaContents()->delete();
                $content->delete();
            }

            $subSections->delete();
        }
    } else {
        // إذا لم يوجد SubSections نحذف المحتوى المرتبط بالقسم مباشرةً
        foreach ($section->contents as $content) {
            $content->mediaContents()->delete();
            $content->delete();
        }
    }

    // أخيراً نحذف القسم نفسه
    return $section->delete();
}


    public function getByPage($pageId)
    {
        return $this->sectionRepository->getByPageId($pageId);
    }
}
//t5