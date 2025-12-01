<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubSectionRequest;
use App\Services\SubSectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubSectionController extends Controller
{
    protected $subsectionService;

    public function __construct(SubSectionService $subsectionService)
    {
        $this->subsectionService = $subsectionService;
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

    // --- Admin ---
   public function index(Request $request)
{
    try {
        $sectionId = $request->query('section_id');

        $subsections = $this->subsectionService->getAllSubsections($sectionId);

        return $this->formatResponse(
            'تم جلب الأقسام الفرعية بنجاح',
            true,
            $subsections
        );
    } catch (\Exception $e) {
        Log::error('Subsection index error: ' . $e->getMessage());
        return $this->formatResponse('حدث خطأ أثناء جلب الأقسام الفرعية', false, [], 500);
    }
}


    public function store(SubSectionRequest $request)
    {
        try {
            $data = $request->validated();
            $subsection = $this->subsectionService->createSubsection($data);
            
            return $this->formatResponse(
                'تم إنشاء القسم الفرعي بنجاح',
                true,
                $subsection,
                201
            );
        } catch (\Exception $e) {
            Log::error('Subsection store error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء إنشاء القسم الفرعي', false, [], 500);
        }
    }


protected function cleanNullValues(array $data)
{
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $data[$key] = $this->cleanNullValues($value);
            if (empty($data[$key])) {
                unset($data[$key]);
            }
        } elseif (is_null($value) || $value === '') {
            unset($data[$key]);
        }
    }
    return $data;
}


// 


    public function update(SubSectionRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $subsection = $this->subsectionService->updateSubsection($id, $data);
            
            if (!$subsection) {
                return $this->formatResponse('القسم الفرعي غير موجود', false, [], 404);
            }
            
            return $this->formatResponse(
                'تم تحديث القسم الفرعي بنجاح',
                true,
                $subsection
            );
        } catch (\Exception $e) {
            Log::error('Subsection update error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء تحديث القسم الفرعي', false, [], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->subsectionService->deleteSubsection($id);
            
            if (!$deleted) {
                return $this->formatResponse('القسم الفرعي غير موجود', false, [], 404);
            }
            
            return $this->formatResponse('تم حذف القسم الفرعي بنجاح', true);
        } catch (\Exception $e) {
            Log::error('Subsection delete error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء حذف القسم الفرعي', false, [], 500);
        }
    }

    public function show($id, Request $request)
{
    try {
        $lang = $request->get('lang');  // لغة اختيارية

        $subsection = $this->subsectionService->getSubsection($id);

        if (!$subsection) {
            return $this->formatResponse('القسم الفرعي غير موجود', false, [], 404);
        }

        return $this->formatResponse1(
            'تم جلب القسم الفرعي بنجاح',
            true,
            $subsection,
            200,
            $lang // هنا تمرير اللغة (يمكن أن تكون null)
        );
    } catch (\Exception $e) {
        Log::error('Subsection show error: ' . $e->getMessage());
        return $this->formatResponse('حدث خطأ أثناء جلب القسم الفرعي', false, [], 500);
    }
}

protected function formatResponse1($message, $succeeded, $data = [], $status = 200, $lang = null)
{
    // تحويل البيانات إلى مصفوفة عادية (Model أو Collection)
    if (is_object($data)) {
        if (method_exists($data, 'toArray')) {
            $data = $data->toArray();
        } elseif ($data instanceof \Illuminate\Support\Collection) {
            $data = $data->all();
        }
    }

    // تنظيف القيم الفارغة عميقاً داخل المصفوفة
    $cleanedData = $this->cleanNullValues($data);

    // إذا اللغة محددة فقط، طبق الفلترة، وإلا اعرض كل الترجمات
    if ($lang) {
        $cleanedData = $this->filterTranslatedFieldsByLang($cleanedData, $lang);
    }

    return response()->json([
        'message' => $message,
        'succeeded' => $succeeded,
        'data' => $cleanedData
    ], $status);
}

protected function filterTranslatedFieldsByLang(array $data, string $lang)
{
    $translatedFields = ['paragraph_title', 'description', 'location', 'country', 'capital'];

    if (array_keys($data) !== range(0, count($data) - 1)) {
        $data = $this->filterSingleItemByLang($data, $lang, $translatedFields);
    } else {
        foreach ($data as &$item) {
            $item = $this->filterSingleItemByLang($item, $lang, $translatedFields);
        }
    }

    return $data;
}

protected function filterSingleItemByLang(array $item, string $lang, array $translatedFields)
{
    foreach ($translatedFields as $field) {
        if (isset($item[$field]) && is_array($item[$field]) && isset($item[$field][$lang])) {
            $item[$field] = $item[$field][$lang];
        }
    }

    // فلترة الوسائط media_contents
    if (isset($item['contents']) && is_array($item['contents'])) {
        foreach ($item['contents'] as &$content) {
            foreach ($translatedFields as $field) {
                if (isset($content[$field]) && is_array($content[$field]) && isset($content[$field][$lang])) {
                    $content[$field] = $content[$field][$lang];
                }
            }

            if (isset($content['media_contents']) && is_array($content['media_contents'])) {
                foreach ($content['media_contents'] as &$media) {
                    if (isset($media['title']) && is_array($media['title']) && isset($media['title'][$lang])) {
                        $media['title'] = $media['title'][$lang];
                    }
                }
            }
        }
    }

    return $item;
}










    // --- User ---
    public function userIndex(Request $request)
    {
        try {
            $sectionId = $request->query('section_id');
            $subsections = $this->subsectionService->getAllPublicSubsections($sectionId);
            
            return $this->formatResponse(
                'تم جلب الأقسام الفرعية العامة بنجاح',
                true,
                $subsections
            );
        } catch (\Exception $e) {
            Log::error('Public subsection index error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب الأقسام الفرعية العامة', false, [], 500);
        }
    }

    public function userShow($id)
    {
        try {
            $subsection = $this->subsectionService->getPublicSubsection($id);
            
            if (!$subsection) {
                return $this->formatResponse('القسم الفرعي غير موجود أو غير نشط', false, [], 404);
            }
            
            return $this->formatResponse(
                'تم جلب القسم الفرعي العام بنجاح',
                true,
                $subsection
            );
        } catch (\Exception $e) {
            Log::error('Public subsection show error: ' . $e->getMessage());
            return $this->formatResponse('حدث خطأ أثناء جلب القسم الفرعي العام', false, [], 500);
        }
    }
    
    public function getBySection($sectionId)
{
    try {
        $subsections = $this->subsectionService->getSubsectionsBySection($sectionId);

        if ($subsections->isEmpty()) {
            return $this->formatResponse('لا توجد أجزاء فرعية لهذا القسم', false, [], 404);
        }

        return $this->formatResponse(
            'تم جلب الأجزاء الفرعية المرتبطة بالقسم بنجاح',
            true,
            $subsections
        );
    } catch (\Exception $e) {
        Log::error('Get subsections by section error: ' . $e->getMessage());
        return $this->formatResponse('حدث خطأ أثناء جلب الأجزاء الفرعية للقسم', false, [], 500);
    }
}

}
//t5