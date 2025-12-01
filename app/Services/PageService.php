<?php

namespace App\Services;

use App\Models\Page;
use App\Repositories\PageRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PageService
{
    protected $pageRepo;

    public function __construct(PageRepository $pageRepo)
    {
        $this->pageRepo = $pageRepo;
    }

    public function createPage(array $data)
    {
        
        return $this->pageRepo->create($data);
    }

    public function updatePage($id, array $data)
    {
        $page = $this->pageRepo->find($id);
        
        if ($page) {
            
            return $this->pageRepo->update($id, $data);
        }
        
        return null;
    }

    // PageService.php


public function deletePage($id)
{
    $page = $this->pageRepo->find($id);

    if (!$page) {
        // الصفحة غير موجودة
        return null;
    }

    DB::beginTransaction();

    try {
        // حذف وسائط الصفحة
        if ($page->mediaPages()->exists()) {
            $page->mediaPages->each(function ($media) {
                if (!empty($media->file)) {
                    Storage::delete($media->file);
                }
                $media->delete();
            });
        }

        // حذف الأقسام المرتبطة بالصفحة
        if ($page->sections()->exists()) {
            $page->sections->each(function ($section) {
                // حذف محتويات القسم الرئيسي
                if ($section->contents()->exists()) {
                    $section->contents->each(function ($content) {
                        // حذف وسائط المحتوى
                        if ($content->mediaContents()->exists()) {
                            $content->mediaContents->each(function ($mediaContent) {
                                if (!empty($mediaContent->file)) {
                                    Storage::delete($mediaContent->file);
                                }
                                $mediaContent->delete();
                            });
                        }
                        $content->delete();
                    });
                }

                // حذف الأقسام الفرعية
                if ($section->subsection()->exists()) {
                    $section->subsection->each(function ($subsections) {
                        // حذف محتويات القسم الفرعي
                        if ($subsections->contents()->exists()) {
                            $subsections->contents->each(function ($content) {
                                if ($content->mediaContents()->exists()) {
                                    $content->mediaContents->each(function ($mediaContent) {
                                        if (!empty($mediaContent->file)) {
                                            Storage::delete($mediaContent->file);
                                        }
                                        $mediaContent->delete();
                                    });
                                }
                                $content->delete();
                            });
                        }
                        $subsections->delete();
                    });
                }

                // حذف القسم الرئيسي
                $section->delete();
            });
        }

        // حذف الصفحة نفسها
        $page->delete();

        DB::commit();
        return true;

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Page delete error: ' . $e->getMessage());
        throw $e;  // رمي الاستثناء ليتم التعامل معه في الـ Controller
    }
}

    public function getPagesBySearch(?string $search)
    {
        $query = $this->pageRepo->query();

        if ($search) {
            $query->where('page_title', 'like', "%{$search}%");
        }

        return $query->get();
    }

    public function getPage($id)
    {
        return $this->pageRepo->find($id);
    }
    
    public function getPublicPage($id)
    {
        return $this->pageRepo->getPublicPage($id);
    }

    
public function getStructuredPage($id, $lang = null)
{
    $page = Page::with([
        'sections.subsection.contents.mediaContents',
        'sections.contents.mediaContents'
    ])->find($id);

    if (!$page) return null;


    return [
        'id' => $page->id,
        'page_title'=>$page->page_title,
        'sections' => $page->sections->map(function ($section) use ($lang) {
            $hasSubsections = $section->subsection && $section->subsection->isNotEmpty();

            return array_filter([
                'id' => $section->id,
                'section_title' => $section->section_title, // غير مترجم
                'subsections' => $hasSubsections
                    ? $section->subsection->map(function ($subsection) use ($lang) {
                        return array_filter([
                            'id' => $subsection->id,
                            'subsection_title' => $subsection->subsection_title, // غير مترجم
                            'contents' => $subsection->contents->map(function ($content) use ($lang) {
                                return $this->formatContent($content, $lang);
                            })->filter()->values(),
                        ]);
                    })->filter()->values()
                    : null,
                'contents' => !$hasSubsections
                    ? $section->contents->map(function ($content) use ($lang) {
                        return $this->formatContent($content, $lang);
                    })->filter()->values()
                    : null,
            ]);
        })->filter()->values(),
    ];
}

private function formatContent($content, $lang = null)
{
    return array_filter([
        'id' => $content->id,
        'paragraph_title' => $this->getTranslatedField($content, 'paragraph_title', $lang),
        'location' => $this->getTranslatedField($content, 'location', $lang),
        'description' => $this->getTranslatedField($content, 'description', $lang),
        'country' => $this->getTranslatedField($content, 'country', $lang),
        'capital' => $this->getTranslatedField($content, 'capital', $lang),
        'branch' => $content->branch,
        'type_number' => $content->type_number,
        'media_contents' => $content->mediaContents->map(function ($media) use ($lang) {
            return array_filter([
                'id' => $media->id,
                'title' => $this->getTranslatedField($media, 'title', $lang),
                'file' => $media->file,
                'files_for_hr' => $media->files_for_hr,
                'type' => $media->type,
            ]);
        })->filter()->values(),
    ]);
}

private function getTranslatedField($model, $field, $lang = null)
{
    // تحقق إذا الحقل مترجم ضمن Spatie
    if (!in_array($field, $model->getTranslatableAttributes())) {
        // إذا ليس مترجم فقط ارجع القيمة مباشرة
        return $model->$field;
    }

    if ($lang) {
        // ارجع الترجمة للغة المحددة، وإذا لم تكن موجودة ترجع null
        return $model->getTranslation($field, $lang, false);
    }

    // ارجع كل الترجمات للغة الحقل (كمصفوفة)
    return $model->getTranslations($field);
}

public function getPagesBySearchUser(?string $search)
    {
        $query = $this->pageRepo->query();

        if ($search) {
            $query->where('page_title', 'like', "%{$search}%");
        }

        return $query->get();
    }

 public function getStructuredPageUser(int $id, $lang = null)
    {
        $page = $this->pageRepo->findStructuredPageWithRelations($id);

        if (!$page) return null;

        return [
            'id' => $page->id,
            'sections' => $page->sections->map(function ($section) use ($lang) {
                $hasSubsections = $section->subsection && $section->subsection->isNotEmpty();

                return array_filter([
                    'id' => $section->id,
                    'section_title' => $section->section_title,
                    'subsections' => $hasSubsections
                        ? $section->subsection->map(function ($subsection) use ($lang) {
                            return array_filter([
                                'id' => $subsection->id,
                                'subsection_title' => $subsection->subsection_title,
                                'contents' => $subsection->contents->map(function ($content) use ($lang) {
                                    return $this->formatContent($content, $lang);
                                })->filter()->values(),
                            ]);
                        })->filter()->values()
                        : null,
                    'contents' => !$hasSubsections
                        ? $section->contents->map(function ($content) use ($lang) {
                            return $this->formatContent($content, $lang);
                        })->filter()->values()
                        : null,
                ]);
            })->filter()->values(),
        ];
    }

}
//t5