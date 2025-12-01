<?php

namespace App\Http\Controllers;

use App\Http\Requests\PageRequest;
use App\Services\PageService;
use App\Traits\CleanResponeTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    use CleanResponeTrait;
    protected $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    // --- Admin ---
    public function index(Request $request)
    {
        try {
            $lang = $request->query('lang', app()->getLocale());
            $search = $request->query('search', null);

            $pages = $this->pageService->getPagesBySearch($search);

            return $this->successResponse($pages,'تم جلب الصفحات بنجاح');
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء جلب الصفحات',  400, ['error' => $e->getMessage()]);
        }
    }

    public function store(PageRequest $request)
    {
        try {
            $data = $request->validated();
            $page = $this->pageService->createPage($data);
            $lang = $request->query('lang', app()->getLocale());

            return $this->formatResponse(
                'تم إنشاء الصفحة بنجاح',
                true,
                $this->formatPageResponse($page, $lang),
                201
            );
        } catch (\Exception $e) {
            Log::error('Page store error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء إنشاء الصفحة', false, [], 500);
        }
    }

    
    public function show($id, Request $request)
{
    try {
        $lang = $request->query('lang');

        $pageData = $this->pageService->getStructuredPage($id, $lang);

        if (!$pageData) {
            return $this->formatResponse('الصفحة غير موجودة', false, [], 404);
        }

        return $this->formatResponse(
            'تم جلب الصفحة بنجاح',
            true,
            $pageData
        );
    } catch (\Exception $e) {
        Log::error('Page show error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
        return $this->formatResponse('حدث خطأ أثناء جلب الصفحة', false, [], 500);
    }
}


    public function update(PageRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $page = $this->pageService->updatePage($id, $data);
            $lang = $request->query('lang', app()->getLocale());

            if (!$page) {
                return $this->formatResponse('الصفحة غير موجودة', false, [], 404);
            }

            return $this->formatResponse(
                'تم تحديث الصفحة بنجاح',
                true,
                $this->formatPageResponse($page, $lang, true)
            );
        } catch (\Exception $e) {
            Log::error('Page update error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء تحديث الصفحة', false, [], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->pageService->deletePage($id);

            if ($deleted === null) {
                return $this->formatResponse('الصفحة غير موجودة', false, [], 404);
            }

            if ($deleted === true) {
                return $this->formatResponse('تم حذف الصفحة بنجاح', true);
            }

            return $this->formatResponse('حدث خطأ غير متوقع أثناء حذف الصفحة', false, [], 500);
        } catch (\Exception $e) {
            Log::error('Page delete error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء حذف الصفحة: ' . $e->getMessage(), false, [], 500);
        }
    }

    // --- User ---
    public function userIndex(Request $request)
    {
        try {
            $lang = $request->query('lang', app()->getLocale());
            $search = $request->query('search', null);

            $pages = $this->pageService->getPagesBySearchUser($search);

            return $this->formatResponse(
                'تم جلب الصفحات بنجاح',
                true,
                $pages->map(function ($page) use ($lang) {
                    return $this->formatPageResponse($page, $lang);
                })
            );
        } catch (\Exception $e) {
            Log::error('Page index error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب الصفحات', false, [], 500);
        }
    
    }

    public function userShow($id, Request $request)
    {

    try {
        $lang = $request->query('lang');

        $pageData = $this->pageService->getStructuredPageUser($id, $lang);

        if (!$pageData) {
            return $this->formatResponse('الصفحة غير موجودة', false, [], 404);
        }

        return $this->formatResponse(
            'تم جلب الصفحة بنجاح',
            true,
            $pageData
        );
    } catch (\Exception $e) {
        Log::error('Page show error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
        return $this->formatResponse('حدث خطأ أثناء جلب الصفحة', false, [], 500);
    }
    }
    

public function structuredPage($id, Request $request)
{
    try {
        $lang = $request->query('lang', app()->getLocale());

        $page = $this->pageService->getStructuredPage($id, $lang);

        if (!$page) {
            return $this->formatResponse('الصفحة غير موجودة', false, [], 404);
        }

        return $this->formatResponse('تم جلب الصفحة المنظمة بنجاح', true, $page);
    } catch (\Exception $e) {
        Log::error('Structured page error: ' . $e->getMessage());
        return $this->formatResponse('حدث خطأ أثناء جلب الصفحة المنظمة', false, [], 500);
    }
}



    // --- Helper Methods ---
private function formatPageResponse($content, $lang)
{
    return [
        'id' => $content->id,
        'section_id' => $content->section_id,
        'subsection_id' => $content->subsection_id,
        'paragraph_title' => $this->getSafeTranslation($content, 'paragraph_title', $lang),
        'location' => $this->getSafeTranslation($content, 'location', $lang),
        'description' => $this->getSafeTranslation($content, 'description', $lang),
        'country' => $this->getSafeTranslation($content, 'country', $lang),
        'capital' => $this->getSafeTranslation($content, 'capital', $lang),
        'branch' => $content->branch,
        'type_number' => $content->type_number,
        'media_contents' => collect($content->mediaContents)->map(function ($media) use ($lang) {
            return [
                'id' => $media->id,
                'title' => $this->getSafeTranslation($media, 'title', $lang),
                'file' => $media->file,
                'files_for_hr' => $media->files_for_hr,
                'type' => $media->type,
                'content_id' => $media->content_id,
            ];
        }),
    ];
}


private function formatPageResponseWithAllLanguages($content)
{
    return [
        'id' => $content->id,
        'section_id' => $content->section_id,
        'subsection_id' => $content->subsection_id,
        'paragraph_title' => [
            'en' => $this->getSafeTranslation($content, 'paragraph_title', 'en'),
            'ar' => $this->getSafeTranslation($content, 'paragraph_title', 'ar'),
        ],
        'location' => [
            'en' => $this->getSafeTranslation($content, 'location', 'en'),
            'ar' => $this->getSafeTranslation($content, 'location', 'ar'),
        ],
        'description' => [
            'en' => $this->getSafeTranslation($content, 'description', 'en'),
            'ar' => $this->getSafeTranslation($content, 'description', 'ar'),
        ],
        'country' => [
            'en' => $this->getSafeTranslation($content, 'country', 'en'),
            'ar' => $this->getSafeTranslation($content, 'country', 'ar'),
        ],
        'capital' => [
            'en' => $this->getSafeTranslation($content, 'capital', 'en'),
            'ar' => $this->getSafeTranslation($content, 'capital', 'ar'),
        ],
        'branch' => $content->branch,
        'type_number' => $content->type_number,
        'media_contents' => collect($content->mediaContents)->map(function ($media) {
            return [
                'id' => $media->id,
                'title' => [
                    'en' => $this->getSafeTranslation($media, 'title', 'en'),
                    'ar' => $this->getSafeTranslation($media, 'title', 'ar'),
                ],
                'file' => $media->file,
                'files_for_hr' => $media->files_for_hr,
                'type' => $media->type,
                'content_id' => $media->content_id,
            ];
        }),
    ];
}


    protected function getSafeTranslation($model, $field, $lang)
    {
        if (!isset($model[$field])) return null;

        $value = $model[$field];

        if (is_array($value) && isset($value[$lang])) {
            return $value[$lang];
        }

        return is_array($value) ? null : $value;
    }

    protected function formatResponse($message, $succeeded, $data = [], $status = 200)
    {
        return response()->json([
            'message' => $message,
            'succeeded' => $succeeded,
            'data' => $data
        ], $status);
    }
}
//t5