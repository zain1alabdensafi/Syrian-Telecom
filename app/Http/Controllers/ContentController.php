<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentRequest;
use App\Http\Requests\UpdateContentRequest;
use App\Services\ContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContentController extends Controller
{
    protected $contentService;

    public function __construct(ContentService $contentService)
    {
        $this->contentService = $contentService;
    }

    // --- Helper Method for Consistent Responses ---
    protected function formatResponse($message, $succeeded, $data = [], $status = 200)
    {
        return response()->json([
            'message' => $message,
            'succeeded' => $succeeded,
            'data' => $data
        ], $status);
    }

    // --- Admin Operations ---
public function store(ContentRequest $request)
{
    $data = $request->validated();

    $content = $this->contentService->store($data);

    return response()->json([
        'status' => true,
        'message' => 'تم إنشاء المحتوى بنجاح.',
        'data' => $content,
    ]);
}
public function index(Request $request)
{
    $lang = $request->get('lang');
    $sectionId = $request->get('section_id');
    $subsectionId = $request->get('subsection_id');
    $typeNumber = $request->get('type_number');
    $search = $request->get('search');
    $perPage = $request->get('per_page', 10);

    $data = $this->contentService->getAll($lang, $sectionId, $subsectionId, $typeNumber, $search, $perPage);

    return $this->formatResponse('تم جلب المحتوى بنجاح', true, $data);
}



public function getContentsByTypeEnum(Request $request)
{
    
    $lang = $request->get('lang');
    $type = $request->get('type');
    $typeNumber = $request->get('type_number');
    $branch = $request->get('branch');
    $search = $request->get('search');
    $perPage = $request->get('per_page', 10);

    if (!$type) {
        return response()->json([
            'message' => 'type parameter is required',
            'succeeded' => false,
            'data' => [],
        ], 400);
    }

    $data = $this->contentService->getContentsByTypeEnum($type, $lang, $typeNumber, $branch, $search, $perPage);

    return response()->json([
        'message' => 'تم جلب المحتوى',
        'succeeded' => true,
        'data' => $data,
    ]);
}



public function show($id, Request $request)
{
    try {
        $lang = $request->query('lang');
        $content = $this->contentService->getContent($id);

        $responseData = $lang ? $this->formatContentResponse($content, $lang, true)
                              : $this->formatContentResponseWithAllLanguages($content, true);

        // ✅ إضافة section_id أو subsection_id حسب العلاقة المرتبطة
        if ($content->section_id) {
            $responseData['section_id'] = $content->section_id;
        }

        if ($content->subsection_id) {
            $responseData['subsection_id'] = $content->subsection_id;
        }

        return $this->formatResponse(
            'تم جلب المحتوى بنجاح',
            true,
            $responseData
        );
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return $this->formatResponse('المحتوى غير موجود', false, [], 404);
    } catch (\Exception $e) {
        Log::error('Content show error: ' . $e->getMessage());
        return $this->formatResponse('حدث خطأ أثناء جلب المحتوى', false, [], 500);
    }
}

    public function update(UpdateContentRequest $request, $id)
{
    try {
        $data = $request->validated();

        $result = $this->contentService->updateContentFieldsOnly($id, $data);

        return response()->json([
            'message' => 'تم تعديل المحتوى بنجاح.',
            'succeeded' => true,
            'data' => $result,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'فشل في تعديل المحتوى.',
            'succeeded' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
}


    public function destroy($id)
    {
        try {
            $deleted = $this->contentService->deleteContent($id);
            
            if (!$deleted) {
                return $this->formatResponse('المحتوى غير موجود', false, [], 404);
            }
            
            return $this->formatResponse('تم حذف المحتوى بنجاح', true);
        } catch (\Exception $e) {
            Log::error('Content delete error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء حذف المحتوى', false, [], 500);
        }
    }

    // --- User Operations ---
    public function userIndex(Request $request)
    {
        try {
            $lang = $request->query('lang');
            $contents = $this->contentService->getAllContents();
            
            $formattedContents = $contents->map(function($content) use ($lang) {
                return $lang ? $this->formatContentResponse($content, $lang, true)
                            : $this->formatContentResponseWithAllLanguages($content, true);
            });
            
            return $this->formatResponse(
                'تم جلب المحتويات بنجاح',
                true,
                $formattedContents
            );
        } catch (\Exception $e) {
            Log::error('User content index error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب المحتويات', false, [], 500);
        }
    }

    public function userShow($id, Request $request)
    {
        try {
            $lang = $request->query('lang');
            $content = $this->contentService->getContent($id);
            
            $responseData = $lang ? $this->formatContentResponse($content, $lang, true)
                                 : $this->formatContentResponseWithAllLanguages($content, true);
            
            return $this->formatResponse(
                'تم جلب المحتوى بنجاح',
                true,
                $responseData
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->formatResponse('المحتوى غير موجود', false, [], 404);
        } catch (\Exception $e) {
            Log::error('User content show error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب المحتوى', false, [], 500);
        }
    }

    public function contentsBysubsectionTitle(Request $request, $subsectionTitle)
    {
        try {
            $lang = $request->query('lang');
            $contents = $this->contentService->getContentsBysubsectionTitle($subsectionTitle);
            
            $formattedContents = $contents->map(function($content) use ($lang) {
                return $lang ? $this->formatContentResponse($content, $lang, true)
                            : $this->formatContentResponseWithAllLanguages($content, true);
            });
            
            return $this->formatResponse(
                'تم جلب المحتويات بنجاح',
                true,
                $formattedContents
            );
        } catch (\Exception $e) {
            Log::error('Error fetching contents by subsection title: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب المحتويات', false, [], 500);
        }
    }

    // --- Helper Methods ---
    protected function formatContentResponse($content, $lang = null, $withRelations = false)
{
    if (!$content) {
        return [];
    }

    $lang = $lang ?: app()->getLocale();
    
    $response = [];
    
    // الحقول الأساسية (غير مترجمة)
    $fields = [
        'id' => $content->id,
        'special' => $content->special,
        'date' => $content->date,
        'phone_number' => $content->phone_number,
        'email' => $content->email,
        'work_time' => $content->work_time,
        'type_number' => $content->type_number,
        'branch' => $content->branch,
        'created_at' => $content->created_at,
        'updated_at' => $content->updated_at
    ];

    // إضافة الحقول غير الفارغة فقط
    foreach ($fields as $key => $value) {
        if ($value !== null) {
            $response[$key] = $value;
        }
    }

    // الحقول المترجمة
    $translatedFields = [
        'paragraph_title' => $this->getSafeTranslation($content, 'paragraph_title', $lang),
        'description' => $this->getSafeTranslation($content, 'description', $lang),
        'location' => $this->getSafeTranslation($content, 'location', $lang),
        'country' => $this->getSafeTranslation($content, 'country', $lang),
        'capital' => $this->getSafeTranslation($content, 'capital', $lang),
        
    ];

    foreach ($translatedFields as $key => $value) {
        if ($value !== null && $value !== '') {
            $response[$key] = $value;
        }
    }

    // العلاقات
    if ($withRelations) {
        // وسائط المحتوى
        if ($content->mediaContents->isNotEmpty()) {
    $response['media_contents'] = $content->mediaContents->map(function ($media) use ($lang) {
        $mediaItem = [
            'id' => $media->id,
            'type' => $media->type,
        ];

        if ($media->type === 'image' || $media->type === 'video') {
            $mediaItem['file'] = $media->file;
        }

        if ($media->type === 'document') {
            $mediaItem['file_for_hr'] = $media->files_for_hr;

            // ترجمة العنوان
            $mediaItem['title'] = $media->getTranslation('title', $lang, false);
        }

        return $mediaItem;
    })->filter(function ($mediaItem) {
        return !empty($mediaItem['file']) || !empty($mediaItem['file_for_hr']);
    })->values();
}


        // القسم الفرعي (subsection)
        if ($content->subsection) {
            $subsectionTitle = $this->getSafeTranslation($content->subsection, 'subsection_title', $lang);
            if ($subsectionTitle !== null && $subsectionTitle !== '') {
                $response['subsection'] = [
                    'id' => $content->subsection->id,
                    'subsection_title' => $subsectionTitle
                ];
            }
        }
    }
    

    return $this->removeEmptyFields($response);
}

 protected function formatContentResponseWithAllLanguages($content, $withRelations = false)
{
    if (!$content) {
        return [];
    }
    
    $response = [];

    // الحقول الأساسية
    $fields = [
        'id' => $content->id,
        'special' => $content->special,
        'date' => $content->date,
        'phone_number' => $content->phone_number,
        'email' => $content->email,
        'work_time' => $content->work_time,
        'type_number' => $content->type_number,
        'branch' => $content->branch,
        'created_at' => $content->created_at,
        'updated_at' => $content->updated_at
    ];

    foreach ($fields as $key => $value) {
        if ($value !== null) {
            $response[$key] = $value;
        }
    }

    // الحقول المترجمة بكل اللغات (فقط إذا كانت تحتوي على قيم)
    $translatedFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

    foreach ($translatedFields as $field) {
        $translations = [
            'en' => $this->getSafeTranslation($content, $field, 'en'),
            'ar' => $this->getSafeTranslation($content, $field, 'ar')
        ];

        // إزالة الترجمات الفارغة
        $translations = array_filter($translations, function($value) {
            return $value !== null && $value !== '';
        });

        if (!empty($translations)) {
            $response[$field] = $translations;
        }
    }


    // العلاقات
    if ($withRelations) {
        // وسائط المحتوى
        if ($content->mediaContents->isNotEmpty()) {
    $response['media_contents'] = $content->mediaContents->map(function ($media) {
        $mediaItem = [
            'id' => $media->id,
            'type' => $media->type,
        ];

        if ($media->type === 'image' || $media->type === 'video') {
            $mediaItem['file'] = $media->file;
        }

        if ($media->type === 'document') {
            $mediaItem['file_for_hr'] = $media->files_for_hr;

            // ترجمة العنوان لجميع اللغات
            $mediaItem['title'] = collect(['ar', 'en'])->mapWithKeys(function ($locale) use ($media) {
                $val = $media->getTranslation('title', $locale, false);
                return $val !== null && $val !== '' ? [$locale => $val] : [];
            })->toArray();
        }

        return $mediaItem;
    })->filter(function ($mediaItem) {
        return !empty($mediaItem['file']) || !empty($mediaItem['file_for_hr']);
    })->values();
}


        // القسم الفرعي (subsection)
        if ($content->subsection) {
            $subsectionTitle = [
                'en' => $this->getSafeTranslation($content->subsection, 'subsection_title', 'en'),
                'ar' => $this->getSafeTranslation($content->subsection, 'subsection_title', 'ar')
            ];
            
            // إزالة الترجمات الفارغة
            $subsectionTitle = array_filter($subsectionTitle, function($value) {
                return $value !== null && $value !== '';
            });
            
            if (!empty($subsectionTitle)) {
                $response['subsection'] = [
                    'id' => $content->subsection->id,
                    'subsection_title' => $subsectionTitle
                ];
            }
        }
    }

    return $this->removeEmptyFields($response);
}

    protected function getSafeTranslation($model, $attribute, $locale)
    {
        if (!$model || !method_exists($model, 'hasTranslation')) {
            return null;
        }

        if (!$model->hasTranslation($attribute, $locale)) {
            $fallbackLocale = config('app.fallback_locale');
            return $model->getTranslation($attribute, $fallbackLocale, false) ?: null;
        }
        
        return $model->getTranslation($attribute, $locale, false) ?: null;
    }
   protected function removeEmptyFields(array $data)
{
    return collect($data)->map(function ($value) {
        if (is_array($value)) {
            return $this->removeEmptyFields($value);
        }
        return $value;
    })->filter(function ($value) {
        // لا تعرض الحقول إذا كانت:
        // - null
        // - string فارغ
        // - مصفوفة فارغة
        // - كائن Collection فارغ
        return !is_null($value) && 
               $value !== '' && 
               !(is_array($value) && empty($value)) &&
               !($value instanceof \Illuminate\Support\Collection && $value->isEmpty());
    })->toArray();
}

}
//t5
